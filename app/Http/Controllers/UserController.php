<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Admin: user management
class UserController extends Controller
{
    private const ROLES = ['admin', 'staff', 'repairman', 'customer'];

    // Roles an admin can create from the Add User page
    private const CREATABLE = ['staff', 'repairman'];

    public function index(Request $request)
    {
        // The admin page manages staff and repairmen. The Customers tab only lists customer accounts to open.
        $query = User::query()->orderBy('name');

        if ($request->role === 'customer') {
            $query->where('role', 'customer');
        } elseif ($request->filled('role') && in_array($request->role, self::CREATABLE, true)) {
            $query->where('role', $request->role);
        } else {
            $query->whereIn('role', self::CREATABLE);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // Totals per role (not affected by the search/filter)
        $counts = User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.users.index', [
            'counts' => $counts,
            'inactive' => User::whereIn('role', self::CREATABLE)->where('is_active', false)->count(),
            'users' => $query->get(),
            'salaryUsers' => User::whereIn('role', self::CREATABLE)->orderBy('name')->get(),
            'payroll' => User::whereIn('role', self::CREATABLE)->where('is_active', true)->sum('salary'),
            'roles' => self::ROLES,
        ]);
    }

    // Manager opens a staff, repairman or customer account to see what they see
    public function impersonate(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['staff', 'repairman', 'customer'], true), 404);

        if (! $user->is_active) {
            return back()->with('error', 'This account is deactivated.');
        }

        ActivityLog::record('impersonate_start', "Opened the account of {$user->name} ({$user->username})");

        $request->session()->put('impersonator_id', $request->user()->id);
        \Illuminate\Support\Facades\Auth::login($user);

        return redirect()->route(match ($user->role) {
            'staff' => 'dashboard',
            'repairman' => 'repairman.jobs',
            default => 'my-repairs',
        });
    }

    // Back to the manager's own account
    public function leaveImpersonation(Request $request)
    {
        $managerId = $request->session()->pull('impersonator_id');
        $manager = $managerId ? User::find($managerId) : null;

        if (! $manager || $manager->role !== 'admin' || ! $manager->is_active) {
            return redirect('/');
        }

        \Illuminate\Support\Facades\Auth::login($manager);

        return redirect()->route('admin.users.index');
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null, 'roles' => self::CREATABLE]);
    }

    // Manager sets the fixed monthly salary of a staff member or repairman
    public function updateSalary(Request $request, User $user)
    {
        abort_unless(in_array($user->role, self::CREATABLE, true), 404);

        $data = $request->validate([
            'salary' => 'nullable|numeric|min:0|max:10000000',
        ]);

        $user->forceFill(['salary' => $data['salary'] ?? null])->save();

        ActivityLog::record('salary_updated', "Set monthly salary of {$user->name} to ₱".number_format((float) ($data['salary'] ?? 0), 2));

        return redirect()->route('admin.users.index', ['tab' => 'salary'])->with('success', 'Salary saved.');
    }

    public function store(Request $request)
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.-]+$/', 'unique:users,username'],
            'role' => ['required', Rule::in(self::CREATABLE)],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User(['name' => $data['name'], 'username' => $data['username'], 'email' => $data['username'] . '@pcservice.local', 'password' => $data['password']]);
        $user->forceFill(['role' => $data['role']])->save();

        ActivityLog::record('user_created', "Created {$user->role} account for {$user->name} ({$user->email})");

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'roles' => self::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_.-]+$/', Rule::unique('users', 'username')->ignore($user->id)],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Admins can't change their own role (so the last admin can't lock everyone out)
        if ($user->id === $request->user()->id && $data['role'] !== $user->role) {
            return back()->withInput()->withErrors(['role' => 'You cannot change your own role.']);
        }

        $user->name = $data['name'];
        $user->username = $data['username'];

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->forceFill(['role' => $data['role']])->save();

        ActivityLog::record('user_updated', "Updated account of {$user->name} ({$user->email})");

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        ActivityLog::record('user_deleted', "Deleted account of {$user->name} ({$user->email})");

        // A customer account takes the customer's records with it
        $customer = $user->role === 'customer'
            ? \App\Models\Customer::whereRaw('LOWER(email) = ?', [strtolower($user->email)])->first()
            : null;

        if ($customer) {
            $customer->purge();   // also deletes the login account
        } else {
            \App\Models\AccountRequest::whereRaw('LOWER(email) = ?', [strtolower($user->email)])->delete();
            $user->delete();
        }

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }

    // Deactivate or re-activate an account
    public function toggle(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        ActivityLog::record(
            $user->is_active ? 'user_activated' : 'user_deactivated',
            ($user->is_active ? 'Activated' : 'Deactivated') . " account of {$user->name} ({$user->email})"
        );

        return back()->with('success', $user->is_active ? 'Account activated.' : 'Account deactivated.');
    }

    // Generate a temporary password. It is shown once to the admin.
    public function resetPassword(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Use Edit to change your own password.');
        }

        $temporary = Str::password(10, true, true, false);

        $user->password = $temporary;
        $user->save();

        ActivityLog::record('password_reset', "Reset password of {$user->name} ({$user->email})");

        return back()->with('temp_password', ['name' => $user->name, 'username' => $user->username, 'password' => $temporary]);
    }
}
