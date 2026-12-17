@extends('layouts.app')

@section('title', 'Repair Requests')

@section('content')

<div class="page-heading">
    <h1>Repair Requests</h1>
    <p>Requests sent by customers. Approve a request to create the repair job, then assign a repairman.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif

<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-top: 0;">Customer account verification ({{ $accountPending->count() }})</h3>
    <p style="margin: 0 0 8px; font-size: 13px; color: #64748b;">The account is only created after you verify the customer.</p>

    @forelse ($accountPending as $acc)
        @php $match = $matches[strtolower($acc->email)] ?? null; @endphp
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <strong>{{ $acc->name }}</strong>
            <span style="color:#94a3b8;">&middot; {{ $acc->email }}@if ($acc->phone) &middot; {{ $acc->phone }}@endif</span>

            <div style="font-size: 12px; margin-top: 6px; color: {{ $match ? '#15803d' : '#b45309' }};">
                @if ($match)
                    Matches an existing customer record: {{ $match->first_name }} {{ $match->last_name }} ({{ $match->phone }})
                @else
                    No customer record with this email yet. One will be created when you verify.
                @endif
            </div>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">
                Registered {{ $acc->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px;">
                <form method="POST" action="{{ route('requests.accounts.approve', $acc->id) }}">
                    @csrf
                    <button type="submit" class="primary-button pc-button" style="height: 38px; padding: 0 16px;">Verify &amp; Create Account</button>
                </form>

                <form method="POST" action="{{ route('requests.accounts.reject', $acc->id) }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @csrf
                    <input type="text" name="reject_reason" maxlength="500" placeholder="Reason (optional)"
                           style="height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">
                    <button type="submit" class="logout-button" style="height: 38px;">Reject</button>
                </form>
            </div>
        </div>
    @empty
        <p style="color: #64748b; font-size: 14px;">No customers waiting for verification.</p>
    @endforelse

    @if ($accountReviewed->isNotEmpty())
        <h4 style="margin: 22px 0 8px; font-size: 13px; color: #64748b;">Recently verified / rejected</h4>
        @foreach ($accountReviewed as $acc)
            <div style="padding: 8px 0; border-top: 1px solid #f1f5f9; font-size: 13px;">
                {{ $acc->name }} <span style="color:#94a3b8;">({{ $acc->email }})</span>
                &middot;
                <span style="font-weight:700; color: {{ $acc->status === 'Approved' ? '#15803d' : '#b91c1c' }};">{{ $acc->status === 'Approved' ? 'Verified' : 'Rejected' }}</span>
                <span style="color:#94a3b8;">by {{ $acc->reviewer?->name ?? 'Unknown' }}</span>
            </div>
        @endforeach
    @endif
</div>

<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-top: 0;">Repair requests waiting for approval ({{ $pending->count() }})</h3>

    @forelse ($pending as $req)
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <strong>{{ $req->brand }} {{ $req->model }}</strong>
            <span style="color:#94a3b8;">({{ $req->device_type }})</span>
            <div style="font-size: 13px; color: #475569; margin-top: 6px;">{{ $req->problem_description }}</div>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                {{ $req->customer?->first_name }} {{ $req->customer?->last_name }}
                &middot; {{ $req->customer?->phone }}
                &middot; {{ $req->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px;">
                <form method="POST" action="{{ route('requests.approve', $req->id) }}">
                    @csrf
                    <button type="submit" class="primary-button pc-button" style="height: 38px; padding: 0 16px;">Approve</button>
                </form>

                <form method="POST" action="{{ route('requests.reject', $req->id) }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
                    @csrf
                    <input type="text" name="reject_reason" maxlength="500" placeholder="Reason (optional)"
                           style="height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">
                    <button type="submit" class="logout-button" style="height: 38px;">Reject</button>
                </form>
            </div>
        </div>
    @empty
        <p style="color: #64748b; font-size: 14px;">No pending requests.</p>
    @endforelse
</div>

<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-top: 0;">Approved requests ({{ $approved->count() }})</h3>
    <p style="margin: 0 0 8px; font-size: 13px; color: #64748b;">Assign a repairman to each approved device. You can also change the repairman here.</p>

    @forelse ($approved as $req)
        @php $assigned = $req->repair?->repairman; @endphp
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                <div>
                    <strong>Repair #{{ $req->repair_id }} &middot; {{ $req->brand }} {{ $req->model }}</strong>
                    <span style="color:#94a3b8;">({{ $req->device_type }})</span>
                </div>
                <span style="height: fit-content; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: {{ $assigned ? '#dcfce7' : '#fef3c7' }}; color: {{ $assigned ? '#15803d' : '#b45309' }};">
                    {{ $assigned ? 'Assigned to ' . $assigned->name : 'Needs repairman' }}
                </span>
            </div>

            <div style="font-size: 13px; color: #475569; margin-top: 6px;">{{ $req->problem_description }}</div>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                {{ $req->customer?->first_name }} {{ $req->customer?->last_name }} &middot; {{ $req->customer?->phone }}
                @if ($req->repair) &middot; Status: {{ $req->repair->status }} @endif
                &middot; Approved by {{ $req->reviewer?->name ?? 'Unknown' }}
                @if ($req->reviewed_at) on {{ $req->reviewed_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }} @endif
            </div>

            <form method="POST" action="{{ route('requests.assign', $req->id) }}" style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px;">
                @csrf
                <select name="repairman_id" required {{ $repairmen->isEmpty() ? 'disabled' : '' }}
                        style="height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; background: #fff;">
                    <option value="">{{ $repairmen->isEmpty() ? 'No repairman available' : 'Select repairman...' }}</option>
                    @foreach ($repairmen as $man)
                        <option value="{{ $man->id }}" {{ $req->repair?->repairman_id == $man->id ? 'selected' : '' }}>{{ $man->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="primary-button pc-button" style="height: 38px; padding: 0 16px;" {{ $repairmen->isEmpty() ? 'disabled' : '' }}>
                    {{ $assigned ? 'Change' : 'Assign' }}
                </button>
            </form>
        </div>
    @empty
        <p style="color: #64748b; font-size: 14px;">No approved requests yet.</p>
    @endforelse
</div>

<div class="card">
    <h3 style="margin-top: 0;">Rejected requests</h3>

    @forelse ($reviewed as $req)
        <div style="padding: 12px 0; border-top: 1px solid #f1f5f9; font-size: 13px;">
            <strong>{{ $req->brand }} {{ $req->model }}</strong>
            &middot; {{ $req->customer?->first_name }} {{ $req->customer?->last_name }}
            &middot;
            <span style="font-weight:700; color: {{ $req->status === 'Approved' ? '#15803d' : '#b91c1c' }};">{{ $req->status }}</span>
            <span style="color:#94a3b8;">
                by {{ $req->reviewer?->name ?? 'Unknown' }}
                @if ($req->reviewed_at) on {{ $req->reviewed_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }} @endif
                @if ($req->repair_id) &middot; Repair #{{ $req->repair_id }} @endif
                @if ($req->repair?->repairman) &middot; Repairman: {{ $req->repair->repairman->name }} @endif
            </span>
            @if ($req->reject_reason)
                <div style="color:#64748b; margin-top: 4px;">Reason: {{ $req->reject_reason }}</div>
            @endif
        </div>
    @empty
        <p style="color: #64748b; font-size: 14px;">No rejected requests.</p>
    @endforelse
</div>

@endsection
