<?php

namespace App\Http\Controllers;

use App\Models\RepairHistory;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    // All repair status updates, newest first (admin and staff)
    public function index(Request $request)
    {
        $query = RepairHistory::with(['repair.customer', 'user']);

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
}
