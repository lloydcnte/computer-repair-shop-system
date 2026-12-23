@extends('layouts.app')

@section('title', 'Repairs')

@push('styles')
<style>
    .repairs-page input, .repairs-page select { font-size: 15px; height: 44px !important; }
    .repairs-page .pc-button { font-size: 15px; }
    .repairs-page .showing { font-size: 15px !important; }
    .repairs-page table th { font-size: 14px; padding: 14px 12px; }
    .repairs-page table td { font-size: 15px; padding: 16px 12px; }
    .repairs-page table td .pc-button { height: 38px !important; font-size: 14px; }
</style>
@endpush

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

<p style="margin: 0 0 10px; font-size: 13px; color: #737373;">Right-click a repair (or press and hold on a phone) to Edit, Archive or Delete it.</p>

<div class="card repairs-page list-page">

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
               placeholder="Search customer, brand, or model..."
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 6px;">

        <select name="status"
                style="min-width: 150px; height: 40px; padding: 0 10px; border: 1px solid #d4d4d4; border-radius: 6px;">
            <option value="">All Statuses</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
            <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <select name="device_type"
                style="min-width: 140px; height: 40px; padding: 0 10px; border: 1px solid #d4d4d4; border-radius: 6px;">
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
           style="display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 15px; background: #e5e5e5; color: #374151; text-decoration: none; border-radius: 5px;">
            Clear
        </a>
    </form>

    <p class="showing" style="font-size: 13px; color: #737373; margin-bottom: 12px;">
        Showing {{ $repairs->count() }} repair record(s).
    </p>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">

            <thead>
                <tr>
                    <th style="width: 4%;">ID</th>
                    <th style="width: 12%;">Customer</th>
                    <th style="width: 9%;">Device</th>
                    <th style="width: 12%;">Brand / Model</th>
                    <th style="width: 14%;">Problem</th>
                    <th style="width: 13%;">Status</th>
                    <th style="width: 14%;">Date Received</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($repairs as $repair)
                    <tr>
                        <td>{{ $repair->id }}</td>

                        <td>
                            {{ $repair->customer->first_name }}
                            {{ $repair->customer->last_name }}
                        </td>

                        <td>{{ $repair->device_type }}</td>

                        <td>
                            {{ $repair->brand }}
                            {{ $repair->model }}
                        </td>

                        <td>@if ($repair->service_type)<div style="font-weight: 600;">{{ $repair->service_type }}</div>@endif{{ $repair->problem_description }}</td>

                        <td>
                            {{ $repair->status }}
                            @if ($repair->picked_up_at)
                                <div style="font-size: 14px; color: #15803d; margin-top: 4px; white-space: nowrap;">&#10003; Picked up {{ $repair->picked_up_at->format('M d, Y') }}</div>
                            @elseif ($repair->status === 'Completed')
                                <form action="{{ route('repairs.pickup', $repair->id) }}" method="POST" style="margin: 6px 0 0;" onsubmit="return confirm('Mark this device as picked up by the customer?');">
                                    @csrf
                                    <button type="submit" style="padding: 6px 12px; border: 1px solid #bbf7d0; border-radius: 6px; background: #f0fdf4; color: #15803d; font-size: 14px; font-weight: 600; cursor: pointer; white-space: nowrap;">Mark picked up</button>
                                </form>
                            @endif
                        </td>

                        <td>{{ $repair->date_received }}</td>

                        <td class="row-actions" style="display: none;">
                            <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                <a href="{{ route('repairs.edit', $repair->id) }}"
                                   class="pc-button"
                                   style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                                    Edit
                                </a>

                                @if ($repair->status === 'Completed')
                                    <form action="{{ route('repairs.archive', $repair->id) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="pc-button"
                                                style="display: inline-flex; align-items: center; justify-content: center; min-width: 80px; height: 34px; padding: 0 10px; box-sizing: border-box; background: #737373; color: white; border: none; border-radius: 5px; font-size: 14px; cursor: pointer;">
                                            Archive
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('repairs.destroy', $repair->id) }}"
                                      method="POST"
                                      style="margin: 0;"
                                      onsubmit="return confirm('Are you sure you want to delete this repair record?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="pc-button"
                                            style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #dc2626; color: white; border: none; border-radius: 5px; font-size: 14px; cursor: pointer;">
                                        Delete
                                    </button>

                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" style="padding: 20px; text-align: center; color: #737373;">
                            No repair records found. Try changing your filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

<div id="row-menu" style="display: none; position: fixed; z-index: 200; min-width: 160px; padding: 6px; background: #fff; border: 1px solid #d4d4d4; border-radius: 8px;"></div>

<script>
    (function () {
        var menu = document.getElementById('row-menu');
        function hide() { menu.style.display = 'none'; menu.innerHTML = ''; }

        document.addEventListener('click', hide);
        document.addEventListener('scroll', hide, true);
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hide(); });

        document.querySelectorAll('tbody tr').forEach(function (tr) {
            var box = tr.querySelector('.row-actions');
            if (!box) return;
            tr.style.cursor = 'context-menu';

            tr.addEventListener('contextmenu', function (e) {
                e.preventDefault();
                menu.innerHTML = '';

                box.querySelectorAll('a, form').forEach(function (el) {
                    var label = el.textContent.trim();
                    var item = document.createElement('button');
                    item.type = 'button';
                    item.textContent = label;
                    item.style.cssText = 'display:block;width:100%;padding:9px 12px;border:none;background:none;text-align:left;font-size:14px;cursor:pointer;border-radius:5px;color:' + (label === 'Delete' ? '#dc2626' : '#262626');
                    item.onmouseover = function () { item.style.background = '#f5f5f5'; };
                    item.onmouseout = function () { item.style.background = 'none'; };
                    item.addEventListener('click', function (ev) {
                        ev.stopPropagation();
                        hide();
                        if (el.tagName === 'A') { window.location = el.href; }
                        else if (el.requestSubmit) { el.requestSubmit(); } else { el.submit(); }
                    });
                    menu.appendChild(item);
                });

                menu.style.display = 'block';
                menu.style.left = Math.min(e.clientX, window.innerWidth - menu.offsetWidth - 8) + 'px';
                menu.style.top = Math.min(e.clientY, window.innerHeight - menu.offsetHeight - 8) + 'px';
            });
        });
    })();
</script>

@endsection