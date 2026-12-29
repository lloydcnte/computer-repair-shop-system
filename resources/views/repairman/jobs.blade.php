@extends('layouts.app')

@section('title', 'Repair Jobs')

@push('styles')
<style>
    .job-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
    .job-filters a { padding: 8px 14px; border: 1px solid #e5e5e5; border-radius: 999px; background: #fff; color: #525252; font-size: 13px; font-weight: 600; text-decoration: none; }
    .job-filters a.active { background: #262626; border-color: #262626; color: #fff; }

    .job-card { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 20px; margin-bottom: 14px; }
    .job-row { display: flex; align-items: center; gap: 14px; padding: 16px 20px; text-decoration: none; transition: transform .15s, border-color .15s; }
    .job-row:hover { transform: translateX(3px); border-color: #262626; }
    .job-arrow { margin-left: auto; font-size: 22px; color: #a3a3a3; }
    .job-rank { width: 34px; height: 34px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #262626; color: #fff; font-size: 15px; font-weight: 700; }
    .job-customer { font-size: 16px; font-weight: 600; color: #171717; }
    .job-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .job-title { margin: 0; font-size: 16px; color: #171717; }
    .job-meta { margin: 6px 0 0; font-size: 12px; color: #737373; }
    .job-problem { margin: 12px 0 0; font-size: 13px; color: #525252; }

    .badge { padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; height: fit-content; }
    .badge.pending { background: #f5f5f5; color: #525252; }
    .badge.progress { background: #e5e5e5; color: #000000; }
    .badge.completed { background: #dcfce7; color: #15803d; }
    .badge.cancelled { background: #fee2e2; color: #b91c1c; }

    .status-form { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f5f5f5; }
    .status-form select, .status-form input[type=text] { height: 40px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 7px; font-size: 13px; background: #fff; }
    .status-form input[type=text] { flex: 1; min-width: 180px; }
    .status-form button { height: 40px; padding: 0 18px; border: none; border-radius: 7px; background: #262626; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .status-form button:hover { background: #000000; }
    .mat { margin-top: 16px; padding-top: 16px; border-top: 1px solid #f5f5f5; }
    .mat h4 { margin: 0 0 10px; font-size: 13px; color: #171717; }
    .mat table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 10px; }
    .mat th { text-align: left; color: #737373; font-weight: 600; padding: 6px 4px; border-bottom: 1px solid #e5e5e5; }
    .mat td { padding: 6px 4px; border-bottom: 1px solid #f5f5f5; }
    .mat .r { text-align: right; }
    .mat-form { display: flex; gap: 8px; flex-wrap: wrap; }
    .mat-form input { height: 38px; padding: 0 10px; border: 1px solid #d4d4d4; border-radius: 7px; font-size: 13px; }
    .mat-form button { height: 38px; padding: 0 16px; border: none; border-radius: 7px; background: #059669; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .mat-del { border: none; background: none; color: #dc2626; cursor: pointer; font-size: 12px; }
    .empty { text-align: center; padding: 40px 20px; background: #fff; border: 1px dashed #d4d4d4; border-radius: 12px; color: #737373; font-size: 14px; }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Repair Jobs</h1>
    <p>These are the devices assigned to you. Update the status here. Every update is recorded automatically.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif

@error('status')
    <div class="error-message">{{ $message }}</div>
@enderror

<div class="job-filters">
    <a href="{{ route('repairman.jobs') }}" class="{{ !request('status') ? 'active' : '' }}">All</a>
    @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $s)
        <a href="{{ route('repairman.jobs', ['status' => $s]) }}" class="{{ request('status') == $s ? 'active' : '' }}">{{ $s }}</a>
    @endforeach
</div>

@forelse ($repairs as $repair)
    @include('repairman._job', ['repair' => $repair, 'rank' => $loop->iteration])
@empty
    <div class="empty">No repair jobs assigned to you yet.</div>
@endforelse

@endsection
