@extends('layouts.app')

@section('content')

<div class="page-heading" style="text-align:center;">
    <h2 style="margin:0;">Payment</h2>
    <p style="margin:6px 0 0;color:#737373;">Review the bill, then mark it as paid once the customer has paid.</p>
</div>

<div class="card form-card">

    <div style="background:#fafafa;border:1px solid #e5e5e5;border-radius:8px;padding:18px;margin-bottom:25px;">

        <h3 style="margin:0 0 15px;color:#262626;">Billing Summary</h3>

        <p>
            <strong>Customer:</strong>
            {{ $repair->customer->first_name }} {{ $repair->customer->last_name }}
        </p>

        <p>
            <strong>Device:</strong>
            {{ $repair->device_type }}
        </p>

        <p>
            <strong>Total Bill:</strong>
            ₱{{ number_format($total, 2) }}
        </p>

        @php $isPaid = $total > 0 && $billing->amount_paid >= $total; @endphp

        <p style="margin-bottom:0;">
            <strong>Status:</strong>
            @if ($isPaid)
                <span style="color:#166534;font-weight:bold;">Paid{{ $billing->payment_date ? ' on '.\Illuminate\Support\Carbon::parse($billing->payment_date)->format('M d, Y') : '' }}</span>
            @else
                <span style="color:#dc2626;font-weight:bold;">Pending payment</span>
            @endif
        </p>

    </div>

    @if (session('success'))<div class="success-message">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="error-message">{{ session('error') }}</div>@endif

    @if (! $isPaid)
    <form action="{{ route('billings.fee', $billing->id) }}" method="POST" novalidate style="margin-bottom:20px;">
        @csrf
        @method('PUT')
        <label style="display:block;font-weight:600;margin-bottom:6px;">Service fee (₱)</label>
        <div style="display:flex;gap:10px;">
            <input type="number" name="cost" step="0.01" min="0" required value="{{ old('cost', $repair->services->first()->cost ?? '') }}" style="flex:1;padding:10px;border:1px solid #d4d4d4;border-radius:6px;">
            <button type="submit" class="secondary-button pc-button">Save Fee</button>
        </div>
    </form>
    @endif

    <form action="{{ route('billings.update', $billing->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div style="display:flex;gap:10px;margin-top:25px;">

            @if (! $isPaid)
                <button type="submit" class="primary-button pc-button" onclick="return confirm('Mark this repair as fully paid?');">
                    Mark as Paid
                </button>
            @endif

            <a href="{{ route('billings.index') }}"
               class="secondary-button pc-button"
               style="text-decoration:none;">
                Back
            </a>

        </div>

    </form>

</div>

@endsection
