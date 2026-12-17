<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        if (Auth::attempt($credentials + ['is_active' => true])) {
            $request->session()->regenerate();

            $request->user()->forceFill(['last_login_at' => now()])->save();

            ActivityLog::record('login', 'Logged in');

            return redirect($request->user()->homePath());
        }

        ActivityLog::record('login_failed', 'Failed login attempt for ' . $credentials['email'], null);

        // Correct password but the account was deactivated by the admin
        $user = User::where('email', $credentials['email'])->first();

        if ($user && ! $user->is_active && Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Your account has been deactivated. Please contact the admin.'])
                ->withInput($request->only('email'));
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

        $user->forceFill(['last_login_at' => now()])->save();

        ActivityLog::record('register', 'New customer account created', $user);

        return redirect($user->homePath());
    }

    // Logout staff
    public function logout(Request $request)
    {
        ActivityLog::record('logout', 'Logged out');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
