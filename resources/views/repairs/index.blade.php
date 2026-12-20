@extends('layouts.app')

@section('title', 'Repairs')

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
    <div>
        <h1>Repair Management</h1>
        <p>Manage customer repair records and track their progress.</p>
    </div>

    <a href="{{ route('repairs.create') }}"
       class="primary-button pc-button"
       style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-width: 145px; height: 42px; padding: 0 18px;">
        <span style="font-size: 18px;">+</span>
        <span>Add Repair</span>
    </a>
</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search and Filters --}}
    <form method="GET" action="{{ route('repairs.index') }}"
          style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px;">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search customer name..."
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #d1d5db; border-radius: 6px;">

        <select name="status"
                style="min-width: 150px; height: 40px; padding: 0 10px; border: 1px solid #d1d5db; border-radius: 6px;">
            <option value="">All Statuses</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <select name="device_type"
                style="min-width: 140px; height: 40px; padding: 0 10px; border: 1px solid #d1d5db; border-radius: 6px;">
            <option value="">All Devices</option>
            <option value="Laptop" {{ request('device_type') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
            <option value="Desktop" {{ request('device_type') == 'Desktop' ? 'selected' : '' }}>Desktop</option>
            <option value="Tablet" {{ request('device_type') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
            <option value="Other" {{ request('device_type') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>

        <button type="submit"
                class="primary-button pc-button"
                style="height: 40px; padding: 0 18px; border: none; cursor: pointer;">
            Filter
        </button>

        <a href="{{ route('repairs.index') }}"
           class="pc-button"
           style="display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 15px; background: #e5e7eb; color: #374151; text-decoration: none; border-radius: 5px;">
            Clear
        </a>
    </form>

    <p style="font-size: 13px; color: #64748b; margin-bottom: 12px;">
        {{ $customers->count() }} customer(s) with repairs. Click a name to see their repairs.
    </p>

    @forelse ($customers as $customer)
        <a href="{{ route('repairs.customer', $customer->id) }}"
           style="display: flex; align-items: center; justify-content: space-between; padding: 16px 18px; margin-bottom: 10px; border: 1px solid #e2e8f0; border-radius: 10px; color: #0f172a; font-size: 16px; font-weight: 600; text-decoration: none;">
            <span>{{ $customer->first_name }} {{ $customer->last_name }}</span>
            <span style="font-size: 22px; color: #94a3b8;">&rsaquo;</span>
        </a>
    @empty
        <p style="padding: 20px; text-align: center; color: #64748b;">No repair records found. Try changing your filters.</p>
    @endforelse


</div>

@endsection