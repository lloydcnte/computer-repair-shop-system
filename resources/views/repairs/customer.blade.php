@extends('layouts.app')

@section('title', $customer->first_name.' '.$customer->last_name)

@section('content')

<a href="{{ route('repairs.index') }}" style="display: inline-block; margin-bottom: 14px; font-size: 14px; color: #2563eb; text-decoration: none;">&larr; Back to repairs</a>

<div class="page-heading">
    <h1>{{ $customer->first_name }} {{ $customer->last_name }}</h1>
    <p>Repairs of this customer.</p>
</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; table-layout: fixed;">

            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                                        <th style="width: 9%;">Device</th>
                    <th style="width: 12%;">Brand / Model</th>
                    <th style="width: 14%;">Problem</th>
                    <th style="width: 13%;">Status</th>
                    <th style="width: 14%;">Date Received</th>
                    <th style="width: 20%; text-align: center;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($repairs as $repair)
                    <tr>
                        <td>{{ $repair->id }}</td>

                        <td>{{ $repair->device_type }}</td>

                        <td>
                            {{ $repair->brand }}
                            {{ $repair->model }}
                        </td>

                        <td>{{ $repair->problem_description }}</td>

                        <td>
                            {{ $repair->status }}
                            @if ($repair->picked_up_at)
                                <div style="font-size: 12px; color: #15803d; margin-top: 4px; white-space: nowrap;">&#10003; Picked up {{ $repair->picked_up_at->format('M d, Y') }}</div>
                            @elseif ($repair->status === 'Completed')
                                <form action="{{ route('repairs.pickup', $repair->id) }}" method="POST" style="margin: 6px 0 0;" onsubmit="return confirm('Mark this device as picked up by the customer?');">
                                    @csrf
                                    <button type="submit" style="padding: 5px 10px; border: 1px solid #bbf7d0; border-radius: 6px; background: #f0fdf4; color: #15803d; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;">Mark picked up</button>
                                </form>
                            @endif
                        </td>

                        <td>{{ $repair->date_received }}</td>

                        <td style="text-align: center; white-space: nowrap;">
                            <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                <a href="{{ route('repairs.edit', $repair->id) }}"
                                   class="pc-button"
                                   style="display: inline-flex; align-items: center; justify-content: center; width: 65px; height: 34px; box-sizing: border-box; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;">
                                    Edit
                                </a>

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
                        <td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">
                            No repair records.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
