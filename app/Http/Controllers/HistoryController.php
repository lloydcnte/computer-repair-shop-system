<?php

namespace App\Http\Controllers;

use App\Models\RepairHistory;

class HistoryController extends Controller
{
    // All repair status updates, newest first (admin and staff)
    public function index()
    {
        $histories = RepairHistory::with(['repair.customer', 'user'])
            ->latest()
            ->latest('id')
            ->limit(300)
            ->get();

        return view('history.index', compact('histories'));
    }
}
