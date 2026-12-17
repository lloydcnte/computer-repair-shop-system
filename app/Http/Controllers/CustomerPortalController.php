<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    // Customer view: only their own repairs, matched by account email
    public function index(Request $request)
    {
        $email = strtolower($request->user()->email);

        $repairs = Repair::with('histories')->whereHas('customer', function ($query) use ($email) {
                $query->whereRaw('LOWER(email) = ?', [$email]);
            })
            ->latest('date_received')
            ->latest('id')
            ->get();

        return view('customer.my-repairs', [
            'repairs' => $repairs,
            'counts' => [
                'Pending' => $repairs->where('status', 'Pending')->count(),
                'In Progress' => $repairs->where('status', 'In Progress')->count(),
                'Completed' => $repairs->where('status', 'Completed')->count(),
            ],
        ]);
    }
}
