<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Repair;
use App\Models\RepairRequest;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    // Brands (the last one lets the customer type their own)
    public const BRANDS = [
        'A4Tech',
        'Acer',
        'ADATA',
        'Alienware',
        'AMD',
        'AOC',
        'Apple',
        'ASRock',
        'ASUS',
        'Avita',
        'Axioo',
        'BenQ',
        'Brother',
        'Canon',
        'Cisco',
        'Cooler Master',
        'Corsair',
        'Creative',
        'D-Link',
        'Dahua',
        'Dell',
        'Epson',
        'Fujitsu',
        'Gigabyte',
        'Hikvision',
        'HP',
        'Huawei',
        'Intel',
        'Kingston',
        'Lenovo',
        'LG',
        'Logitech',
        'Microsoft',
        'MSI',
        'Nvidia',
        'NZXT',
        'Panasonic',
        'Philips',
        'Prolink',
        'Razer',
        'Realme',
        'Redragon',
        'Samsung',
        'Sandisk',
        'Seagate',
        'Seasonic',
        'Sony',
        'Tenda',
        'Thermaltake',
        'Toshiba',
        'TP-Link',
        'Transcend',
        'Ubiquiti',
        'UGREEN',
        'Valve',
        'ViewSonic',
        'Western Digital',
        'Xiaomi',
        'Zebra',
        'Zotac',
        'Other',
    ];

    // Devices the shop can repair (the last one lets the customer type their own)
    public const DEVICE_TYPES = [
        'Laptop',
        'Desktop PC',
        'CPU / System Unit',
        'Monitor',
        'All-in-One PC',
        'Tablet',
        'Keyboard',
        'Mouse',
        'Printer',
        'Scanner',
        'Router / Modem',
        'Webcam',
        'Speaker / Headset',
        'External Hard Drive',
        'UPS / AVR',
        'Power Supply',
        'Other',
    ];

    // Customer view: only their own repairs, matched by account email
    public function index(Request $request)
    {
        $email = strtolower($request->user()->email);

        $repairs = Repair::with(['histories', 'repairman', 'parts', 'services', 'billing'])->whereHas('customer', function ($query) use ($email) {
                $query->whereRaw('LOWER(email) = ?', [$email]);
            })
            ->latest('date_received')
            ->latest('id')
            ->get();

        $customer = $this->customerFor($request);

        $requests = $customer
            ? RepairRequest::with('repair.repairman')->where('customer_id', $customer->id)->latest()->get()
            : collect();

        return view('customer.my-repairs', [
            'customer' => $customer,
            'requests' => $requests,
            'repairs' => $repairs,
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
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:1000',
        ]);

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

        return view('customer.request', ['deviceTypes' => self::DEVICE_TYPES, 'brands' => self::BRANDS]);
    }

    public function submitRequest(Request $request)
    {
        $customer = $this->customerFor($request);

        if (! $customer) {
            return redirect()->route('my-repairs.profile')
                ->with('error', 'Please register your details first before requesting a repair.');
        }

        $data = $request->validate([
            'device_type' => ['required', \Illuminate\Validation\Rule::in(self::DEVICE_TYPES)],
            'other_device' => 'required_if:device_type,Other|nullable|string|max:255',
            'brand' => ['required', \Illuminate\Validation\Rule::in(self::BRANDS)],
            'other_brand' => 'required_if:brand,Other|nullable|string|max:255',
            'problem_description' => 'required|string|max:2000',
        ]);

        // "Other": save what the customer typed
        if ($data['device_type'] === 'Other') {
            $data['device_type'] = $data['other_device'];
        }
        unset($data['other_device']);

        if ($data['brand'] === 'Other') {
            $data['brand'] = $data['other_brand'];
        }
        unset($data['other_brand']);

        RepairRequest::create($data + ['customer_id' => $customer->id]);

        \App\Models\ActivityLog::record('request_sent', "Sent a repair request ({$data['brand']} {$data['device_type']})");

        return redirect()->route('my-repairs')
            ->with('success', 'Repair request sent! The shop will review it soon.');
    }
}
