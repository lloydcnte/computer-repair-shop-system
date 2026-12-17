@extends('layouts.app')

@section('title', 'Request Repair')

@section('content')

<div class="page-heading" style="text-align: center;">
    <h1>Request a Repair</h1>
    <p>Tell us about your device. The shop will review and approve your request.</p>
</div>

<div class="card form-card">
    <form method="POST" action="{{ route('my-repairs.request.submit') }}" novalidate>
        @csrf

        <div class="form-group">
            <label>Device Type</label>
            <select name="device_type" id="device_type" required>
                <option value="" disabled {{ old('device_type') ? '' : 'selected' }}>Select device type</option>
                @foreach ($deviceTypes as $type)
                    <option value="{{ $type }}" {{ old('device_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('device_type') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group" id="other-device-group" style="{{ old('device_type') == 'Other' ? '' : 'display: none;' }}">
            <label>Specify Device</label>
            <input type="text" name="other_device" id="other_device" value="{{ old('other_device') }}" placeholder="Type your device">
            @error('other_device') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Example: ASUS, Acer, HP" required>
            @error('brand') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Model (Optional)</label>
            <input type="text" name="model" value="{{ old('model') }}">
            @error('model') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Problem Description</label>
            <textarea name="problem_description" rows="4" required>{{ old('problem_description') }}</textarea>
            @error('problem_description') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 25px;">
            <button type="submit" class="primary-button pc-button">Send Request</button>
            <a href="{{ route('my-repairs') }}" class="secondary-button pc-button">Cancel</a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
    const deviceSelect = document.getElementById('device_type');
    const otherGroup = document.getElementById('other-device-group');
    const otherInput = document.getElementById('other_device');

    function toggleOtherDevice() {
        const isOther = deviceSelect.value === 'Other';
        otherGroup.style.display = isOther ? '' : 'none';
        otherInput.required = isOther;
    }

    deviceSelect.addEventListener('change', toggleOtherDevice);
    toggleOtherDevice();
</script>
@endpush
