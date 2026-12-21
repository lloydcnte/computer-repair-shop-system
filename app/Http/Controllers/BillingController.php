<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Repair;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $repairs = Repair::with(['customer', 'services', 'parts', 'billing'])
            ->get()
            ->filter(function ($repair) use ($request) {

                $total = $repair->services->sum('cost')
                    + $repair->parts->sum(function ($part) {
                        return $part->quantity * $part->unit_price;
                    });

                $paid = $repair->billing->amount_paid ?? 0;

                $status = !$repair->billing || $paid == 0
                    ? 'Pending'
                    : ($paid >= $total ? 'Paid' : 'Partially Paid');

                // Search by customer name or device
                if ($request->filled('search')) {
                    $search = $request->search;

                    $customerName = $repair->customer->first_name . ' '
                        . $repair->customer->last_name;

                    $matchesSearch =
                        stripos($customerName, $search) !== false ||
                        stripos($repair->device_type, $search) !== false;

                    if (!$matchesSearch) {
                        return false;
                    }
                }

                // Filter by payment status
                if ($request->filled('status') && $status !== $request->status) {
                    return false;
                }

                return true;
            })
            ->values();

        return view('billings.index', compact('repairs'));
    }

    // Opens the payment form of a repair. The bill record is created automatically if it does not exist yet.
    public function create($repairId)
    {
        $repair = Repair::findOrFail($repairId);

        $billing = Billing::firstOrCreate(
            ['repair_id' => $repair->id],
            ['amount_paid' => 0]
        );

        return redirect()->route('billings.edit', $billing->id);
    }

    public function edit($id)
    {
        $billing = Billing::with('repair.customer')->findOrFail($id);

        $repair = Repair::with(['services', 'parts'])
            ->findOrFail($billing->repair_id);

        $total = $repair->services->sum('cost')
            + $repair->parts->sum(function ($part) {
                return $part->quantity * $part->unit_price;
            });

        return view('billings.edit', compact('billing', 'repair', 'total'));
    }

    public function update(Request $request, $id)
    {
        $billing = Billing::findOrFail($id);

        $repair = Repair::with(['services', 'parts'])
            ->findOrFail($billing->repair_id);

        $total = $repair->services->sum('cost')
            + $repair->parts->sum(function ($part) {
                return $part->quantity * $part->unit_price;
            });

        if ($total <= 0) {
            return back()->with('error', 'There is no total amount to pay yet.');
        }

        // Already paid: nothing more to record
        if ($billing->amount_paid >= $total) {
            return redirect()->route('billings.index');
        }

        // Marking as paid records the full amount and today's date automatically
        $billing->update([
            'amount_paid' => $total,
            'payment_date' => now()->toDateString(),
        ]);

        \App\Models\ActivityLog::record('payment_recorded', "Marked repair #{$billing->repair_id} as paid (₱".number_format($total, 2).')');

        return redirect()->route('billings.index')
            ->with('success', 'Marked as paid.');
    }
}