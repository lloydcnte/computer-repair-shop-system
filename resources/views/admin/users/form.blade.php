@extends('layouts.app')

@section('title', $user ? 'Edit User' : 'Add User')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>{{ $user ? 'Edit User' : 'Add New User' }}</h1>
    <p>{{ $user ? 'Update the account details. Leave the password blank to keep it.' : 'Create a new account and choose its role.' }}</p>
</div>

<div class="card form-card">

    <form method="POST"
          action="{{ $user ? route('admin.users.update', $user->id) : route('admin.users.store') }}"
          novalidate>
        @csrf
        @if ($user) @method('PUT') @endif

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
            @error('name') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            @error('email') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" required {{ $user && $user->id === Auth::id() ? 'disabled' : '' }}>
                @foreach ($roles as $r)
                    <option value="{{ $r }}" {{ old('role', $user->role ?? 'staff') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            {{-- disabled selects are not submitted, so send the current role for yourself --}}
            @if ($user && $user->id === Auth::id())
                <input type="hidden" name="role" value="{{ $user->role }}">
                <p style="color: #64748b; font-size: 12px;">You cannot change your own role.</p>
            @endif
            @error('role') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Monthly Salary (&#8369;)</label>
            <input type="number" name="salary" step="0.01" min="0" value="{{ old('salary', $user->salary ?? '') }}">
            @error('salary') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>{{ $user ? 'New Password (optional)' : 'Password' }}</label>
            <input type="password" name="password" autocomplete="new-password" placeholder="At least 8 characters" {{ $user ? '' : 'required' }}>
            @error('password') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" autocomplete="new-password" {{ $user ? '' : 'required' }}>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button type="submit" class="primary-button pc-button">{{ $user ? 'Save Changes' : 'Create User' }}</button>
            <a href="{{ route('admin.users.index') }}" class="secondary-button pc-button">Cancel</a>
        </div>
    </form>
</div>

@endsection
