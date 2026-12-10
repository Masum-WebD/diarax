<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Management Information System &bull; Biomedical Trade</title>

    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background-color: #e2e6ea;
            font-family: Tahoma, Arial, Helvetica, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #111827;
        }
        .mis-wrapper {
            width: 100%;
            max-width: 680px;
            text-align: center;
        }
        .mis-logo {
            display: inline-block;
            margin-bottom: 12px;
        }
        .mis-logo img {
            max-width: 440px;
            width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .mis-heading {
            font-family: Georgia, "Times New Roman", Times, serif;
            font-style: italic;
            font-weight: 700;
            font-size: 26px;
            color: #0e8a9c;
            margin: 4px 0 18px;
            letter-spacing: 0.3px;
        }
        .mis-alert {
            max-width: 500px;
            margin: 0 auto 14px;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 13px;
            text-align: left;
        }
        .mis-alert-error {
            background: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
        }
        .mis-alert-success {
            background: #dcfce7;
            border: 1px solid #22c55e;
            color: #166534;
        }
        .mis-panel {
            max-width: 500px;
            margin: 0 auto;
            background-color: #7fd0eb;
            padding: 36px 38px 30px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        .mis-row {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            gap: 16px;
        }
        .mis-label {
            width: 110px;
            text-align: left;
            font-style: italic;
            font-size: 14px;
            color: #111827;
            flex-shrink: 0;
        }
        .mis-input {
            flex: 1;
            height: 28px;
            padding: 4px 8px;
            border: 1px solid #7f9db9;
            background: #ffffff;
            font-size: 13px;
            color: #111827;
            outline: none;
        }
        .mis-input:focus {
            border-color: #0369a1;
            box-shadow: 0 0 0 2px rgba(3, 105, 161, 0.18);
        }
        .mis-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 126px;
            margin-top: 8px;
        }
        .mis-btn {
            min-width: 68px;
            height: 28px;
            padding: 0 14px;
            font-family: Tahoma, Arial, sans-serif;
            font-style: italic;
            font-size: 13px;
            color: #111827;
            background: linear-gradient(to bottom, #f8fafc 0%, #dbe4ee 100%);
            border: 1px solid #707070;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .mis-btn:hover {
            background: linear-gradient(to bottom, #ffffff 0%, #cbd5e1 100%);
        }
        .mis-btn:active {
            background: #cbd5e1;
        }
        @media (max-width: 520px) {
            .mis-panel { padding: 24px 18px; }
            .mis-row { flex-direction: column; align-items: stretch; gap: 6px; }
            .mis-label { width: auto; }
            .mis-buttons { margin-left: 0; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="mis-wrapper">
        <a href="{{ route('home') }}" class="mis-logo" title="Biomedical Trade Management Information System">
            <img src="{{ asset('images/biomedical-trade-logo.png') }}" alt="Biomedical Trade Logo">
        </a>

        <h1 class="mis-heading">Management Information System</h1>

        @if(session('success'))
            <div class="mis-alert mis-alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mis-alert mis-alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form class="mis-panel" action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mis-row">
                <label for="email" class="mis-label">User Name</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="username"
                    required
                    value="{{ old('email') }}"
                    placeholder="Enter admin email"
                    class="mis-input"
                >
            </div>

            <div class="mis-row">
                <label for="password" class="mis-label">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    placeholder="Enter password"
                    class="mis-input"
                >
            </div>

            <div class="mis-buttons">
                <button type="submit" class="mis-btn">Login</button>
                <button type="reset" class="mis-btn">Reset</button>
                <a href="{{ route('home') }}" class="mis-btn">Exit</a>
            </div>
        </form>
    </div>
</body>
</html>
