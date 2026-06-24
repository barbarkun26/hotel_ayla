<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Room;
use App\Models\HousekeepingInspection;
use App\Models\LaundryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HousekeepingController extends Controller
{
    /**
     * Display Housekeeping dashboard.
     *
     * @param  Request  $request
     * @return View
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
     *
     * @param  Room  $room
     * @return RedirectResponse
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
     *
     * @param  Room  $room
     * @return RedirectResponse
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
     *
     * @param  Room  $room
     * @return RedirectResponse
     */
    public function startMaintenance(Room $room): RedirectResponse
    {
        $room->update(['status' => 'maintenance']);
        return redirect()->route('hk.dashboard')->with('success', 'Room set to Maintenance.');
    }

    /**
     * Submit checkout room inspection results.
     *
     * @param  Request  $request
     * @param  HousekeepingInspection  $inspection
     * @return RedirectResponse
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

        return redirect()->route('hk.dashboard')->with('success', 'Room inspection completed successfully. Damage charge added if applicable.');
    }

    /**
     * Process laundry requests (change status).
     *
     * @param  Request  $request
     * @param  LaundryRequest  $laundry
     * @return RedirectResponse
     */
    public function updateLaundry(Request $request, LaundryRequest $laundry): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:processing,completed',
            'charge' => 'nullable|numeric|min:0',
        ]);

        $updateData = ['status' => $request->status];
        if ($request->has('charge')) {
            $updateData['charge'] = $request->charge;
        }

        $laundry->update($updateData);

        return redirect()->route('hk.dashboard')->with('success', 'Laundry request updated.');
    }
}
