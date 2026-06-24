<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /**
     * Redirect users to their respective dashboard based on their role.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function index(Request $request): RedirectResponse
    {
        $roleId = $request->user()->role_id;

        return match ($roleId) {
            Role::ADMIN => redirect()->route('admin.dashboard'),
            Role::FRONT_OFFICE => redirect()->route('fo.dashboard'),
            Role::HOUSEKEEPING => redirect()->route('hk.dashboard'),
            Role::FOOD_BEVERAGE => redirect()->route('fb.dashboard'),
            default => abort(403, 'Role not authorized.'),
        };
    }
}
