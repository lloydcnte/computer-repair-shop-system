<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Repair;
use App\Models\Customer;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    // Display and filter repair records
    public function index(Request $request)
    {
        $query = Repair::with('customer');

        // Archived repairs are kept out of the main list (see the Archive page)
        $query->whereNull('archived_at');

        // Filter by repair status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search customer name, brand, or model
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by device type
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }

        $repairs = $query->latest()->get();

        return view('repairs.index', compact('repairs'));
    }

    // The Archive page: all archived repairs
    public function archived()
    {
        $repairs = Repair::with('customer')->whereNotNull('archived_at')->latest('archived_at')->get();

        return view('repairs.archive', compact('repairs'));
    }

    public function create()
    {
        $customers = Customer::all();

        $repairmen = \App\Models\User::repairmen();

        return view('repairs.create', compact('customers', 'repairmen'));
    }

    public function edit($id)
    {
        $repair = Repair::findOrFail($id);
        $customers = Customer::all();

        $repairmen = \App\Models\User::repairmen();

        return view('repairs.edit', compact('repair', 'customers', 'repairmen'));
    }

    public function update(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'repairman_id' => ['nullable', \Illuminate\Validation\Rule::exists('users', 'id')->where('role', 'repairman')],
            'device_type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
            'date_received' => 'required|date',
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $repair->status;
        unset($validated['status']);

        $repair->update($validated);

        // Record the change in the repair history
        if ($newStatus !== $oldStatus) {
            $repair->recordStatus($newStatus, $request->user());
        }

        ActivityLog::record('repair_updated', "Updated repair #{$repair->id}" . ($newStatus !== $oldStatus ? " (status: {$oldStatus} → {$newStatus})" : ''));

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record updated successfully!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'repairman_id' => ['nullable', \Illuminate\Validation\Rule::exists('users', 'id')->where('role', 'repairman')],
            'device_type' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'problem_description' => 'required|string',
            'date_received' => 'required|date',
        ]);

        $repair = Repair::create($validated);

        // First entry in the repair history
        $repair->histories()->create([
            'user_id' => $request->user()->id,
            'from_status' => null,
            'to_status' => $repair->status ?? 'Pending',
            'note' => 'Repair received',
        ]);

        ActivityLog::record('repair_created', "Created repair #{$repair->id} ({$repair->brand} {$repair->model})");

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record added successfully!');
    }

    public function destroy($id)
    {
        $repair = Repair::findOrFail($id);
        ActivityLog::record('repair_deleted', "Deleted repair #{$repair->id} ({$repair->brand} {$repair->model})");

        \App\Models\RepairRequest::where('repair_id', $repair->id)->delete();
        $repair->delete();

        return redirect()->route('repairs.index')
            ->with('success', 'Repair record deleted successfully!');
    }

    // Staff marks that the customer already picked up the device
    // Archive a finished repair (hide it from the main list) or restore it
    public function archive($id)
    {
        $repair = Repair::findOrFail($id);

        if ($repair->archived_at) {
            $repair->update(['archived_at' => null]);
            \App\Models\ActivityLog::record('repair_restored', "Repair #{$repair->id} restored from the archive");

            return back()->with('success', "Repair #{$repair->id} restored.");
        }

        if ($repair->status !== 'Completed') {
            return back()->with('success', 'Only completed repairs can be archived.');
        }

        $repair->update(['archived_at' => now()]);
        \App\Models\ActivityLog::record('repair_archived', "Repair #{$repair->id} archived");

        return back()->with('success', "Repair #{$repair->id} archived.");
    }

    public function pickup(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        if ($repair->status !== 'Completed') {
            return back()->with('success', 'Only completed repairs can be marked as picked up.');
        }

        if (! $repair->picked_up_at) {
            $repair->update(['picked_up_at' => now()]);
            $repair->recordStatus('Completed', $request->user(), 'Device picked up by the customer');

            \App\Models\ActivityLog::record('picked_up', "Repair #{$repair->id}: device picked up by the customer");
        }

        return back()->with('success', "Repair #{$repair->id} marked as picked up.");
    }
}
