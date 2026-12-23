@extends('layouts.app')

@section('title', 'Archive')

@section('content')

<div class="page-heading">
    <h1>Archive</h1>
    <p>Archived repairs are kept here. Restore a repair to move it back to the Repairs list.</p>
</div>

<div class="card">
    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Device</th>
                <th>Problem</th>
                <th>Picked up</th>
                <th>Archived</th>
                <th style="text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($repairs as $repair)
                <tr>
                    <td>{{ $repair->id }}</td>
                    <td>{{ $repair->customer->first_name }} {{ $repair->customer->last_name }}</td>
                    <td>{{ $repair->brand }} {{ $repair->model }}</td>
                    <td>@if ($repair->service_type)<div style="font-weight: 600;">{{ $repair->service_type }}</div>@endif{{ $repair->problem_description }}</td>
                    <td>{{ $repair->picked_up_at ? $repair->picked_up_at->format('M d, Y') : '-' }}</td>
                    <td>{{ $repair->archived_at->timezone(config('app.timezone'))->format('M d, Y') }}</td>
                    <td style="text-align: center;">
                        <form action="{{ route('repairs.archive', $repair->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="secondary-button">Restore</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #737373;">No archived repairs.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
