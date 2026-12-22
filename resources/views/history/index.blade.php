@extends('layouts.app')

@section('title', 'Repair History')

@section('content')

<div class="page-heading">
    <h1>Repair History</h1>
    <p>Every status update made on a repair, recorded automatically. Showing the latest 300.</p>
</div>

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="text-align: left; color: #737373; border-bottom: 1px solid #e5e5e5;">
                    <th style="padding: 10px;">Date &amp; Time</th>
                    <th style="padding: 10px;">Repair</th>
                    <th style="padding: 10px;">Customer</th>
                    <th style="padding: 10px;">Status Change</th>
                    <th style="padding: 10px;">Updated By</th>
                    <th style="padding: 10px;">Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($histories as $h)
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td style="padding: 10px; white-space: nowrap;">{{ $h->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</td>
                        <td style="padding: 10px;">#{{ $h->repair_id }} {{ $h->repair?->brand }} {{ $h->repair?->model }}</td>
                        <td style="padding: 10px;">{{ $h->repair?->customer?->first_name }} {{ $h->repair?->customer?->last_name }}</td>
                        <td style="padding: 10px; white-space: nowrap;">{{ $h->from_status ?? '—' }} &rarr; <strong>{{ $h->to_status }}</strong></td>
                        <td style="padding: 10px;">{{ $h->user?->name ?? 'Unknown' }} @if ($h->user)<span style="color:#a3a3a3;">({{ ucfirst($h->user->role) }})</span>@endif</td>
                        <td style="padding: 10px; color: #737373;">{{ $h->note }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #737373;">No history yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
