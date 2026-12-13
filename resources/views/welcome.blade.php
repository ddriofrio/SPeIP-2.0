<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPeIP – Sistema de Planificación e Inversión Pública</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(resource_path('views/welcome.blade.php')) }}-{{ filemtime(public_path('css/welcome.css')) }}">
    </head>
    <body>

        {{-- ── NAVBAR ── --}}
        <nav>
            {{-- LOGO INLINE — no depende de archivo externo --}}
            <a href="#inicio" class="nav-logo">
                <span class="logo-text">SPeIP</span>
            </a>
            <div class="nav-links">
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

                <div class="hero-content">
                    <div class="hero-eyebrow">
                        <span class="dot"></span>
                        Planificación e inversión pública
                    </div>

                    <h1 class="hero-title">
                        Bienvenido al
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
                                Acceder al sistema
                            </a>
                        @endif
                    </div>
                </div>

                <div class="hero-visual">

                    <div class="img-circle">
                        <img
                            src="https://www.questionpro.com/blog/wp-content/uploads/2024/01/2629-Portada-herramientas-de-planificacion.jpg"
                            alt="Herramientas de planificación"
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

                {{-- Cambia estos colores por tarjeta: accent (franja), surface (fondo), ink (título), muted (descripción), border (borde). --}}
                <div class="stats-grid">
                    <article class="stat-card" style="
                        --card-accent: #1A3A5C;
                        --card-surface: #FFFFFF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                        --card-border: rgba(26,58,92,.09);
                    ">
                        <span class="stat-label">Instituciones activas</span>
                        <strong>{{ number_format($estadisticas['instituciones_activas']) }}</strong>
                        <span class="stat-description">Entidades públicas que registran su planificación institucional.</span>
                    </article>
                    <article class="stat-card" style="
                        --card-accent: #1B9AAA;
                        --card-surface: #FFFFFF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                        --card-border: rgba(26,58,92,.09);
                    ">
                        <span class="stat-label">Usuarios activos</span>
                        <strong>{{ number_format($estadisticas['usuarios_activos']) }}</strong>
                        <span class="stat-description">Cuentas institucionales habilitadas para apoyar este trabajo.</span>
                    </article>
                    <article class="stat-card" style="
                        --card-accent: #94de24;
                        --card-surface: #FFFFFF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                        --card-border: rgba(58, 62, 59, 0.14);
                    ">
                        <span class="stat-label">Proyectos registrados</span>
                        <strong>{{ number_format($estadisticas['proyectos_registrados']) }}</strong>
                        <span class="stat-description">Iniciativas de inversión vinculadas a necesidades y prioridades públicas.</span>
                    </article>
                    <article class="stat-card" style="
                        --card-accent: #dfe836;
                        --card-surface: #FFFFFF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                        --card-border: rgba(26,58,92,.09);
                    ">
                        <span class="stat-label">Metas registradas</span>
                        <strong>{{ number_format($estadisticas['metas_registradas']) }}</strong>
                        <span class="stat-description">Resultados esperados que ayudan a orientar la acción institucional.</span>
                    </article>
                    <article class="stat-card" style="
                        --card-accent: #1A3A5C;
                        --card-surface: #FFFFFF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                        --card-border: rgba(26,58,92,.09);
                    ">
                        <span class="stat-label">Planes activos</span>
                        <strong>{{ number_format($estadisticas['planes_activos']) }}</strong>
                        <span class="stat-description">Planes institucionales vigentes en el sistema.</span>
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
                    <article class="about-card" style="
                        --card-accent: #1A3A5C;
                        --card-surface: #F3F7FB;
                        --card-border: #E0E8EF;
                        --card-ink: #1A3A5C;
                        --card-muted: #5C7083;
                    ">
                        <div class="about-mark" aria-hidden="true">S</div>
                        <h3>¿Qué hace la Secretaría?</h3>
                        <p>Ejerce la rectoría de la planificación nacional y coordina su articulación con los distintos niveles de gobierno, vinculando objetivos de desarrollo con planes y prioridades de inversión pública.</p>
                    </article>
                    <article class="about-card" style="
                        --card-accent: #1B9AAA;
                        --card-surface: #EAF7F7;
                        --card-border: #D6EDEC;
                        --card-ink: #1A3A5C;
                        --card-muted: #5C7083;
                    ">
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
                    <article class="community-card" style="
                        --card-accent: #1A3A5C;
                        --card-surface: #FFFFFF;
                        --card-border: #E0E8EF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                    ">
                        <span class="role-number">01</span>
                        <h3>Secretaría Nacional de Planificación</h3>
                        <p>Orienta y articula la planificación nacional con visión técnica, territorial y de desarrollo.</p>
                    </article>
                    <article class="community-card" style="
                        --card-accent: #23de45;
                        --card-surface: #FFFFFF;
                        --card-border: #E0E8EF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                    ">
                        <span class="role-number">02</span>
                        <h3>Ministerios e instituciones públicas</h3>
                        <p>Definen planes y acciones relacionados con sus competencias y con las prioridades nacionales.</p>
                    </article>
                    <article class="community-card" style="
                        --card-accent: #C8922A;
                        --card-surface: #FFFFFF;
                        --card-border: #E0E8EF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                    ">
                        <span class="role-number">03</span>
                        <h3>Gobiernos autónomos descentralizados</h3>
                        <p>Incorporan las prioridades de sus territorios y contribuyen al desarrollo local.</p>
                    </article>
                    <article class="community-card" style="
                        --card-accent: #1B9AAA;
                        --card-surface: #FFFFFF;
                        --card-border: #E0E8EF;
                        --card-ink: #1A3A5C;
                        --card-muted: #718096;
                    ">
                        <span class="role-number">04</span>
                        <h3>Ciudadanía</h3>
                        <p>Es el centro de la gestión pública y la destinataria de los servicios, oportunidades y resultados del desarrollo.</p>
                    </article>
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
                    <a class="social-link" href="https://www.facebook.com/PlanificacionEc/" target="_blank" rel="noopener noreferrer">
                        <span class="social-symbol" aria-hidden="true">f</span>
                        Facebook · @PlanificacionEc</a>
                    <a class="social-link" href="https://www.instagram.com/PlanificacionEc/" target="_blank" rel="noopener noreferrer">
                        <span class="social-symbol" aria-hidden="true">◎</span>
                        Instagram · @PlanificacionEc</a>
                    <a class="social-link" href="https://x.com/PlanificacionEc" target="_blank" rel="noopener noreferrer">
                        <span class="social-symbol" aria-hidden="true">X</span>
                        X · @PlanificacionEc</a>
                    <a class="social-link" href="https://ec.linkedin.com/company/planificacionec" target="_blank" rel="noopener noreferrer">
                        <span class="social-symbol" aria-hidden="true">in</span>
                        LinkedIn · Secretaría Nacional de Planificación</a>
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
