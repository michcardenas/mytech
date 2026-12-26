@extends('layouts.app-home')

{{--
    Landing geo-comercial: Desarrollo de software a la medida en Bogotá.
    Objetivo SEO: capturar el clúster "desarrollo de software (a la medida)(en) bogotá"
    (700+ impresiones/trimestre, 0 clics en Search Console = página 2) con una página
    de intención comercial, no un blog informativo.
    SEO (title, meta, OG, schema) vive en el registro `seo` de esta Page
    (slug = desarrollo-de-software-bogota), editable desde /admin/seo/{id}/edit.
    Aquí solo va el CONTENIDO + el FAQPage (via head_extras).
--}}

@php
    $waNumber = '573337246403';
    $waMsg = rawurlencode('Hola, busco una empresa de desarrollo de software a la medida en Bogotá. Quiero cotizar un proyecto.');
    $waUrl = 'https://wa.me/'.$waNumber.'?text='.$waMsg;

    // Servicios -> enlazan a cada landing de servicio (internal linking + SEO)
    $servicios = [
        ['icon' => 'code', 'title' => 'Software a la medida', 'desc' => 'Plataformas SaaS, paneles y sistemas hechos a tu operación, no a una plantilla.', 'url' => '/software-a-la-medida'],
        ['icon' => 'dashboard', 'title' => 'ERP a la medida', 'desc' => 'Inventario, ventas, cartera, producción y contabilidad en una sola plataforma.', 'url' => '/software-erp-a-la-medida'],
        ['icon' => 'funnel', 'title' => 'CRM a la medida', 'desc' => 'Pipeline, leads, seguimiento y reportes integrados con WhatsApp y correo.', 'url' => '/software-crm-a-la-medida'],
        ['icon' => 'cart', 'title' => 'E-commerce a la medida', 'desc' => 'Tiendas online con pagos (Wompi, Stripe, Mercado Pago), inventario y SEO.', 'url' => '/desarrollo-ecommerce'],
        ['icon' => 'mobile', 'title' => 'Apps móviles', 'desc' => 'Apps iOS y Android con una sola base de código, backend y publicación en tiendas.', 'url' => '/desarrollo-de-apps-moviles'],
        ['icon' => 'invoice', 'title' => 'Facturación electrónica DIAN', 'desc' => 'Facturación homologada por la DIAN integrada a tu software y a SIIGO.', 'url' => '/software-facturacion-electronica-dian'],
        ['icon' => 'plug', 'title' => 'Integración de sistemas', 'desc' => 'Conectamos ERP, CRM, pagos, DIAN y cualquier API para que tus sistemas hablen.', 'url' => '/integracion-de-sistemas'],
        ['icon' => 'bot', 'title' => 'Chatbots con IA', 'desc' => 'Asistentes con IA para WhatsApp que atienden, cobran y agendan 24/7.', 'url' => '/chatbots-ia-whatsapp'],
    ];

    // Casos reales en Colombia (enlace interno al caso = prueba + SEO)
    $casos = [
        ['nombre' => 'Sinden', 'ciudad' => 'Colombia', 'slug' => 'sinden-ordenes-produccion', 'desc' => 'ERP de órdenes y producción para taller metalmecánico'],
        ['nombre' => 'CLC & CIA', 'ciudad' => 'Colombia', 'slug' => 'clc-facturacion-electronica', 'desc' => 'Facturación electrónica DIAN y exportación'],
        ['nombre' => 'Protección Laboral', 'ciudad' => 'Colombia', 'slug' => 'proteccion-laboral', 'desc' => 'Software de gestión jurídica laboral por etapas'],
    ];

    $porque = [
        ['icon' => 'map', 'title' => 'Equipo en Colombia', 'desc' => 'Reuniones presenciales en Bogotá o remotas, en tu misma zona horaria y en español.'],
        ['icon' => 'invoice', 'title' => 'Conocemos la DIAN', 'desc' => 'Facturación electrónica, documentos soporte y SIIGO: sabemos cómo factura una empresa colombiana.'],
        ['icon' => 'money', 'title' => 'Cotización en pesos y por fases', 'desc' => 'Precios claros en COP, por fases y sin sorpresas. Empiezas con lo esencial y escalas.'],
        ['icon' => 'shield', 'title' => 'El código y los datos son tuyos', 'desc' => 'Sin licencias por usuario ni dependencia de un proveedor externo. Tú eres el dueño.'],
    ];

    $pasos = [
        ['num' => '01', 'title' => 'Descubrimos', 'desc' => 'Entendemos tu operación y objetivos. Salimos con un plan técnico claro y sin ambigüedades.'],
        ['num' => '02', 'title' => 'Diseñamos', 'desc' => 'Arquitectura, stack e integraciones + UX, validado contigo antes de escribir una línea de código.'],
        ['num' => '03', 'title' => 'Construimos', 'desc' => 'Desarrollo iterativo con previews semanales. Código limpio, documentado y probado.'],
        ['num' => '04', 'title' => 'Lanzamos y soportamos', 'desc' => 'Deploy, capacitación y soporte continuo. Iteramos con nuevos módulos cuando los necesites.'],
    ];

    $faqs = [
        [
            'q' => '¿Hacen desarrollo de software a la medida en Bogotá?',
            'a' => 'Sí. Somos una empresa colombiana y desarrollamos software a la medida para empresas de Bogotá y toda Colombia: aplicaciones web, plataformas SaaS, ERPs, CRMs, tiendas e-commerce y apps móviles. Trabajamos con reuniones presenciales en Bogotá o 100% remotas, según prefieras.',
        ],
        [
            'q' => '¿Cuánto cuesta desarrollar software a la medida en Bogotá?',
            'a' => 'Depende del alcance, pero un proyecto a la medida arranca desde aproximadamente USD 1.500 (~$6.000.000 COP) para un panel o MVP, y escala según módulos, usuarios e integraciones. Cotizamos en pesos, por fases y sin sorpresas. Puedes leer nuestra guía de precios reales de desarrollo de software en Bogotá en el blog.',
        ],
        [
            'q' => '¿Qué tipo de software desarrollan?',
            'a' => 'Software a la medida en Laravel: plataformas SaaS, ERPs y paneles administrativos, CRMs, tiendas e-commerce, apps móviles iOS y Android, integración de sistemas y APIs, facturación electrónica DIAN y chatbots con IA para WhatsApp.',
        ],
        [
            'q' => '¿Se integra con la facturación electrónica de la DIAN y con SIIGO?',
            'a' => 'Sí. Integramos tu software con la facturación electrónica homologada por la DIAN (facturas, notas y documentos soporte en XML UBL 2.1, CUFE) y con SIIGO, además de pasarelas de pago, WhatsApp y cualquier API que uses.',
        ],
        [
            'q' => '¿Trabajan solo en Bogotá o en toda Colombia?',
            'a' => 'Tenemos base en Colombia y atendemos empresas en Bogotá, el resto del país y otros países de LATAM, USA y Europa. Para clientes en Bogotá ofrecemos reuniones presenciales; para el resto, trabajamos de forma remota con previews semanales.',
        ],
        [
            'q' => '¿El código y los datos quedan a mi nombre?',
            'a' => 'Sí. A diferencia del software enlatado por suscripción, con una solución a la medida eres dueño del código y de los datos. No dependes de los planes ni de las decisiones de un proveedor externo y puedes escalar cuando quieras.',
        ],
    ];
@endphp

@section('content')

{{-- ============================================================= --}}
{{-- HERO                                                          --}}
{{-- ============================================================= --}}
<section class="mt-bg-hero relative overflow-hidden bg-white pt-36 pb-24 md:pb-28">
    <div class="mt-bg-hero-glow" aria-hidden="true"></div>

    <div class="mt-container relative z-10">
        <div class="grid lg:grid-cols-2 gap-14 lg:gap-10 items-center">

            {{-- Copy --}}
            <div class="max-w-xl">
                <div data-animate>
                    <span class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full border border-mt-accent-line bg-mt-accent-soft text-mt-accent font-mono text-[11px] uppercase tracking-[0.18em]">
                        <span class="w-1.5 h-1.5 rounded-full bg-mt-accent animate-pulse-soft"></span>
                        Bogotá · Colombia · Software a la medida
                    </span>
                </div>

                <h1 class="mt-7 text-hero font-display text-mt-text" data-animate>
                    Desarrollo de software a la medida en <span class="text-mt-accent">Bogotá</span>
                </h1>

                <p class="mt-7 text-base md:text-lg text-mt-text-2 leading-relaxed" data-animate>
                    Somos una empresa colombiana que diseña y desarrolla aplicaciones web, plataformas SaaS, ERPs, CRMs y apps móviles sobre Laravel. Para empresas de Bogotá que necesitan software hecho a su operación &mdash; con reuniones presenciales o remotas y el código de su lado.
                </p>

                <ul class="mt-9 space-y-3.5" data-animate>
                    @foreach ([
                        'Equipo en Colombia: reuniones en Bogotá o remotas, en tu zona horaria',
                        'Integramos facturación DIAN, SIIGO, pagos y WhatsApp',
                        'Cotización en pesos, por fases y sin sorpresas',
                    ] as $bullet)
                        <li class="flex items-start gap-3 text-mt-text">
                            <span class="flex-shrink-0 w-6 h-6 mt-0.5 rounded-full bg-mt-accent-soft border border-mt-accent-line flex items-center justify-center">
                                <svg class="w-3 h-3 text-mt-accent" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-base md:text-[17px]">{{ $bullet }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-11 flex flex-wrap gap-3.5" data-animate>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="mt-btn-primary">
                        Cotizar mi proyecto
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#servicios" class="mt-btn-ghost">
                        Ver qué desarrollamos
                    </a>
                </div>

                <div class="mt-12 pt-8 border-t border-mt-border grid grid-cols-3 gap-x-6 sm:gap-x-10 gap-y-6 max-w-lg" data-animate>
                    <div>
                        <div class="text-3xl md:text-4xl font-display font-semibold text-mt-text leading-none tracking-tight flex items-baseline">+<span data-counter="37" data-counter-decimals="0" aria-label="37">0</span></div>
                        <div class="mt-2 text-[11px] font-mono uppercase tracking-[0.16em] text-mt-text-2 leading-snug">Proyectos entregados</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-display font-semibold text-mt-text leading-none tracking-tight flex items-baseline">+<span data-counter="11" data-counter-decimals="0" aria-label="11">0</span></div>
                        <div class="mt-2 text-[11px] font-mono uppercase tracking-[0.16em] text-mt-text-2 leading-snug">Países</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-display font-semibold text-mt-text leading-none tracking-tight">24h</div>
                        <div class="mt-2 text-[11px] font-mono uppercase tracking-[0.16em] text-mt-text-2 leading-snug">Respuesta</div>
                    </div>
                </div>
            </div>

            {{-- Mockup de dashboard / panel --}}
            <div class="relative flex justify-center lg:justify-end" data-animate>
                <div class="mt-bg-window">
                    <div class="mt-bg-window-bar">
                        <span class="mt-bg-dot" style="background:#ff5f57"></span>
                        <span class="mt-bg-dot" style="background:#febc2e"></span>
                        <span class="mt-bg-dot" style="background:#28c840"></span>
                        <span class="mt-bg-urlbar">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                            panel.tuempresa.com.co
                        </span>
                    </div>
                    <div class="mt-bg-app">
                        <aside class="mt-bg-side" aria-hidden="true">
                            <span class="mt-bg-logo"></span>
                            <span class="mt-bg-nav is-active"></span>
                            <span class="mt-bg-nav"></span>
                            <span class="mt-bg-nav"></span>
                            <span class="mt-bg-nav"></span>
                        </aside>
                        <div class="mt-bg-main">
                            <div class="mt-bg-kpis">
                                <div class="mt-bg-kpi">
                                    <span class="mt-bg-kpi-label">Ventas</span>
                                    <span class="mt-bg-kpi-val">$48.2M</span>
                                </div>
                                <div class="mt-bg-kpi">
                                    <span class="mt-bg-kpi-label">Facturas DIAN</span>
                                    <span class="mt-bg-kpi-val">1.284</span>
                                </div>
                                <div class="mt-bg-kpi">
                                    <span class="mt-bg-kpi-label">Activos</span>
                                    <span class="mt-bg-kpi-val">96%</span>
                                </div>
                            </div>
                            <div class="mt-bg-chart" aria-hidden="true">
                                <span style="height:38%"></span>
                                <span style="height:58%"></span>
                                <span style="height:46%"></span>
                                <span style="height:72%"></span>
                                <span style="height:63%"></span>
                                <span style="height:88%"></span>
                                <span style="height:78%"></span>
                            </div>
                            <div class="mt-bg-rows" aria-hidden="true">
                                <span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- TRUST BAR                                                     --}}
{{-- ============================================================= --}}
<section class="bg-mt-bg-2 border-y border-mt-border py-8">
    <div class="mt-container">
        <div class="flex flex-wrap items-center justify-center gap-x-8 gap-y-4 text-mt-text-2">
            <span class="font-mono text-[11px] uppercase tracking-[0.16em] text-mt-text-3">Stack</span>
            @foreach (['Laravel', 'React · Vue', 'Filament', 'MySQL', 'APIs REST', 'Facturación DIAN'] as $item)
                <span class="inline-flex items-center gap-2 text-sm font-medium text-mt-text">
                    <span class="w-1.5 h-1.5 rounded-full bg-mt-accent"></span>{{ $item }}
                </span>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- PROBLEMA                                                      --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-white">
    <div class="mt-container">
        <div class="max-w-3xl" data-animate>
            <span class="mt-eyebrow-gray">El problema</span>
            <h2 class="mt-4 text-section font-display text-mt-text">
                Tu empresa en Bogotá creció. Tus herramientas, no.
            </h2>
            <p class="mt-6 text-mt-text-2 text-base md:text-lg leading-relaxed">
                Los Excel se rompen, el software enlatado te obliga a trabajar como no trabajas y cada sistema vive en su isla. El resultado: tareas manuales, errores en la facturación y decisiones a ciegas.
            </p>
        </div>

        <div class="mt-14 grid md:grid-cols-3 gap-5">
            @foreach ([
                ['t' => 'Excel que ya no da más', 'd' => 'Se rompen, se duplican y nadie sabe cuál es la versión buena. No escalan con tu operación.'],
                ['t' => 'Software enlatado que no encaja', 'd' => 'Pagas por módulos que no usas y te falta justo lo que tu negocio necesita.'],
                ['t' => 'Sistemas que no se hablan', 'd' => 'Copias y pegas entre facturación, inventario y ventas, con errores y horas perdidas.'],
            ] as $p)
                <div class="rounded-2xl border border-mt-border bg-mt-bg-2 p-6" data-animate>
                    <div class="w-10 h-10 rounded-xl bg-white border border-mt-border flex items-center justify-center text-mt-accent mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-8.4 14.55A2 2 0 003.6 21.4h16.8a2 2 0 001.72-3l-8.4-14.55a2 2 0 00-3.44 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-display font-semibold text-mt-text leading-tight">{{ $p['t'] }}</h3>
                    <p class="mt-2 text-mt-text-2 text-[14.5px] leading-relaxed">{{ $p['d'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- SERVICIOS (internal linking a cada landing)                   --}}
{{-- ============================================================= --}}
<section id="servicios" class="relative py-28 md:py-36 bg-mt-bg-2 border-t border-mt-border scroll-mt-24">
    <div class="mt-container">
        <div class="max-w-3xl mb-14" data-animate>
            <span class="mt-eyebrow">Qué desarrollamos</span>
            <h2 class="mt-4 text-section font-display text-mt-text">
                Desarrollo de software a la medida para empresas de Bogotá.
            </h2>
            <p class="mt-6 text-mt-text-2 text-base md:text-lg leading-relaxed">
                Desde un panel administrativo hasta una plataforma completa. Elige el servicio que necesitas y conoce el detalle.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($servicios as $c)
                <a href="{{ url($c['url']) }}" class="group rounded-2xl border border-mt-border bg-white p-6 transition-colors duration-300 hover:border-mt-accent" data-animate>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-mt-border bg-white text-mt-text transition-colors duration-300 group-hover:border-mt-accent group-hover:text-mt-accent">
                        @switch($c['icon'])
                            @case('dashboard')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                                @break
                            @case('funnel')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18l-7 8v6l-4-2v-4L3 5z"/></svg>
                                @break
                            @case('cart')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 3h3l2.4 12.2a1.5 1.5 0 001.5 1.2h8.2a1.5 1.5 0 001.5-1.2L21 7H6"/></svg>
                                @break
                            @case('mobile')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2.5"/><path stroke-linecap="round" d="M11 18h2"/></svg>
                                @break
                            @case('invoice')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2h9l3 3v17l-2.5-1.5L13 22l-2.5-1.5L8 22l-2.5-1.5L6 22V2z"/><path stroke-linecap="round" d="M9 8h6M9 12h6"/></svg>
                                @break
                            @case('plug')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 2v6m6-6v6M7 8h10v3a5 5 0 01-10 0V8zm5 8v6"/></svg>
                                @break
                            @case('bot')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="4" y="8" width="16" height="11" rx="2.5"/><path stroke-linecap="round" d="M12 4v4M9 13h.01M15 13h.01"/></svg>
                                @break
                            @default
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3m8-6l4 3-4 3M14 5l-4 14"/></svg>
                        @endswitch
                    </span>
                    <h3 class="mt-4 text-lg font-display font-semibold text-mt-text leading-tight">{{ $c['title'] }}</h3>
                    <p class="mt-2 text-mt-text-2 text-[14.5px] leading-relaxed">{{ $c['desc'] }}</p>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-mt-accent font-mono text-[11px] uppercase tracking-[0.16em] transition-all group-hover:gap-2.5">
                        Ver más <span aria-hidden="true">&rarr;</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- POR QUÉ UNA EMPRESA DE BOGOTÁ                                 --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-white border-t border-mt-border">
    <div class="mt-container">
        <div class="max-w-3xl mb-14" data-animate>
            <span class="mt-eyebrow-gray">Por qué nosotros</span>
            <h2 class="mt-4 text-section font-display text-mt-text">
                Una empresa de desarrollo de software que entiende a Colombia.
            </h2>
            <p class="mt-6 text-mt-text-2 text-base md:text-lg leading-relaxed">
                Trabajar con un equipo colombiano tiene ventajas concretas: cercanía, conocimiento de la DIAN y precios en pesos.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($porque as $c)
                <div class="rounded-2xl border border-mt-border bg-mt-bg-2 p-6" data-animate>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-mt-border bg-white text-mt-accent mb-4">
                        @switch($c['icon'])
                            @case('map')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-5.6-7-11a7 7 0 1114 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.4"/></svg>
                                @break
                            @case('invoice')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2h9l3 3v17l-2.5-1.5L13 22l-2.5-1.5L8 22l-2.5-1.5L6 22V2z"/><path stroke-linecap="round" d="M9 8h6M9 12h6"/></svg>
                                @break
                            @case('money')
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v10M9.5 9.5a2.5 2 0 012.5-1.5c1.4 0 2.5.7 2.5 1.8 0 2.4-5 1.3-5 3.6 0 1.1 1.1 1.8 2.5 1.8a2.5 2 0 002.5-1.5"/></svg>
                                @break
                            @default
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.3-7 9.5-4-1.2-7-5-7-9.5V6l7-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
                        @endswitch
                    </span>
                    <h3 class="text-lg font-display font-semibold text-mt-text leading-tight">{{ $c['title'] }}</h3>
                    <p class="mt-2 text-mt-text-2 text-[14.5px] leading-relaxed">{{ $c['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- CÓMO TRABAJAMOS                                               --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-mt-bg-2 border-t border-mt-border">
    <div class="mt-container">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32" data-animate>
                    <span class="mt-eyebrow-gray">Cómo trabajamos</span>
                    <h2 class="mt-4 text-section font-display text-mt-text">De un problema real a software en producción.</h2>
                    <p class="mt-6 text-mt-text-2 text-base md:text-lg leading-relaxed">
                        Cuatro fases, comunicación constante y entregables claros en cada paso.
                    </p>
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 mt-8 text-mt-accent hover:gap-3 transition-all text-sm font-mono uppercase tracking-wider">
                        Empezar ahora <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
                @foreach ($pasos as $paso)
                    <div class="flex items-start gap-5 rounded-2xl border border-mt-border bg-white p-6 md:p-7 transition-colors duration-300 hover:border-mt-accent" data-animate>
                        <span class="flex-shrink-0 font-display font-semibold text-2xl md:text-3xl text-mt-accent/25 leading-none w-12">{{ $paso['num'] }}</span>
                        <div>
                            <h3 class="text-lg md:text-xl font-display font-semibold text-mt-text leading-tight">{{ $paso['title'] }}</h3>
                            <p class="mt-2 text-mt-text-2 text-[15px] leading-relaxed">{{ $paso['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- CASOS REALES                                                  --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-mt-bg-dark overflow-hidden">
    <div class="mt-container relative z-10">
        <div class="max-w-3xl" data-animate>
            <span class="font-mono text-[11px] md:text-xs uppercase tracking-[0.22em] text-mt-accent-on-dark">Casos reales · en producción</span>
            <h2 class="mt-4 text-section font-display text-white">
                Software que empresas colombianas ya usan todos los días.
            </h2>
            <p class="mt-6 text-mt-text-on-dark text-base md:text-lg leading-relaxed">
                Plataformas, ERPs y sistemas a la medida que construimos y hoy están en producción. Mira el detalle de cada caso.
            </p>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-4" data-animate>
            @foreach ($casos as $t)
                <a href="{{ url('/proyectos/'.$t['slug']) }}" class="group flex flex-col rounded-2xl border border-white/10 bg-white/[0.04] p-5 transition-colors duration-300 hover:border-white/25 hover:bg-white/[0.07]">
                    <div class="flex items-center justify-between gap-3">
                        <span class="font-display font-semibold text-white text-lg leading-tight">{{ $t['nombre'] }}</span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-mt-text-on-dark">{{ $t['ciudad'] }}</span>
                    </div>
                    <p class="mt-1.5 text-mt-text-on-dark text-[13.5px] leading-snug">{{ $t['desc'] }}</p>
                    <div class="mt-auto pt-5 flex items-center justify-between gap-3">
                        <span class="font-mono text-[11px] uppercase tracking-[0.16em] text-mt-text-on-dark transition-colors duration-300 group-hover:text-white">Ver caso</span>
                        <span class="relative inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-white overflow-hidden transition-all duration-300 group-hover:border-mt-accent" aria-hidden="true">
                            <span class="absolute inset-0 bg-mt-accent scale-0 rounded-full transition-transform duration-300 ease-out group-hover:scale-100"></span>
                            <svg class="relative w-4 h-4 transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10" data-animate>
            <a href="{{ url('/proyectos') }}" class="mt-btn-ghost mt-btn-ghost-on-dark">
                Ver todos los proyectos
            </a>
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- PRECIOS                                                       --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-white border-t border-mt-border">
    <div class="mt-container">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-10 items-center">
            <div data-animate>
                <span class="mt-eyebrow-gray">Inversión</span>
                <h2 class="mt-4 text-section font-display text-mt-text">Por fases, en pesos y con código tuyo.</h2>
                <p class="mt-6 text-mt-text-2 text-base md:text-lg leading-relaxed">
                    Empiezas con lo esencial &mdash; un panel o un MVP &mdash; y escalas con más módulos cuando el negocio lo pida. Cotizamos por fases, con precios claros. El software es <strong class="text-mt-text">tuyo</strong>. ¿Quieres referencias de precios? Lee nuestra
                    <a href="{{ url('/blog/desarrollo-de-software-en-bogota-cuanto-cuesta') }}" class="text-mt-accent underline underline-offset-2">guía de cuánto cuesta el desarrollo de software en Bogotá</a>.
                </p>
                <ul class="mt-8 space-y-3.5">
                    @foreach ([
                        'Descubrimiento y arquitectura a tu operación',
                        'Desarrollo por fases con previews semanales',
                        'Integraciones con tus sistemas, DIAN y APIs',
                        'Capacitación, soporte y evolución continua',
                    ] as $inc)
                        <li class="flex items-start gap-3 text-mt-text">
                            <span class="flex-shrink-0 w-6 h-6 mt-0.5 rounded-full bg-mt-accent-soft border border-mt-accent-line flex items-center justify-center">
                                <svg class="w-3 h-3 text-mt-accent" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <span class="text-[15px]">{{ $inc }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rounded-3xl border border-mt-border bg-white p-8 md:p-10 shadow-mt-medium" data-animate>
                <span class="font-mono text-[11px] uppercase tracking-[0.16em] text-mt-text-3">Desarrollo de software en Bogotá</span>
                <div class="mt-4 flex items-baseline gap-2">
                    <span class="text-mt-text-2 text-lg">desde</span>
                    <span class="text-5xl md:text-6xl font-display font-semibold text-mt-text tracking-tight">USD&nbsp;1.500</span>
                </div>
                <div class="mt-1 text-mt-text-3 font-mono text-sm">≈ $6.000.000 COP · por fases</div>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="mt-8 w-full justify-center mt-btn-primary">
                    Cotizar mi proyecto
                    <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="{{ route('contacto.index') }}" class="mt-3 w-full justify-center mt-btn-ghost">
                    Prefiero un formulario
                </a>
                <p class="mt-5 text-center text-mt-text-3 text-[12.5px] leading-relaxed">
                    El valor final depende del alcance, los módulos y las integraciones.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- FAQ                                                           --}}
{{-- ============================================================= --}}
<section class="relative py-28 md:py-36 bg-mt-bg-2 border-t border-mt-border">
    <div class="mt-container">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-32" data-animate>
                    <span class="mt-eyebrow-gray">Preguntas frecuentes</span>
                    <h2 class="mt-4 text-section font-display text-mt-text">Desarrollo de software en Bogotá: dudas comunes.</h2>
                    <p class="mt-6 text-mt-text-2 text-base leading-relaxed">
                        ¿Tienes otra duda? Escríbenos por WhatsApp y te respondemos &mdash; sí, con una persona.
                    </p>
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col divide-y divide-mt-border border-t border-b border-mt-border" data-animate>
                @foreach ($faqs as $faq)
                    <details class="group py-5">
                        <summary class="flex items-start justify-between gap-4 cursor-pointer list-none">
                            <span class="text-lg font-display font-semibold text-mt-text leading-snug">{{ $faq['q'] }}</span>
                            <span class="flex-shrink-0 mt-1 w-6 h-6 rounded-full border border-mt-border flex items-center justify-center text-mt-accent transition-transform duration-300 group-open:rotate-45" aria-hidden="true">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                            </span>
                        </summary>
                        <p class="mt-3 pr-10 text-mt-text-2 text-[15px] leading-relaxed">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================================================= --}}
{{-- CTA FINAL                                                     --}}
{{-- ============================================================= --}}
<section class="relative py-24 md:py-32 bg-mt-bg-dark overflow-hidden">
    <div class="mt-bg-cta-glow" aria-hidden="true"></div>
    <div class="mt-container relative z-10 text-center">
        <h2 class="text-section font-display text-white max-w-3xl mx-auto" data-animate>
            ¿Listo para tu software a la medida en Bogotá?
        </h2>
        <p class="mt-6 text-mt-text-on-dark text-base md:text-lg max-w-2xl mx-auto leading-relaxed" data-animate>
            Cuéntanos qué necesita tu operación y te proponemos cómo resolverlo. Respuesta en 24 horas, sin compromiso.
        </p>
        <div class="mt-10 flex flex-wrap gap-4 justify-center" data-animate>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="mt-btn-primary">
                Hablar por WhatsApp
                <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="{{ route('contacto.index') }}" class="mt-btn-ghost mt-btn-ghost-on-dark">
                Agendar una llamada
            </a>
        </div>
    </div>
</section>

@endsection

{{-- ============================================================= --}}
{{-- SCHEMA: FAQPage (via head_extras)                             --}}
{{-- ============================================================= --}}
@push('head_extras')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
    ])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

{{-- ============================================================= --}}
{{-- ESTILOS ESPECÍFICOS DE LA LANDING                             --}}
{{-- ============================================================= --}}
@push('styles')
<style>
    .mt-bg-hero-glow {
        position: absolute; inset: 0; pointer-events: none;
        background:
            radial-gradient(60% 55% at 80% 6%, rgba(37,99,235,0.10), transparent 60%),
            radial-gradient(45% 40% at 6% 22%, rgba(37,99,235,0.06), transparent 60%);
    }
    .mt-bg-cta-glow {
        position: absolute; inset: 0; pointer-events: none;
        background: radial-gradient(50% 60% at 50% 0%, rgba(96,165,250,0.16), transparent 65%);
    }

    /* Ventana de navegador / dashboard */
    .mt-bg-window {
        width: 100%; max-width: 420px;
        border-radius: 18px; background: #fff; border: 1px solid #E5E7EB;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16), 0 4px 14px rgba(37,99,235,0.06);
        overflow: hidden;
    }
    .mt-bg-window-bar {
        display: flex; align-items: center; gap: 7px;
        padding: 0.7rem 0.85rem; background: #F3F4F6; border-bottom: 1px solid #E5E7EB;
    }
    .mt-bg-dot { width: 11px; height: 11px; border-radius: 50%; display: inline-block; }
    .mt-bg-urlbar {
        margin-left: 0.5rem; flex: 1;
        display: inline-flex; align-items: center; gap: 6px;
        background: #fff; border: 1px solid #E5E7EB; border-radius: 8px;
        padding: 0.28rem 0.6rem; font-size: 12px; color: #6B7280;
        font-family: 'JetBrains Mono', monospace;
    }
    .mt-bg-app { display: flex; background: #F9FAFB; min-height: 300px; }
    .mt-bg-side {
        width: 62px; flex-shrink: 0; background: #0B1220;
        display: flex; flex-direction: column; align-items: center; gap: 12px;
        padding: 16px 0;
    }
    .mt-bg-logo { width: 26px; height: 26px; border-radius: 8px; background: #2563EB; margin-bottom: 6px; }
    .mt-bg-nav { width: 30px; height: 6px; border-radius: 3px; background: rgba(255,255,255,0.14); }
    .mt-bg-nav.is-active { background: #60A5FA; width: 34px; }
    .mt-bg-main { flex: 1; padding: 18px; display: flex; flex-direction: column; gap: 14px; }
    .mt-bg-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
    .mt-bg-kpi { background: #fff; border: 1px solid #E5E7EB; border-radius: 10px; padding: 10px; }
    .mt-bg-kpi-label { display: block; font-size: 10px; color: #9CA3AF; font-family: 'JetBrains Mono', monospace; text-transform: uppercase; letter-spacing: 0.06em; }
    .mt-bg-kpi-val { display: block; font-size: 16px; font-weight: 700; color: #1F2937; margin-top: 3px; }
    .mt-bg-chart {
        background: #fff; border: 1px solid #E5E7EB; border-radius: 10px; padding: 14px;
        display: flex; align-items: flex-end; gap: 8px; height: 110px;
    }
    .mt-bg-chart span { flex: 1; background: linear-gradient(180deg, #60A5FA, #2563EB); border-radius: 4px 4px 0 0; }
    .mt-bg-rows { display: flex; flex-direction: column; gap: 7px; }
    .mt-bg-rows span { height: 10px; border-radius: 4px; background: #EEF2F7; }
    .mt-bg-rows span:nth-child(1) { width: 100%; }
    .mt-bg-rows span:nth-child(2) { width: 80%; }
    .mt-bg-rows span:nth-child(3) { width: 60%; }
</style>
@endpush

@push('scripts')
<script>
    /* Red de seguridad: si el observer de reveals no corre, revela el contenido igual. */
    window.addEventListener('load', function () {
        setTimeout(function () {
            if (!document.querySelector('[data-animate].is-visible')) {
                document.querySelectorAll('[data-animate]').forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }
        }, 700);
    });
</script>
@endpush
