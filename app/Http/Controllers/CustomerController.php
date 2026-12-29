<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\Customer;

class CustomerController extends Controller
{
    // Display and search customers
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->get();

        return view('customers.index', compact('customers'));
    }

    // Show the Add Customer form
    // Save a new customer
    // Staff opens the customer's own account to see what the customer sees
    public function impersonate(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $user = \App\Models\User::where('role', 'customer')
            ->whereRaw('LOWER(email) = ?', [strtolower((string) $customer->email)])
            ->first();

        if (! $user) {
            return back()->with('success', 'This customer has no account to open.');
        }

        if (! $user->is_active) {
            return back()->with('success', 'This customer account is deactivated.');
        }

        $staff = $request->user();

        ActivityLog::record('impersonate_start', "Opened the account of {$customer->first_name} {$customer->last_name}");

        $request->session()->put('impersonator_id', $staff->id);
        \Illuminate\Support\Facades\Auth::login($user);

        return redirect()->route('my-repairs');
    }

    // Back to the staff's own account
    public function leaveImpersonation(Request $request)
    {
        $staffId = $request->session()->pull('impersonator_id');
        $staff = $staffId ? \App\Models\User::find($staffId) : null;

        if (! $staff || ! in_array($staff->role, ['admin', 'staff']) || ! $staff->is_active) {
            return redirect()->route('my-repairs');
        }

        \Illuminate\Support\Facades\Auth::login($staff);

        return redirect()->route('customers.index');
    }

    // Show the Edit Customer form
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    // Update customer information
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        foreach (['first_name', 'last_name'] as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => mb_convert_case(trim((string) $request->input($field)), MB_CASE_TITLE, 'UTF-8')]);
            }
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^\d{11}$/'],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ], ['phone.regex' => 'Phone number must be exactly 11 digits.']);

        $customer->update($validated);

        ActivityLog::record('customer_updated', "Updated customer {$customer->first_name} {$customer->last_name}");

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    // Delete a customer
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        ActivityLog::record('customer_deleted', "Deleted customer {$customer->first_name} {$customer->last_name}");

        $customer->purge();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully!');
    }
}