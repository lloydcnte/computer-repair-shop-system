@extends('layouts.app')

@section('title', 'Repair Requests')

@push('styles')
<style>
    details.collapsible > summary { margin: 0; font-size: 17px; font-weight: 700; color: #0f172a; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; }
    details.collapsible > summary::-webkit-details-marker { display: none; }
    details.collapsible > summary::after { content: '▾'; color: #64748b; transition: transform .2s; }
    details.collapsible[open] > summary { margin-bottom: 14px; }
    details.collapsible[open] > summary::after { transform: rotate(180deg); }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Repair Requests</h1>
    <p>Requests sent by customers. Approve a repair request, then assign a repairman in the Approved requests section.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@error('repairman_id')
    <div class="error-message">{{ $message }}</div>
@enderror
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif

<details class="card collapsible" style="margin-bottom: 24px;">
    <summary>Customer account verification ({{ $accountPending->count() }})</summary>
    <p style="margin: 0 0 8px; font-size: 13px; color: #64748b;">The account is only created after you verify the customer.</p>

    @forelse ($accountPending as $acc)
        @php $match = $matches[strtolower($acc->email)] ?? null; @endphp
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <strong>{{ $acc->name }}</strong>
            <span style="color:#94a3b8;">&middot; {{ $acc->username }}@if ($acc->phone) &middot; {{ $acc->phone }}@endif</span>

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
                {{ $acc->name }} <span style="color:#94a3b8;">({{ $acc->username }})</span>
                &middot;
                <span style="font-weight:700; color: {{ $acc->status === 'Approved' ? '#15803d' : '#b91c1c' }};">{{ $acc->status === 'Approved' ? 'Verified' : 'Rejected' }}</span>
                <span style="color:#94a3b8;">by {{ $acc->reviewer?->name ?? 'Unknown' }}</span>
            </div>
        @endforeach
    @endif
</details>

<details class="card collapsible" style="margin-bottom: 24px;">
    <summary>Repair requests waiting for approval ({{ $pending->count() }})</summary>

    @forelse ($pending as $req)
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <strong>{{ $req->brand }} {{ $req->model }}</strong>
            <span style="color:#94a3b8;">({{ $req->device_type }})</span>
            <div style="font-size: 13px; color: #475569; margin-top: 6px;">@if ($req->service_type)<strong>{{ $req->service_type }}</strong> &middot; @endif{{ $req->problem_description }}</div>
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
</details>

@include('requests._approved')

<details class="card collapsible">
    <summary>Rejected requests</summary>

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
</details>

@endsection
