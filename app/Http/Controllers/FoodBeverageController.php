<?php

namespace App\Http\Controllers;

use App\Models\FoodMenu;
use App\Models\FoodOrder;
use App\Models\Notification;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodBeverageController extends Controller
{
    /**
     * Display Food & Beverage dashboard.
     */
    public function index(Request $request): View
    {
        $menus = FoodMenu::orderBy('category')->orderBy('name')->get();

        $pendingOrders = FoodOrder::with(['room', 'booking.guest', 'items.menu'])
            ->whereIn('status', ['pending', 'accepted', 'processing'])
            ->orderBy('id', 'asc')
            ->get();

        // History of guest purchases/orders based on the current day
        $orderHistory = FoodOrder::with(['room', 'booking.guest', 'items.menu'])
            ->whereDate('created_at', Carbon::today())
            ->orderBy('id', 'desc')
            ->get();

        // Calculate today's stats
        $todayOrdersCount = FoodOrder::whereDate('created_at', Carbon::today())->count();
        $todayCompletedCount = FoodOrder::whereDate('created_at', Carbon::today())->where('status', 'delivered')->count();
        $todayRevenue = FoodOrder::whereDate('created_at', Carbon::today())->where('status', 'delivered')->sum('total_price');

        return view('fb.dashboard', compact('menus', 'pendingOrders', 'orderHistory', 'todayOrdersCount', 'todayCompletedCount', 'todayRevenue'));
    }

    /**
     * Add new F&B menu item.
     */
    public function storeMenu(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:food,beverage',
        ]);

        FoodMenu::create([
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
        ]);

        return redirect()->route('fb.dashboard')->with('success', 'Menu item added successfully!');
    }

    /**
     * Update F&B menu item.
     */
    public function updateMenu(Request $request, FoodMenu $menu): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:food,beverage',
        ]);

        $menu->update([
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
        ]);

        return redirect()->route('fb.dashboard')->with('success', 'Menu item updated successfully!');
    }

    /**
     * Delete F&B menu item.
     */
    public function destroyMenu(FoodMenu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('fb.dashboard')->with('success', 'Menu item deleted successfully!');
    }

    /**
     * Update F&B order status.
     */
    public function updateOrder(Request $request, FoodOrder $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:accepted,processing,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        // Send notification to Front Office
        Notification::create([
            'role_id' => Role::FRONT_OFFICE,
            'message' => 'Status pesanan F&B Kamar '.$order->room->room_number.' diperbarui ke '.strtoupper($request->status),
        ]);

        return redirect()->route('fb.dashboard')->with('success', 'Order status updated.');
    }
}
