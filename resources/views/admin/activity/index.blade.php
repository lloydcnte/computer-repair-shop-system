@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')

<div class="page-heading">
    <h1>Activity Log</h1>
    <p>Who did what, and when. Showing the latest 300 activities.</p>
</div>

<div class="card">

    <form method="GET" action="{{ route('admin.activity') }}" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user or description"
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">

        <select name="action" style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; background: #fff;">
            <option value="">All activities</option>
            @foreach ($actions as $a)
                <option value="{{ $a }}" {{ request('action') == $a ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $a)) }}</option>
            @endforeach
        </select>

        <button type="submit" class="primary-button pc-button" style="height: 40px; padding: 0 18px;">Filter</button>
        <a href="{{ route('admin.activity') }}" class="secondary-button pc-button" style="height: 40px; display: inline-flex; align-items: center; padding: 0 18px;">Clear</a>
    </form>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 10px;">Date &amp; Time</th>
                    <th style="padding: 10px;">User</th>
                    <th style="padding: 10px;">Activity</th>
                    <th style="padding: 10px;">Details</th>
                    <th style="padding: 10px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    @php
                        $danger = str_contains($log->action, 'deleted') || $log->action === 'login_failed' || str_contains($log->action, 'deactivated') || $log->action === 'request_rejected';
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px; white-space: nowrap;">{{ $log->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</td>
                        <td style="padding: 10px;">
                            {{ $log->user_name ?? 'Unknown' }}
                            @if ($log->user_role)<span style="color: #94a3b8;">({{ \App\Models\User::labelFor($log->user_role) }})</span>@endif
                        </td>
                        <td style="padding: 10px; white-space: nowrap;">
                            <span style="padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: {{ $danger ? '#fee2e2' : '#eff6ff' }}; color: {{ $danger ? '#b91c1c' : '#1d4ed8' }};">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </span>
                        </td>
                        <td style="padding: 10px; color: #475569;">{{ $log->description }}</td>
                        <td style="padding: 10px; color: #94a3b8;">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">No activity recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
