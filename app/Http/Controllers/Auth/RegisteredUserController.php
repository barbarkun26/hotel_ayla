<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $roleId = \App\Models\Role::FRONT_OFFICE;
        if (\App\Models\Role::count() === 0) {
            \App\Models\Role::create(['id' => \App\Models\Role::ADMIN, 'name' => 'Administrator']);
            \App\Models\Role::create(['id' => \App\Models\Role::FRONT_OFFICE, 'name' => 'Front Office']);
            \App\Models\Role::create(['id' => \App\Models\Role::HOUSEKEEPING, 'name' => 'Housekeeping']);
            \App\Models\Role::create(['id' => \App\Models\Role::FOOD_BEVERAGE, 'name' => 'Food & Beverage']);
        }

        $user = User::create([
            'role_id' => $roleId,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
