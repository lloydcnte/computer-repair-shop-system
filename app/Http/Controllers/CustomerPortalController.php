<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Repair;
use App\Models\RepairRequest;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    // Brands (the last one lets the customer type their own)
    // Customer view: only their own repairs, matched by account email
    // Repair history: repairs that are already fully paid
    public function history(Request $request)
    {
        return $this->index($request, true);
    }

    public function index(Request $request, bool $history = false)
    {
        $email = strtolower($request->user()->email);

        $repairs = Repair::with(['histories', 'repairman', 'parts', 'services', 'billing'])->whereHas('customer', function ($query) use ($email) {
                $query->whereRaw('LOWER(email) = ?', [$email]);
            })
            ->latest('date_received')
            ->latest('id')
            ->get();

        // Fully paid repairs move from My Repairs to Repair History
        $repairs = $repairs->filter(fn ($r) => $history ? $r->isPaid() : ! $r->isPaid())->values();

        $customer = $this->customerFor($request);

        $requests = $customer
            ? RepairRequest::with('repair.repairman')->where('customer_id', $customer->id)->latest()->get()
            : collect();

        return view('customer.my-repairs', [
            'customer' => $customer,
            'requests' => $requests,
            'repairs' => $repairs,
            'history' => $history,
            'counts' => [
                'Pending' => $repairs->where('status', 'Pending')->count(),
                'In Progress' => $repairs->where('status', 'In Progress')->count(),
                'Completed' => $repairs->where('status', 'Completed')->count(),
            ],
        ]);
    }

    // The customer record that matches the logged-in account (by email)
    private function customerFor(Request $request): ?Customer
    {
        return Customer::whereRaw('LOWER(email) = ?', [strtolower($request->user()->email)])->first();
    }

    // Register / update my details
    public function profile(Request $request)
    {
        return view('customer.profile', ['customer' => $this->customerFor($request)]);
    }

    public function saveProfile(Request $request)
    {
        foreach (['first_name', 'last_name'] as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => mb_convert_case(trim((string) $request->input($field)), MB_CASE_TITLE, 'UTF-8')]);
            }
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => ['required', 'regex:/^\d{11}$/'],
            'address' => 'nullable|string|max:1000',
        ], ['phone.regex' => 'Phone number must be exactly 11 digits.']);

        $customer = $this->customerFor($request);

        if ($customer) {
            $customer->update($data);
        } else {
            Customer::create($data + ['email' => $request->user()->email]);
        }

        return redirect()->route('my-repairs')->with('success', 'Your details have been saved.');
    }

    // Request a repair (staff must approve it)
    public function requestForm(Request $request)
    {
        if (! $this->customerFor($request)) {
            return redirect()->route('my-repairs.profile')
                ->with('error', 'Please register your details first before requesting a repair.');
        }

        return view('customer.request');
    }

    public function submitRequest(Request $request)
    {
        $customer = $this->customerFor($request);

        if (! $customer) {
            return redirect()->route('my-repairs.profile')
                ->with('error', 'Please register your details first before requesting a repair.');
        }

        $data = $request->validate([
            'device_type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'service_type' => ['required', \Illuminate\Validation\Rule::in(['Upgrade', 'Repair', 'Cleaning'])],
            'problem_description' => 'required|string|max:2000',
        ]);

        RepairRequest::create($data + ['customer_id' => $customer->id]);

        \App\Models\ActivityLog::record('request_sent', "Applied for repair ({$data['brand']} {$data['model']} {$data['device_type']})");

        return redirect()->route('my-repairs')
            ->with('success', 'Application sent! The shop will review it soon.');
    }
}
