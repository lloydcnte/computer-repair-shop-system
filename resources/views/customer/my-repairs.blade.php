@extends('layouts.app')

@section('title', 'My Repairs')

@push('styles')
<style>
    .track-summary { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
    .track-summary .box { background: #fff; border: 1px solid #e5e5e5; border-radius: 10px; padding: 18px; }
    .track-summary .num { font-size: 32px; font-weight: 700; color: #171717; }
    .track-summary .lbl { margin-top: 4px; font-size: 14px; color: #737373; font-weight: 600; }

    .repair-card { background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; padding: 22px; margin-bottom: 16px; }
    .repair-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; }
    .repair-title { margin: 0; font-size: 18px; color: #171717; }
    .repair-meta { margin: 6px 0 0; font-size: 14px; color: #737373; }
    .repair-problem { margin: 14px 0 0; font-size: 15px; color: #525252; }

    .badge { padding: 5px 12px; border-radius: 999px; font-size: 14px; font-weight: 700; }
    .badge.pending { background: #f5f5f5; color: #525252; }
    .badge.progress { background: #e5e5e5; color: #000000; }
    .badge.completed { background: #dcfce7; color: #15803d; }
    .badge.cancelled { background: #fee2e2; color: #b91c1c; }

    .receipt { max-width: 460px; margin: 0 auto 20px; padding: 24px 26px; border: 1px dashed #737373; border-radius: 6px; font-family: "Courier New", monospace; font-size: 15px; }
    .rc-head { text-align: center; margin-bottom: 16px; }
    .rc-head strong { display: block; font-size: 20px; }
    .rc-head span { display: block; font-size: 13px; color: #737373; }
    .rc-head .rc-paid { display: inline-block; margin-top: 10px; padding: 2px 14px; border: 2px solid #15803d; color: #15803d; font-weight: 700; letter-spacing: 2px; font-size: 14px; }
    .rc-row { display: flex; justify-content: space-between; gap: 16px; padding: 3px 0; }
    .rc-row span:last-child { text-align: right; }
    .rc-line { border-top: 1px dashed #737373; margin: 10px 0; }
    .rc-total { font-weight: 700; font-size: 17px; }
    .rc-foot { text-align: center; margin-top: 16px; color: #737373; font-size: 13px; }
    .steps { display: flex; margin-top: 20px; }
    .step { flex: 1; text-align: center; position: relative; font-size: 14px; color: #a3a3a3; font-weight: 600; }
    .step .dot { width: 18px; height: 18px; margin: 0 auto 6px; border-radius: 50%; background: #e5e5e5; position: relative; z-index: 1; }
    .step::before { content: ''; position: absolute; top: 8px; left: -50%; width: 100%; height: 2px; background: #e5e5e5; }
    .step:first-child::before { display: none; }
    .step.done { color: #262626; }
    .step.done .dot { background: #262626; }
    .step.done::before { background: #262626; }

    .timeline { margin-top: 20px; padding-top: 16px; border-top: 1px solid #f5f5f5; }
    .timeline h4 { margin: 0 0 10px; font-size: 14px; color: #737373; text-transform: uppercase; letter-spacing: .5px; }
    .tl-item { display: flex; gap: 10px; padding: 6px 0; font-size: 15px; color: #404040; }
    .tl-item .when { flex: 0 0 140px; color: #a3a3a3; font-size: 14px; }
    .tl-item .note { color: #737373; }

    .quick-action strong { font-size: 18px; }
    .quick-action { display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 12px; background: #fff; border: 1px solid #e5e5e5; border-radius: 12px; color: #262626; text-decoration: none; transition: background .2s, border-color .2s, transform .2s; }
    .quick-action:hover { background: #fafafa; border-color: #d4d4d4; transform: none; }
    .action-icon { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 8px; background: #f5f5f5; color: #262626; font-size: 20px; font-weight: bold; }
    .quick-action strong { display: block; font-size: 16px; margin-bottom: 4px; }
    .quick-action small { color: #a3a3a3; font-size: 14px; }
    .action-arrow { margin-left: auto; color: #a3a3a3; font-size: 22px; }
    .section-title { margin: 28px 0 12px; font-size: 17px; color: #171717; }
    .req-card { background: #fff; border: 1px solid #e5e5e5; border-radius: 10px; padding: 14px 18px; margin-bottom: 10px; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 15px; }
    .req-card .why { margin-top: 6px; color: #b91c1c; font-size: 14px; }
    .badge.approved { background: #dcfce7; color: #15803d; }
    .badge.rejected { background: #fee2e2; color: #b91c1c; }

    .cost { margin-top: 16px; padding-top: 14px; border-top: 1px solid #f5f5f5; font-size: 15px; }
    .cost h4 { margin: 0 0 8px; font-size: 14px; letter-spacing: .5px; text-transform: uppercase; color: #737373; }
    .cost .row { display: flex; justify-content: space-between; gap: 12px; padding: 4px 0; color: #525252; }
    .cost .row.total { margin-top: 6px; padding-top: 8px; border-top: 1px solid #e5e5e5; color: #171717; font-weight: 700; }
    .empty { text-align: center; padding: 40px 20px; background: #fff; border: 1px dashed #d4d4d4; border-radius: 12px; color: #737373; font-size: 16px; }

    @media (max-width: 600px) { .track-summary { grid-template-columns: 1fr; } }

    /* ---- Minimal UI ---- */
    .track-summary { gap: 12px; }
    .track-summary .box { padding: 14px 18px; display: flex; align-items: baseline; gap: 10px; border-radius: 10px; }
    .track-summary .num { font-size: 28px; }
    .track-summary .lbl { margin: 0; font-size: 15px; font-weight: 500; }

    .repair-card { padding: 22px; border-radius: 10px; box-shadow: none; }
    .repair-title { font-size: 19px; font-weight: 600; }
    .repair-meta { margin-top: 4px; font-size: 15px; color: #737373; }
    .repair-problem { margin-top: 12px; padding: 0; background: none; border: 0; }
    .badge { font-weight: 600; }

    .steps { margin-top: 18px; }
    .step { font-size: 13px; }

    .cost { margin-top: 18px; padding: 14px 0 0; background: none; border: 0; border-top: 1px solid #f5f5f5; border-radius: 0; }
    .cost h4 { font-weight: 600; }
    .cost .row.total { font-size: 17px; }
    .cost .pay-line { margin-top: 8px; }

    .timeline { margin-top: 18px; padding-top: 14px; }
    .tl-item { padding: 5px 0; }

    .req-card { border-radius: 10px; padding: 16px 18px; }
    @media (max-width: 600px) {
        .tl-item { flex-direction: column; gap: 2px; }
        .tl-item .when { flex: none; }
        .track-summary { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="page-heading">
    <h1>{{ $history ? 'Repair History' : 'My Repairs' }}</h1>
    <p>{{ $history ? 'Your repairs that are completed and fully paid.' : 'Track the status of your devices: Pending, In Progress or Repair complete.' }}</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif

@if (! $history)
<a href="{{ route('my-repairs.request') }}" class="quick-action" style="margin-bottom: 24px;">
    <span class="action-icon">+</span>
    <span>
        <strong>Apply for Repair</strong>
    </span>
    <span class="action-arrow">›</span>
</a>

<div class="track-summary">
    <div class="box"><div class="num">{{ $counts['Pending'] }}</div><div class="lbl">Pending</div></div>
    <div class="box"><div class="num">{{ $counts['In Progress'] }}</div><div class="lbl">In Progress</div></div>
    <div class="box"><div class="num">{{ $counts['Completed'] }}</div><div class="lbl">Repair complete</div></div>
</div>
@endif

@forelse ($repairs as $repair)
    @php
        $dueTotal = $repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price) + $repair->services->sum('cost');
        $dueBalance = max($dueTotal - ($repair->billing->amount_paid ?? 0), 0);
        $readyToPay = $repair->status === 'Completed' && $repair->services->isNotEmpty() && $dueBalance > 0;
        $stage = ['Pending' => 1, 'In Progress' => 2, 'Completed' => 3][$repair->status] ?? 0;
        $badge = ['Pending' => 'pending', 'In Progress' => 'progress', 'Completed' => 'completed', 'Cancelled' => 'cancelled'][$repair->status] ?? 'pending';
    @endphp

    @if ($history)
    @php
        $rParts = $repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price);
        $rTotal = $rParts + $repair->services->sum('cost');
    @endphp
    <div class="receipt">
        <div class="rc-head">
            <strong>PCService</strong>
            <span>Computer Repair Management</span>
            <span class="rc-paid">PAID</span>
        </div>
        <div class="rc-row"><span>Repair ID</span><span>{{ $repair->code }}</span></div>
        <div class="rc-row"><span>Device</span><span>{{ $repair->brand }} {{ $repair->model }} ({{ $repair->device_type }})</span></div>
        @if ($repair->service_type)<div class="rc-row"><span>Service</span><span>{{ $repair->service_type }}</span></div>@endif
        <div class="rc-row"><span>Received</span><span>{{ \Illuminate\Support\Carbon::parse($repair->date_received)->format('M d, Y') }}</span></div>
        @if ($repair->repairman)<div class="rc-row"><span>Repairman</span><span>{{ $repair->repairman->name }}</span></div>@endif
        <div class="rc-line"></div>
        @foreach ($repair->parts as $part)
            <div class="rc-row"><span>{{ $part->part_name }}@if ($part->brand) ({{ $part->brand }})@endif &times; {{ $part->quantity }}</span><span>₱{{ number_format($part->quantity * $part->unit_price, 2) }}</span></div>
        @endforeach
        @foreach ($repair->services as $service)
            <div class="rc-row"><span>{{ $service->service_name }}</span><span>₱{{ number_format($service->cost, 2) }}</span></div>
        @endforeach
        <div class="rc-line"></div>
        <div class="rc-row rc-total"><span>Total</span><span>₱{{ number_format($rTotal, 2) }}</span></div>
        <div class="rc-row"><span>Amount paid</span><span>₱{{ number_format($repair->billing->amount_paid ?? 0, 2) }}</span></div>
        @if ($repair->billing?->payment_date)<div class="rc-row"><span>Date paid</span><span>{{ \Illuminate\Support\Carbon::parse($repair->billing->payment_date)->format('M d, Y') }}</span></div>@endif
        <div class="rc-foot">Thank you!</div>
    </div>
    @else
    <div class="repair-card">
        <div class="repair-top">
            <div>
                <h3 class="repair-title">{{ $repair->brand }} {{ $repair->model }} <span style="color:#a3a3a3;font-weight:400;">({{ $repair->device_type }})</span></h3>
                <p class="repair-meta">Repair {{ $repair->code }} &middot; Received {{ \Illuminate\Support\Carbon::parse($repair->date_received)->format('M d, Y') }}@if ($repair->repairman) &middot; Repairman: {{ $repair->repairman->name }}@endif </p>
            </div>
            <span class="badge {{ $badge }}">{{ $repair->status === 'Completed' ? ($repair->services->isEmpty() ? 'Repair complete · Waiting for total amount to pay' : ($readyToPay ? 'Repair complete · Total amount ready' : 'Repair complete')) : ($repair->status === 'Pending' ? ($repair->repairman ? 'Repairman assigned' : 'Approved') : $repair->status) }}</span>
        </div>

        @if ($repair->service_type)<p class="repair-problem" style="margin-bottom:0;"><strong>Service:</strong> {{ $repair->service_type }}</p>@endif
        <p class="repair-problem"><strong>Problem:</strong> {{ $repair->problem_description }}</p>
        @if ($repair->parts_eta)
            <p class="repair-problem"><strong>Waiting for replacement part.</strong> Estimated arrival: {{ $repair->partsEtaText() }}</p>
        @endif

        @if ($stage > 0)
            @php
                $flow = [
                    ['Repairman assigned', (bool) $repair->repairman],
                    ['In Progress', $stage >= 2],
                    ['Repair complete', $stage >= 3],
                ];
            @endphp
            <div class="steps">
                @foreach ($flow as [$label, $done])
                    <div class="step {{ $done ? 'done' : '' }}"><div class="dot"></div>{{ $label }}</div>
                @endforeach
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
                    <div class="row total"><span>Total</span><span style="color:#525252;">Waiting for total amount to pay</span></div>
                    <div style="margin-top:6px;font-size: 14px;color:#a3a3a3;">The final total will appear once the repair is completed and the service fee is added.</div>
                @else
                @if ($readyToPay)
                    <div style="margin-bottom: 12px; padding: 12px 14px; border-radius: 8px; background: #fafafa; border: 1px solid #d4d4d4; color: #404040; font-size: 15px;">
                        <strong>Total amount ready.</strong> Please pay <strong>₱{{ number_format($dueBalance, 2) }}</strong> at the shop to pick up your device.
                    </div>
                @endif
                <div class="row total"><span>Total</span><span>₱{{ number_format($grandTotal, 2) }}</span></div>
                @php
                    $payState = $paid <= 0 ? ['Unpaid', '#525252', '#f5f5f5'] : ($paid >= $grandTotal ? ['Paid', '#15803d', '#dcfce7'] : ['Partially paid', '#000000', '#e5e5e5']);
                @endphp
                @if ($paid > 0)
                    <div class="row"><span>Paid</span><span>₱{{ number_format($paid, 2) }}@if ($repair->billing?->payment_date) <span style="color:#a3a3a3;">({{ \Illuminate\Support\Carbon::parse($repair->billing->payment_date)->format('M d, Y') }})</span>@endif</span></div>
                    <div class="row"><span>Balance</span><span>₱{{ number_format(max($grandTotal - $paid, 0), 2) }}</span></div>
                @endif
                <div class="pay-line">
                    <span style="font-size: 14px;color:#737373;">Payment</span>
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
                            <strong>{{ $h->to_status === 'Completed' ? 'Repair complete' : $h->to_status }}</strong>
                            @if ($h->note)<span class="note"> &mdash; {{ $h->note }}</span>@endif
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    @endif
@empty
    <div class="empty">
        {{ $history ? 'No paid repairs yet.' : 'You have no repairs yet.' }}
    </div>
@endforelse

@php $openRequests = $history ? collect() : $requests->filter(fn ($r) => ! ($r->status === 'Approved' && $r->repair)); @endphp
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
                    <div style="color:#737373;margin-top:4px;">@if ($req->service_type)<strong>{{ $req->service_type }}</strong> &middot; @endif{{ $req->problem_description }}</div>
                    <div style="color:#a3a3a3;font-size: 14px;margin-top:6px;">Sent {{ $req->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</div>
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
                    <div style="margin-top:10px;font-size: 15px;color:#15803d;text-align:center;">Your repairman: <strong>{{ $assigned->name }}</strong></div>
                @endif
            @endif
        </div>
    @endforeach
@endif

@endsection
