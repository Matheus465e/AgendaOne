
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AgendaOne')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #172033;
        }

        .app-shell {
            min-height: 100vh;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #e8edf4;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .topbar-title {
            font-size: 15px;
            color: #64748b;
        }

        .topbar-user {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .page-content {
            padding: 32px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 27px;
            margin: 0 0 7px;
            color: #172033;
        }

        .page-heading p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .sidebar {
            width: 250px;
            background: #111c35;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            font-size: 25px;
            font-weight: bold;
            padding: 8px 13px 30px;
            color: white;
            text-decoration: none;
            letter-spacing: -1px;
        }

        .sidebar-brand span {
            color: #60a5fa;
        }

        .sidebar-label {
            color: #8492aa;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 15px 13px 10px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 9px;
            text-decoration: none;
            color: #bdc8dc;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar-link:hover {
            background: #202e4c;
            color: white;
        }

        .sidebar-link.active {
            background: #2563eb;
            color: white;
            font-weight: bold;
        }

        .sidebar-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #293650;
            padding-top: 18px;
        }

        .sidebar-user {
            padding: 10px 12px 16px;
            color: #dbeafe;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .logout-button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #26344f;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .logout-button:hover {
            background: #dc2626;
        }

        .mobile-brand {
            display: none;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 75px;
                padding: 20px 9px;
            }

            .sidebar-brand {
                font-size: 19px;
                padding: 10px 8px 25px;
            }

            .sidebar-label,
            .sidebar-link span:not(.sidebar-icon),
            .sidebar-user {
                display: none;
            }

            .sidebar-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .sidebar-icon {
                font-size: 20px;
            }

            .main-content {
                margin-left: 75px;
            }

            .topbar {
                padding: 0 20px;
            }

            .page-content {
                padding: 22px 16px;
            }
        }

        @media(max-width: 520px) {
            .topbar {
                height: 65px;
            }

            .topbar-title {
                display: none;
            }

            .topbar-user {
                font-size: 12px;
            }

            .page-heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    @include('layouts.navigation')

    <div class="main-content">

        <header class="topbar">

            <div class="topbar-title">
                Painel de gestão
            </div>

            <div class="topbar-user">
                {{ Auth::user()->name ?? 'Usuário' }}
            </div>

        </header>

        <main class="page-content">

            @isset($header)
                <div class="page-heading">
                    {{ $header }}
                </div>
            @endisset

            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset

        </main>

    </div>

</div>

</body>
</html>
