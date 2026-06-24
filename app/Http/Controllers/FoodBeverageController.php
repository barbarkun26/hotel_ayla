<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\FoodMenu;
use App\Models\FoodOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FoodBeverageController extends Controller
{
    /**
     * Display Food & Beverage dashboard.
     *
     * @param  Request  $request
     * @return View
     */
    public function index(Request $request): View
    {
        $menus = FoodMenu::orderBy('category')->orderBy('name')->get();
        
        $pendingOrders = FoodOrder::with(['room', 'booking.guest', 'items.menu'])
            ->whereIn('status', ['pending', 'preparing'])
            ->orderBy('id', 'asc')
            ->get();

        $orderHistory = FoodOrder::with(['room', 'booking.guest', 'items.menu'])
            ->whereIn('status', ['delivered', 'cancelled'])
            ->orderBy('id', 'desc')
            ->take(20)
            ->get();

        return view('fb.dashboard', compact('menus', 'pendingOrders', 'orderHistory'));
    }

    /**
     * Add new F&B menu item.
     *
     * @param  Request  $request
     * @return RedirectResponse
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
     *
     * @param  Request  $request
     * @param  FoodMenu  $menu
     * @return RedirectResponse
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
     *
     * @param  FoodMenu  $menu
     * @return RedirectResponse
     */
    public function destroyMenu(FoodMenu $menu): RedirectResponse
    {
        $menu->delete();
        return redirect()->route('fb.dashboard')->with('success', 'Menu item deleted successfully!');
    }

    /**
     * Update F&B order status.
     *
     * @param  Request  $request
     * @param  FoodOrder  $order
     * @return RedirectResponse
     */
    public function updateOrder(Request $request, FoodOrder $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:preparing,delivered,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('fb.dashboard')->with('success', 'Order status updated.');
    }
}
