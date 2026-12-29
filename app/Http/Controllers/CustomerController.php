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
        $query = Customer::query()->whereNull('archived_at');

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
    // Move a customer to the Spam page (archived customers)
    public function archive($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['archived_at' => now()]);

        ActivityLog::record('customer_archived', "Archived customer {$customer->first_name} {$customer->last_name}");

        return back()->with('success', 'Customer archived.');
    }

    public function restoreArchived($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['archived_at' => null]);

        ActivityLog::record('customer_restored', "Restored customer {$customer->first_name} {$customer->last_name}");

        return back()->with('success', 'Customer restored.');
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