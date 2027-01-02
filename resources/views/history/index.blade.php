@extends('layouts.app')

@section('title', 'Repair History')

@section('content')

<div class="page-heading">
    <h1>Repair History</h1>
    <p>Every status update made on a repair, recorded automatically.</p>
</div>

<p style="margin: 0 0 10px; font-size: 13px; color: #737373;">Right-click an entry (or press and hold on a phone) to Archive or Delete it.</p>

<div class="card list-page">

    <form method="GET" action="{{ route('history.index') }}"
          style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px;">

        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search customer, device, or note..."
               style="flex: 1; min-width: 200px;">

        <select name="status" style="min-width: 160px;">
            <option value="">All Statuses</option>
            @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>

        <button type="submit" class="primary-button pc-button"
                style="height: 44px; padding: 0 18px; border: none; cursor: pointer;">
            Filter
        </button>

        <a href="{{ route('history.index') }}" class="pc-button"
           style="display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 15px; background: #e5e5e5; color: #374151; text-decoration: none; border-radius: 5px;">
            Clear
        </a>
    </form>

    <p class="showing">Showing {{ $histories->count() }} update(s), latest 300 at most.</p>

    @php
        $badge = fn ($st) => match ($st) {
            'Completed' => 'badge-ok',
            'In Progress' => 'badge-info',
            'Cancelled' => 'badge-bad',
            default => '',
        };
        $lastDay = null;
    @endphp

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 12%;">Time</th>
                    <th style="width: 24%;">Repair</th>
                    <th style="width: 16%;">Customer</th>
                    <th style="width: 22%;">Status Change</th>
                    <th style="width: 14%;">Updated By</th>
                    <th style="width: 12%;">Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($histories as $h)
                    @php $when = $h->created_at->timezone(config('app.timezone')); @endphp

                    @if ($lastDay !== $when->format('Y-m-d'))
                        @php $lastDay = $when->format('Y-m-d'); @endphp
                        <tr>
                            <td colspan="6" style="padding: 14px 12px 8px; font-size: 13px; font-weight: 700; color: #737373; background: #fafafa;">
                                {{ $when->isToday() ? 'Today' : ($when->isYesterday() ? 'Yesterday' : $when->format('F d, Y')) }}
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="white-space: nowrap; color: #737373;">{{ $when->format('h:i A') }}</td>
                        <td>
                            <strong>{{ $h->repair?->code ?? $h->repair_id }}.</strong>
                            {{ $h->repair?->brand }} {{ $h->repair?->model }}
                        </td>
                        <td>{{ $h->repair?->customer?->first_name }} {{ $h->repair?->customer?->last_name }}</td>
                        <td style="white-space: nowrap;">
                            @if ($h->from_status)
                                <span class="badge {{ $badge($h->from_status) }}">{{ $h->from_status }}</span>
                                <span style="color: #a3a3a3;">&rarr;</span>
                            @endif
                            <span class="badge {{ $badge($h->to_status) }}">{{ $h->to_status }}</span>
                        </td>
                        <td>
                            {{ $h->user?->name ?? 'Unknown' }}
                            @if ($h->user)<div style="font-size: 12px; color: #a3a3a3;">{{ $h->user->roleLabel() }}</div>@endif
                        </td>
                        <td style="color: #737373;">{{ $h->note }}</td>

                        <td class="row-actions" style="display: none;">
                            <form method="POST" action="{{ route('history.archive', $h->id) }}" style="margin: 0;">
                                @csrf
                                <button type="submit">Archive</button>
                            </form>
                            <form method="POST" action="{{ route('history.destroy', $h->id) }}" style="margin: 0;"
                                  onsubmit="return confirm('Delete this history entry? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #737373;">No history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.row-menu')

@endsection
