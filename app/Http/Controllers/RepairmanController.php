<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use Illuminate\Http\Request;

class RepairmanController extends Controller
{
    // List of repair jobs the repairman can update
    public function index(Request $request)
    {
        $query = Repair::with('customer')
            ->where('repairman_id', $request->user()->id)
            ->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('repairman.jobs', ['repairs' => $query->get()]);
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
            return back()->with('success', 'No changes made.');
        }

        $repair->recordStatus($data['status'], $request->user(), $data['note'] ?? null);

        \App\Models\ActivityLog::record('repair_status', "Repair #{$repair->id} set to {$data['status']}");

        return back()->with('success', "Repair #{$repair->id} marked as {$data['status']}.");
    }
}
