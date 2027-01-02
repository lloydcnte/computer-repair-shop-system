@extends('layouts.app')

@section('title', 'Repair Jobs')

@push('styles')
<style>
    .job-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; }
    .job-filters a { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border: 1px solid #e5e5e5; border-radius: 999px; background: #fff; color: #525252; font-size: 15px; font-weight: 600; text-decoration: none; }
    .job-filters a.active { background: #262626; border-color: #262626; color: #fff; }
    .job-filters .count { min-width: 22px; padding: 1px 7px; border-radius: 999px; background: #f5f5f5; color: #525252; font-size: 12px; text-align: center; }
    .job-filters a.active .count { background: #404040; color: #fff; }

    .job-card { background: #fff; border: 1px solid #e5e5e5; border-radius: 14px; padding: 24px; margin-bottom: 18px; }
    .job-rank { width: 38px; height: 38px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #262626; color: #fff; font-size: 16px; font-weight: 700; }
    .job-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .job-title { margin: 0; font-size: 20px; color: #171717; }
    .job-meta { margin: 6px 0 0; font-size: 14px; color: #737373; }

    .job-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 18px; }
    .job-info div { padding: 12px 14px; border: 1px solid #f0f0f0; border-radius: 10px; background: #fafafa; }
    .job-info span { display: block; margin-bottom: 4px; font-size: 12px; color: #737373; font-weight: 600; }
    .job-info p { margin: 0; font-size: 15px; color: #262626; }

    .badge { padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; height: fit-content; }
    .badge.pending { background: #f5f5f5; color: #525252; }
    .badge.progress { background: #e5e5e5; color: #000000; }
    .badge.completed { background: #dcfce7; color: #15803d; }
    .badge.cancelled { background: #fee2e2; color: #b91c1c; }

    .status-form { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0; }
    .status-form select, .status-form input[type=text] { height: 46px; padding: 0 14px; border: 1px solid #d4d4d4; border-radius: 8px; font-size: 15px; background: #fff; }
    .eta-field { display: flex; flex-direction: column; gap: 4px; flex: 1; min-width: 300px; }
    .eta-field span { font-size: 12px; font-weight: 600; color: #525252; }
    .eta-range { display: flex; align-items: center; gap: 8px; }
    .eta-range em { font-style: normal; font-size: 14px; color: #737373; }
    .eta-field input { flex: 1; min-width: 0; height: 46px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 8px; font-size: 15px; background: #fff; }
    .status-form { align-items: flex-end; }
    .status-form button { height: 46px; padding: 0 22px; border: none; border-radius: 8px; background: #262626; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
    .status-form button:hover { background: #000000; }

    .mat { margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0; }
    .mat h4 { margin: 0 0 12px; font-size: 15px; color: #171717; }
    .mat table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 12px; }
    .mat th { text-align: left; color: #737373; font-weight: 600; padding: 8px 6px; border-bottom: 1px solid #e5e5e5; }
    .mat td { padding: 10px 6px; border-bottom: 1px solid #f5f5f5; }
    .mat .r { text-align: right; }
    .mat-form { display: flex; gap: 8px; flex-wrap: wrap; }
    .mat-form input { height: 44px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 8px; font-size: 15px; }
    .mat-form button { height: 44px; padding: 0 20px; border: none; border-radius: 8px; background: #262626; color: #fff; font-size: 15px; font-weight: 700; cursor: pointer; }
    .mat-form button:hover { background: #000000; }
    .mat-del { border: none; background: none; color: #dc2626; cursor: pointer; font-size: 13px; }
    .mat-note { margin: 0; font-size: 13px; color: #a3a3a3; }

    .job-total { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 20px; padding: 14px 16px; border-radius: 10px; background: #fafafa; border: 1px solid #f0f0f0; font-size: 15px; color: #525252; }
    .job-total strong { font-size: 18px; color: #171717; }

    .empty { text-align: center; padding: 48px 20px; background: #fff; border: 1px dashed #d4d4d4; border-radius: 14px; color: #737373; font-size: 15px; }

    @media (max-width: 700px) {
        .job-card { padding: 18px; }
        .job-title { font-size: 18px; }
        .status-form select, .status-form button, .eta-field { width: 100%; }
        .mat-form input, .mat-form button { width: 100% !important; flex: none !important; }
        .mat { overflow-x: auto; }
    }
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
@error('parts_eta')
    <div class="error-message">{{ $message }}</div>
@enderror
@error('parts_eta_end')
    <div class="error-message">{{ $message }}</div>
@enderror

<div class="job-filters">
    <a href="{{ route('repairman.jobs') }}" class="{{ !request('status') ? 'active' : '' }}">All <span class="count">{{ $counts->sum() }}</span></a>
    @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $s)
        <a href="{{ route('repairman.jobs', ['status' => $s]) }}" class="{{ request('status') == $s ? 'active' : '' }}">{{ $s }} <span class="count">{{ $counts[$s] ?? 0 }}</span></a>
    @endforeach
</div>

@forelse ($repairs as $repair)
    @include('repairman._job', ['repair' => $repair, 'rank' => $loop->iteration])
@empty
    <div class="empty">No repair jobs assigned to you yet.</div>
@endforelse

@endsection
