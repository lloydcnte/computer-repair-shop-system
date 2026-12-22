<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCService | Computer Repair Shop</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .wrapper { width: 100%; max-width: 920px; text-align: center; }

        .brand-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #2563eb;
            color: #fff;
            border-radius: 14px;
            font-size: 23px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        h1 { margin: 0; color: #0f172a; font-size: 32px; letter-spacing: -0.8px; }
        .subtitle { margin: 10px 0 8px; color: #64748b; font-size: 15px; }
        .prompt { margin: 0 0 36px; color: #334155; font-size: 14px; font-weight: 600; }

        .roles {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .role-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            padding: 34px 16px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            color: #0f172a;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }

        .role-card:hover,
        .role-card:focus-visible {
            transform: translateY(-4px);
            border-color: #2563eb;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.15);
            outline: none;
        }

        .role-icon {
            width: 76px;
            height: 76px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #eff6ff;
            border-radius: 50%;
            color: #2563eb;
        }

        .role-icon svg { width: 38px; height: 38px; }
        .role-name { font-size: 17px; font-weight: 700; }
        .role-desc { margin-top: -8px; color: #64748b; font-size: 12px; }

        .footer { margin-top: 40px; color: #94a3b8; font-size: 12px; }

        @media (max-width: 800px) { .roles { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 420px) { .roles { grid-template-columns: 1fr; } }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="brand-icon">PC</div>
        <h1>PCService</h1>
        <p class="subtitle">Computer Repair Shop Management System</p>
        <p class="prompt">Select your role to continue</p>

        <div class="roles">
            <a class="role-card" href="{{ url('/login?role=admin') }}">
                <div class="role-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.5-3.2 8-8 9-4.8-1-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
                </div>
                <span class="role-name">Manager</span>
                <span class="role-desc">Manage the whole system</span>
            </a>

            <a class="role-card" href="{{ url('/login?role=staff') }}">
                <div class="role-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M17 5.5a3 3 0 010 5.5M19 14.5c1.7.8 2.5 2.5 2.5 5.5"/></svg>
                </div>
                <span class="role-name">Staff</span>
                <span class="role-desc">Customers, billing, parts</span>
            </a>

            <a class="role-card" href="{{ url('/login?role=repairman') }}">
                <div class="role-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 005 5L21 12.6 12.6 21a2.1 2.1 0 01-3-3L18 9.6"/><path d="M14.7 6.3L11 10l3 3 3.7-3.7"/><path d="M9.5 14.5L4 20"/></svg>
                </div>
                <span class="role-name">Repairman</span>
                <span class="role-desc">Handle repair jobs</span>
            </a>

            <a class="role-card" href="{{ url('/login?role=customer') }}">
                <div class="role-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>
                </div>
                <span class="role-name">Customer</span>
                <span class="role-desc">Check your repairs</span>
            </a>
        </div>

        <div class="footer">PCService &copy; {{ date('Y') }}</div>
    </div>
</body>
</html>
