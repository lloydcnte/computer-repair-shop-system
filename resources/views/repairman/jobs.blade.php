@extends('layouts.app')

@section('title', 'Repair Jobs')

@push('styles')
<style>
    .job-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
    .job-filters a { padding: 8px 14px; border: 1px solid #e2e8f0; border-radius: 999px; background: #fff; color: #475569; font-size: 13px; font-weight: 600; text-decoration: none; }
    .job-filters a.active { background: #2563eb; border-color: #2563eb; color: #fff; }

    .job-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 14px; }
    .job-summary { display: flex; align-items: center; gap: 14px; cursor: pointer; list-style: none; }
    .job-summary::-webkit-details-marker { display: none; }
    .job-summary::after { content: '▾'; margin-left: auto; color: #64748b; }
    details.job-card[open] > .job-summary::after { transform: rotate(180deg); }
    .job-rank { width: 34px; height: 34px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #2563eb; color: #fff; font-size: 15px; font-weight: 700; }
    .job-customer { font-size: 16px; font-weight: 600; color: #0f172a; }
    .job-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .job-title { margin: 0; font-size: 16px; color: #0f172a; }
    .job-meta { margin: 6px 0 0; font-size: 12px; color: #64748b; }
    .job-problem { margin: 12px 0 0; font-size: 13px; color: #475569; }

    .badge { padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; height: fit-content; }
    .badge.pending { background: #fef3c7; color: #b45309; }
    .badge.progress { background: #dbeafe; color: #1d4ed8; }
    .badge.completed { background: #dcfce7; color: #15803d; }
    .badge.cancelled { background: #fee2e2; color: #b91c1c; }

    .status-form { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    .status-form select, .status-form input[type=text] { height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; background: #fff; }
    .status-form input[type=text] { flex: 1; min-width: 180px; }
    .status-form button { height: 40px; padding: 0 18px; border: none; border-radius: 7px; background: #2563eb; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .status-form button:hover { background: #1d4ed8; }
    .mat { margin-top: 16px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    .mat h4 { margin: 0 0 10px; font-size: 13px; color: #0f172a; }
    .mat table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 10px; }
    .mat th { text-align: left; color: #64748b; font-weight: 600; padding: 6px 4px; border-bottom: 1px solid #e2e8f0; }
    .mat td { padding: 6px 4px; border-bottom: 1px solid #f1f5f9; }
    .mat .r { text-align: right; }
    .mat-form { display: flex; gap: 8px; flex-wrap: wrap; }
    .mat-form input { height: 38px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; }
    .mat-form button { height: 38px; padding: 0 16px; border: none; border-radius: 7px; background: #059669; color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
    .mat-del { border: none; background: none; color: #dc2626; cursor: pointer; font-size: 12px; }
    .empty { text-align: center; padding: 40px 20px; background: #fff; border: 1px dashed #cbd5e1; border-radius: 12px; color: #64748b; font-size: 14px; }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>Repair Jobs</h1>
    <p>These are the devices assigned to you. Update their status here. Every update is recorded automatically.</p>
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
    @php
        $badge = ['Pending' => 'pending', 'In Progress' => 'progress', 'Completed' => 'completed', 'Cancelled' => 'cancelled'][$repair->status] ?? 'pending';
    @endphp

    <details class="job-card" {{ session('open_repair') == $repair->id ? 'open' : '' }}>
        <summary class="job-summary">
            <span class="job-rank">{{ $loop->iteration }}</span>
            <span class="job-customer">{{ $repair->customer?->first_name }} {{ $repair->customer?->last_name }}</span>
        </summary>

        <div class="job-top" style="margin-top:16px;">
            <div>
                <h3 class="job-title">#{{ $repair->id }} &middot; {{ $repair->brand }} {{ $repair->model }} <span style="color:#94a3b8;font-weight:400;">({{ $repair->device_type }})</span></h3>
                <p class="job-meta">
                    Customer: {{ $repair->customer?->first_name }} {{ $repair->customer?->last_name }}
                    &middot; Received {{ \Illuminate\Support\Carbon::parse($repair->date_received)->format('M d, Y') }}
                </p>
            </div>
            <span class="badge {{ $badge }}">{{ $repair->status }}</span>
        </div>

        <p class="job-problem"><strong>Problem:</strong> {{ $repair->problem_description }}</p>

        <form class="status-form" method="POST" action="{{ route('repairman.status', $repair->id) }}">
            @csrf
            @method('PUT')

            <select name="status" required>
                @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $s)
                    <option value="{{ $s }}" {{ $repair->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>

            <input type="text" name="note" maxlength="500" placeholder="Note (optional), e.g. waiting for replacement part">

            <button type="submit">Update Status</button>
        </form>

        <div class="mat">
            <h4>Materials used</h4>

            @if ($repair->status === 'Completed' && $repair->parts->isEmpty())
                <p style="margin:0;font-size:12px;color:#94a3b8;">No materials were used.</p>
            @endif

            @if ($repair->parts->isNotEmpty())
                <table>
                    <thead>
                        <tr><th>Material</th><th>Brand</th><th class="r">Qty</th><th class="r">Price</th><th class="r">Total</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($repair->parts as $part)
                            <tr>
                                <td>{{ $part->part_name }}</td>
                                <td>{{ $part->brand ?: '—' }}</td>
                                <td class="r">{{ $part->quantity }}</td>
                                <td class="r">₱{{ number_format($part->unit_price, 2) }}</td>
                                <td class="r">₱{{ number_format($part->quantity * $part->unit_price, 2) }}</td>
                                <td class="r">
                                    @if ($part->added_by === Auth::id() && $repair->status !== 'Completed')
                                        <form method="POST" action="{{ route('repairman.materials.remove', [$repair->id, $part->id]) }}" onsubmit="return confirm('Remove this material?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="mat-del">Remove</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="r"><strong>Materials total</strong></td>
                            <td class="r"><strong>₱{{ number_format($repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price), 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            @endif

            @if ($repair->status !== 'Completed')
            <form class="mat-form" method="POST" action="{{ route('repairman.materials.add', $repair->id) }}">
                @csrf
                <input type="text" name="part_name" placeholder="Material, e.g. 8GB RAM" required maxlength="255" style="flex:1;min-width:160px;">
                <input type="text" name="brand" placeholder="Brand, e.g. Kingston" required maxlength="255" style="width:150px;">
                <input type="number" name="quantity" value="1" min="1" required style="width:80px;" title="Quantity">
                <input type="number" name="unit_price" step="0.01" min="0" placeholder="Price (₱)" required style="width:120px;">
                <button type="submit">+ Add Material</button>
            </form>
            @endif
        </div>

        <div class="mat">
            <h4>Service fee</h4>

            @if ($repair->services->isNotEmpty())
                <table>
                    <thead>
                        <tr><th>Service</th><th class="r">Fee</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($repair->services as $service)
                            <tr>
                                <td>{{ $service->service_name }}</td>
                                <td class="r">₱{{ number_format($service->cost, 2) }}</td>
                                <td class="r">
                                    @if ($service->added_by === Auth::id())
                                        <form method="POST" action="{{ route('repairman.labor.remove', [$repair->id, $service->id]) }}" onsubmit="return confirm('Remove this service fee?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="mat-del">Remove</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="r"><strong>Service fee total</strong></td>
                            <td class="r"><strong>₱{{ number_format($repair->services->sum('cost'), 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            @endif

            @if ($repair->status === 'Completed' && $repair->services->isEmpty())
            <form class="mat-form" method="POST" action="{{ route('repairman.labor.add', $repair->id) }}">
                @csrf
                <input type="number" name="cost" step="0.01" min="0" placeholder="Service fee amount (₱)" required style="width:220px;">
                <button type="submit">+ Add Service Fee</button>
            </form>
            @elseif ($repair->status !== 'Completed')
                <p style="margin:0;font-size:12px;color:#94a3b8;">You can add the service fee once this repair is marked Completed.</p>
            @endif
        </div>
    </details>
@empty
    <div class="empty">No repair jobs assigned to you yet.</div>
@endforelse

@endsection
