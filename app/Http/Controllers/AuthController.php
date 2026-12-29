<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Display login page
    public function showLogin(Request $request)
    {
        $roles = ['admin' => 'Manager', 'staff' => 'Staff', 'repairman' => 'Repairman', 'customer' => 'Customer'];
        $role = $roles[$request->query('role')] ?? null;

        return view('login', compact('role'));
    }

    // Process login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        $credentials['username'] = strtolower(trim($credentials['username']));

        if (Auth::attempt($credentials + ['is_active' => true])) {
            $request->session()->regenerate();

            $request->user()->forceFill(['last_login_at' => now()])->save();

            ActivityLog::record('login', 'Logged in');

            return redirect($request->user()->homePath());
        }

        ActivityLog::record('login_failed', 'Failed login attempt for ' . $credentials['username'], null);

        // Correct password but the account was deactivated by the admin
        $user = User::where('username', $credentials['username'])->first();

        if ($user && ! $user->is_active && Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['username' => 'Your account has been deactivated. Please contact the admin.'])
                ->withInput($request->only('username'));
        }

        // Registered but not verified by the staff yet (or rejected)
        $pending = AccountRequest::where('username', $credentials['username'])->latest('id')->first();

        if ($pending && ! $user && Hash::check($credentials['password'], $pending->password)) {
            $message = match ($pending->status) {
                'Pending' => 'Your account is still waiting for verification by the staff.',
                'Rejected' => 'Your registration was rejected.' . ($pending->reject_reason ? " Reason: {$pending->reject_reason}" : ''),
                default => null,
            };

            if ($message) {
                return back()->withErrors(['username' => $message])->withInput($request->only('username'));
            }
        }

        return back()
            ->withErrors([
                'username' => 'The username or password you entered is incorrect.',
            ])
            ->withInput($request->only('username'));
    }

    // Display registration page
    public function showRegister()
    {
        return view('register');
    }

    // Process registration: only sends a request. Staff verify it before the account exists.
    public function register(Request $request)
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        foreach (['first_name', 'last_name'] as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => mb_convert_case(trim((string) $request->input($field)), MB_CASE_TITLE, 'UTF-8')]);
            }
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^\d{11}$/'],
            'username' => [
                'required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.-]+$/',
                'unique:users,username',
                Rule::unique('account_requests', 'username')->where('status', 'Pending'),
            ],
            'password' => 'required|string|min:8|confirmed',
        ], ['phone.regex' => 'Phone number must be exactly 11 digits.']);

        $fullName = trim($data['first_name'] . ' ' . $data['last_name']);

        AccountRequest::create([
            'name' => $fullName,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'username' => $data['username'],
            'email' => $data['username'] . '@pcservice.local',
            'password' => Hash::make($data['password']),
        ]);

        ActivityLog::record('account_requested', "Registration request from {$fullName} ({$data['username']})", null);

        return redirect()->route('login')
            ->with('status', 'Registration sent! The shop staff will verify you first. You can log in once you are approved.');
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
