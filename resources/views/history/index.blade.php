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
                <tr style="text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0;">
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
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; white-space: nowrap;">{{ $h->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</td>
                        <td style="padding: 10px;">#{{ $h->repair_id }} {{ $h->repair?->brand }} {{ $h->repair?->model }}</td>
                        <td style="padding: 10px;">{{ $h->repair?->customer?->first_name }} {{ $h->repair?->customer?->last_name }}</td>
                        <td style="padding: 10px; white-space: nowrap;">{{ $h->from_status ?? '—' }} &rarr; <strong>{{ $h->to_status }}</strong></td>
                        <td style="padding: 10px;">{{ $h->user?->name ?? 'Unknown' }} @if ($h->user)<span style="color:#94a3b8;">({{ ucfirst($h->user->role) }})</span>@endif</td>
                        <td style="padding: 10px; color: #64748b;">{{ $h->note }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No history yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
