<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPeIP – Sistema de Planificación e Inversión Pública</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
        <style>
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --navy:    #1A3A5C;
                --teal-bg: #EAF4F8;
                --gold:    #C8922A;
                --white:   #FFFFFF;
                --text:    #2D3748;
                --muted:   #718096;
                --deco:    #B8D9E8;
            }

            html, body {
                min-height: 100%;
                font-family: 'Inter', sans-serif;
                background-color: var(--teal-bg);
                color: var(--text);
                overflow-x: hidden;
            }

            html { scroll-behavior: smooth; scroll-padding-top: 78px; }
            body { min-height: 100vh; }

            /* ── NAVBAR ── */
            nav {
                position: fixed;
                top: 0; left: 0; right: 0;
                z-index: 100;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 5%;
                height: 68px;
                background: rgba(255,255,255,0.88);
                backdrop-filter: blur(12px);
                border-bottom: 1px solid rgba(26,58,92,0.08);
            }

            .nav-links { display: flex; align-items: center; gap: clamp(12px, 2vw, 28px); }
            .nav-links a, .nav-mobile-panel a { color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
            .nav-links a:hover, .nav-mobile-panel a:hover { color: var(--gold); }
            .nav-links .nav-login {
                padding: 10px 17px;
                border-radius: 8px;
                background: var(--navy);
                color: var(--white);
                box-shadow: 0 4px 12px rgba(26,58,92,.16);
            }
            .nav-mobile { display: none; position: relative; }
            .nav-mobile summary { cursor: pointer; color: var(--navy); font-size: 12px; font-weight: 800; list-style: none; }
            .nav-mobile summary::-webkit-details-marker { display: none; }
            .nav-mobile summary::after { content: '☰'; margin-left: 8px; color: var(--gold); }
            .nav-mobile-panel { position: absolute; right: 0; top: 34px; display: grid; gap: 14px; min-width: 190px; padding: 18px; background: white; border: 1px solid #DDE7EF; border-radius: 12px; box-shadow: 0 14px 32px rgba(26,58,92,.16); }

            /* ── LOGO INLINE SVG ── */
            .nav-logo {
                display: flex;
                align-items: center;
                gap: 11px;
                text-decoration: none;
            }

            .logo-svg-wrap {
                width: 44px;
                height: 44px;
                flex-shrink: 0;
            }

            .logo-wordmark {
                display: flex;
                flex-direction: column;
                line-height: 1;
            }

            .logo-wordmark .wm-name {
                font-size: 22px;
                font-weight: 800;
                letter-spacing: -0.02em;
                background: linear-gradient(135deg, #1A3A5C 40%, #3B7FC4 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .logo-wordmark .wm-sub {
                font-size: 9.5px;
                font-weight: 600;
                color: var(--muted);
                letter-spacing: 0.09em;
                text-transform: uppercase;
                margin-top: 1px;
            }

            /* ── NAVBAR CTA — removed, only one button in hero ── */

            /* ── HERO ── */
            .hero {
                min-height: 100vh;
                display: flex;
                align-items: center;
                padding: 0 5%;
                padding-top: 68px;
                position: relative;
                overflow: hidden;
            }

            .hero::before {
                content: '';
                position: absolute;
                top: -120px; right: -120px;
                width: 520px; height: 520px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(200,146,42,0.11) 0%, transparent 70%);
                pointer-events: none;
            }

            .hero::after {
                content: '';
                position: absolute;
                bottom: -80px; left: -80px;
                width: 400px; height: 400px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(26,58,92,0.07) 0%, transparent 70%);
                pointer-events: none;
            }

            .hero-inner {
                max-width: 1200px;
                margin: 0 auto;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 60px;
            }

            /* ── LEFT COLUMN ── */
            .hero-content {
                flex: 1;
                max-width: 540px;
            }

            .hero-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: rgba(26,58,92,0.08);
                border: 1px solid rgba(26,58,92,0.15);
                border-radius: 100px;
                padding: 5px 14px 5px 8px;
                font-size: 12px;
                font-weight: 600;
                color: var(--navy);
                text-transform: uppercase;
                letter-spacing: 0.08em;
                margin-bottom: 24px;
            }

            .hero-eyebrow span.dot {
                width: 8px; height: 8px;
                border-radius: 50%;
                background: var(--gold);
                display: inline-block;
                flex-shrink: 0;
            }

            .hero-title {
                font-size: clamp(2.4rem, 4vw, 3.6rem);
                font-weight: 800;
                line-height: 1.1;
                margin-bottom: 8px;
                color: var(--navy);
            }

            .hero-title .accent { color: var(--gold); }

            .hero-subtitle-script {
                font-family: 'Dancing Script', cursive;
                font-size: clamp(1.6rem, 2.5vw, 2.4rem);
                color: var(--gold);
                line-height: 1;
                margin-bottom: 24px;
                display: block;
            }

            .hero-tagline {
                font-size: 13px;
                font-weight: 700;
                color: var(--navy);
                text-transform: uppercase;
                letter-spacing: 0.12em;
                border-left: 3px solid var(--gold);
                padding-left: 12px;
                margin-bottom: 20px;
            }

            .hero-desc {
                font-size: 15px;
                line-height: 1.75;
                color: var(--muted);
                max-width: 440px;
                margin-bottom: 36px;
            }

            .hero-cta {
                display: flex;
                align-items: center;
                gap: 16px;
                flex-wrap: wrap;
            }

            .btn-primary {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 14px 32px;
                background: var(--navy);
                color: var(--white);
                font-size: 15px;
                font-weight: 700;
                border-radius: 10px;
                text-decoration: none;
                transition: all 0.2s;
                letter-spacing: 0.02em;
                box-shadow: 0 4px 20px rgba(26,58,92,0.3);
            }

            .btn-primary:hover {
                background: #122847;
                box-shadow: 0 6px 28px rgba(26,58,92,0.4);
                transform: translateY(-2px);
            }

            .btn-primary svg { width: 18px; height: 18px; }

            /* ── RIGHT COLUMN – IMAGE ── */
            .hero-visual {
                flex-shrink: 0;
                position: relative;
                width: clamp(280px, 38vw, 440px);
                height: clamp(280px, 38vw, 440px);
            }

            .hero-visual::before {
                content: '';
                position: absolute;
                inset: -18px;
                border-radius: 50%;
                border: 2px dashed rgba(200,146,42,0.35);
                animation: spin-slow 30s linear infinite;
            }

            @keyframes spin-slow { to { transform: rotate(360deg); } }

            .img-circle {
                width: 100%;
                height: 100%;
                border-radius: 50%;
                overflow: hidden;
                border: 6px solid var(--white);
                box-shadow: 0 20px 60px rgba(26,58,92,0.2), 0 0 0 2px rgba(200,146,42,0.25);
                position: relative;
                z-index: 2;
            }

            .img-circle img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center top;
                display: block;
            }

            /* Deco shapes */
            .deco-shape {
                position: absolute;
                opacity: 0.18;
                pointer-events: none;
            }
            .deco-scissors { top: 60px; left: 60px; width: 36px; color: var(--navy); transform: rotate(-20deg); }
            .deco-pencil   { bottom: 120px; right: 20px; width: 30px; color: var(--gold); transform: rotate(25deg); }
            .deco-chart    { top: 40%; left: 0; width: 28px; color: var(--navy); }

            /* ── NATIONAL SUMMARY ── */
            .national-stats {
                position: relative;
                padding: 72px 5% 88px;
                background: #F7FAFC;
                border-top: 1px solid rgba(26,58,92,0.08);
            }
            .stats-inner { max-width: 1200px; margin: 0 auto; }
            .stats-heading { max-width: 680px; margin: 0 auto 32px; text-align: center; }
            .stats-eyebrow {
                display: inline-block;
                margin-bottom: 10px;
                color: var(--gold);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: .13em;
                text-transform: uppercase;
            }
            .stats-heading h2 { color: var(--navy); font-size: clamp(1.7rem, 3vw, 2.35rem); margin-bottom: 10px; }
            .stats-heading p { color: var(--muted); font-size: 14px; line-height: 1.7; }
            .stats-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
            .stat-card {
                min-height: 155px;
                padding: 21px;
                background: var(--white);
                border: 1px solid rgba(26,58,92,.09);
                border-top: 4px solid var(--navy);
                border-radius: 15px;
                box-shadow: 0 8px 24px rgba(26,58,92,.06);
                transition: transform .18s ease, box-shadow .18s ease;
            }
            .stat-card:hover { transform: translateY(-3px); box-shadow: 0 13px 30px rgba(26,58,92,.1); }
            .stat-card strong { display: block; margin: 9px 0 5px; color: var(--navy); font-size: clamp(1.7rem, 2.6vw, 2.25rem); line-height: 1; }
            .stat-card span { color: var(--muted); font-size: 12px; font-weight: 600; }
            .stat-card .stat-label { color: var(--navy); font-size: 12px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }
            .stat-card:nth-child(3n + 2) { border-top-color: #1B9AAA; }
            .stat-card:nth-child(3n) { border-top-color: var(--gold); }
            .stat-description { display: block; margin-top: 10px; color: var(--muted); font-size: 12px; line-height: 1.6; font-weight: 500; }
            .stats-footnote { margin-top: 20px; color: var(--muted); font-size: 11px; line-height: 1.6; text-align: center; }

            .about-section { padding: 78px 5%; background: #fff; }
            .about-inner, .community-inner { max-width: 1120px; margin: 0 auto; }
            .about-heading, .community-heading { max-width: 710px; margin: 0 auto 34px; text-align: center; }
            .about-heading h2, .community-heading h2 { margin: 7px 0 12px; color: var(--navy); font-size: clamp(1.65rem,3vw,2.25rem); }
            .about-heading p, .community-heading p { color: var(--muted); font-size: 14px; line-height: 1.75; }
            .about-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 20px; }
            .about-card { padding: 26px; border: 1px solid #E0E8EF; border-radius: 16px; background: linear-gradient(145deg,#F3F7FB,#fff 72%); box-shadow: 0 8px 24px rgba(26,58,92,.05); }
            .about-card:nth-child(2) { background: linear-gradient(145deg,#EAF7F7,#fff 72%); border-color: #D6EDEC; }
            .about-card h3 { margin-bottom: 10px; color: var(--navy); font-size: 17px; }
            .about-card p { color: #5C7083; font-size: 13px; line-height: 1.8; }
            .about-card .about-mark { display: grid; place-items: center; width: 38px; height: 38px; margin-bottom: 16px; border-radius: 11px; background: var(--navy); color: white; font-weight: 800; }
            .about-card:nth-child(2) .about-mark { background: #1B9AAA; }
            .community-section { padding: 78px 5%; background: #F4F8FB; }
            .community-grid { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 15px; }
            .community-card { padding: 20px; border-radius: 14px; border: 1px solid #E0E8EF; background: white; box-shadow: 0 7px 22px rgba(26,58,92,.05); }
            .community-card:nth-child(2) { border-top: 3px solid #1B9AAA; }
            .community-card:nth-child(3) { border-top: 3px solid var(--gold); }
            .community-card:nth-child(4) { border-top: 3px solid #1B9AAA; }
            .community-card .role-number { color: var(--gold); font-size: 11px; font-weight: 800; letter-spacing: .1em; }
            .community-card h3 { margin: 10px 0 8px; color: var(--navy); font-size: 15px; }
            .community-card p { color: var(--muted); font-size: 12px; line-height: 1.7; }
            .team-note { max-width: 820px; margin: 26px auto 0; padding: 16px 20px; border-left: 3px solid var(--gold); border-radius: 0 10px 10px 0; background: #FFF8E9; color: #64533A; font-size: 12px; line-height: 1.7; }
            .social-section { padding: 62px 5%; background: var(--navy); color: white; }
            .social-inner { max-width: 1120px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 25px; }
            .social-copy h2 { margin-bottom: 8px; color: white; font-size: clamp(1.4rem,2.6vw,1.9rem); }
            .social-copy p { color: rgba(255,255,255,.76); font-size: 12px; line-height: 1.65; }
            .social-links { display: flex; flex-wrap: wrap; gap: 10px; }
            .social-link { display: inline-flex; align-items: center; gap: 8px; padding: 11px 14px; border: 1px solid rgba(255,255,255,.23); border-radius: 9px; color: white; font-size: 12px; font-weight: 700; text-decoration: none; transition: background .16s ease, transform .16s ease; }
            .social-link:hover { background: rgba(255,255,255,.12); transform: translateY(-2px); }
            .social-link .social-symbol { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 6px; background: #1B9AAA; font-weight: 800; }
            .social-link:nth-child(2) .social-symbol { background: var(--gold); color: var(--navy); }
            .social-link:nth-child(3) .social-symbol { background: white; color: var(--navy); }
            .social-caption { flex-basis: 100%; color: rgba(255,255,255,.72); font-size: 11px; }

            /* ── FOOTER STRIP ── */
            .footer-strip {
                position: relative;
                background: rgba(255,255,255,0.9);
                backdrop-filter: blur(8px);
                border-top: 1px solid rgba(26,58,92,0.08);
                padding: 10px 5%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                font-size: 12px;
                color: var(--muted);
            }
            .footer-strip strong { color: var(--navy); }
            .back-to-top { display: inline-flex; align-items: center; gap: 7px; margin-left: 18px; padding: 8px 12px; border: 1px solid rgba(26,58,92,.18); border-radius: 8px; color: var(--navy); font-weight: 700; text-decoration: none; transition: background .16s ease, transform .16s ease; }
            .back-to-top:hover { background: #EAF4F8; transform: translateY(-2px); }

            /* ── RESPONSIVE ── */
            @media (max-width: 768px) {
                .hero-inner {
                    flex-direction: column-reverse;
                    text-align: center;
                    gap: 40px;
                    padding-top: 20px;
                    padding-bottom: 60px;
                }
                .hero-visual {
                    width: clamp(220px, 65vw, 300px);
                    height: clamp(220px, 65vw, 300px);
                }
                .hero-content { max-width: 100%; }
                .hero-desc { margin-left: auto; margin-right: auto; }
                .hero-eyebrow { margin-left: auto; margin-right: auto; }
                .hero-tagline { text-align: left; }
                .hero-cta { justify-content: center; }
            }

            @media (max-width: 900px) {
                .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                .community-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            }

            @media (max-width: 768px) {
                .nav-links { display: none; }
                .nav-mobile { display: block; }
                .about-section, .community-section { padding-top: 56px; padding-bottom: 56px; }
                .social-inner { align-items: flex-start; flex-direction: column; }
            }

            @media (max-width: 480px) {
                .national-stats { padding: 54px 5% 72px; }
                .stats-grid { grid-template-columns: 1fr; }
                .stat-card { min-height: auto; }
                .stats-grid, .community-grid, .about-grid { grid-template-columns: 1fr; }
                .footer-strip { flex-wrap: wrap; font-size: 10px; }
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .hero-visual::before { animation: none; }
                .stat-card, .back-to-top { transition: none; }
            }
        </style>
    </head>
    <body>

        {{-- ── NAVBAR ── --}}
        <nav>
            {{-- LOGO INLINE — no depende de archivo externo --}}
            <a href="#inicio" class="nav-logo">
                <span style="font-size:22px;font-weight:800;letter-spacing:-0.02em;background:linear-gradient(135deg,#1A3A5C 40%,#3B7FC4 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">SPeIP</span>
            </a>
            <div class="nav-links" aria-label="Navegación principal">
                <a href="#resumen">Cifras</a>
                <a href="#quienes-somos">Quiénes somos</a>
                <a href="#participan">Quiénes participan</a>
                <a href="#redes">Canales institucionales</a>
            </div>
            <details class="nav-mobile">
                <summary>Menú</summary>
                <div class="nav-mobile-panel">
                    <a href="#resumen">Cifras nacionales</a>
                    <a href="#quienes-somos">Quiénes somos</a>
                    <a href="#participan">Quiénes participan</a>
                    <a href="#redes">Canales institucionales</a>
                </div>
            </details>
        </nav>

        {{-- ── HERO ── --}}
        <section class="hero" id="inicio">
            <div class="hero-inner">

                {{-- LEFT: TEXT --}}
                <div class="hero-content">
                    <div class="hero-eyebrow">
                        <span class="dot"></span>
                        Planificación e inversión pública
                    </div>

                    <h1 class="hero-title">
                        Bienvenido al<br>
                        <span class="accent">Nuevo</span>
                    </h1>
                    <span class="hero-subtitle-script">Sistema Institucional</span>

                    <p class="hero-tagline">Planificación e inversión pública</p>

                    <p class="hero-desc">
                        La Secretaría Nacional de Planificación orienta la planificación del Ecuador y articula a las instituciones públicas para que sus planes e inversiones respondan a las prioridades de desarrollo y al bienestar de la ciudadanía.
                    </p>

                    <div class="hero-cta">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn-primary">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                                    <polyline points="10 17 15 12 10 7"/>
                                    <line x1="15" y1="12" x2="3" y2="12"/>
                                </svg>
                                Acceder al sistema
                            </a>
                        @endif
                    </div>
                </div>

                {{-- RIGHT: IMAGE CIRCLE --}}
                <div class="hero-visual">
                    <svg class="deco-shape deco-scissors" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9.64 7.64c.23-.5.36-1.05.36-1.64 0-2.21-1.79-4-4-4S2 3.79 2 6s1.79 4 4 4c.59 0 1.14-.13 1.64-.36L10 12l-2.36 2.36C7.14 14.13 6.59 14 6 14c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4c0-.59-.13-1.14-.36-1.64L12 14l7 7h3v-1L9.64 7.64z"/>
                    </svg>
                    <svg class="deco-shape deco-pencil" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                    </svg>
                    <svg class="deco-shape deco-chart" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>

                    <div class="img-circle">
                        <img
                            src="https://www.questionpro.com/blog/wp-content/uploads/2024/01/2629-Portada-herramientas-de-planificacion.jpg"
                            alt="Herramientas de planificación"
                            loading="eager"
                        >
                    </div>
                </div>

            </div>
        </section>

        {{-- ── NATIONAL SUMMARY ── --}}
        <section class="national-stats" id="resumen" aria-labelledby="national-stats-title">
            <div class="stats-inner">
                <div class="stats-heading">
                    <span class="stats-eyebrow">Panorama nacional</span>
                    <h2 id="national-stats-title">La planificación pública conecta prioridades y resultados</h2>
                    <p>Estas cifras resumen los registros institucionales disponibles en SPeIP 2.0 y muestran cómo se organiza la planificación pública.</p>
                </div>

                <div class="stats-grid">
                    <article class="stat-card">
                        <span class="stat-label">Instituciones activas</span>
                        <strong>{{ number_format($estadisticas['instituciones_activas']) }}</strong>
                        <span class="stat-description">Entidades públicas que registran su planificación institucional.</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-label">Usuarios activos</span>
                        <strong>{{ number_format($estadisticas['usuarios_activos']) }}</strong>
                        <span class="stat-description">Cuentas institucionales habilitadas para apoyar este trabajo.</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-label">Proyectos registrados</span>
                        <strong>{{ number_format($estadisticas['proyectos_registrados']) }}</strong>
                        <span class="stat-description">Iniciativas de inversión vinculadas a necesidades y prioridades públicas.</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-label">Metas registradas</span>
                        <strong>{{ number_format($estadisticas['metas_registradas']) }}</strong>
                        <span class="stat-description">Resultados esperados que ayudan a orientar la acción institucional.</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-label">Alineaciones con ODS</span>
                        <strong>{{ number_format($estadisticas['alineaciones_ods']) }}</strong>
                        <span class="stat-description">Planes vinculados con objetivos globales de desarrollo sostenible.</span>
                    </article>
                </div>

                <p class="stats-footnote">Cifras agregadas del sistema, presentadas sin información personal.</p>
            </div>
        </section>

        <section class="about-section" id="quienes-somos" aria-labelledby="about-title">
            <div class="about-inner">
                <div class="about-heading">
                    <span class="stats-eyebrow">Secretaría Nacional de Planificación</span>
                    <h2 id="about-title">Planificar para impulsar el desarrollo del Ecuador</h2>
                    <p>La planificación nacional ayuda a definir prioridades compartidas y a orientar el trabajo de las instituciones públicas en beneficio de las personas y los territorios.</p>
                </div>
                <div class="about-grid">
                    <article class="about-card">
                        <div class="about-mark" aria-hidden="true">S</div>
                        <h3>¿Qué hace la Secretaría?</h3>
                        <p>Ejerce la rectoría de la planificación nacional y coordina su articulación con los distintos niveles de gobierno, vinculando objetivos de desarrollo con planes y prioridades de inversión pública.</p>
                    </article>
                    <article class="about-card">
                        <div class="about-mark" aria-hidden="true">↗</div>
                        <h3>¿Por qué es importante?</h3>
                        <p>Porque las decisiones públicas requieren objetivos comunes, coordinación y una visión de largo plazo. La planificación permite orientar los recursos y las acciones hacia resultados que mejoren la vida en el país.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="community-section" id="participan" aria-labelledby="community-title">
            <div class="community-inner">
                <div class="community-heading">
                    <span class="stats-eyebrow">Trabajo articulado</span>
                    <h2 id="community-title">Una tarea compartida entre instituciones y territorios</h2>
                    <p>El desarrollo nacional se construye con la participación coordinada de quienes planifican y prestan servicios públicos en todo el Ecuador.</p>
                </div>
                <div class="community-grid">
                    <article class="community-card"><span class="role-number">01</span><h3>Secretaría Nacional de Planificación</h3><p>Orienta y articula la planificación nacional con visión técnica, territorial y de desarrollo.</p></article>
                    <article class="community-card"><span class="role-number">02</span><h3>Ministerios e instituciones públicas</h3><p>Definen planes y acciones relacionados con sus competencias y con las prioridades nacionales.</p></article>
                    <article class="community-card"><span class="role-number">03</span><h3>Gobiernos autónomos descentralizados</h3><p>Incorporan las prioridades de sus territorios y contribuyen al desarrollo local.</p></article>
                    <article class="community-card"><span class="role-number">04</span><h3>Ciudadanía</h3><p>Es el centro de la gestión pública y la destinataria de los servicios, oportunidades y resultados del desarrollo.</p></article>
                </div>
            </div>
        </section>

        <section class="social-section" id="redes" aria-labelledby="social-title">
            <div class="social-inner">
                <div class="social-copy">
                    <h2 id="social-title">Sigue la información institucional</h2>
                    <p>Consulta noticias, actividades, convocatorias y contenidos de la Secretaría Nacional de Planificación en sus canales oficiales.</p>
                </div>
                <div class="social-links" aria-label="Canales institucionales de la Secretaría Nacional de Planificación">
                    <a class="social-link" href="https://www.facebook.com/PlanificacionEc/" target="_blank" rel="noopener noreferrer"><span class="social-symbol" aria-hidden="true">f</span>Facebook · @PlanificacionEc</a>
                    <a class="social-link" href="https://www.instagram.com/PlanificacionEc/" target="_blank" rel="noopener noreferrer"><span class="social-symbol" aria-hidden="true">◎</span>Instagram · @PlanificacionEc</a>
                    <a class="social-link" href="https://x.com/PlanificacionEc" target="_blank" rel="noopener noreferrer"><span class="social-symbol" aria-hidden="true">X</span>X · @PlanificacionEc</a>
                    <a class="social-link" href="https://ec.linkedin.com/company/planificacionec" target="_blank" rel="noopener noreferrer"><span class="social-symbol" aria-hidden="true">in</span>LinkedIn · Secretaría Nacional de Planificación</a>
                    <p class="social-caption">Canales institucionales públicos de la Secretaría Nacional de Planificación.</p>
                </div>
            </div>
        </section>

        {{-- ── FOOTER STRIP ── --}}
        <footer class="footer-strip">
            <span>© {{ date('Y') }}</span>
            <strong>SPeIP</strong>
            <span>·</span>
            <span>Sistema de Planificación Estratégica Institucional Pública</span>
            <span>· Ecuador</span>
            <a href="#inicio" class="back-to-top">Volver al inicio <span aria-hidden="true">↑</span></a>
        </footer>

    </body>
</html>
