<?php

namespace App\Http\Controllers;

use App\Models\RepairHistory;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    // All repair status updates, newest first (admin and staff)
    public function index(Request $request)
    {
        $query = RepairHistory::with(['repair.customer', 'user'])->whereNull('archived_at');

        if ($request->filled('status')) {
            $query->where('to_status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('repair', function ($r) use ($search) {
                    $r->where('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($c) use ($search) {
                            $c->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        });
                })->orWhere('note', 'like', "%{$search}%");
            });
        }

        $histories = $query->latest()->latest('id')->limit(300)->get();

        return view('history.index', compact('histories'));
    }

    // Move an entry to the Spam page
    public function archive($id)
    {
        $history = RepairHistory::findOrFail($id);
        $history->update(['archived_at' => now()]);

        \App\Models\ActivityLog::record('history_archived', "Archived a history entry of repair {$history->repair_id}");

        return back()->with('success', 'History entry archived.');
    }

    public function restore($id)
    {
        $history = RepairHistory::findOrFail($id);
        $history->update(['archived_at' => null]);

        return back()->with('success', 'History entry restored.');
    }

    public function destroy($id)
    {
        $history = RepairHistory::findOrFail($id);
        $history->delete();

        \App\Models\ActivityLog::record('history_deleted', "Deleted a history entry of repair {$history->repair_id}");

        return back()->with('success', 'History entry deleted.');
    }
}
