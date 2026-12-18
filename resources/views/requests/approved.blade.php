@extends('layouts.app')

@section('title', 'Approved Requests')

@section('content')

<div class="page-heading">
    <h1>Approved Requests</h1>
    <p>Repair requests that were approved. Assign a repairman to each device.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif
@error('repairman_id')
    <div class="error-message">{{ $message }}</div>
@enderror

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

@endsection
