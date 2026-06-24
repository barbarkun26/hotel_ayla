<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Guest;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Payment;
use App\Models\LaundryRequest;
use App\Models\FoodOrder;
use App\Models\FoodOrderItem;
use App\Models\FoodMenu;
use App\Models\HousekeepingInspection;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FrontOfficeController extends Controller
{
    /**
     * Display Front Office dashboard.
     *
     * @param  Request  $request
     * @return View
     */
    public function index(Request $request): View
    {
        $rooms = Room::with('roomType')->orderBy('room_number')->get();
        $roomTypes = RoomType::all();
        $guests = Guest::all();
        
        // Active bookings (reserved or checked_in)
        $activeBookings = Booking::with(['guest', 'room'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->orderBy('id', 'desc')
            ->get();

        $foodMenus = FoodMenu::all();

        return view('fo.dashboard', compact('rooms', 'roomTypes', 'guests', 'activeBookings', 'foodMenus'));
    }

    /**
     * Store new guest and create booking reservation.
     *
     * @param  Request  $request
     * @return RedirectResponse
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
        $bookingCode = 'OVVO-' . $room->room_number . '-' . date('YmdHis');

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

        return redirect()->route('fo.dashboard')->with('success', 'Reservation created successfully! Code: ' . $bookingCode);
    }

    /**
     * Check in a guest with reservation.
     *
     * @param  Request  $request
     * @param  Booking  $booking
     * @return RedirectResponse
     */
    public function checkIn(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'reserved') {
            return redirect()->back()->with('error', 'Booking is not in Reserved status.');
        }

        $booking->update(['status' => 'checked_in']);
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
     *
     * @param  Request  $request
     * @param  Booking  $booking
     * @return RedirectResponse
     */
    public function checkOut(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->status !== 'checked_in') {
            return redirect()->back()->with('error', 'Booking is not checked in.');
        }

        // Check if there's any active inspection. If not, create a pending one.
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

        // Check-out checkout alur:
        // Set booking to checked_out, room to dirty (so HK knows they must clean and complete inspection)
        $booking->update(['status' => 'checked_out']);
        $booking->room->update(['status' => 'dirty']);

        return redirect()->route('fo.dashboard')->with('success', 'Check-out request submitted. Room status set to Dirty. Pending HK inspection.');
    }

    /**
     * Store F&B order for room.
     *
     * @param  Request  $request
     * @param  Booking  $booking
     * @return RedirectResponse
     */
    public function storeFoodOrder(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'required|exists:food_menus,id',
            'menu_items.*.qty' => 'required|integer|min:1',
        ]);

        $totalPrice = 0;
        $orderItems = [];

        foreach ($request->menu_items as $item) {
            $menu = FoodMenu::findOrFail($item['id']);
            $qty = intval($item['qty']);
            $price = $menu->price;
            $subtotal = $price * $qty;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'menu_id' => $menu->id,
                'qty' => $qty,
                'price' => $price,
            ];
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

        return redirect()->route('fo.dashboard')->with('success', 'Food order submitted successfully to F&B department!');
    }

    /**
     * Store laundry request for room.
     *
     * @param  Request  $request
     * @param  Booking  $booking
     * @return RedirectResponse
     */
    public function storeLaundry(Request $request, Booking $booking): RedirectResponse
    {
        $request->validate([
            'charge' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        LaundryRequest::create([
            'booking_id' => $booking->id,
            'room_id' => $booking->room_id,
            'status' => 'pending',
            'charge' => $request->charge,
            'notes' => $request->notes,
        ]);

        return redirect()->route('fo.dashboard')->with('success', 'Laundry request submitted successfully to Housekeeping!');
    }

    /**
     * Display printable invoice.
     *
     * @param  Booking  $booking
     * @return View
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
