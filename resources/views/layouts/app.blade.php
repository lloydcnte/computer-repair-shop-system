<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PCService') | PCService</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fafafa;
            color: #262626;
        }

        /* Top Header */
        .top-header {
            background: #ffffff;
            border-bottom: 1px solid #e5e5e5;
            padding: 17px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background: #262626;
            color: white;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
            font-weight: bold;
        }

        .brand-name {
            font-size: 25px;
            font-weight: bold;
            color: #171717;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            margin-top: 3px;
            font-size: 12px;
            color: #a3a3a3;
            letter-spacing: 0.5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .staff-name {
            font-size: 13px;
            color: #525252;
        }

        .user-menu { position: relative; }
        .user-avatar {
            width: 46px; height: 46px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: #262626; color: #fff; font-weight: 700; font-size: 19px;
            cursor: pointer; list-style: none; user-select: none;
        }
        .user-avatar::-webkit-details-marker { display: none; }
        .user-dropdown {
            position: absolute; right: 0; top: 54px; z-index: 50; min-width: 180px;
            padding: 14px; background: #fff; border: 1px solid #e5e5e5;
            border-radius: 10px;
        }
        .user-dropdown-name { font-size: 16px; font-weight: 700; color: #171717; }
        .user-dropdown-role { margin-bottom: 12px; font-size: 14px; color: #737373; }
        .user-dropdown .logout-button { width: 100%; }

        .logout-button {
            padding: 9px 16px;
            border: 1px solid #fecaca;
            border-radius: 7px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #fee2e2;
        }

        /* Navigation */
        .navigation-wrapper {
            background: #ffffff;
            border-bottom: 1px solid #e5e5e5;
            padding: 0 40px;
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
        }

        .nav-link {
            display: block;
            padding: 19px 18px;
            color: #737373;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: 0.2s;
        }

        .nav-link:hover {
            color: #262626;
            background: #fafafa;
        }

        .nav-link.active {
            color: #262626;
            border-bottom-color: #262626;
        }

        /* Main Content */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 35px 40px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            margin: 0 0 8px;
            font-size: 25px;
            color: #171717;
        }

        .page-heading p {
            margin: 0;
            color: #737373;
            font-size: 14px;
        }

        /* Shared Cards */
        .card {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 11px;
            padding: 22px;
        }

        /* Customer Form Width */
        .card.form-card {
            width: 100%;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            padding: 28px;
            box-sizing: border-box;
        }

        /* Shared Buttons */
        .primary-button {
            display: inline-block;
            padding: 11px 17px;
            background: #262626;
            color: #ffffff;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .primary-button:hover {
            background: #000000;
        }

        .secondary-button {
            display: inline-block;
            padding: 11px 17px;
            background: #f5f5f5;
            color: #404040;
            border: 1px solid #d4d4d4;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .secondary-button:hover {
            background: #e5e5e5;
        }

        .danger-button {
            display: inline-block;
            padding: 11px 17px;
            background: #fff;
            color: #dc2626;
            border: 1px solid #fecaca;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .danger-button:hover { background: #fef2f2; }

        /* Flat status badges */
        .nav-count { display:inline-block; min-width:20px; padding:1px 6px; margin-left:6px; border-radius:999px; background:#16a34a; color:#fff; font-size:12px; font-weight:700; text-align:center; }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #f5f5f5;
            color: #525252;
        }
        .badge-warn { background: #f5f5f5; color: #404040; }
        .badge-info { background: #e5e5e5; color: #000000; }
        .badge-ok { background: #dcfce7; color: #15803d; }
        .badge-bad { background: #fee2e2; color: #b91c1c; }

        .table-scroll { overflow-x: auto; }
        .table-scroll > table { min-width: 720px; }

        /* PCService Button Animations */
        .pc-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease,
                        background-color 0.2s ease;
            cursor: pointer;
        }

        .pc-button:hover { background-color: #000000; }
        .pc-button:active { opacity: .85; }

        /* Reports Card Hover Animation */
        .hover-card {
            display: block;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-card:hover { border-color: #d4d4d4; }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th {
            background: #fafafa;
            color: #737373;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #e5e5e5;
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f5f5f5;
            font-size: 13px;
            color: #404040;
            overflow-wrap: anywhere;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* Staff list pages share one size */
        .list-page input[type=text], .list-page select { font-size: 15px; height: 44px; padding: 0 12px; border: 1px solid #d4d4d4; border-radius: 6px; }
        .list-page .pc-button { font-size: 15px; }
        .list-page .showing { font-size: 15px; color: #737373; margin-bottom: 12px; }
        .list-page table th { font-size: 14px; padding: 14px 12px; }
        .list-page table td { font-size: 15px; padding: 16px 12px; }

        /* Forms */
        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #404040;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d4d4d4;
            border-radius: 7px;
            outline: none;
            font-family: Arial, sans-serif;
            font-size: 13px;
            background: #ffffff;
            color: #262626;
            transition: 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #262626;
        }

        /* Alerts */
        .success-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            background: #f0fdf4;
            color: #15803d;
            font-size: 13px;
        }

        .error-message {
            padding: 13px 16px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
        }

        /* Footer */
        .app-footer {
            padding: 22px 40px;
            text-align: center;
            color: #a3a3a3;
            font-size: 12px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 700px) {
            .table-scroll > table.stack { min-width: 0; }
            table.stack thead { display: none; }
            table.stack, table.stack tbody, table.stack tr, table.stack td { display: block; width: 100%; }
            table.stack tr { margin-bottom: 12px; padding: 6px 12px; border: 1px solid #e5e5e5; border-radius: 10px; background: #fff; }
            table.stack td { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 9px 0 !important; border-bottom: 1px solid #f5f5f5 !important; text-align: right !important; white-space: normal !important; }
            table.stack td:last-child { border-bottom: none !important; }
            table.stack td::before { content: attr(data-label); flex-shrink: 0; color: #737373; font-size: 12px; text-align: left; }
            table.stack td:not([data-label])::before, table.stack td[data-label=""]::before { content: none; }
            table.stack td[colspan] { display: block; text-align: center !important; }
            table.stack td.actions-cell { display: block; text-align: left !important; }
            table.stack td.actions-cell::before { display: block; margin-bottom: 8px; }
            table.stack td.actions-cell > div, table.stack td.actions-cell > form { display: inline-flex !important; flex-wrap: wrap; gap: 8px; margin: 0 8px 8px 0; }
        }

        @media (max-width: 700px) {
            .top-header {
                padding: 12px 16px;
                flex-wrap: nowrap;
            }

            .brand-subtitle { display: none; }
            .brand-name { font-size: 22px; }
            .brand-icon { width: 42px; height: 42px; font-size: 16px; }
            .user-avatar { width: 42px; height: 42px; font-size: 17px; }
            .user-dropdown { top: 50px; right: 0; min-width: 170px; }

            .navigation-wrapper {
                padding: 0 12px;
            }

            .main-container {
                padding: 25px 18px;
            }

            .header-right {
                flex-shrink: 0;
                justify-content: flex-end;
            }

            .app-footer {
                padding: 20px 15px;
            }
        }



    </style>

    @stack('styles')
    @include("partials.theme")
</head>

<body>

    <header class="top-header">

        <div class="brand">
            <div class="brand-icon">PC</div>

            <div>
                <div class="brand-name">PCService</div>
                <div class="brand-subtitle">COMPUTER REPAIR MANAGEMENT</div>
            </div>
        </div>

        <div class="header-right">
            <details class="user-menu">
                <summary class="user-avatar" title="{{ Auth::user()->name }}" style="overflow: hidden;">
                    @if (Auth::user()->avatarUrl())
                        <img src="{{ Auth::user()->avatarUrl() }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%;display:block;">
                    @else
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    @endif
                </summary>
                <div class="user-dropdown">
                    <div class="user-dropdown-name">{{ Auth::user()->name }}</div>
                    <div class="user-dropdown-role">{{ Auth::user()->roleLabel() }}</div>
                    @if (in_array(Auth::user()->role, ['staff', 'repairman']))
                        <button type="button" class="logout-button" data-open-profile
                                style="margin-bottom: 8px; background: #fff; color: #262626; border: 1px solid #d4d4d4;">My Profile</button>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                </div>
            </details>
        </div>

    </header>

    <div class="navigation-wrapper">
        <nav class="navigation">

            @if (Auth::user()->isCustomer())
            <a href="{{ route('my-repairs') }}"
               class="nav-link {{ request()->routeIs('my-repairs') ? 'active' : '' }}">
                My Repairs
            </a>
            <a href="{{ route('my-repairs.history') }}"
               class="nav-link {{ request()->routeIs('my-repairs.history') ? 'active' : '' }}">
                Repair History
            </a>
            @elseif (Auth::user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}"
               class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                User Management
            </a>
            <a href="{{ route('admin.activity') }}"
               class="nav-link {{ request()->routeIs('admin.activity') ? 'active' : '' }}">
                Activity Log
            </a>
            @elseif (Auth::user()->role === 'repairman')
            <a href="{{ route('repairman.jobs') }}"
               class="nav-link {{ request()->routeIs('repairman.*') ? 'active' : '' }}">
                Repair Jobs
            </a>
            @else

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Overview
            </a>

            <a href="{{ route('customers.index') }}"
               class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                Customers
            </a>

            <a href="{{ route('repairs.index') }}"
               class="nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
                Repairs
            </a>

            <a href="{{ route('services.index') }}"
               class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                Services
            </a>

            <a href="{{ route('parts.index') }}"
               class="nav-link {{ request()->routeIs('parts.*') ? 'active' : '' }}">
                Parts
            </a>

            <a href="{{ route('billings.index') }}"
               class="nav-link {{ request()->routeIs('billings.*') ? 'active' : '' }}">
                Billing & Payments
                @php $toPayCount = \App\Models\Repair::awaitingPayment()->count(); @endphp
                @if ($toPayCount > 0)
                    <span class="nav-count">{{ $toPayCount }}</span>
                @endif
            </a>

            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                Reports
            </a>

            <a href="{{ route('spam.index') }}"
               class="nav-link {{ request()->routeIs('spam.index') ? 'active' : '' }}">
                Spam
            </a>

            <a href="{{ route('history.index') }}"
               class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}">
                Repair History
            </a>

            @php
                $pendingRequests = \App\Models\RepairRequest::where('status', 'Pending')->count()
                    + \App\Models\AccountRequest::where('status', 'Pending')->count()
                    + \App\Models\RepairRequest::where('status', 'Approved')->whereHas('repair', fn ($q) => $q->whereNull('repairman_id'))->count();
            @endphp
            <a href="{{ route('requests.index') }}"
               class="nav-link {{ request()->routeIs('requests.*') ? 'active' : '' }}">
                Requests @if ($pendingRequests > 0)<span style="margin-left:4px;padding:2px 7px;border-radius:999px;background:#dc2626;color:#fff;font-size:11px;">{{ $pendingRequests }}</span>@endif
            </a>
            @endif

        </nav>
    </div>

    @if (session('impersonator_id'))
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; padding: 10px 40px; background: #262626; color: #fff; font-size: 14px;">
            <span>You are viewing the account of <strong>{{ Auth::user()->name }}</strong>.</span>
            <form method="POST" action="{{ route('impersonate.leave') }}" style="margin: 0;">
                @csrf
                <button type="submit" style="padding: 6px 14px; border: 1px solid #fff; border-radius: 6px; background: transparent; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer;">Back to my account</button>
            </form>
        </div>
    @endif

    <main class="main-container">
        @yield('content')
    </main>

    @if (in_array(Auth::user()->role, ['staff', 'repairman']))
        @include('partials.profile-modal')
    @endif

    <footer class="app-footer">
        PCService &copy; {{ date('Y') }} | Computer Repair Shop Management System
    </footer>

    <script>
        // Success messages fade out by themselves
        document.querySelectorAll('.success-message').forEach(function (el) {
            setTimeout(function () { el.style.transition = 'opacity .5s'; el.style.opacity = 0; setTimeout(function () { el.remove(); }, 500); }, 5000);
        });

        // Wide tables become cards on small screens
        document.querySelectorAll('main table').forEach(function (t) {
            var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (h) { return h.textContent.trim(); });
            if (heads.length < 5 || t.classList.contains('no-stack')) return;
            t.classList.add('stack');
            t.querySelectorAll('tbody tr').forEach(function (tr) {
                Array.prototype.forEach.call(tr.children, function (td, i) {
                    if (td.hasAttribute('colspan')) return;
                    if (!td.hasAttribute('data-label')) td.setAttribute('data-label', heads[i] || '');
                    if (td.querySelector('form, button, a.primary-button, a.secondary-button') && /action/i.test(heads[i] || '')) td.classList.add('actions-cell');
                });
            });
        });

        // Wide tables scroll sideways on small screens
        document.querySelectorAll('main table').forEach(function (t) {
            if (t.closest('.table-scroll')) return;
            var w = document.createElement('div');
            w.className = 'table-scroll';
            t.parentNode.insertBefore(w, t);
            w.appendChild(t);
        });

        // Ask before deleting
        document.querySelectorAll('form').forEach(function (f) {
            var m = f.querySelector('input[name="_method"]');
            if (m && m.value.toUpperCase() === 'DELETE' && !f.getAttribute('onsubmit') && !f.querySelector('[onclick]')) {
                f.addEventListener('submit', function (e) {
                    if (!confirm('Are you sure you want to delete this?')) e.preventDefault();
                });
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
