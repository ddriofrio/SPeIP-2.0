<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – @yield('title', 'Sistema')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { display: flex; min-height: 100vh; font-family: 'Inter', sans-serif; background: #F1F5F9; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #1A3A5C;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand .logo {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.03em;
        }
        .sidebar-brand .logo span { color: #C8922A; }
        .sidebar-brand .sub {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.45);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section {
            padding: 0.5rem 1.25rem 0.25rem;
            font-size: 0.6rem;
            font-weight: 700;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 1.25rem;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }
        .nav-item:hover {
            background: rgba(255,255,255,0.07);
            color: white;
        }
        .nav-item.active {
            background: rgba(200,146,42,0.15);
            color: white;
            border-left-color: #C8922A;
        }
        .nav-item svg { width: 16px; height: 16px; flex-shrink: 0; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-footer .user-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-footer .user-role {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.45);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 2px;
        }
        .btn-logout {
            display: inline-block;
            margin-top: 0.6rem;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.5);
            background: none;
            border: none;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
            font-family: inherit;
        }
        .btn-logout:hover { color: white; }

        /* ── MAIN ── */
        .main-wrap {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: white;
            border-bottom: 1px solid #E2E8F0;
            padding: 0 1.5rem;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1A3A5C;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.8rem;
            color: #64748B;
        }
        .topbar-right .badge-role {
            background: #EAF4F8;
            color: #1A3A5C;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.2rem 0.6rem;
            border-radius: 100px;
        }

        /* ── CONTENT ── */
        .page-content {
            padding: 1.5rem;
            flex: 1;
        }

        /* ── FLASH ── */
        .flash-success {
            background: #F0FDF4;
            border: 1px solid #86EFAC;
            color: #166534;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .flash-error {
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            color: #991B1B;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    {{-- ── SIDEBAR ── --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo"><span>SPe</span>IP</div>
            <div class="sub">Planificación e Inversión Pública</div>
        </div>

        <nav class="sidebar-nav">
            @auth
                @if(auth()->user()->esSuperAdmin())
                    <div class="nav-section">Gestión</div>
                    <a href="{{ route('superadmin.entidades.index') }}"
                       class="nav-item {{ request()->routeIs('superadmin.entidades*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Entidades
                    </a>
                    <a href="{{ route('superadmin.usuarios.index') }}"
                       class="nav-item {{ request()->routeIs('superadmin.usuarios*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                        Usuarios
                    </a>

                @elseif(auth()->user()->esAdministrador())
                    <div class="nav-section">Mi Entidad</div>
                    <a href="{{ route('admin.usuarios.index') }}"
                       class="nav-item {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                        </svg>
                        Usuarios
                    </a>
                @endif
            @endauth
        </nav>

        <div class="sidebar-footer">
            @auth
                <div class="user-name">{{ auth()->user()->nombre_completo }}</div>
                <div class="user-role">{{ auth()->user()->rol->nombre_rol }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Cerrar sesión</button>
                </form>
            @endauth
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <div class="main-wrap">

        {{-- TOPBAR --}}
        <header class="topbar">
            <span class="topbar-title">@yield('title', 'Panel')</span>
            <div class="topbar-right">
                @auth
                    <span>{{ auth()->user()->nombre_completo }}</span>
                    <span class="badge-role">{{ str_replace('_', ' ', auth()->user()->rol->nombre_rol) }}</span>
                @endauth
            </div>
        </header>

        {{-- CONTENIDO --}}
        <main class="page-content">
            @if(session('success'))
                <div class="flash-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

    </div>

</body>
</html>