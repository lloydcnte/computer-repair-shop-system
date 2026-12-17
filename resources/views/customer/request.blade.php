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
            <div class="combo" data-options='@json($deviceTypes)'>
                <input type="text" class="combo-input" placeholder="Search device type (e.g. La)" autocomplete="off"
                       value="{{ old('device_type') }}">
                <input type="hidden" name="device_type" id="device_type" value="{{ old('device_type') }}">
                <button type="button" class="combo-arrow" tabindex="-1" aria-label="Show options">&#9662;</button>
                <ul class="combo-list" hidden></ul>
            </div>
            @error('device_type') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group" id="other-device-group" style="{{ old('device_type') == 'Other' ? '' : 'display: none;' }}">
            <label>Specify Device</label>
            <input type="text" name="other_device" id="other_device" value="{{ old('other_device') }}" placeholder="Type your device">
            @error('other_device') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label>Brand</label>
            <div class="combo" data-options='@json($brands)'>
                <input type="text" class="combo-input" placeholder="Search brand (e.g. La)" autocomplete="off"
                       value="{{ old('brand') }}">
                <input type="hidden" name="brand" id="brand" value="{{ old('brand') }}">
                <button type="button" class="combo-arrow" tabindex="-1" aria-label="Show options">&#9662;</button>
                <ul class="combo-list" hidden></ul>
            </div>
            @error('brand') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
        </div>

        <div class="form-group" id="other-brand-group" style="{{ old('brand') == 'Other' ? '' : 'display: none;' }}">
            <label>Specify Brand</label>
            <input type="text" name="other_brand" id="other_brand" value="{{ old('other_brand') }}" placeholder="Type the brand">
            @error('other_brand') <p style="color: #dc2626; font-size: 13px;">{{ $message }}</p> @enderror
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

@push('styles')
<style>
    .combo { position: relative; }
    .combo-input { width: 100%; padding-right: 38px !important; cursor: pointer; }
    .combo-arrow { position: absolute; top: 0; right: 0; width: 40px; height: 100%; padding: 0; border: none; background: transparent; color: #64748b; font-size: 16px; cursor: pointer; }
    .combo-list { position: absolute; z-index: 20; left: 0; right: 0; top: calc(100% + 4px); max-height: 240px; overflow-y: auto; margin: 0; padding: 4px; list-style: none; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12); }
    .combo-list li { padding: 9px 12px; border-radius: 6px; font-size: 13px; color: #1e293b; cursor: pointer; }
    .combo-list li.active, .combo-list li:hover { background: #eff6ff; color: #1d4ed8; }
    .combo-list li.empty { color: #94a3b8; cursor: default; }
    .combo-list li.empty:hover { background: transparent; color: #94a3b8; }
    .combo-list mark { background: #dbeafe; color: inherit; border-radius: 2px; }
</style>
@endpush

@push('scripts')
<script>
    // Searchable dropdown: type to filter, click or press Enter to choose
    document.querySelectorAll('.combo').forEach(function (box) {
        const options = JSON.parse(box.dataset.options);
        const input = box.querySelector('.combo-input');
        const hidden = box.querySelector('input[type=hidden]');
        const list = box.querySelector('.combo-list');
        let active = -1;
        let shown = [];

        function escapeHtml(t) {
            return t.replace(/[&<>"']/g, function (c) {
                return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
            });
        }

        function matches(q) {
            q = q.trim().toLowerCase();
            if (!q) return options.slice();
            const starts = options.filter(function (o) { return o.toLowerCase().startsWith(q); });
            const contains = options.filter(function (o) {
                const l = o.toLowerCase();
                return !l.startsWith(q) && l.includes(q);
            });
            const result = starts.concat(contains);
            // keep "Other" available as a fallback
            if (options.includes('Other') && !result.includes('Other')) result.push('Other');
            return result;
        }

        function render(showAll) {
            // when something is already chosen, show the whole list again
            const q = showAll ? '' : input.value.trim();
            shown = matches(q);
            active = shown.length ? 0 : -1;
            list.innerHTML = '';

            if (!shown.length) {
                list.innerHTML = '<li class="empty">No results</li>';
            }

            shown.forEach(function (o, i) {
                const li = document.createElement('li');
                const idx = q ? o.toLowerCase().indexOf(q.toLowerCase()) : -1;
                li.innerHTML = idx >= 0
                    ? escapeHtml(o.slice(0, idx)) + '<mark>' + escapeHtml(o.slice(idx, idx + q.length)) + '</mark>' + escapeHtml(o.slice(idx + q.length))
                    : escapeHtml(o);
                if (i === active) li.classList.add('active');
                li.addEventListener('mousedown', function (e) { e.preventDefault(); choose(o); });
                list.appendChild(li);
            });

            list.hidden = false;
        }

        function choose(value) {
            input.value = value;
            hidden.value = value;
            input.setCustomValidity('');
            list.hidden = true;
            hidden.dispatchEvent(new Event('change', {bubbles: true}));
        }

        function highlight(i) {
            const items = list.querySelectorAll('li:not(.empty)');
            if (!items.length) return;
            active = (i + items.length) % items.length;
            items.forEach(function (li, n) { li.classList.toggle('active', n === active); });
            items[active].scrollIntoView({block: 'nearest'});
        }

        input.addEventListener('focus', function () { render(!!hidden.value); });
        input.addEventListener('click', function () { if (list.hidden) render(!!hidden.value); });
        box.querySelector('.combo-arrow').addEventListener('mousedown', function (e) {
            e.preventDefault();
            if (list.hidden) { input.focus(); render(!!hidden.value); }
            else { list.hidden = true; }
        });
        input.addEventListener('input', function () {
            hidden.value = '';
            hidden.dispatchEvent(new Event('change', {bubbles: true}));
            render();
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown') { e.preventDefault(); if (list.hidden) render(!!hidden.value); else highlight(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(active - 1); }
            else if (e.key === 'Enter' && !list.hidden && shown.length) { e.preventDefault(); choose(shown[active]); }
            else if (e.key === 'Escape') { list.hidden = true; }
        });

        input.addEventListener('blur', function () {
            list.hidden = true;
            // typed text that exactly matches an option counts as chosen
            const exact = options.find(function (o) { return o.toLowerCase() === input.value.trim().toLowerCase(); });
            if (exact) { choose(exact); }
            else if (!hidden.value) { input.value = ''; }
        });

        // make sure something was chosen from the list before sending
        box.closest('form').addEventListener('submit', function (e) {
            if (!hidden.value) {
                e.preventDefault();
                input.setCustomValidity('Please choose from the list.');
                input.reportValidity();
            }
        });
    });

    function bindOther(name, groupId, inputId) {
        const hidden = document.getElementById(name);
        const group = document.getElementById(groupId);
        const input = document.getElementById(inputId);

        function toggle() {
            const isOther = hidden.value === 'Other';
            group.style.display = isOther ? '' : 'none';
            input.required = isOther;
        }

        hidden.addEventListener('change', toggle);
        toggle();
    }

    bindOther('device_type', 'other-device-group', 'other_device');
    bindOther('brand', 'other-brand-group', 'other_brand');
</script>
@endpush
