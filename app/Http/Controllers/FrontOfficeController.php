<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\FoodMenu;
use App\Models\FoodOrder;
use App\Models\FoodOrderItem;
use App\Models\Guest;
use App\Models\HousekeepingInspection;
use App\Models\LaundryRequest;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontOfficeController extends Controller
{
    /**
     * Display Front Office dashboard.
     */
    public function index(Request $request): View
    {
        $rooms = Room::with('roomType')->orderBy('room_number')->get();
        $roomTypes = RoomType::all();
        $guests = Guest::all();

        // Active bookings (reserved, checked_in, checkout_pending)
        $activeBookings = Booking::with(['guest', 'room', 'laundryRequests', 'inspections'])
            ->whereIn('status', ['reserved', 'checked_in', 'checkout_pending'])
            ->orderBy('id', 'desc')
            ->get();

        $foodMenus = FoodMenu::all();

        return view('fo.dashboard', compact('rooms', 'roomTypes', 'guests', 'activeBookings', 'foodMenus'));
    }

    /**
     * Store new guest and create booking reservation.
     */
    public function storeBooking(Request $request): RedirectResponse
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:50',
            'guest_email' => 'nullable|email|max:255',
            'guest_identity' => 'required|string|max:50',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'extra_beds' => 'integer|min:0|max:2',
            'payment_method' => 'required|in:cash,transfer,qris,card',
        ]);

        // Find or create guest
        $guest = Guest::firstOrCreate(
            ['identity_number' => $request->guest_identity],
            [
                'name' => $request->guest_name,
                'phone' => $request->guest_phone,
                'email' => $request->guest_email,
            ]
        );

        $room = Room::findOrFail($request->room_id);

        if ($room->status !== 'available') {
            return redirect()->back()->withErrors(['room_id' => 'Room is not available for booking.']);
        }

        // Calculate price
        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $nights = $checkIn->diffInDays($checkOut);
        $nights = $nights > 0 ? $nights : 1;

        $roomPrice = $room->roomType->base_price;
        $extraBedCharge = 150000 * $request->extra_beds * $nights;
        $roomTotal = $roomPrice * $nights;
        $totalPrice = $roomTotal + $extraBedCharge;

        // Generate unique booking code
        $bookingCode = 'OVVO-'.$room->room_number.'-'.date('YmdHis');

        // Create booking
        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'guest_id' => $guest->id,
            'room_id' => $room->id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'status' => 'reserved',
            'extra_beds' => $request->extra_beds,
            'extra_bed_charge' => $extraBedCharge,
            'total_price' => $totalPrice,
        ]);

        // Create payment entry
        Payment::create([
            'booking_id' => $booking->id,
            'method' => $request->payment_method,
            'amount' => $totalPrice,
            'status' => 'pending',
        ]);

        // Update room status
        $room->update(['status' => 'reserved']);

        return redirect()->route('fo.dashboard')->with('success', 'Reservation created successfully! Code: '.$bookingCode);
    }

    /**
     * Check in a guest with reservation.
     */
    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'reserved') {
            return redirect()->back()->with('error', 'Booking is not in Reserved status.');
        }

        $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:50',
            'guest_identity' => 'required|string|max:50',
            'guest_email' => 'nullable|email|max:255',
            'deposit_type' => 'required|in:identity_card,money,none',
            'deposit_amount' => 'required_if:deposit_type,money|nullable|numeric|min:0',
        ]);

        // Update guest information (wajib isi data diri)
        $booking->guest->update([
            'name' => $request->guest_name,
            'phone' => $request->guest_phone,
            'identity_number' => $request->guest_identity,
            'email' => $request->guest_email,
        ]);

        $booking->update([
            'status' => 'checked_in',
            'deposit_type' => $request->deposit_type,
            'deposit_amount' => $request->deposit_type === 'money' ? $request->deposit_amount : 0.00,
            'deposit_status' => $request->deposit_type !== 'none' ? 'held' : 'none',
        ]);
        $booking->room->update(['status' => 'occupied']);

        // Mark payment as paid if validated
        if ($booking->payment) {
            $booking->payment->update([
                'status' => 'paid',
                'paid_at' => Carbon::now(),
            ]);
        }

        return redirect()->route('fo.dashboard')->with('success', 'Guest checked in successfully!');
    }

    /**
     * Check out a guest (sets status to dirty and requests housekeeping inspection).
     */
    public function checkOut(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status === 'checked_in') {
            // First step of checkout: request inspection
            $hasInspection = HousekeepingInspection::where('booking_id', $booking->id)
                ->where('room_id', $booking->room_id)
                ->exists();

            if (! $hasInspection) {
                HousekeepingInspection::create([
                    'room_id' => $booking->room_id,
                    'booking_id' => $booking->id,
                    'status' => 'pending',
                ]);
            }

            $booking->update(['status' => 'checkout_pending']);

            // Send notification to Housekeeping
            Notification::create([
                'role_id' => Role::HOUSEKEEPING,
                'message' => 'Permintaan checkout untuk Kamar '.$booking->room->room_number.'. Mohon lakukan inspeksi kamar.',
            ]);

            return redirect()->route('fo.dashboard')->with('success', 'Checkout request submitted. Waiting for Housekeeping room inspection.');
        }

        if ($booking->status === 'checkout_pending') {
            $inspection = HousekeepingInspection::where('booking_id', $booking->id)
                ->where('room_id', $booking->room_id)
                ->first();

            if (! $inspection || $inspection->status !== 'completed') {
                return redirect()->back()->with('error', 'Room inspection is still pending. Cannot finalize checkout.');
            }

            // Finalize checkout
            $booking->update([
                'status' => 'checked_out',
                'deposit_status' => $booking->deposit_type !== 'none' ? 'returned' : 'none',
            ]);
            $booking->room->update(['status' => 'dirty']);

            // If there's any pending payment (e.g. for damage charges or services), mark paid
            if ($booking->payment) {
                $booking->payment->update([
                    'status' => 'paid',
                    'paid_at' => Carbon::now(),
                ]);
            }

            // Send notification confirming checkout complete
            Notification::create([
                'role_id' => Role::FRONT_OFFICE,
                'message' => 'Checkout selesai untuk Kamar '.$booking->room->room_number.' ('.$booking->guest->name.'). Deposit dikembalikan.',
            ]);

            return redirect()->route('fo.dashboard')->with('success', 'Checkout finalized successfully! Room set to dirty and deposit returned.');
        }

        return redirect()->back()->with('error', 'Booking is not in a checkable out status.');
    }

    /**
     * Store F&B order for room.
     */
    public function storeFoodOrder(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'required|exists:food_menus,id',
            'menu_items.*.qty' => 'required|integer|min:0',
        ]);

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->menu_items as $item) {
            $qty = intval($item['qty']);
            if ($qty <= 0) {
                continue;
            }
            $menu = FoodMenu::findOrFail($item['id']);
            $price = $menu->price;
            $subtotal = $price * $qty;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'qty' => $qty,
                'price' => $price,
            ];
        }

        if (empty($orderItems)) {
            return redirect()->back()->with('error', 'Please select at least one item with a quantity greater than zero.');
        }

        $foodOrder = FoodOrder::create([
            'booking_id' => $booking->id,
            'room_id' => $booking->room_id,
            'status' => 'pending',
            'total_price' => $totalPrice,
        ]);

        foreach ($orderItems as $item) {
            $item['food_order_id'] = $foodOrder->id;
            FoodOrderItem::create($item);
        }

        // Send notification to F&B role
        Notification::create([
            'role_id' => Role::FOOD_BEVERAGE,
            'message' => 'Pesanan makanan baru untuk Kamar '.$booking->room->room_number.' ('.$booking->guest->name.')',
        ]);

        return redirect()->route('fo.dashboard')->with('success', 'Food order submitted successfully to F&B department!');
    }

    /**
     * Store laundry request for room.
     */
    public function storeLaundry(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string',
        ]);

        LaundryRequest::create([
            'booking_id' => $booking->id,
            'room_id' => $booking->room_id,
            'status' => 'pending',
            'charge' => 0.00,
            'notes' => $request->notes,
        ]);

        // Send notification to Housekeeping role
        Notification::create([
            'role_id' => Role::HOUSEKEEPING,
            'message' => 'Permintaan laundry kotor baru dari Kamar '.$booking->room->room_number.' ('.$booking->guest->name.')',
        ]);

        return redirect()->route('fo.dashboard')->with('success', 'Laundry request submitted successfully to Housekeeping!');
    }

    /**
     * Display printable invoice.
     */
    public function invoice(Booking $booking): View
    {
        $booking->load(['guest', 'room.roomType', 'payment', 'foodOrders.items.menu', 'laundryRequests', 'inspections']);

        // Sum F&B and Laundry charges
        $fbTotal = $booking->foodOrders->where('status', 'delivered')->sum('total_price');
        $laundryTotal = $booking->laundryRequests->where('status', 'completed')->sum('charge');
        $damageTotal = $booking->inspections->where('status', 'completed')->sum('damage_charge');

        // Total bill amount
        $roomCharge = $booking->total_price;
        $grandTotal = $roomCharge + $fbTotal + $laundryTotal + $damageTotal;

        return view('fo.invoice', compact('booking', 'fbTotal', 'laundryTotal', 'damageTotal', 'grandTotal'));
    }
}
