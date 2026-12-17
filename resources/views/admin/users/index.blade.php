@extends('layouts.app')

@section('title', 'User Management')

@section('content')

<div class="page-heading" style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
    <div>
        <h1>User Management</h1>
        <p>Create and manage accounts for admins, staff, repairmen and customers.</p>
    </div>
</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="error-message">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email"
               style="flex: 1; min-width: 200px; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px;">

        <select name="role" style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13px; background: #fff;">
            <option value="">All roles</option>
            @foreach ($roles as $r)
                <option value="{{ $r }}" {{ request('role') == $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
            @endforeach
        </select>

        <button type="submit" class="primary-button pc-button" style="height: 40px; padding: 0 18px;">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="secondary-button pc-button" style="height: 40px; display: inline-flex; align-items: center; padding: 0 18px;">Reset</a>
    </form>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
                <tr style="text-align: left; color: #64748b; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Email</th>
                    <th style="padding: 10px;">Role</th>
                    <th style="padding: 10px;">Status</th>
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
                        <td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
