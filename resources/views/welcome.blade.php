<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Intranet</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body id="top" class="landing-page m-0 font-sans text-[#111827] bg-white leading-relaxed antialiased">
    <a href="#contenido-principal"
        class="fixed -top-full left-4 z-50 px-4 py-2.5 rounded-xl bg-[#1d4ed8] text-white font-semibold no-underline focus-visible:top-4 focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-[#111827] focus-visible:outline-offset-2">
        Saltar al contenido principal
    </a>

    <!-- Contenedor Hero con fondo dividido y navbar flotante redondeado -->
    <div class="landing-hero-wrapper relative overflow-clip bg-[#f1f4ff]">
        <div class="landing-hero-blue-bg hidden min-[920px]:block absolute inset-y-0 right-0 w-[38%] pointer-events-none overflow-hidden"
            aria-hidden="true"></div>

        <!-- Navbar blanco redondeado (sin logo de la fundación, enlaces centrados y único botón de ingreso) -->
        <header id="site-header" class="landing-site-header relative z-30 pt-[clamp(0.875rem,2vw,1.375rem)]">
            <div id="header-inner"
                class="landing-header-inner flex items-center justify-between gap-3 w-[min(100%-1.5rem,76rem)] sm:w-[min(100%-3rem,76rem)] mx-auto min-h-[4.125rem] py-2 pr-2.5 pl-5 sm:pr-3 sm:pl-6 bg-white border border-slate-200 rounded-full shadow-[0_1px_2px_rgb(15_23_42/0.04),0_12px_30px_-10px_rgb(37_78_219/0.12)] [&>*]:shrink-0 [&>*]:whitespace-nowrap">
                <a href="{{ url('/') }}"
                    class="landing-brand-link inline-flex items-center gap-2.5 text-[#111827] text-[1.2rem] font-extrabold tracking-[-0.025em] no-underline min-h-[2.75rem] px-1">
                    <span class="inline-block size-2.5 rounded-full bg-[#1d4ed8] shrink-0" aria-hidden="true"></span>
                    <span>FMJGH</span>
                </a>

                <nav class="landing-site-nav ml-auto" aria-label="Navegación principal">
                    <button
                        class="landing-menu-button inline-flex items-center justify-center gap-1.5 min-h-[2.625rem] px-4 py-2 rounded-full border border-slate-200 bg-[#f5f7ff] text-[#111827] text-sm font-bold cursor-pointer transition-colors duration-200 ease-out hover:bg-[#dbeafe] hover:border-blue-200 hover:text-[#1d4ed8]"
                        type="button"
                        popovertarget="site-menu"
                        popovertargetaction="toggle"
                        aria-controls="site-menu"
                        aria-expanded="false"
                    >
                        <svg class="size-[1.125rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <span>Menú</span>
                    </button>

                    <ul id="site-menu"
                        class="landing-site-menu p-2.5 list-none rounded-[1.25rem] border border-slate-200 bg-white shadow-[0_6px_12px_rgb(15_23_42/0.06),0_20px_42px_-12px_rgb(37_78_219/0.20)] overflow-auto"
                        popover="auto">
                        <li>
                            <a href="#como-ingresar"
                                class="landing-nav-pill inline-flex items-center justify-center w-full min-h-[2.5rem] px-[1.05rem] py-2 rounded-full bg-transparent text-[#111827] text-[0.9375rem] font-semibold leading-tight no-underline transition-[background-color,color,transform] duration-200 ease-out hover:bg-[#dbeafe] hover:text-[#1d4ed8] focus-visible:bg-[#dbeafe] focus-visible:text-[#1d4ed8] active:scale-[0.98]">
                                ¿Cómo Ingresar?
                            </a>
                        </li>
                        <li>
                            <a href="#de-que-se-trata"
                                class="landing-nav-pill inline-flex items-center justify-center w-full min-h-[2.5rem] px-[1.05rem] py-2 rounded-full bg-transparent text-[#111827] text-[0.9375rem] font-semibold leading-tight no-underline transition-[background-color,color,transform] duration-200 ease-out hover:bg-[#dbeafe] hover:text-[#1d4ed8] focus-visible:bg-[#dbeafe] focus-visible:text-[#1d4ed8] active:scale-[0.98]">
                                ¿De Qué Se Trata el Sitio?
                            </a>
                        </li>
                    </ul>
                </nav>

                @if (Route::has('login'))
                    <div class="flex items-center justify-self-end">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                                class="landing-nav-cta inline-flex items-center justify-center gap-2 min-h-[2.75rem] px-6 py-2.5 rounded-full bg-[#1d4ed8] text-white text-[0.9375rem] font-bold no-underline shadow-[0_8px_20px_-6px_rgb(29_78_216/0.35)] transition-[background-color,color,transform,box-shadow] duration-200 ease-out hover:bg-[#1e40af] hover:-translate-y-px">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="landing-nav-cta inline-flex items-center justify-center gap-2 min-h-[2.75rem] px-6 py-2.5 rounded-full bg-[#1d4ed8] text-white text-[0.9375rem] font-bold no-underline shadow-[0_8px_20px_-6px_rgb(29_78_216/0.35)] transition-[background-color,color,transform,box-shadow] duration-200 ease-out hover:bg-[#1e40af] hover:-translate-y-px">
                                Ingresar
                            </a>
                            {{-- @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="landing-nav-cta inline-flex items-center justify-center gap-2 min-h-[2.75rem] px-6 py-2.5 rounded-full bg-[#1d4ed8] text-white text-[0.9375rem] font-bold no-underline shadow-[0_8px_20px_-6px_rgb(29_78_216/0.35)] transition-[background-color,color,transform,box-shadow] duration-200 ease-out hover:bg-[#1e40af] hover:-translate-y-px">
                                Registrarse
                            </a>
                            @endif --}}
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        <!-- Hero Section -->
        <section class="relative z-10 pt-[clamp(2.5rem,5vw,4.5rem)] pb-[clamp(3.5rem,6vw,5.5rem)]"
            aria-labelledby="contenido-principal">
            <div
                class="w-[min(100%-2rem,76rem)] sm:w-[min(100%-3rem,76rem)] mx-auto grid grid-cols-1 min-[920px]:grid-cols-[minmax(0,1.02fr)_minmax(0,0.98fr)] items-center gap-[clamp(2.25rem,5vw,3.5rem)]">
                <!-- Zona Izquierda: textos originales intactos, sin botón duplicado -->
                <div class="flex flex-col items-start gap-5">
                    <h1 id="contenido-principal" tabindex="-1"
                        class="m-0 text-[clamp(2.35rem,1.55rem+3vw,4rem)] font-extrabold leading-[1.07] tracking-[-0.03em] text-[#111827] text-balance">
                        Sistema de <span class="text-[#1d4ed8]">Recursos Humanos</span>
                    </h1>

                    <p class="m-0 max-w-[48ch] text-[clamp(1.0625rem,1rem+0.35vw,1.2rem)] leading-[1.65] text-slate-600 text-pretty">
                        Gestiona y verifica tus recibos de pago de manera rápida y segura. Accede a toda la información relevante sobre tu estado actual desde nuestro sitio.
                    </p>
                </div>

                <!-- Zona Derecha: logo de la fundación sobre el fondo azul -->
                <div
                    class="relative grid place-items-center py-6 px-4 rounded-[1.75rem] bg-[linear-gradient(155deg,#254edb_0%,#1d4ed8_100%)] min-[920px]:bg-none min-[920px]:py-5 min-[920px]:px-0 min-[920px]:pl-3 min-[920px]:justify-items-start">
                    <div
                        class="landing-hero-showcase relative w-[min(100%,26rem)] p-[clamp(1.75rem,4vw,2.75rem)] rounded-[1.75rem] bg-white border-4 border-white/85 shadow-[0_24px_50px_-12px_rgb(15_23_42/0.22)]">
                        <img
                            src="{{ asset('img/logo3.6.png') }}"
                            alt="Fundación Misión José Gregorio Hernández"
                            class="block w-full max-w-[20rem] mx-auto h-auto object-contain"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </div>
                </div>
            </div>
        </section>
    </div>

    <main>
        <!-- Tarjetas del flujo de ingreso (3 tarjetas) -->
        <section id="como-ingresar"
            class="landing-steps-section scroll-mt-6 py-[clamp(3.5rem,6vw,5.5rem)] bg-[#f5f7ff] border-y border-blue-100"
            aria-labelledby="titulo-flujo-ingreso">
            <div class="w-[min(100%-2rem,76rem)] sm:w-[min(100%-3rem,76rem)] mx-auto">
                <header class="max-w-[42rem] mx-auto mb-[clamp(2rem,4vw,3.25rem)] text-center">
                    <h2 id="titulo-flujo-ingreso"
                        class="m-0 text-[clamp(1.75rem,1.35rem+1.5vw,2.5rem)] font-extrabold leading-[1.18] tracking-[-0.025em] text-[#111827] text-balance">
                        ¿Cómo ingresar y usar la plataforma?
                    </h2>
                </header>

                <ol class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,17.5rem),1fr))] gap-6 list-none m-0 p-0">
                    <!-- Tarjeta 1 -->
                    <li class="landing-step-item">
                        <article
                            class="landing-step-card gap-4 p-[clamp(1.5rem,3cqi,2rem)] rounded-[1.25rem] bg-white border border-slate-200 shadow-[0_1px_2px_rgb(15_23_42/0.04),0_12px_30px_-10px_rgb(37_78_219/0.12)] transition-[transform,box-shadow,border-color] duration-200 ease-out hover:-translate-y-1 hover:shadow-[0_6px_12px_rgb(15_23_42/0.06),0_20px_42px_-12px_rgb(37_78_219/0.20)] hover:border-blue-200">
                            <div class="flex items-center justify-between gap-4">
                                <span
                                    class="inline-grid place-items-center size-12 rounded-[0.875rem] bg-[#1d4ed8] text-white shadow-[0_6px_14px_rgb(29_78_216/0.22)] shrink-0"
                                    aria-hidden="true">
                                    <svg class="size-[1.375rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                </span>
                                <span
                                    class="tabular-nums text-sm font-extrabold text-[#1d4ed8]">
                                    Paso 01
                                </span>
                            </div>
                            <h3 class="m-0 text-xl font-bold leading-[1.3] text-[#111827] text-balance">
                                Haz clic en Ingresar
                            </h3>
                            <p class="m-0 text-[0.96875rem] leading-[1.65] text-slate-600 text-pretty [&_strong]:text-[#111827] [&_strong]:font-bold">
                                Para comenzar, presiona click en el botón azul en la parte superior derecha de la pantalla, llamado <strong>Ingresar</strong> ubicado en la barra de navegación superior para acceder al formulario de entrada.
                            </p>
                        </article>
                    </li>

                    <!-- Tarjeta 2 -->
                    <li class="landing-step-item">
                        <article
                            class="landing-step-card gap-4 p-[clamp(1.5rem,3cqi,2rem)] rounded-[1.25rem] bg-white border border-slate-200 shadow-[0_1px_2px_rgb(15_23_42/0.04),0_12px_30px_-10px_rgb(37_78_219/0.12)] transition-[transform,box-shadow,border-color] duration-200 ease-out hover:-translate-y-1 hover:shadow-[0_6px_12px_rgb(15_23_42/0.06),0_20px_42px_-12px_rgb(37_78_219/0.20)] hover:border-blue-200">
                            <div class="flex items-center justify-between gap-4">
                                <span
                                    class="inline-grid place-items-center size-12 rounded-[0.875rem] bg-[#1d4ed8] text-white shadow-[0_6px_14px_rgb(29_78_216/0.22)] shrink-0"
                                    aria-hidden="true">
                                    <svg class="size-[1.375rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                                    </svg>
                                </span>
                                <span
                                    class="tabular-nums text-sm font-extrabold text-[#1d4ed8]">
                                    Paso 02
                                </span>
                            </div>
                            <h3 class="m-0 text-xl font-bold leading-[1.3] text-[#111827] text-balance">
                                Ingresa con tu cédula
                            </h3>
                            <p class="m-0 text-[0.96875rem] leading-[1.65] text-slate-600 text-pretty [&_strong]:text-[#111827] [&_strong]:font-bold">
                                Introduce tu usuario Y contraseña, luego haz clic en el boton de color negro llamado <strong>INICIAR SESION</strong>.
                            </p>
                        </article>
                    </li>

                    <!-- Tarjeta 3 -->
                    <li class="landing-step-item">
                        <article
                            class="landing-step-card gap-4 p-[clamp(1.5rem,3cqi,2rem)] rounded-[1.25rem] bg-white border border-slate-200 shadow-[0_1px_2px_rgb(15_23_42/0.04),0_12px_30px_-10px_rgb(37_78_219/0.12)] transition-[transform,box-shadow,border-color] duration-200 ease-out hover:-translate-y-1 hover:shadow-[0_6px_12px_rgb(15_23_42/0.06),0_20px_42px_-12px_rgb(37_78_219/0.20)] hover:border-blue-200">
                            <div class="flex items-center justify-between gap-4">
                                <span
                                    class="inline-grid place-items-center size-12 rounded-[0.875rem] bg-[#1d4ed8] text-white shadow-[0_6px_14px_rgb(29_78_216/0.22)] shrink-0"
                                    aria-hidden="true">
                                    <svg class="size-[1.375rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                </span>
                                <span
                                    class="tabular-nums text-sm font-extrabold text-[#1d4ed8]">
                                    Paso 03
                                </span>
                            </div>
                            <h3 class="m-0 text-xl font-bold leading-[1.3] text-[#111827] text-balance">
                                Elige tu opción
                            </h3>
                            <p class="m-0 text-[0.96875rem] leading-[1.65] text-slate-600 text-pretty [&_strong]:text-[#111827] [&_strong]:font-bold">
                                Una vez dentro del sistema podrás elegir entre las dos opciones disponibles: <strong>Panel</strong>, donde podra ver tus recibos de pago y la segunda opcion llamada <strong>Constancia</strong> en donde podra generar de forma automatica su constancia de trabajo.
                            </p>
                        </article>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Sección Final (propósito del sistema estilo Hostinger sobre fondo blanco) -->
        <section id="de-que-se-trata" class="scroll-mt-6 py-[clamp(4rem,7vw,6.5rem)] bg-white"
            aria-labelledby="titulo-acerca-sitio">
            <div
                class="w-[min(100%-2rem,76rem)] sm:w-[min(100%-3rem,76rem)] mx-auto grid grid-cols-1 min-[900px]:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] items-center gap-[clamp(2.75rem,5vw,4.5rem)]">
                <!-- Izquierda: foto oscurecida + tipografía central + píldoras con flecha derecha -->
                <div class="relative pt-4 pb-7 px-3 sm:px-5">
                    <div
                        class="landing-about-pill absolute z-[4] top-[14%] left-1 sm:top-[22%] sm:left-0 inline-flex items-center gap-2 sm:gap-3 py-[0.55rem] pr-[0.55rem] pl-3.5 rounded-2xl bg-white/95 backdrop-blur-md border border-blue-100/90 shadow-[0_18px_38px_-8px_rgb(15_23_42/0.22),0_0_0_1px_rgb(29_78_216/0.06)] text-slate-900 text-[0.84375rem] sm:text-[0.9375rem] font-bold whitespace-nowrap"
                        aria-hidden="true">
                        <span
                            class="inline-grid place-items-center size-8 rounded-[0.625rem] bg-[#eef2ff] text-[#1d4ed8] shrink-0">
                            <svg class="size-[1.05rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25" />
                            </svg>
                        </span>
                        <span>Constancia de trabajo</span>
                        <span
                            class="inline-grid place-items-center size-[2.125rem] rounded-[0.6875rem] bg-[#dbeafe] text-[#1d4ed8] shrink-0">
                            <svg class="size-[1.05rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </div>

                    <div
                        class="landing-about-frame relative aspect-[4/3] w-full rounded-3xl overflow-clip bg-slate-900 shadow-[0_24px_48px_-12px_rgb(15_23_42/0.22),18px_18px_48px_-14px_rgb(37_99_235/0.28)]">
                        <img
                            src="{{ asset('img/about-docs.jpg') }}"
                            alt="Personal gestionando documentos y constancias institucionales"
                            class="block w-full h-full object-cover object-center brightness-[0.76] contrast-[1.06]"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgb(15_23_42/0.16)_0%,rgb(15_23_42/0.36)_52%,rgb(15_23_42/0.80)_100%)] pointer-events-none"
                            aria-hidden="true"></div>

                        <div class="absolute bottom-[clamp(2.35rem,5vw,3.25rem)] inset-x-5 z-[2] text-center pointer-events-none"
                            aria-hidden="true">
                            <span
                                class="block text-[clamp(1.75rem,1.15rem+2.3vw,2.75rem)] font-black leading-[0.96] tracking-[-0.025em] uppercase text-white [text-shadow:0_6px_24px_rgb(0_0_0/0.45)]">
                                Rápido y Seguro
                            </span>
                        </div>

                        <div class="absolute bottom-[1.125rem] left-[1.375rem] z-[2] flex items-center gap-1.5 pointer-events-none"
                            aria-hidden="true">
                            <span class="block h-[0.4375rem] w-6 rounded-full bg-white"></span>
                            <span class="block size-[0.4375rem] rounded-full bg-white/55"></span>
                            <span class="block size-[0.4375rem] rounded-full bg-white/55"></span>
                        </div>
                    </div>

                    <div
                        class="landing-about-pill absolute z-[4] bottom-0 right-1 sm:right-0 inline-flex items-center gap-2 sm:gap-3 py-[0.65rem] pr-[0.65rem] pl-[1.125rem] rounded-2xl bg-white border border-blue-100/90 shadow-[0_18px_38px_-8px_rgb(15_23_42/0.22),0_0_0_1px_rgb(29_78_216/0.06)] text-slate-900 text-[0.84375rem] sm:text-[0.9375rem] font-bold whitespace-nowrap"
                        aria-hidden="true">
                        <span>Reportes de pago</span>
                        <span
                            class="inline-grid place-items-center size-[2.125rem] rounded-[0.6875rem] bg-[#dbeafe] text-[#1d4ed8] shrink-0">
                            <svg class="size-[1.05rem]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Derecha: descripción sobre fondo blanco con letras negras -->
                <div class="flex flex-col items-start gap-5">
                    <p class="m-0 text-[0.9375rem] font-bold text-[#1d4ed8]">Plataforma oficial</p>
                    <h2 id="titulo-acerca-sitio"
                        class="m-0 text-[clamp(1.85rem,1.35rem+1.8vw,2.75rem)] font-extrabold leading-[1.14] tracking-[-0.025em] text-black text-balance">
                        ¿De qué se trata el sitio?
                    </h2>
                    <p class="m-0 max-w-[56ch] text-[1.0625rem] leading-[1.7] text-[#111827] text-pretty">
                        Este es el sitio oficial de la institución, donde podrás verificar tus recibos de pago y acceder a más información acerca de tu estado actual. Diseñado para ser intuitivo y fácil de usar, nuestro sistema te permite gestionar tus finanzas y constancias de manera eficiente.
                    </p>

                    <ul class="grid gap-3 list-none mt-1 mb-0 p-0">
                        <li class="flex items-start gap-2.5 text-[0.96875rem] font-semibold text-black">
                            <svg class="size-5 mt-[0.1875rem] text-[#1d4ed8] shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>Verifica tus recibos de pago de manera rápida y segura.</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-[0.96875rem] font-semibold text-black">
                            <svg class="size-5 mt-[0.1875rem] text-[#1d4ed8] shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>Gestiona y descarga tus constancias de forma intuitiva.</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-[0.96875rem] font-semibold text-black">
                            <svg class="size-5 mt-[0.1875rem] text-[#1d4ed8] shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                            </svg>
                            <span>Accede a información relevante sobre tu estado actual.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="landing-footer bg-[#1d4ed8] text-white pt-[clamp(3rem,5vw,4.5rem)] pb-8">
        <div class="w-[min(100%-2rem,76rem)] sm:w-[min(100%-3rem,76rem)] mx-auto">
            <a href="{{ url('/') }}"
                class="inline-block mb-9 text-2xl font-extrabold tracking-[-0.03em] text-white no-underline">
                FMJGH.
            </a>

            <div
                class="grid grid-cols-1 min-[820px]:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)] gap-10 items-end pb-11 border-b border-dotted border-white/40">
                <nav aria-label="Enlaces institucionales">
                    <ul class="grid grid-cols-[repeat(auto-fit,minmax(10.5rem,1fr))] gap-x-8 gap-y-3.5 list-none m-0 p-0">
                        <li>
                            <a href="http://misionjosegregoriohernandez.gob.ve/?page_id=44"
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Quienes somos
                            </a>
                        </li>
                        <li>
                            <a href="http://misionjosegregoriohernandez.gob.ve/"
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Blog
                            </a>
                        </li>
                        <li>
                            <a href="http://misionjosegregoriohernandez.gob.ve/?page_id=28"
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Contacto
                            </a>
                        </li>
                        <li>
                            <a href="http://misionjosegregoriohernandez.gob.ve/?page_id=6427"
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Servicios
                            </a>
                        </li>
                        <li>
                            <a href=""
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Terminos y condiciones
                            </a>
                        </li>
                        <li>
                            <a href=""
                                class="inline-flex items-center min-h-8 text-white/90 text-[0.96875rem] font-semibold no-underline transition-colors duration-150 ease-out hover:text-white hover:underline hover:underline-offset-4">
                                Privacidad
                            </a>
                        </li>
                    </ul>
                </nav>

                <div class="flex flex-col items-start min-[820px]:items-end min-[820px]:text-right gap-1.5">
                    <p class="m-0 text-xs font-bold tracking-[0.08em] uppercase text-white/80">Fundacion Mision</p>
                    <p class="m-0 text-white text-[clamp(1.85rem,1.35rem+2vw,3rem)] font-bold leading-[1.08] tracking-[-0.03em]">
                        Jose Gregorio Hernandez
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-5 pt-7">
                <p class="m-0 text-[0.9rem] text-white/90">
                    © 2025 FMJGH. Todos los derechos reservados.
                </p>

                <div class="flex items-center gap-3">
                    <a href="https://www.facebook.com/FMisionJGH?locale=es_LA"
                        class="landing-social-link inline-grid place-items-center size-11 rounded-[0.625rem] text-white bg-white/15 no-underline transition-[background-color,transform] duration-150 ease-out hover:bg-white/25 hover:-translate-y-0.5">
                        <span class="sr-only">Facebook</span>
                        <svg class="size-5" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/fmisionjgh/#"
                        class="landing-social-link inline-grid place-items-center size-11 rounded-[0.625rem] text-white bg-white/15 no-underline transition-[background-color,transform] duration-150 ease-out hover:bg-white/25 hover:-translate-y-0.5">
                        <span class="sr-only">Instagram</span>
                        <svg class="size-5" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (() => {
            if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
                const script = document.createElement('script');
                script.type = 'module';
                script.src = 'https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js';
                document.head.appendChild(script);
            }

            const header = document.getElementById('site-header');
            const inner = document.getElementById('header-inner');
            const menuButton = header ? header.querySelector('.landing-menu-button') : null;
            const menu = document.getElementById('site-menu');
            if (!header || !inner || !menuButton || !menu) return;

            let lastWidth = inner.clientWidth;

            const measureAndSync = (forceMeasure = false) => {
                const isWideNow = header.classList.contains('is-wide');
                const currentWidth = inner.clientWidth;
                const grew = currentWidth > lastWidth;
                lastWidth = currentWidth;

                if (!isWideNow && !forceMeasure && !grew) {
                    return;
                }

                const wasOpen = !isWideNow && menu.matches(':popover-open');

                header.classList.add('is-measuring');
                header.classList.add('is-wide');
                menu.removeAttribute('popover');

                const fits = inner.scrollWidth <= inner.clientWidth;

                if (fits) {
                    menuButton.setAttribute('aria-expanded', 'false');
                } else {
                    header.classList.remove('is-wide');
                    menu.setAttribute('popover', 'auto');
                    if (wasOpen && typeof menu.showPopover === 'function') {
                        menu.showPopover();
                    }
                }

                requestAnimationFrame(() => {
                    header.classList.remove('is-measuring');
                });
            };

            measureAndSync(true);

            if (typeof ResizeObserver !== 'undefined') {
                const observer = new ResizeObserver(() => measureAndSync(false));
                observer.observe(inner);
                observer.observe(menu);
            } else {
                window.addEventListener('resize', () => measureAndSync(true));
            }

            menu.addEventListener('toggle', (event) => {
                menuButton.setAttribute('aria-expanded', event.newState === 'open' ? 'true' : 'false');
            });

            menu.querySelectorAll('a[href^="#"]').forEach((link) => {
                link.addEventListener('click', (event) => {
                    if (!header.classList.contains('is-wide') && menu.matches(':popover-open') && typeof menu.hidePopover === 'function') {
                        event.preventDefault();
                        const hash = link.getAttribute('href');
                        const target = hash ? document.querySelector(hash) : null;
                        menu.hidePopover();
                        if (target) {
                            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                            target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
                            history.replaceState(null, '', hash);
                        }
                    }
                });
            });
        })();
    </script>
</body>

</html>
