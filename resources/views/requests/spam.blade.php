@extends('layouts.app')

@section('title', 'Spam')

@section('content')

<div class="page-heading">
    <h1>Spam</h1>
    <p>Sign-ups moved to spam. They cannot log in. Restore one to verify it again, or delete it for good.</p>
</div>

<div class="card list-page">
    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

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
