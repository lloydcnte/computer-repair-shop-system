@extends('layouts.app')

@section('title', 'My Repairs')

@push('styles')
<style>
    .track-summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .track-summary .box { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px; }
    .track-summary .num { font-size: 28px; font-weight: 700; color: #0f172a; }
    .track-summary .lbl { margin-top: 4px; font-size: 12px; color: #64748b; font-weight: 600; }

    .repair-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 22px; margin-bottom: 16px; }
    .repair-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
    .repair-title { margin: 0; font-size: 16px; color: #0f172a; }
    .repair-meta { margin: 6px 0 0; font-size: 12px; color: #64748b; }
    .repair-problem { margin: 14px 0 0; font-size: 13px; color: #475569; }

    .badge { padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .badge.pending { background: #fef3c7; color: #b45309; }
    .badge.progress { background: #dbeafe; color: #1d4ed8; }
    .badge.completed { background: #dcfce7; color: #15803d; }
    .badge.cancelled { background: #fee2e2; color: #b91c1c; }

    .steps { display: flex; margin-top: 20px; }
    .step { flex: 1; text-align: center; position: relative; font-size: 12px; color: #94a3b8; font-weight: 600; }
    .step .dot { width: 18px; height: 18px; margin: 0 auto 6px; border-radius: 50%; background: #e2e8f0; position: relative; z-index: 1; }
    .step::before { content: ''; position: absolute; top: 8px; left: -50%; width: 100%; height: 2px; background: #e2e8f0; }
    .step:first-child::before { display: none; }
    .step.done { color: #2563eb; }
    .step.done .dot { background: #2563eb; }
    .step.done::before { background: #2563eb; }

    .timeline { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
    .timeline h4 { margin: 0 0 10px; font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; }
    .tl-item { display: flex; gap: 10px; padding: 6px 0; font-size: 13px; color: #334155; }
    .tl-item .when { flex: 0 0 140px; color: #94a3b8; font-size: 12px; }
    .tl-item .note { color: #64748b; }

    .quick-action { display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 12px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; color: #1e293b; text-decoration: none; transition: background .2s, border-color .2s, transform .2s; }
    .quick-action:hover { background: #eff6ff; border-color: #bfdbfe; transform: translateX(3px); }
    .action-icon { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 8px; background: #eff6ff; color: #2563eb; font-size: 20px; font-weight: bold; }
    .quick-action strong { display: block; font-size: 14px; margin-bottom: 4px; }
    .quick-action small { color: #94a3b8; font-size: 12px; }
    .action-arrow { margin-left: auto; color: #94a3b8; font-size: 22px; }
    .section-title { margin: 28px 0 12px; font-size: 15px; color: #0f172a; }
    .req-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px 18px; margin-bottom: 10px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
    .req-card .why { margin-top: 6px; color: #b91c1c; font-size: 12px; }
    .badge.approved { background: #dcfce7; color: #15803d; }
    .badge.rejected { background: #fee2e2; color: #b91c1c; }

    .cost { margin-top: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9; font-size: 13px; }
    .cost h4 { margin: 0 0 8px; font-size: 12px; letter-spacing: .5px; text-transform: uppercase; color: #64748b; }
    .cost .row { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; color: #475569; }
    .cost .row.total { margin-top: 6px; padding-top: 8px; border-top: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; }
    .empty { text-align: center; padding: 40px 20px; background: #fff; border: 1px dashed #cbd5e1; border-radius: 12px; color: #64748b; font-size: 14px; }

    @media (max-width: 600px) { .track-summary { grid-template-columns: 1fr; } }

    /* ---- UI refresh ---- */
    .track-summary .box { position: relative; display: flex; align-items: center; gap: 14px; padding: 18px 20px; overflow: hidden; }
    .track-summary .box::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: var(--c); }
    .track-summary .box .num { color: var(--c); line-height: 1; }
    .track-summary .box .lbl { margin: 0; font-size: 13px; }
    .track-summary .box.pending { --c: #d97706; }
    .track-summary .box.progress { --c: #2563eb; }
    .track-summary .box.completed { --c: #16a34a; }

    .repair-card { position: relative; padding: 24px; border-top: 4px solid var(--c, #94a3b8); box-shadow: 0 1px 3px rgba(15, 23, 42, .05); }
    .repair-card.s-pending { --c: #d97706; }
    .repair-card.s-progress { --c: #2563eb; }
    .repair-card.s-completed { --c: #16a34a; }
    .repair-card.s-cancelled { --c: #dc2626; }
    .repair-title { font-size: 19px; font-weight: 700; }
    .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; }
    .chip.tech { background: #eff6ff; color: #1d4ed8; }
    .chip .av { width: 16px; height: 16px; border-radius: 50%; background: #2563eb; color: #fff; font-size: 10px; display: inline-flex; align-items: center; justify-content: center; }
    .repair-problem { padding: 12px 14px; background: #f8fafc; border-radius: 8px; border-left: 3px solid #cbd5e1; }

    .cost { margin-top: 20px; padding: 16px 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; }
    .cost .row.total { align-items: center; font-size: 16px; }
    .cost .pay-line { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }

    .timeline { position: relative; }
    .tl-item { position: relative; padding: 8px 0 8px 22px; }
    .tl-item::before { content: ''; position: absolute; left: 4px; top: 15px; width: 9px; height: 9px; border-radius: 50%; background: #2563eb; }
    .tl-item::after { content: ''; position: absolute; left: 8px; top: 24px; bottom: -8px; width: 1px; background: #e2e8f0; }
    .tl-item:last-child::after { display: none; }
    .tl-item:not(:first-of-type)::before { background: #cbd5e1; }

    .req-card { border-radius: 12px; padding: 18px 20px; }
    @media (max-width: 600px) {
        .tl-item { flex-direction: column; gap: 2px; }
        .tl-item .when { flex: none; }
        .track-summary { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>My Repairs</h1>
    <p>Track the status of your devices: Pending, In Progress or Completed.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif

<a href="{{ route('my-repairs.request') }}" class="quick-action" style="margin-bottom: 24px;">
    <span class="action-icon">+</span>
    <span>
        <strong>Create Repair</strong>
        <small>Request a new repair job (the shop will approve it)</small>
    </span>
    <span class="action-arrow">›</span>
</a>

<div class="track-summary">
    <div class="box pending"><div class="num">{{ $counts['Pending'] }}</div><div class="lbl">Pending</div></div>
    <div class="box progress"><div class="num">{{ $counts['In Progress'] }}</div><div class="lbl">In Progress</div></div>
    <div class="box completed"><div class="num">{{ $counts['Completed'] }}</div><div class="lbl">Completed</div></div>
</div>

@forelse ($repairs as $repair)
    @php
        $stage = ['Pending' => 1, 'In Progress' => 2, 'Completed' => 3][$repair->status] ?? 0;
        $badge = ['Pending' => 'pending', 'In Progress' => 'progress', 'Completed' => 'completed', 'Cancelled' => 'cancelled'][$repair->status] ?? 'pending';
    @endphp

    <div class="repair-card s-{{ $badge }}">
        <div class="repair-top">
            <div>
                <h3 class="repair-title">{{ $repair->brand }} {{ $repair->model }}</h3>
                <div class="chips">
                    <span class="chip">{{ $repair->device_type }}</span>
                    <span class="chip">Repair #{{ $repair->id }}</span>
                    <span class="chip">Received {{ \Illuminate\Support\Carbon::parse($repair->date_received)->format('M d, Y') }}</span>
                    @if ($repair->repairman)
                        <span class="chip tech"><span class="av">{{ strtoupper(mb_substr($repair->repairman->name, 0, 1)) }}</span>{{ $repair->repairman->name }}</span>
                    @endif
                </div>
            </div>
            <span class="badge {{ $badge }}">{{ $repair->status }}</span>
        </div>

        <p class="repair-problem"><strong>Problem:</strong> {{ $repair->problem_description }}</p>

        @if ($stage > 0)
            <div class="steps">
                <div class="step {{ $stage >= 1 ? 'done' : '' }}"><div class="dot"></div>Pending</div>
                <div class="step {{ $stage >= 2 ? 'done' : '' }}"><div class="dot"></div>In Progress</div>
                <div class="step {{ $stage >= 3 ? 'done' : '' }}"><div class="dot"></div>Completed</div>
            </div>
        @endif

        @php
            $partsTotal = $repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price);
            $servicesTotal = $repair->services->sum('cost');
            $grandTotal = $partsTotal + $servicesTotal;
            $paid = $repair->billing->amount_paid ?? 0;
        @endphp
        @if ($repair->status !== 'Cancelled')
            @php $waiting = $repair->services->isEmpty(); @endphp
            <div class="cost">
                <h4>Materials &amp; cost</h4>
                @foreach ($repair->parts as $part)
                    <div class="row">
                        <span>{{ $part->part_name }}@if ($part->brand) ({{ $part->brand }})@endif &times; {{ $part->quantity }}</span>
                        <span>₱{{ number_format($part->quantity * $part->unit_price, 2) }}</span>
                    </div>
                @endforeach
                @foreach ($repair->services as $service)
                    <div class="row">
                        <span>{{ $service->service_name }}</span>
                        <span>₱{{ number_format($service->cost, 2) }}</span>
                    </div>
                @endforeach
                @if ($waiting)
                    @if ($partsTotal > 0)
                        <div class="row"><span>Materials so far</span><span>₱{{ number_format($partsTotal, 2) }}</span></div>
                    @endif
                    <div class="row total"><span>Total</span><span style="color:#b45309;">Waiting for total</span></div>
                    <div style="margin-top:6px;font-size:12px;color:#94a3b8;">The final total will appear once the repair is completed and the service fee is added.</div>
                @else
                <div class="row total"><span>Total</span><span>₱{{ number_format($grandTotal, 2) }}</span></div>
                @php
                    $payState = $paid <= 0 ? ['Unpaid', '#b45309', '#fef3c7'] : ($paid >= $grandTotal ? ['Paid', '#15803d', '#dcfce7'] : ['Partially paid', '#1d4ed8', '#dbeafe']);
                @endphp
                @if ($paid > 0)
                    <div class="row"><span>Paid</span><span>₱{{ number_format($paid, 2) }}@if ($repair->billing?->payment_date) <span style="color:#94a3b8;">({{ \Illuminate\Support\Carbon::parse($repair->billing->payment_date)->format('M d, Y') }})</span>@endif</span></div>
                    <div class="row"><span>Balance</span><span>₱{{ number_format(max($grandTotal - $paid, 0), 2) }}</span></div>
                @endif
                <div class="pay-line">
                    <span style="font-size:12px;color:#64748b;">Payment</span>
                    <span class="badge" style="color:{{ $payState[1] }};background:{{ $payState[2] }};">{{ $payState[0] }}</span>
                </div>
                @endif
            </div>
        @endif

        @if ($repair->histories->isNotEmpty())
            <div class="timeline">
                <h4>Status updates</h4>
                @foreach ($repair->histories as $h)
                    <div class="tl-item">
                        <span class="when">{{ $h->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</span>
                        <span>
                            <strong>{{ $h->to_status }}</strong>
                            @if ($h->note)<span class="note"> &mdash; {{ $h->note }}</span>@endif
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@empty
    <div class="empty">
        No repairs found for <strong>{{ Auth::user()->email }}</strong>.<br>
        Make sure the shop has this same email on file for your repair.
    </div>
@endforelse

@php $openRequests = $requests->filter(fn ($r) => ! ($r->status === 'Approved' && $r->repair?->repairman)); @endphp
@if ($openRequests->isNotEmpty())
    <h3 class="section-title">My Repair Requests</h3>

    @foreach ($openRequests as $req)
        @php
            $assigned = $req->repair?->repairman;
            $reqStage = $req->status === 'Approved' ? ($assigned ? 3 : 2) : 1;
            $reqBadge = match (true) {
                $req->status === 'Rejected' => ['rejected', 'Rejected'],
                $req->status === 'Pending' => ['pending', 'Waiting for approval'],
                (bool) $assigned => ['approved', 'Repairman assigned'],
                default => ['approved', 'Approved, assigning a repairman'],
            };
        @endphp
        <div class="req-card" style="display:block;">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div>
                    <strong>{{ $req->brand }} {{ $req->model }}</strong> ({{ $req->device_type }})
                    <div style="color:#64748b;margin-top:4px;">{{ $req->problem_description }}</div>
                    <div style="color:#94a3b8;font-size:12px;margin-top:6px;">Sent {{ $req->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</div>
                </div>
                <span class="badge {{ $reqBadge[0] }}" style="height:fit-content;">{{ $reqBadge[1] }}</span>
            </div>

            @if ($req->status === 'Rejected')
                @if ($req->reject_reason)
                    <div class="why">Reason: {{ $req->reject_reason }}</div>
                @endif
            @else
                <div class="steps" style="margin-top:14px;">
                    <div class="step {{ $reqStage >= 1 ? 'done' : '' }}"><div class="dot"></div>Request sent</div>
                    <div class="step {{ $reqStage >= 2 ? 'done' : '' }}"><div class="dot"></div>Approved</div>
                    <div class="step {{ $reqStage >= 3 ? 'done' : '' }}"><div class="dot"></div>Repairman assigned</div>
                </div>
                @if ($assigned)
                    <div style="margin-top:10px;font-size:13px;color:#15803d;text-align:center;">Your repairman: <strong>{{ $assigned->name }}</strong></div>
                @endif
            @endif
        </div>
    @endforeach
@endif

@endsection
