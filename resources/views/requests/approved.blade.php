@extends('layouts.app')

@section('title', 'Approved Requests')

@section('content')

<div class="page-heading">
    <h1>Approved Requests</h1>
    <p>Repair requests that were approved. Assign a repairman to each device.</p>
</div>

@if (session('success'))
    <div class="success-message">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="error-message">{{ session('error') }}</div>
@endif
@error('repairman_id')
    <div class="error-message">{{ $message }}</div>
@enderror

<div class="card" style="margin-bottom: 24px;">
    <h3 style="margin-top: 0;">Approved requests ({{ $approved->count() }})</h3>
    <p style="margin: 0 0 8px; font-size: 13px; color: #64748b;">Assign a repairman to each approved device. You can also change the repairman here.</p>

    @forelse ($approved as $req)
        @php $assigned = $req->repair?->repairman; @endphp
        <div style="padding: 16px 0; border-top: 1px solid #f1f5f9;">
            <div style="display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                <div>
                    <strong>Repair #{{ $req->repair_id }} &middot; {{ $req->brand }} {{ $req->model }}</strong>
                    <span style="color:#94a3b8;">({{ $req->device_type }})</span>
                </div>
                <span style="height: fit-content; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: {{ $assigned ? '#dcfce7' : '#fef3c7' }}; color: {{ $assigned ? '#15803d' : '#b45309' }};">
                    {{ $assigned ? 'Assigned to ' . $assigned->name : 'Needs repairman' }}
                </span>
            </div>

            <div style="font-size: 13px; color: #475569; margin-top: 6px;">{{ $req->problem_description }}</div>
            <div style="font-size: 12px; color: #94a3b8; margin-top: 6px;">
                {{ $req->customer?->first_name }} {{ $req->customer?->last_name }} &middot; {{ $req->customer?->phone }}
                @if ($req->repair) &middot; Status: {{ $req->repair->status }} @endif
                &middot; Approved by {{ $req->reviewer?->name ?? 'Unknown' }}
                @if ($req->reviewed_at) on {{ $req->reviewed_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }} @endif
            </div>

            @if ($repairmen->isEmpty())
                <p style="margin: 12px 0 0; font-size: 13px; color: #b45309;">No repairman available. Ask the admin to create a repairman account.</p>
            @else
                <form method="POST" action="{{ route('requests.assign', $req->id) }}" class="rp-form">
                    @csrf
                    <div class="rp" data-current="{{ $req->repair?->repairman_id }}">
                        <button type="button" class="rp-btn">
                            <span class="rp-label">Select repairman...</span>
                            <span class="rp-caret">&#9662;</span>
                        </button>
                        <input type="hidden" name="repairman_id" value="{{ $req->repair?->repairman_id }}">

                        <div class="rp-menu" hidden>
                            <input type="text" class="rp-search" placeholder="Search repairman" autocomplete="off">
                            <ul class="rp-list"></ul>
                        </div>
                    </div>

                    <button type="submit" class="primary-button pc-button rp-submit" disabled>
                        {{ $assigned ? 'Change' : 'Assign' }}
                    </button>
                </form>
            @endif
        </div>
    @empty
        <p style="color: #64748b; font-size: 14px;">No approved requests yet.</p>
    @endforelse
</div>

@endsection

@push('styles')
<style>
    .rp-form { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 12px; align-items: flex-start; }
    .rp { position: relative; width: 320px; max-width: 100%; }
    .rp-btn { width: 100%; height: 42px; padding: 0 12px; display: flex; align-items: center; justify-content: space-between; gap: 8px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #1e293b; cursor: pointer; text-align: left; transition: border-color .2s, box-shadow .2s; }
    .rp-btn:hover, .rp.open .rp-btn { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .1); }
    .rp-btn .rp-label { display: flex; align-items: center; gap: 10px; min-width: 0; color: #94a3b8; }
    .rp-btn.has-value .rp-label { color: #1e293b; font-weight: 600; }
    .rp-caret { color: #64748b; }
    .rp-menu { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + 6px); background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 12px 28px rgba(15, 23, 42, .14); padding: 8px; }
    .rp-search { width: 100%; height: 36px; padding: 0 10px; margin-bottom: 6px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; outline: none; }
    .rp-search:focus { border-color: #2563eb; }
    .rp-list { list-style: none; margin: 0; padding: 0; max-height: 240px; overflow-y: auto; }
    .rp-item { display: flex; align-items: center; gap: 10px; padding: 8px; border-radius: 8px; cursor: pointer; }
    .rp-item:hover, .rp-item.active { background: #eff6ff; }
    .rp-item.selected { background: #dbeafe; }
    .rp-avatar { width: 30px; height: 30px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #fef3c7; color: #b45309; font-size: 12px; font-weight: 700; }
    .rp-name { flex: 1; min-width: 0; font-size: 13px; font-weight: 600; color: #0f172a; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .rp-chip { flex-shrink: 0; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; }
    .rp-chip.free { background: #dcfce7; color: #15803d; }
    .rp-chip.some { background: #dbeafe; color: #1d4ed8; }
    .rp-chip.busy { background: #fee2e2; color: #b91c1c; }
    .rp-empty { padding: 12px; text-align: center; color: #94a3b8; font-size: 13px; }
    .rp-submit { height: 42px; padding: 0 20px; }
    .rp-submit:disabled { opacity: .5; cursor: not-allowed; }
</style>
@endpush

@push('scripts')
<script>
    const REPAIRMEN = @json($repairmen->map(fn ($m) => ['id' => $m->id, 'name' => $m->name, 'jobs' => (int) $m->active_jobs])->values());

    function chipFor(jobs) {
        if (jobs === 0) return ['free', 'Available'];
        if (jobs <= 3) return ['some', jobs + (jobs === 1 ? ' active job' : ' active jobs')];
        return ['busy', 'Busy: ' + jobs + ' jobs'];
    }

    function rowHtml(m) {
        const chip = chipFor(m.jobs);
        const row = document.createElement('div');
        const avatar = document.createElement('span');
        avatar.className = 'rp-avatar';
        avatar.textContent = m.name.trim().charAt(0).toUpperCase();
        const name = document.createElement('span');
        name.className = 'rp-name';
        name.textContent = m.name;
        const badge = document.createElement('span');
        badge.className = 'rp-chip ' + chip[0];
        badge.textContent = chip[1];
        return [avatar, name, badge];
    }

    document.querySelectorAll('.rp').forEach(function (box) {
        const btn = box.querySelector('.rp-btn');
        const label = box.querySelector('.rp-label');
        const hidden = box.querySelector('input[type=hidden]');
        const menu = box.querySelector('.rp-menu');
        const search = box.querySelector('.rp-search');
        const list = box.querySelector('.rp-list');
        const submit = box.closest('form').querySelector('.rp-submit');
        const current = box.dataset.current || '';

        function refreshSubmit() {
            submit.disabled = !hidden.value || hidden.value === current;
        }

        function showSelected() {
            const m = REPAIRMEN.find(function (x) { return String(x.id) === String(hidden.value); });
            label.innerHTML = '';
            if (m) {
                rowHtml(m).forEach(function (el) { label.appendChild(el); });
                btn.classList.add('has-value');
            } else {
                label.textContent = 'Select repairman...';
                btn.classList.remove('has-value');
            }
        }

        function render() {
            const q = search.value.trim().toLowerCase();
            const found = REPAIRMEN.filter(function (m) { return m.name.toLowerCase().includes(q); });
            list.innerHTML = '';

            if (!found.length) {
                list.innerHTML = '<li class="rp-empty">No repairman found</li>';
                return;
            }

            found.forEach(function (m) {
                const li = document.createElement('li');
                li.className = 'rp-item' + (String(m.id) === String(hidden.value) ? ' selected' : '');
                rowHtml(m).forEach(function (el) { li.appendChild(el); });
                li.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    hidden.value = m.id;
                    showSelected();
                    refreshSubmit();
                    close();
                });
                list.appendChild(li);
            });
        }

        function open() {
            document.querySelectorAll('.rp.open').forEach(function (o) { if (o !== box) o.classList.remove('open'), o.querySelector('.rp-menu').hidden = true; });
            box.classList.add('open');
            menu.hidden = false;
            search.value = '';
            render();
            search.focus();
        }

        function close() {
            box.classList.remove('open');
            menu.hidden = true;
        }

        btn.addEventListener('click', function () { menu.hidden ? open() : close(); });
        search.addEventListener('input', render);
        search.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { close(); btn.focus(); }
            if (e.key === 'Enter') { e.preventDefault(); const first = list.querySelector('.rp-item'); if (first) first.dispatchEvent(new MouseEvent('mousedown')); }
        });
        document.addEventListener('click', function (e) { if (!box.contains(e.target)) close(); });

        showSelected();
        refreshSubmit();
    });
</script>
@endpush
