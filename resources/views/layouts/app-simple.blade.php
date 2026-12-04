<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SPeIP – @yield('title', 'Sistema')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #F1F5F9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            height: 100dvh;
            background: #1A3A5C;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand .logo {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.03em;
        }

        .sidebar-brand .logo span {
            color: #C8922A;
        }

        .sidebar-brand .sub {
            font-size: 0.65rem;
            color: rgba(255, 255, 255, 0.45);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 1rem 0;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.28) transparent;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.28);
            border-radius: 999px;
        }

        .nav-section {
            padding: 0.5rem 1.25rem 0.25rem;
            font-size: 0.6rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.35);
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: white;
        }

        .nav-item.active {
            background: rgba(200, 146, 42, 0.15);
            color: white;
            border-left-color: #C8922A;
        }

        .nav-item svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .nav-item span.label-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .sidebar-footer .user-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .sidebar-footer .user-role {
            font-size: 0.65rem;
            color: rgba(255, 255, 255, 0.45);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 2px;
        }

        .btn-logout {
            display: block;
            width: 100%;
            margin-top: 0.6rem;
            padding: 0.65rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            transition: background 0.15s ease;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-logout:focus-visible {
            outline: 2px solid #C8922A;
            outline-offset: 2px;
        }

        .main-wrap {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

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

        .page-content {
            padding: 1.5rem;
            flex: 1;
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="logo"><span>SPe</span>IP</div>
            <div class="sub">Planificación e Inversión Pública</div>
        </div>

        <nav class="sidebar-nav">
            @auth
            @if(auth()->user()->esSuperAdmin())
            <a href="{{ route('dashboard') }}"
                class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                <span class="label-text">Dashboard</span>
            </a>
            <div class="nav-section">Gestión</div>
            <a href="{{ route('superadmin.entidades.index') }}"
                class="nav-item {{ request()->routeIs('superadmin.entidades*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span class="label-text">Entidades</span>
            </a>
            <a href="{{ route('superadmin.usuarios.index') }}"
                class="nav-item {{ request()->routeIs('superadmin.usuarios*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
                </svg>
                <span class="label-text">Usuarios</span>
            </a>
            <a href="{{ route('superadmin.reportes.index') }}"
                class="nav-item {{ request()->routeIs('superadmin.reportes*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z" />
                </svg>
                <span class="label-text">Reportes</span>
            </a>

            @elseif(auth()->user()->esAdministrador())
            {{-- Nombre de la entidad en lugar de "Usuarios" --}}
            <div class="nav-section">{{ auth()->user()->entidad->razon_social ?? 'Mi Entidad' }}</div>
            <a href="{{ route('admin.usuarios.index') }}"
                class="nav-item {{ request()->routeIs('admin.usuarios*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0" />
                </svg>
                <span class="label-text">Usuarios de la entidad</span>
            </a>
            <a href="{{ route('admin.reportes.index') }}"
                class="nav-item {{ request()->routeIs('admin.reportes*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z" />
                </svg>
                <span class="label-text">Reportes</span>
            </a>
            @endif

            @if(auth()->user()->esSuperAdmin() || auth()->user()->esAdministrador() || auth()->user()->esOperativo() || auth()->user()->esRevisorInstitucional() || auth()->user()->esAuditor())
            <div class="nav-section">Planificación</div>

            <a href="{{ route('planificacion.plan.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.plan*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="label-text">Planes</span>
            </a>

            <div class="nav-section">Objetivos</div>

            <a href="{{ route('planificacion.ods.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.ods*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                </svg>
                <span class="label-text">ODS</span>
            </a>

            <a href="{{ route('planificacion.opnd.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.opnd*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span class="label-text">OPND</span>
            </a>

            <a href="{{ route('planificacion.oei.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.oei*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span class="label-text">OEI</span>
            </a>

            <div class="nav-section">Inversión</div>

            <a href="{{ route('planificacion.proyecto.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.proyecto*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                </svg>
                <span class="label-text">Proyectos</span>
            </a>

            <div class="nav-section">Seguimiento</div>

            <a href="{{ route('planificacion.meta.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.meta*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span class="label-text">Metas</span>
            </a>

            <a href="{{ route('planificacion.indicador.index') }}"
                class="nav-item {{ request()->routeIs('planificacion.indicador*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                </svg>
                <span class="label-text">Indicadores</span>
            </a>

            @if(auth()->user()->esOperativo())
                <div class="nav-section">Reportes</div>

                <a href="{{ route('planificacion.reportes.index') }}"
                    class="nav-item {{ request()->routeIs('planificacion.reportes*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H5a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v14a2 2 0 01-2 2z" />
                    </svg>
                    <span class="label-text">Reportes</span>
                </a>
            @endif

            @endif
            @if(auth()->user()->esSuperAdmin() || auth()->user()->esAdministrador() || auth()->user()->esAuditor() || auth()->user()->esRevisorInstitucional() || auth()->user()->esOperativo())
                <div class="nav-section">Seguimiento</div>
                <a href="{{ route('planificacion.seguimiento.index') }}"
                    class="nav-item {{ request()->routeIs('planificacion.seguimiento*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                    <span class="label-text">{{ auth()->user()->esOperativo() ? 'Estado de seguimientos' : 'Seguimientos' }}</span>
                </a>
            @endif
            @if(auth()->user()->esSuperAdmin() || auth()->user()->esAuditorInterno())
                <div class="nav-section">Auditoría</div>
                <a href="{{ route('auditoria.bitacora.index') }}"
                    class="nav-item {{ request()->routeIs('auditoria.bitacora*') ? 'active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="label-text">Bitácora del sistema</span>
                </a>
            @endif
            @endauth
        </nav>

        <div class="sidebar-footer">
            @auth
            <div class="user-name">
                {{ auth()->user()->nombre_completo }}
            </div>
            <div class="user-role">{{ str_replace('_', ' ', auth()->user()->rol->nombre_rol) }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Cerrar sesión</button>
            </form>
            @endauth
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <span class="topbar-title">@yield('title', 'Panel')</span>
            <div class="topbar-right">
                @auth
                <span style="color:#64748B;">
                    {{ auth()->user()->nombre_completo }}
                </span>
                <span class="badge-role">{{ str_replace('_', ' ', auth()->user()->rol->nombre_rol) }}</span>
                @endauth
            </div>
        </header>

        <main class="page-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

</body>

</html>
