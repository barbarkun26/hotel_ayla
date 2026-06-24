<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\FoodOrder;
use App\Models\LaundryRequest;
use App\Models\HousekeepingInspection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display Reports dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        // 1. Reservation stats
        $totalBookings = Booking::count();
        $reservedCount = Booking::where('status', 'reserved')->count();
        $checkedInCount = Booking::where('status', 'checked_in')->count();
        $checkedOutCount = Booking::where('status', 'checked_out')->count();
        $cancelledCount = Booking::where('status', 'cancelled')->count();
        
        $recentBookings = Booking::with(['guest', 'room.roomType'])
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        // 2. Occupancy stats
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;
        
        $roomStatusCounts = Room::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        // 3. F&B stats
        $fbTotalOrders = FoodOrder::count();
        $fbDeliveredOrders = FoodOrder::where('status', 'delivered')->count();
        $fbTotalRevenue = FoodOrder::where('status', 'delivered')->sum('total_price');

        // 4. Revenue breakdown by room type
        // Room charge is stored in booking's total_price (excluding laundry/fb/damage when paid, but booking total_price represents the booking base price + extra bed).
        // Let's get the revenue of checked_out and checked_in bookings grouped by room type.
        $revenueByRoomType = Booking::join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->join('room_types', 'rooms.room_type_id', '=', 'room_types.id')
            ->whereIn('bookings.status', ['checked_in', 'checked_out'])
            ->select('room_types.name as room_type', DB::raw('SUM(bookings.total_price) as revenue'))
            ->groupBy('room_types.id', 'room_types.name')
            ->pluck('revenue', 'room_type')
            ->all();

        // Standardize list of room types for the chart/table
        $roomTypesList = RoomType::pluck('name')->all();
        $roomTypeRevenue = [];
        foreach ($roomTypesList as $typeName) {
            $roomTypeRevenue[$typeName] = $revenueByRoomType[$typeName] ?? 0;
        }

        // 5. Summary Report
        $totalRoomRevenue = Booking::whereIn('status', ['checked_in', 'checked_out'])->sum('total_price');
        $totalLaundryRevenue = LaundryRequest::where('status', 'completed')->sum('charge');
        $totalDamageRevenue = HousekeepingInspection::where('status', 'completed')->sum('damage_charge');
        
        $grandTotalRevenue = $totalRoomRevenue + $fbTotalRevenue + $totalLaundryRevenue + $totalDamageRevenue;

        return view('reports.index', compact(
            'totalBookings', 'reservedCount', 'checkedInCount', 'checkedOutCount', 'cancelledCount', 'recentBookings',
            'totalRooms', 'occupiedRooms', 'occupancyRate', 'roomStatusCounts',
            'fbTotalOrders', 'fbDeliveredOrders', 'fbTotalRevenue',
            'roomTypeRevenue',
            'totalRoomRevenue', 'totalLaundryRevenue', 'totalDamageRevenue', 'grandTotalRevenue'
        ));
    }
}
