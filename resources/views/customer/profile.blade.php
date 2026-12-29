@extends('layouts.app')

@section('title', 'My Details')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>{{ $customer ? 'Update My Details' : 'Register Customer' }}</h1>
    <p>Your repairs are linked to your account.</p>
</div>

<div class="card form-card">

    @if (session('error'))
        <div class="error-message">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('my-repairs.profile.save') }}" novalidate>
        @csrf

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $customer->first_name ?? '') }}" required>
            @error('first_name') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" value="{{ old('last_name', $customer->last_name ?? '') }}" required>
            @error('last_name') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" inputmode="numeric" pattern="[0-9]{11}" maxlength="11" minlength="11" title="Phone number must be exactly 11 digits" oninput="this.value=this.value.replace(/[^0-9]/g,'')" value="{{ old('phone', $customer->phone ?? '') }}" required>
            @error('phone') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        @if ($customer?->code)
            <div class="form-group">
                <label>Customer ID</label>
                <input type="text" value="{{ $customer->code }}" disabled>
            </div>
        @endif

        <div class="form-group">
            <label>Username</label>
            <input type="text" value="{{ Auth::user()->username }}" disabled>
        </div>

        <div class="form-group">
            <label>Address (Optional)</label>
            <textarea name="address" rows="3">{{ old('address', $customer->address ?? '') }}</textarea>
            @error('address') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button type="submit" class="primary-button pc-button">Save Details</button>
            <a href="{{ route('my-repairs') }}" class="secondary-button pc-button">Cancel</a>
        </div>
    </form>
</div>

@endsection
