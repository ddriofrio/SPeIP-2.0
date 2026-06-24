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
                height: 100%;
                font-family: 'Inter', sans-serif;
                background-color: var(--teal-bg);
                color: var(--text);
                overflow-x: hidden;
            }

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

            .hero-note {
                font-size: 12px;
                color: var(--muted);
                letter-spacing: 0.03em;
            }

            .hero-note strong { color: var(--navy); }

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

            /* ── FOOTER STRIP ── */
            .footer-strip {
                position: fixed;
                bottom: 0; left: 0; right: 0;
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

            @media (prefers-reduced-motion: reduce) {
                .hero-visual::before { animation: none; }
            }
        </style>
    </head>
    <body>

        {{-- ── NAVBAR ── --}}
        <nav>
            {{-- LOGO INLINE — no depende de archivo externo --}}
            <a href="#" class="nav-logo">
                <span style="font-size:22px;font-weight:800;letter-spacing:-0.02em;background:linear-gradient(135deg,#1A3A5C 40%,#3B7FC4 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">SPeIP</span>
            </a>
            {{-- Sin botón extra en navbar: el único CTA está en el hero --}}
        </nav>

        {{-- ── HERO ── --}}
        <section class="hero">
            <div class="hero-inner">

                {{-- LEFT: TEXT --}}
                <div class="hero-content">
                    <div class="hero-eyebrow">
                        <span class="dot"></span>
                        Secretaría Nacional de Planificación
                    </div>

                    <h1 class="hero-title">
                        Bienvenido<br>
                        al <span class="accent">Nuevo</span>
                    </h1>
                    <span class="hero-subtitle-script">Sistema Institucional</span>

                    <p class="hero-tagline">Planificación e Inversión Pública</p>

                    <p class="hero-desc">
                        Plataforma integral para la gestión estratégica de planes institucionales,
                        objetivos de desarrollo nacional y seguimiento de inversión pública,
                        alineada al Plan Nacional de Desarrollo y la Agenda 2030.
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
                        <span class="hero-note">Acceso autorizado · <strong>SNP Ecuador</strong></span>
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

        {{-- ── FOOTER STRIP ── --}}
        <footer class="footer-strip">
            <span>© {{ date('Y') }}</span>
            <strong>SPeIP</strong>
            <span>·</span>
            <span>Sistema de Planificación Estratégica Institucional Pública</span>
            <span>· Ecuador</span>
        </footer>

    </body>
</html>