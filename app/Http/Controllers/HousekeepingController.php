<?php

namespace App\Http\Controllers;

use App\Models\HousekeepingInspection;
use App\Models\LaundryRequest;
use App\Models\Notification;
use App\Models\Role;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HousekeepingController extends Controller
{
    /**
     * Display Housekeeping dashboard.
     */
    public function index(Request $request): View
    {
        $rooms = Room::with('roomType')->orderBy('room_number')->get();

        $pendingInspections = HousekeepingInspection::with(['room', 'booking.guest'])
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->get();

        $laundryRequests = LaundryRequest::with(['room', 'booking.guest'])
            ->orderBy('id', 'desc')
            ->get();

        return view('hk.dashboard', compact('rooms', 'pendingInspections', 'laundryRequests'));
    }

    /**
     * Start room cleaning.
     */
    public function startCleaning(Room $room): RedirectResponse
    {
        if ($room->status !== 'dirty') {
            return redirect()->back()->with('error', 'Only dirty rooms can be set to cleaning.');
        }

        $room->update(['status' => 'cleaning']);

        return redirect()->route('hk.dashboard')->with('success', 'Room cleaning started.');
    }

    /**
     * Finish room cleaning, make available again.
     */
    public function finishCleaning(Room $room): RedirectResponse
    {
        if ($room->status !== 'cleaning' && $room->status !== 'dirty') {
            return redirect()->back()->with('error', 'Room is not in cleaning or dirty status.');
        }

        $room->update(['status' => 'available']);

        return redirect()->route('hk.dashboard')->with('success', 'Room is clean and available now.');
    }

    /**
     * Put room into maintenance.
     */
    public function startMaintenance(Room $room): RedirectResponse
    {
        $room->update(['status' => 'maintenance']);

        return redirect()->route('hk.dashboard')->with('success', 'Room set to Maintenance.');
    }

    /**
     * Submit checkout room inspection results.
     */
    public function completeInspection(Request $request, HousekeepingInspection $inspection): RedirectResponse
    {
        $request->validate([
            'condition_notes' => 'required|string',
            'damage_charge' => 'required|numeric|min:0',
        ]);

        $inspection->update([
            'condition_notes' => $request->condition_notes,
            'damage_charge' => $request->damage_charge,
            'status' => 'completed',
        ]);

        // Optional: If there is a damage charge, we can adjust the booking total price.
        if ($request->damage_charge > 0) {
            $booking = $inspection->booking;
            $booking->increment('total_price', $request->damage_charge);
            if ($booking->payment) {
                $booking->payment->increment('amount', $request->damage_charge);
            }
        }

        // Room status becomes dirty (waiting for cleaning) if it isn't already
        if ($inspection->room->status !== 'dirty' && $inspection->room->status !== 'cleaning') {
            $inspection->room->update(['status' => 'dirty']);
        }

        // Send notification to Front Office role
        Notification::create([
            'role_id' => Role::FRONT_OFFICE,
            'message' => 'Inspeksi Kamar '.$inspection->room->room_number.' selesai. Denda kerusakan: Rp '.number_format($request->damage_charge, 0, ',', '.').' ('.$request->condition_notes.')',
        ]);

        return redirect()->route('hk.dashboard')->with('success', 'Room inspection completed successfully. Damage charge added if applicable.');
    }

    /**
     * Process laundry requests (change status).
     */
    public function updateLaundry(Request $request, LaundryRequest $laundry): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:processing,completed',
            'charge' => 'required|numeric|min:0',
        ]);

        $laundry->update([
            'status' => $request->status,
            'charge' => $request->charge,
        ]);

        // Send notification to Front Office role
        Notification::create([
            'role_id' => Role::FRONT_OFFICE,
            'message' => 'Laundry Kamar '.$laundry->room->room_number.' diperbarui ke '.strtoupper($request->status).'. Biaya: Rp '.number_format($request->charge, 0, ',', '.'),
        ]);

        return redirect()->route('hk.dashboard')->with('success', 'Laundry request updated.');
    }

    /**
     * Update room status manually by HK.
     */
    public function updateRoomStatus(Request $request, Room $room): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:available,dirty,cleaning,maintenance',
        ]);

        $room->update(['status' => $request->status]);

        return redirect()->route('hk.dashboard')->with('success', 'Kamar '.$room->room_number.' diperbarui ke status '.strtoupper($request->status));
    }
}
