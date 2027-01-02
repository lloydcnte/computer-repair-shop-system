@extends('layouts.app')

@section('title', 'User Management')

@push('styles')
<style>
    @media (max-width: 700px) {
        .table-scroll > table.stack { min-width: 0; }
        table.stack thead { display: none; }
        table.stack, table.stack tbody, table.stack tr, table.stack td { display: block; width: 100%; }
        table.stack tr { margin-bottom: 12px; padding: 6px 12px; border: 1px solid #e5e5e5; border-radius: 10px; background: #fff; }
        table.stack td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 9px 0 !important; border-bottom: 1px solid #f5f5f5; text-align: right !important; white-space: normal !important; }
        table.stack td:last-child { border-bottom: none; }
        table.stack td::before { content: attr(data-label); flex-shrink: 0; color: #737373; font-size: 12px; text-align: left; }
        table.stack td[colspan] { display: block; text-align: center !important; }
        table.stack td[colspan]::before { content: none; }
        table.stack td.actions-cell { display: block; text-align: left !important; }
        table.stack td.actions-cell::before { display: block; margin-bottom: 8px; }
        table.stack td.actions-cell > div { display: flex !important; flex-wrap: wrap; gap: 8px; }
        table.stack td form input[type=number] { width: 120px !important; }
    }
</style>
@endpush

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
    <div>
        <h1>User Management</h1>
    </div>
    <a href="{{ route('admin.users.create') }}" class="primary-button pc-button">+ Add Staff / Repairman</a>
</div>

@if ($inactive > 0)
    <p style="margin: -8px 0 20px; font-size: 13px; color: #b91c1c;">
        {{ $inactive }} deactivated {{ $inactive == 1 ? 'account' : 'accounts' }}
    </p>
@endif

<div class="card">

    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif
    @if (session('temp_password'))
        @php $tp = session('temp_password'); @endphp
        <div style="padding: 16px; margin-bottom: 20px; background: #fafafa; border: 1px solid #d4d4d4; border-radius: 8px; font-size: 13px; color: #404040;">
            Temporary password for <strong>{{ $tp['name'] }}</strong> (username: <strong>{{ $tp['username'] }}</strong>):<br>
            <code style="display: inline-block; margin: 8px 0; padding: 6px 12px; background: #fff; border: 1px solid #d4d4d4; border-radius: 6px; font-size: 16px; letter-spacing: 1px; user-select: all;">{{ $tp['password'] }}</code><br>
            Copy it now and give it to the user. It will not be shown again.
        </div>
    @endif

    @if (session('error'))
        <div class="error-message">{{ session('error') }}</div>
    @endif

    <p style="margin: 0 0 14px; font-size: 13px; color: #737373;">Right-click a user (or press and hold on a phone) to open their account, Edit, Reset Password or Delete. Customers can be opened or deleted.</p>

    @php
        $tabs = ['' => 'All', 'staff' => 'Staff', 'repairman' => 'Repairmen', 'customer' => 'Customers'];
        $salaryTab = request('tab') === 'salary';
        $current = request('role', '');
    @endphp
    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.users.index', array_filter(['role' => $key, 'search' => request('search')])) }}"
               style="padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none;
                      {{ ! $salaryTab && $current === $key ? 'background: #262626; color: #fff;' : 'background: #f5f5f5; color: #525252;' }}">
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('admin.users.index', ['tab' => 'salary']) }}"
           style="padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none;
                  {{ $salaryTab ? 'background: #262626; color: #fff;' : 'background: #f5f5f5; color: #525252;' }}">
            Salary
        </a>
    </div>

    @if ($salaryTab)
        <div style="overflow-x: auto;">
            <table class="stack" style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="text-align: left; color: #737373; border-bottom: 1px solid #e5e5e5;">
                        <th class="name-col" style="padding: 10px; text-align: left;">Name</th>
                        <th style="padding: 10px;">Role</th>
                        <th style="padding: 10px;">Monthly Salary (&#8369;)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($salaryUsers as $u)
                        <tr style="border-bottom: 1px solid #f5f5f5;">
                            <td data-label="Name" class="name-col" style="padding: 10px; text-align: left;"><span style="display: flex; align-items: center; gap: 12px;">@include('partials.user-avatar')<span>{{ $u->name }}</span></span></td>
                            <td data-label="Role" style="padding: 10px;">{{ $u->roleLabel() }}</td>
                            <td data-label="Monthly Salary" style="padding: 10px;">
                                <form method="POST" action="{{ route('admin.users.salary', $u->id) }}" style="display: flex; gap: 8px; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="salary" step="0.01" min="0" value="{{ $u->salary }}" placeholder="0.00"
                                           style="width: 160px; height: 36px; padding: 0 10px; border: 1px solid #d4d4d4; border-radius: 7px; font-size: 14px;">
                                    <button type="submit" class="primary-button pc-button" style="height: 36px; padding: 0 16px;">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding: 20px; text-align: center; color: #737373;">No staff or repairmen yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p style="margin-top: 18px; font-size: 15px; color: #171717;">
            Total monthly salary (active accounts): <strong>&#8369;{{ number_format($payroll, 2) }}</strong>
        </p>
    @else

    <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
        @if (request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or username"
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 7px; font-size: 13px;">
        <button type="submit" class="primary-button pc-button" style="height: 40px; padding: 0 18px;">Search</button>
    </form>

    <div style="overflow-x: auto;">
        <table class="stack" style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="text-align: left; color: #737373; border-bottom: 1px solid #e5e5e5;">
                    <th class="name-col" style="padding: 10px; text-align: left;">Name</th>
                    <th style="padding: 10px;">Username</th>
                    <th style="padding: 10px;">Role</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Last Login</th>
                    <th style="padding: 10px;">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    @php
                        $colors = ['admin' => '#7c3aed', 'staff' => '#262626', 'repairman' => '#404040', 'customer' => '#059669'];
                    @endphp
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td data-label="Name" class="name-col" style="padding: 10px; text-align: left;">
                            <span style="display: flex; align-items: center; gap: 12px;">
                                @include('partials.user-avatar')
                                <span>{{ $u->name }}@if ($u->id === Auth::id()) <span style="color:#a3a3a3;">(you)</span> @endif</span>
                            </span>
                        </td>
                        <td data-label="Username" style="padding: 10px;">{{ $u->username }}</td>
                        <td data-label="Role" style="padding: 10px;">
                            <span style="padding: 4px 10px; border-radius: 999px; background: #f5f5f5; color: {{ $colors[$u->role] ?? '#525252' }}; font-weight: 700; font-size: 12px;">
                                {{ $u->roleLabel() }}
                            </span>
                        </td>
                        <td data-label="Status" style="padding: 10px;">
                            <span style="padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12px; background: {{ $u->is_active ? '#dcfce7' : '#fee2e2' }}; color: {{ $u->is_active ? '#15803d' : '#b91c1c' }};">
                                {{ $u->is_active ? 'Active' : 'Deactivated' }}
                            </span>
                        </td>
                        <td data-label="Last Login" style="padding: 10px; color: #737373; white-space: nowrap;">
                            @if ($u->last_login_at)
                                <span title="{{ $u->last_login_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}">
                                    {{ $u->last_login_at->diffForHumans() }}
                                </span>
                            @else
                                <span style="color: #a3a3a3;">Never</span>
                            @endif
                        </td>
                        <td data-label="Created" style="padding: 10px; color: #737373;">{{ $u->created_at?->format('M d, Y') }}</td>
                        <td class="row-actions" style="display: none;">
                            <div style="display: inline-flex; gap: 8px; align-items: center;">
                                @if ($u->is_active)
                                    <form method="POST" action="{{ route('admin.users.impersonate', $u->id) }}" style="margin:0;">
                                        @csrf
                                        <button type="submit">Open account</button>
                                    </form>
                                @endif

                                @if ($u->role !== 'customer')
                                <a href="{{ route('admin.users.edit', $u->id) }}"
                                   style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;background:#262626;color:#fff;font-size:14px;border-radius:5px;text-decoration:none;">
                                    Edit
                                </a>

                                @if ($u->id !== Auth::id())
                                    @unless ($u->is_active)
                                    <form method="POST" action="{{ route('admin.users.toggle', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('{{ $u->is_active ? 'Deactivate this account? The user will no longer be able to log in.' : 'Activate this account?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;min-width:95px;height:34px;padding:0 10px;background:{{ $u->is_active ? '#525252' : '#16a34a' }};color:#fff;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                            {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    @endunless

                                    <form method="POST" action="{{ route('admin.users.reset', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('Reset the password of this user? A temporary password will be generated.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;min-width:120px;height:34px;padding:0 10px;background:#737373;color:#fff;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                            Reset Password
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;background:#ef4444;color:#fff;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                                @endif

                                @if ($u->role === 'customer')
                                    <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('Delete this customer account? All their repairs and requests will be deleted too. This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 20px; text-align: center; color: #737373;">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>

@include('partials.row-menu')

@endsection
