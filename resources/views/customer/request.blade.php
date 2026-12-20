@extends('layouts.app')

@section('title', 'Apply for Repair')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Apply for Repair</h1>
    <p>Tell us about your device. The shop will review and approve your application.</p>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('my-repairs.request.submit') }}" novalidate>
        @csrf

        <div class="form-group">
            <label>Device</label>
            <input type="text" name="device_type" value="{{ old('device_type') }}" maxlength="255" required>
            @error('device_type') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="{{ old('brand') }}" maxlength="255" required>
            @error('brand') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Model</label>
            <input type="text" name="model" value="{{ old('model') }}" maxlength="255" required>
            @error('model') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Type of Service</label>
            <select name="service_type" required>
                <option value="" disabled {{ old('service_type') ? '' : 'selected' }}></option>
                @foreach (['Upgrade', 'Repair', 'Cleaning'] as $type)
                    <option value="{{ $type }}" {{ old('service_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('service_type') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Problem Description</label>
            <textarea name="problem_description" rows="4" required>{{ old('problem_description') }}</textarea>
            @error('problem_description') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button type="submit" class="primary-button pc-button">Submit Application</button>
            <a href="{{ route('my-repairs') }}" class="secondary-button pc-button">Cancel</a>
        </div>
    </form>
</div>

@endsection
