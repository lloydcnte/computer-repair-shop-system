@extends('layouts.app')

@section('title', 'Spam')

@section('content')

<div class="page-heading">
    <h1>Spam</h1>
    <p>Archived repairs, archived customers and spam sign-ups are kept here.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif

<div class="card list-page" style="margin-bottom: 24px;">
    <h3 style="margin: 0 0 14px; font-size: 16px;">Archived repairs ({{ $archivedRepairs->count() }})</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Device</th>
                <th>Problem</th>
                <th>Archived</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($archivedRepairs as $repair)
                <tr>
                    <td style="white-space: nowrap;">{{ $repair->code }}</td>
                    <td>{{ $repair->customer?->first_name }} {{ $repair->customer?->last_name }}</td>
                    <td>{{ $repair->brand }} {{ $repair->model }}</td>
                    <td>{{ $repair->problem_description }}</td>
                    <td>{{ $repair->archived_at->timezone(config('app.timezone'))->format('M d, Y') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('repairs.archive', $repair->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="secondary-button">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="padding: 20px; text-align: center; color: #737373;">No archived repairs.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card list-page" style="margin-bottom: 24px;">
    <h3 style="margin: 0 0 14px; font-size: 16px;">Archived customers ({{ $archivedCustomers->count() }})</h3>

    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Archived</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($archivedCustomers as $c)
                <tr>
                    <td>{{ $c->code }}</td>
                    <td>{{ $c->first_name }} {{ $c->last_name }}</td>
                    <td>{{ $c->phone }}</td>
                    <td>{{ $c->archived_at->timezone(config('app.timezone'))->format('M d, Y') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('customers.restore', $c->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="secondary-button">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #737373;">No archived customers.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card list-page" style="margin-bottom: 24px;">
    <h3 style="margin: 0 0 14px; font-size: 16px;">Archived history ({{ $archivedHistory->count() }})</h3>

    <table>
        <thead>
            <tr>
                <th>Repair</th>
                <th>Customer</th>
                <th>Status Change</th>
                <th>Archived</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($archivedHistory as $h)
                <tr>
                    <td>{{ $h->repair?->code ?? $h->repair_id }}. {{ $h->repair?->brand }} {{ $h->repair?->model }}</td>
                    <td>{{ $h->repair?->customer?->first_name }} {{ $h->repair?->customer?->last_name }}</td>
                    <td>{{ $h->from_status ? $h->from_status . ' → ' : '' }}{{ $h->to_status }}</td>
                    <td>{{ $h->archived_at->timezone(config('app.timezone'))->format('M d, Y') }}</td>
                    <td style="text-align: center; white-space: nowrap;">
                        <form action="{{ route('history.restore', $h->id) }}" method="POST" style="display: inline; margin: 0;">
                            @csrf
                            <button type="submit" class="secondary-button">Restore</button>
                        </form>
                        <form action="{{ route('history.destroy', $h->id) }}" method="POST" style="display: inline; margin: 0;"
                              onsubmit="return confirm('Delete this history entry for good?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-button">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #737373;">No archived history.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="card list-page">
    <h3 style="margin: 0 0 14px; font-size: 16px;">Spam sign-ups ({{ $spam->count() }})</h3>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Phone</th>
                <th>Registered</th>
                <th>Moved by</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($spam as $acc)
                <tr>
                    <td>{{ $acc->name }}</td>
                    <td>{{ $acc->username }}</td>
                    <td>{{ $acc->phone }}</td>
                    <td>{{ $acc->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</td>
                    <td>{{ $acc->reviewer?->name ?? '-' }}</td>
                    <td style="text-align: center; white-space: nowrap;">
                        <form action="{{ route('spam.restore', $acc->id) }}" method="POST" style="display: inline; margin: 0;">
                            @csrf
                            <button type="submit" class="secondary-button">Restore</button>
                        </form>
                        <form action="{{ route('spam.destroy', $acc->id) }}" method="POST" style="display: inline; margin: 0;"
                              onsubmit="return confirm('Delete this sign-up for good?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-button">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #737373;">No spam.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
