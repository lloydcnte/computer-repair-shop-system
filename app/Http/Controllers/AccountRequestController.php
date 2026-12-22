<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Staff: verify customer sign-ups. The account is created only when approved.
class AccountRequestController extends Controller
{
    public function approve(Request $request, $id)
    {
        $accountRequest = AccountRequest::findOrFail($id);

        if ($accountRequest->status !== 'Pending') {
            return back()->with('error', 'This registration was already reviewed.');
        }

        if (User::where('email', $accountRequest->email)->exists()) {
            return back()->with('error', 'An account with this email already exists.');
        }

        if (User::where('username', $accountRequest->username)->exists()) {
            return back()->with('error', 'This username is already taken.');
        }

        DB::transaction(function () use ($accountRequest, $request) {
            $user = new User([
                'name' => $accountRequest->name,
                'username' => $accountRequest->username,
                'email' => $accountRequest->email,
            ]);
            // password was hashed at sign-up; keep it as is
            $user->forceFill([
                'password' => $accountRequest->password,
                'role' => 'customer',
            ])->save();

            // Show the verified customer in the staff Customers section
            $hasRecord = Customer::whereRaw('LOWER(email) = ?', [strtolower($accountRequest->email)])->exists();

            if (! $hasRecord) {
                $parts = explode(' ', trim($accountRequest->name), 2);

                Customer::create([
                    'first_name' => $accountRequest->first_name ?: $parts[0],
                    'last_name' => $accountRequest->last_name ?: ($parts[1] ?? '-'),
                    'phone' => $accountRequest->phone ?: '',
                    'email' => $accountRequest->email,
                ]);
            }

            $accountRequest->update([
                'status' => 'Approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'user_id' => $user->id,
            ]);
        });

        ActivityLog::record('account_approved', "Verified customer account of {$accountRequest->name} ({$accountRequest->email})");

        return back()->with('success', 'Customer verified. Their account has been created.');
    }

    public function reject(Request $request, $id)
    {
        $accountRequest = AccountRequest::findOrFail($id);

        if ($accountRequest->status !== 'Pending') {
            return back()->with('error', 'This registration was already reviewed.');
        }

        $data = $request->validate([
            'reject_reason' => 'nullable|string|max:500',
        ]);

        $accountRequest->update([
            'status' => 'Rejected',
            'reject_reason' => $data['reject_reason'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ActivityLog::record('account_rejected', "Rejected registration of {$accountRequest->name} ({$accountRequest->email})");

        return back()->with('success', 'Registration rejected.');
    }
}
