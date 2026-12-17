<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\Customer;
use App\Models\Repair;
use App\Models\RepairRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Staff side: review repair requests sent by customers
class RepairRequestController extends Controller
{
    public function index()
    {
        $pending = RepairRequest::with('customer')
            ->where('status', 'Pending')
            ->oldest()
            ->get();

        $reviewed = RepairRequest::with(['customer', 'reviewer'])
            ->where('status', '!=', 'Pending')
            ->latest('reviewed_at')
            ->limit(50)
            ->get();

        $accountPending = AccountRequest::where('status', 'Pending')->oldest()->get();

        // Existing customer records with the same email help staff verify the person
        $matches = Customer::whereIn('email', $accountPending->pluck('email'))->get()->keyBy(fn ($c) => strtolower($c->email));

        $accountReviewed = AccountRequest::with('reviewer')
            ->where('status', '!=', 'Pending')
            ->latest('reviewed_at')
            ->limit(30)
            ->get();

        $repairmen = \App\Models\User::repairmen();

        return view('requests.index', compact('repairmen', 'pending', 'reviewed', 'accountPending', 'accountReviewed', 'matches'));
    }

    // Approve: creates the repair job and its first history entry
    public function approve(Request $request, $id)
    {
        $repairRequest = RepairRequest::findOrFail($id);

        if ($repairRequest->status !== 'Pending') {
            return back()->with('error', 'This request was already reviewed.');
        }

        $data = $request->validate([
            'repairman_id' => ['required', \Illuminate\Validation\Rule::exists('users', 'id')->where('role', 'repairman')->where('is_active', true)],
        ], [
            'repairman_id.required' => 'Please choose a repairman to assign before approving.',
        ]);

        DB::transaction(function () use ($repairRequest, $request, $data) {
            $repair = Repair::create([
                'customer_id' => $repairRequest->customer_id,
                'repairman_id' => $data['repairman_id'],
                'device_type' => $repairRequest->device_type,
                'brand' => $repairRequest->brand,
                'model' => $repairRequest->model,
                'problem_description' => $repairRequest->problem_description,
                'date_received' => now()->toDateString(),
            ]);

            $repair->histories()->create([
                'user_id' => $request->user()->id,
                'from_status' => null,
                'to_status' => 'Pending',
                'note' => 'Repair request approved and assigned to a repairman',
            ]);

            $repairRequest->update([
                'status' => 'Approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'repair_id' => $repair->id,
            ]);
        });

        \App\Models\ActivityLog::record('request_approved', "Approved repair request #{$repairRequest->id}");

        return back()->with('success', 'Request approved and repair job created.');
    }

    public function reject(Request $request, $id)
    {
        $repairRequest = RepairRequest::findOrFail($id);

        if ($repairRequest->status !== 'Pending') {
            return back()->with('error', 'This request was already reviewed.');
        }

        $data = $request->validate([
            'reject_reason' => 'nullable|string|max:500',
        ]);

        $repairRequest->update([
            'status' => 'Rejected',
            'reject_reason' => $data['reject_reason'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        \App\Models\ActivityLog::record('request_rejected', "Rejected repair request #{$repairRequest->id}");

        return back()->with('success', 'Request rejected.');
    }
}
