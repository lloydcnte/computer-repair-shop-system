<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCService | Staff Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 42px 38px;
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            animation: fadeUp 0.5s ease;
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #262626;
            color: #ffffff;
            border-radius: 12px;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .brand h1 {
            margin: 0;
            color: #171717;
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.7px;
        }

        .brand p {
            margin: 8px 0 0;
            color: #737373;
            font-size: 13px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .role-chip {
            display: inline-block;
            margin-bottom: 12px;
            padding: 4px 10px;
            background: #f5f5f5;
            border-radius: 999px;
            color: #000000;
            font-size: 12px;
            font-weight: 600;
        }

        .welcome h2 {
            margin: 0 0 7px;
            color: #262626;
            font-size: 19px;
        }

        .welcome p {
            margin: 0;
            color: #737373;
            font-size: 13px;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            color: #b91c1c;
            font-size: 13px;
            line-height: 1.5;
            animation: fadeUp 0.3s ease;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #404040;
            font-size: 13px;
            font-weight: 600;
        }

        input:not([type="checkbox"]) {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #d4d4d4;
            border-radius: 8px;
            outline: none;
            background: #ffffff;
            color: #262626;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input::placeholder {
            color: #a3a3a3;
        }

        input:focus {
            border-color: #262626;
            box-shadow: 0 0 0 3px rgba(38, 38, 38, 0.12);
        }

        input.is-invalid {
            border-color: #dc2626;
        }

        .show-password {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 10px;
            color: #737373;
            font-size: 12px;
            cursor: pointer;
            width: fit-content;
        }

        .show-password input {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: #262626;
            cursor: pointer;
        }

        button {
            width: 100%;
            height: 46px;
            margin-top: 5px;
            border: none;
            border-radius: 8px;
            background: #262626;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            background: #000000;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(38, 38, 38, 0.2);
        }

        button:active {
            transform: translateY(0);
        }

        .switch-link {
            margin: 20px 0 0;
            text-align: center;
            color: #737373;
            font-size: 13px;
        }

        .switch-link a {
            color: #262626;
            font-weight: 600;
            text-decoration: none;
        }

        .footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e5e5e5;
            text-align: center;
            color: #a3a3a3;
            font-size: 12px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 32px 24px;
            }
        }

        .back-home {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; box-sizing: border-box; height: 46px; margin-top: 20px;
            border: 1px solid #d4d4d4; border-radius: 10px;
            background: transparent; color: #404040;
            font-size: 15px; font-weight: 600; text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
        }
        .back-home:hover, .back-home:focus-visible { background: #f5f5f5; border-color: #a3a3a3; outline: none; }
    </style>
    @include("partials.theme")
</head>

<body>

    <div class="login-container">

        <div class="brand">
            <div class="brand-icon">PC</div>

            <h1>PCService</h1>
            <p>Computer Repair Shop Management System</p>
        </div>

        <div class="welcome">
            @if (!empty($role))
                <span class="role-chip">Signing in as {{ $role }}</span>
            @endif
            <h2>Welcome Back</h2>
            <p>Sign in to access your staff dashboard.</p>
        </div>

        @if (session('status'))
            <div class="alert-error" role="status" style="background:#f0fdf4;border-color:#bbf7d0;color:#15803d;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <strong>Login failed!</strong><br>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="{{ old('username') }}"
                    class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <label class="show-password" for="showPassword">
                    <input
                        type="checkbox"
                        id="showPassword"
                        onclick="togglePassword()"
                    >
                    Show Password
                </label>
            </div>

            <button type="submit">Sign In</button>
        </form>

        @if (! $role || $role === 'Customer')
            <p class="switch-link">Don't have an account? <a href="{{ url('/register') }}">Create account</a></p>
        @endif

        <a href="{{ url('/') }}" class="back-home">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
            Back to home
        </a>

        <div class="footer">
            PCService &copy; {{ date('Y') }} | Authorized Staff Only
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const checkbox = document.getElementById('showPassword');

            password.type = checkbox.checked ? 'text' : 'password';
        }
    </script>

</body>
</html>