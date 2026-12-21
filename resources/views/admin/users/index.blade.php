@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
    <div>
        <h1>User Management</h1>
    </div>
    <a href="{{ route('admin.users.create') }}" class="primary-button pc-button">+ Add Staff / Repairman</a>
</div>

<style>
    .user-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
    .user-stat { display: block; padding: 18px 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; transition: transform .2s, border-color .2s, box-shadow .2s; }
    .user-stat:hover, .user-stat.active { transform: translateY(-2px); border-color: #2563eb; box-shadow: 0 8px 20px rgba(37, 99, 235, 0.1); }
    .user-stat .num { font-size: 30px; font-weight: 700; color: #0f172a; }
    .user-stat .lbl { margin-top: 4px; font-size: 13px; font-weight: 600; }
    @media (max-width: 800px) { .user-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>

@php
    $statColors = ['staff' => '#2563eb', 'repairman' => '#d97706'];
    $statLabels = ['staff' => 'Staff', 'repairman' => 'Repairmen'];
@endphp

<div class="user-stats">
    @foreach ($statLabels as $key => $label)
        <a href="{{ route('admin.users.index', ['role' => $key]) }}"
           class="user-stat {{ request('role') == $key ? 'active' : '' }}">
            <div class="num">{{ $counts[$key] ?? 0 }}</div>
            <div class="lbl" style="color: {{ $statColors[$key] }};">{{ $label }}</div>
        </a>
    @endforeach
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
        <div style="padding: 16px; margin-bottom: 20px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; font-size: 13px; color: #78350f;">
            Temporary password for <strong>{{ $tp['name'] }}</strong> ({{ $tp['email'] }}):<br>
            <code style="display: inline-block; margin: 8px 0; padding: 6px 12px; background: #fff; border: 1px solid #fde68a; border-radius: 6px; font-size: 16px; letter-spacing: 1px; user-select: all;">{{ $tp['password'] }}</code><br>
            Copy it now and give it to the user. It will not be shown again.
        </div>
    @endif

    @if (session('error'))
        <div class="error-message">{{ session('error') }}</div>
    @endif

    @php
        $tabs = ['' => 'All', 'staff' => 'Staff', 'repairman' => 'Repairmen'];
        $salaryTab = request('tab') === 'salary';
        $current = request('role', '');
    @endphp
    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px;">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('admin.users.index', array_filter(['role' => $key, 'search' => request('search')])) }}"
               style="padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none;
                      {{ ! $salaryTab && $current === $key ? 'background: #2563eb; color: #fff;' : 'background: #f1f5f9; color: #475569;' }}">
                {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('admin.users.index', ['tab' => 'salary']) }}"
           style="padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 600; text-decoration: none;
                  {{ $salaryTab ? 'background: #2563eb; color: #fff;' : 'background: #f1f5f9; color: #475569;' }}">
            Salary
        </a>
    </div>

    @if ($salaryTab)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0;">
                        <th style="padding: 10px;">Name</th>
                        <th style="padding: 10px;">Role</th>
                        <th style="padding: 10px;">Monthly Salary (&#8369;)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($salaryUsers as $u)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 10px;">{{ $u->name }}</td>
                            <td style="padding: 10px;">{{ ucfirst($u->role) }}</td>
                            <td style="padding: 10px;">
                                <form method="POST" action="{{ route('admin.users.salary', $u->id) }}" style="display: flex; gap: 8px; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="salary" step="0.01" min="0" value="{{ $u->salary }}" placeholder="0.00"
                                           style="width: 160px; height: 36px; padding: 0 10px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px;">
                                    <button type="submit" class="primary-button pc-button" style="height: 36px; padding: 0 16px;">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="padding: 20px; text-align: center; color: #64748b;">No staff or repairmen yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p style="margin-top: 18px; font-size: 15px; color: #0f172a;">
            Total monthly salary (active accounts): <strong>&#8369;{{ number_format($payroll, 2) }}</strong>
        </p>
    @else

    <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
        @if (request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email"
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">
        <button type="submit" class="primary-button pc-button" style="height: 40px; padding: 0 18px;">Search</button>
    </form>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Email</th>
                    <th style="padding: 10px;">Role</th>
                    <th style="padding: 10px;">Status</th>
                    <th style="padding: 10px;">Last Login</th>
                    <th style="padding: 10px;">Created</th>
                    <th style="padding: 10px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    @php
                        $colors = ['admin' => '#7c3aed', 'staff' => '#2563eb', 'repairman' => '#d97706', 'customer' => '#059669'];
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 10px;">
                            {{ $u->name }}
                            @if ($u->id === Auth::id()) <span style="color:#94a3b8;">(you)</span> @endif
                        </td>
                        <td style="padding: 10px;">{{ $u->email }}</td>
                        <td style="padding: 10px;">
                            <span style="padding: 4px 10px; border-radius: 999px; background: #f1f5f9; color: {{ $colors[$u->role] ?? '#475569' }}; font-weight: 700; font-size: 12px;">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td style="padding: 10px;">
                            <span style="padding: 4px 10px; border-radius: 999px; font-weight: 700; font-size: 12px; background: {{ $u->is_active ? '#dcfce7' : '#fee2e2' }}; color: {{ $u->is_active ? '#15803d' : '#b91c1c' }};">
                                {{ $u->is_active ? 'Active' : 'Deactivated' }}
                            </span>
                        </td>
                        <td style="padding: 10px; color: #64748b; white-space: nowrap;">
                            @if ($u->last_login_at)
                                <span title="{{ $u->last_login_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}">
                                    {{ $u->last_login_at->diffForHumans() }}
                                </span>
                            @else
                                <span style="color: #94a3b8;">Never</span>
                            @endif
                        </td>
                        <td style="padding: 10px; color: #64748b;">{{ $u->created_at?->format('M d, Y') }}</td>
                        <td style="padding: 10px; text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; gap: 8px; align-items: center;">
                                <a href="{{ route('admin.users.edit', $u->id) }}"
                                   style="display:inline-flex;align-items:center;justify-content:center;width:65px;height:34px;background:#2563eb;color:#fff;font-size:14px;border-radius:5px;text-decoration:none;">
                                    Edit
                                </a>

                                @if ($u->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.users.toggle', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('{{ $u->is_active ? 'Deactivate this account? The user will no longer be able to log in.' : 'Activate this account?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;min-width:95px;height:34px;padding:0 10px;background:{{ $u->is_active ? '#f59e0b' : '#16a34a' }};color:#fff;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
                                            {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.users.reset', $u->id) }}" style="margin:0;"
                                          onsubmit="return confirm('Reset the password of this user? A temporary password will be generated.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="display:inline-flex;align-items:center;justify-content:center;min-width:120px;height:34px;padding:0 10px;background:#64748b;color:#fff;font-size:14px;border:none;border-radius:5px;cursor:pointer;">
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
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection
