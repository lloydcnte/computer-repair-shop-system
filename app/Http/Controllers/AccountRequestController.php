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

    // Move a sign-up to the Spam page
    public function spam(Request $request, $id)
    {
        $accountRequest = AccountRequest::findOrFail($id);

        if ($accountRequest->status !== 'Pending') {
            return back()->with('error', 'This registration was already reviewed.');
        }

        $accountRequest->update([
            'status' => 'Spam',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ActivityLog::record('account_spam', "Moved registration of {$accountRequest->name} ({$accountRequest->username}) to spam");

        return back()->with('success', 'Moved to spam.');
    }

    // The Spam page
    public function spamIndex()
    {
        $spam = AccountRequest::with('reviewer')
            ->whereIn('status', ['Spam', 'Rejected'])
            ->latest('reviewed_at')
            ->get();

        $archivedRepairs = \App\Models\Repair::with('customer')->whereNotNull('archived_at')->latest('archived_at')->get();
        $archivedCustomers = Customer::whereNotNull('archived_at')->latest('archived_at')->get();

        $archivedHistory = \App\Models\RepairHistory::with(['repair.customer', 'user'])->whereNotNull('archived_at')->latest('archived_at')->limit(300)->get();

        return view('requests.spam', compact('spam', 'archivedRepairs', 'archivedCustomers', 'archivedHistory'));
    }

    // Put a spam sign-up back in the verification list
    public function restore($id)
    {
        $accountRequest = AccountRequest::findOrFail($id);

        if (! in_array($accountRequest->status, ['Spam', 'Rejected'])) {
            return back();
        }

        $accountRequest->update(['status' => 'Pending', 'reviewed_by' => null, 'reviewed_at' => null]);

        ActivityLog::record('account_restored', "Restored registration of {$accountRequest->name} ({$accountRequest->username}) from spam");

        return back()->with('success', 'Moved back to verification.');
    }

    // Delete a spam sign-up for good
    public function destroy($id)
    {
        $accountRequest = AccountRequest::findOrFail($id);

        if (! in_array($accountRequest->status, ['Spam', 'Rejected'])) {
            return back();
        }

        $accountRequest->delete();

        ActivityLog::record('account_deleted', "Deleted spam registration of {$accountRequest->name} ({$accountRequest->username})");

        return back()->with('success', 'Deleted.');
    }
}
