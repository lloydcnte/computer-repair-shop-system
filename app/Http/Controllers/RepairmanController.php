<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Illuminate\Http\Request;

class RepairmanController extends Controller
{
    // List of repair jobs the repairman can update
    public function index(Request $request)
    {
        $query = Repair::with(['customer', 'parts.addedBy', 'services'])
            ->where('repairman_id', $request->user()->id)
            // First come, first served: unfinished jobs first, oldest first
            ->orderByRaw("CASE WHEN status IN ('Completed', 'Cancelled') THEN 1 ELSE 0 END")
            ->oldest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('repairman.jobs', ['repairs' => $query->get()]);
    }

    // Details of one job
    public function show(Request $request, $id)
    {
        $repair = Repair::with(['customer', 'parts.addedBy', 'services', 'billing'])->findOrFail($id);

        abort_unless($repair->repairman_id === $request->user()->id, 403);

        return view('repairman.job', compact('repair'));
    }

    // Update the status of a repair. Recorded in the history automatically.
    public function updateStatus(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        // A repairman can only update repairs assigned to him
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        $data = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Cancelled',
            'note' => 'nullable|string|max:500',
        ]);

        if ($data['status'] === $repair->status && empty($data['note'])) {
            return back()->with('open_repair', $repair->id)->with('success', 'No changes made.');
        }

        $repair->recordStatus($data['status'], $request->user(), $data['note'] ?? null);

        \App\Models\ActivityLog::record('repair_status', "Repair #{$repair->id} set to {$data['status']}");

        return back()->with('open_repair', $repair->id)->with('success', "Repair #{$repair->id} marked as {$data['status']}.");
    }

    // The repairman writes down a material he used and its price. Staff and the customer see it automatically.
    public function addMaterial(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status === 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair is already Completed, so materials can no longer be added.');
        }

        $data = $request->validate([
            'part_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:1000',
            'unit_price' => 'required|numeric|min:0|max:1000000',
        ]);

        $repair->parts()->create($data + ['added_by' => $request->user()->id]);

        \App\Models\ActivityLog::record('material_added', "Repair #{$repair->id}: added {$data['quantity']} x {$data['part_name']} ({$data['brand']}) at ₱{$data['unit_price']}");

        return back()->with('open_repair', $repair->id)->with('success', "Material added to repair #{$repair->id}.");
    }

    // A repairman can remove only the materials he added himself, and not after payment started.
    public function removeMaterial(Request $request, $id, $partId)
    {
        $repair = Repair::with('billing')->findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status === 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair is already Completed, so materials can no longer be removed.');
        }

        $part = $repair->parts()->findOrFail($partId);
        abort_unless($part->added_by === $request->user()->id, 403);

        if (($repair->billing->amount_paid ?? 0) > 0) {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair already has a payment, so materials can no longer be removed.');
        }

        $part->delete();

        \App\Models\ActivityLog::record('material_removed', "Repair #{$repair->id}: removed {$part->part_name}");

        return back()->with('open_repair', $repair->id)->with('success', 'Material removed.');
    }

    // The repairman writes down his service fee.
    public function addLabor(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        if ($repair->status !== 'Completed') {
            return back()->with('open_repair', $repair->id)->with('error', 'You can add the service fee only after the repair is marked Completed.');
        }

        if ($repair->services()->exists()) {
            return back()->with('open_repair', $repair->id)->with('error', 'The service fee was already added. Remove it first if you need to change it.');
        }

        $data = $request->validate([
            'cost' => 'required|numeric|min:0|max:1000000',
        ]);

        $data['service_name'] = 'Service fee';

        $repair->services()->create($data + ['added_by' => $request->user()->id]);

        \App\Models\ActivityLog::record('labor_added', "Repair #{$repair->id}: added service fee {$data['service_name']} at ₱{$data['cost']}");

        return back()->with('open_repair', $repair->id)->with('success', "Service fee added to repair #{$repair->id}.");
    }

    public function removeLabor(Request $request, $id, $serviceId)
    {
        $repair = Repair::with('billing')->findOrFail($id);
        abort_unless($repair->repairman_id === $request->user()->id, 403);

        $service = $repair->services()->findOrFail($serviceId);
        abort_unless($service->added_by === $request->user()->id, 403);

        if (($repair->billing->amount_paid ?? 0) > 0) {
            return back()->with('open_repair', $repair->id)->with('error', 'This repair already has a payment, so the service fee can no longer be removed.');
        }

        $service->delete();

        \App\Models\ActivityLog::record('labor_removed', "Repair #{$repair->id}: removed service fee {$service->service_name}");

        return back()->with('open_repair', $repair->id)->with('success', 'Service fee removed.');
    }
}
