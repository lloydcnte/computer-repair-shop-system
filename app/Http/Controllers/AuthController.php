<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display login page
    public function showLogin(Request $request)
    {
        $roles = ['admin' => 'Admin', 'staff' => 'Staff', 'repairman' => 'Repairman', 'customer' => 'Customer'];
        $role = $roles[$request->query('role')] ?? null;

        return view('login', compact('role'));
    }

    // Process login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect($request->user()->homePath());
        }

        return back()
            ->withErrors([
                'email' => 'The email address or password you entered is incorrect.',
            ])
            ->withInput($request->only('email'));
    }

    // Display registration page
    public function showRegister()
    {
        return view('register');
    }

    // Process registration
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Public sign-up always creates a customer account.
        // Admin, staff and repairman accounts are created by the shop.
        $user = new User($data);
        $user->forceFill(['role' => 'customer'])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->homePath());
    }

    // Logout staff
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
