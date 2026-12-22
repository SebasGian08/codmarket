@extends('layouts.appweb')

@section('title', $service->nombre . ' - ' . ($empresa->nombre ?? 'Mi Empresa'))
@php
$seoServiceDescriptionSource = $service->descripcion_breve_portada ?: $service->descripcion;
if (!$seoServiceDescriptionSource) {
$seoServiceDescriptionSource = strip_tags(html_entity_decode($service->content ?? ''));
}
$seoServiceDescription = mb_substr(preg_replace('/\s+/u', ' ',
trim(strip_tags(html_entity_decode($seoServiceDescriptionSource)))), 0, 160);
$seoServiceTitle = mb_substr($service->nombre . ' en Perú | Grupo Codware', 0, 60);
@endphp
@section('meta_title', $seoServiceTitle)
@section('meta_description', $seoServiceDescription)

@section('content')

@php
$serviceViewOptionTwo = ($service->vista_tipo ?? 'opcion_1') === 'opcion_2';
$serviceHeroTitleWords = preg_split(
'/\s+/',
trim($service->descripcion_portada ?: $service->nombre),
-1,
PREG_SPLIT_NO_EMPTY
) ?: [];
$serviceHeroLastWord = array_pop($serviceHeroTitleWords);
@endphp

<div class="service-page{{ $serviceViewOptionTwo ? ' service-page--option-two' : '' }}">
    @if($serviceViewOptionTwo)
    <section class="service-hero service-hero--option-two">

        <div class="service-hero-content">

            <div class="service-hero-text">

                <nav class="service-breadcrumb" aria-label="breadcrumb">
                    <a href="{{ route('home') }}">Inicio</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('services.index') }}">Servicios</a>
                    <span aria-hidden="true">/</span>
                    <strong aria-current="page">{{ $service->nombre }}</strong>
                </nav>

                <h1>{{ implode(' ', $serviceHeroTitleWords) }}@if($serviceHeroLastWord) <span
                        class="service-hero-title-highlight">{{ $serviceHeroLastWord }}</span>@endif</h1>

                @if($service->descripcion_breve_portada)
                <p>{{ $service->descripcion_breve_portada }}</p>
                @endif

                <div class="service-hero-actions">
                    <a href="#servicio" class="service-btn-primary">
                        Conocer el servicio
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="#contacto" class="service-btn-secondary">
                        Solicitar información
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

            </div>

            <div class="service-hero-visual">
                <img src="{{ asset($service->imagen_portada ?: 'assets/images/tienda_virtual/default.png') }}"
                    alt="{{ $service->nombre }}" fetchpriority="high">
            </div>

        </div>

    </section>
    @else
    <section class="service-hero"
        style="background-image: url('{{ asset($service->imagen_portada ?: 'assets/images/tienda_virtual/default.png') }}');">

        <div class="service-hero-overlay"></div>

        <div class="service-hero-content">

            <div class="service-hero-text">

                <nav class="service-breadcrumb" aria-label="breadcrumb">
                    <a href="{{ route('home') }}">Inicio</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('services.index') }}">Servicios</a>
                    <span aria-hidden="true">/</span>
                    <strong aria-current="page">{{ $service->nombre }}</strong>
                </nav>

                <h1>
                    {{ implode(' ', $serviceHeroTitleWords) }}@if($serviceHeroLastWord) <span
                        class="service-hero-title-highlight">{{ $serviceHeroLastWord }}</span>@endif
                </h1>

                @if($service->descripcion_breve_portada)
                <p>
                    {{ $service->descripcion_breve_portada }}
                </p>
                @endif

                <div class="service-hero-actions">
                    <a href="#servicio" class="service-btn-primary">
                        Conocer el servicio
                        <i class="bi bi-arrow-down"></i>
                    </a>

                    <a href="#contacto" class="service-btn-secondary">
                        Solicitar información
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>

            </div>

        </div>

        <div class="hero-scroll">
            <span>Descubre más</span>
            <i class="bi bi-chevron-down"></i>
        </div>

    </section>
    @endif

    {{-- =========================================================
SERVICIO
========================================================= --}}

    @if($serviceViewOptionTwo)
    @php
    $serviceShowcaseBenefits = ($service->benefits ?? collect())->values();
    $serviceShowcaseLeftCount = (int) ceil($serviceShowcaseBenefits->count() / 2);
    $serviceShowcaseLeft = $serviceShowcaseBenefits->slice(0, $serviceShowcaseLeftCount);
    $serviceShowcaseRight = $serviceShowcaseBenefits->slice($serviceShowcaseLeftCount);
    @endphp
    <section id="servicio" class="service-detail-section service-showcase-section">

        <div class="service-container">

            <div class="service-detail-grid service-showcase">

                <div class="service-showcase-heading">
                    <h2>
                        Una solución diseñada para
                        <span>hacer crecer tu negocio</span>
                    </h2>

                    <div class="service-description">
                        {!! strip_tags($service->content, '<p><strong><br>
                                <ul>
                                    <li>') !!}
                    </div>
                </div>

                <div
                    class="service-showcase-body{{ $serviceShowcaseBenefits->isEmpty() ? ' service-showcase-body--solo' : '' }}">

                    @if($serviceShowcaseLeft->isNotEmpty())
                    <div class="service-showcase-column service-showcase-column--left">
                        @foreach($serviceShowcaseLeft as $benefit)
                        <article class="service-showcase-card">
                            @if($benefit->imagen || $benefit->icono)
                            <div class="service-showcase-icon">
                                @if($benefit->imagen)
                                <img src="{{ asset($benefit->imagen) }}" alt="" loading="lazy">
                                @else
                                <i class="{{ $benefit->icono }}" aria-hidden="true"></i>
                                @endif
                            </div>
                            @endif
                            <div class="service-showcase-card-body">
                                <h3>{{ $benefit->titulo }}</h3>
                                @if($benefit->descripcion)
                                <p>{{ $benefit->descripcion }}</p>
                                @endif
                            </div>
                        </article>
                        @endforeach
                    </div>
                    @endif

                    <div class="service-detail-image service-showcase-image">
                        <div class="service-image-frame">
                            <img src="{{ asset($service->imagen_referencial ?: 'assets/images/tienda_virtual/1080x1080px.png') }}"
                                alt="{{ $service->nombre }}" loading="lazy">
                        </div>
                    </div>

                    @if($serviceShowcaseRight->isNotEmpty())
                    <div class="service-showcase-column service-showcase-column--right">
                        @foreach($serviceShowcaseRight as $benefit)
                        <article class="service-showcase-card">
                            @if($benefit->imagen || $benefit->icono)
                            <div class="service-showcase-icon">
                                @if($benefit->imagen)
                                <img src="{{ asset($benefit->imagen) }}" alt="" loading="lazy">
                                @else
                                <i class="{{ $benefit->icono }}" aria-hidden="true"></i>
                                @endif
                            </div>
                            @endif
                            <div class="service-showcase-card-body">
                                <h3>{{ $benefit->titulo }}</h3>
                                @if($benefit->descripcion)
                                <p>{{ $benefit->descripcion }}</p>
                                @endif
                            </div>
                        </article>
                        @endforeach
                    </div>
                    @endif

                </div>

                <div class="service-showcase-actions">
                    <a href="#contacto" class="service-btn-primary">
                        Solicita una demo
                    </a>
                </div>

            </div>

        </div>

    </section>
    @else
    <section id="servicio" class="service-detail-section">


        <div class="service-container">

            <div class="service-detail-grid">

                <div class="service-detail-content">

                    <span class="section-eyebrow">
                        <i class="bi bi-check2-circle"></i>
                        Calidad y confianza
                    </span>

                    <h2>
                        Una solución diseñada para
                        <span>hacer crecer tu negocio</span>
                    </h2>

                    <div class="service-description">
                        {!! strip_tags($service->content, '<p><strong><br>
                                <ul>
                                    <li>') !!}
                    </div>

                    @if(!$serviceViewOptionTwo)
                    <div class="service-mini-features">

                        <div>
                            <i class="bi bi-shield-check"></i>
                            <span>Soluciones confiables</span>
                        </div>

                        <div>
                            <i class="bi bi-person-check"></i>
                            <span>Atención personalizada</span>
                        </div>

                        <div>
                            <i class="bi bi-award"></i>
                            <span>Experiencia profesional</span>
                        </div>

                    </div>
                    @endif

                </div>

                <div class="service-detail-image">

                    @if(!$serviceViewOptionTwo)
                    <div class="image-decoration image-decoration-one"></div>
                    <div class="image-decoration image-decoration-two"></div>
                    @endif

                    <div class="service-image-frame">

                        <img src="{{ asset($service->imagen_referencial ?: 'assets/images/tienda_virtual/1080x1080px.png') }}"
                            alt="{{ $service->nombre }}" loading="lazy">

                        @if(!$serviceViewOptionTwo)
                        <div class="image-floating-card">
                            <i class="bi bi-patch-check-fill"></i>
                            <div>
                                <strong>Servicio profesional</strong>
                                <small>Calidad que genera resultados</small>
                            </div>
                        </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>


    </section>
    @endif

    {{-- =========================================================
BENEFICIOS
========================================================= --}}
    @if(!$serviceViewOptionTwo && $service->benefits && $service->benefits->count())

    <section class="benefits-section">

        <div class="service-container">

            <div class="section-heading-center">

                <span class="section-eyebrow">
                    <i class="bi bi-grid-1x2"></i>
                    Todo lo que necesitas
                </span>

                @php
                $tituloBeneficios = trim($config['seccion_servicio_beneficios_titulo'] ?? 'Beneficios que hacen la
                diferencia');
                $partesTituloBeneficios = preg_split('/\s+/', $tituloBeneficios, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                $palabraDestacadaBeneficios = array_pop($partesTituloBeneficios);
                @endphp

                <h2>{{ implode(' ', $partesTituloBeneficios) }}@if($palabraDestacadaBeneficios)
                    <span>{{ $palabraDestacadaBeneficios }}</span>@endif
                </h2>

                <p>{{ limpiarTextoPlano($config['seccion_servicio_beneficios_descripcion'] ?? 'Obtén una solución completa pensada para ofrecerte mejores resultados y una experiencia profesional.') }}
                </p>

            </div>

            <div class="benefits-grid">

                @foreach($service->benefits as $index => $benefit)

                <div class="benefit-card">

                    <div class="benefit-number">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="benefit-icon">
                        @if($benefit->imagen)
                        <img src="{{ asset($benefit->imagen) }}" alt="{{ $benefit->titulo }}" loading="lazy">
                        @else
                        <i class="{{ $benefit->icono }}"></i>
                        @endif
                    </div>

                    <div class="benefit-content">

                        <h3>
                            {{ $benefit->titulo }}
                        </h3>

                        <p>
                            {{ $benefit->descripcion }}
                        </p>

                        @if($benefit->details->isNotEmpty())
                        <ul class="benefit-details">
                            @foreach($benefit->details as $detail)
                            <li>
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                <span>{{ $detail->descripcion }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif

                    </div>

                    <div class="benefit-arrow">
                        <i class="bi bi-arrow-up-right"></i>
                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </section>

    @endif

    {{-- =========================================================
PLANES
========================================================= --}}
    @if($service->plans && $service->plans->count())

    <section class="plans-section plans-section--pricing">

        <div class="plans-background"></div>

        <div class="service-container">

            <div class="section-heading-center light">

                <h2>
                    Elige el plan ideal para
                    <span>tu negocio</span>
                </h2>

                <p>
                    Selecciona la alternativa que mejor se adapte
                    a tus objetivos y necesidades.
                </p>

            </div>

            @php
            /*
            * Convenciones en el texto de cada característica (service_plan_features.descripcion):
            * "#Hasta 50 productos" → chip destacado debajo del precio
            * "-Hosting y dominio" → característica NO incluida (tachada)
            * "**Hosting incluido**" → texto completo en negrita
            * "Ventas: punto de venta" → la parte antes de ":" va en negrita
            * El periodo se toma de la descripción del plan: "Pago mensual." → AL MES,
            * "Pago anual." → AL AÑO; si no dice nada → PAGO ÚNICO. Esa frase no se muestra.
            */
            $planWhatsapp = preg_replace('/[^0-9]/', '', $empresa->whatsapp ?? '');
            if (strlen($planWhatsapp) === 9 && $planWhatsapp[0] === '9') {
            $planWhatsapp = '51' . $planWhatsapp;
            }
            @endphp

            <div class="pricing-grid">

                @foreach($service->plans as $plan)
                @php
                $planDescripcion = html_entity_decode((string) $plan->descripcion, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $planDescripcion = html_entity_decode(strip_tags($planDescripcion), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $planDescripcion = trim(preg_replace('/\s+/u', ' ', $planDescripcion));
                $planPeriodo = 'Pago<br>único';
                if (preg_match('/\b(mensual|al mes|por mes)\b/iu', $planDescripcion)) {
                $planPeriodo = 'Al<br>mes';
                } elseif (preg_match('/\b(anual|al año|por año)\b/iu', $planDescripcion)) {
                $planPeriodo = 'Al<br>año';
                }
                $planDescripcion = trim(preg_replace('/\s*Pago\s+(único|unico|mensual|anual)\.?\s*/iu', ' ',
                $planDescripcion));

                $planChips = [];
                $planIncluidas = [];
                $planExcluidas = [];
                foreach ($plan->features ?? [] as $feature) {
                $texto = trim($feature->descripcion);
                if ($texto === '') continue;

                if (str_starts_with($texto, '#')) {
                $planChips[] = ltrim(substr($texto, 1));
                continue;
                }

                $excluida = str_starts_with($texto, '-') || str_starts_with($texto, '~');
                if ($excluida) {
                $texto = ltrim(substr($texto, 1));
                }

                if (preg_match('/^\*\*(.+)\*\*$/u', $texto, $m)) {
                $html = '<strong>' . e($m[1]) . '</strong>';
                } elseif (!$excluida && preg_match('/^([^:]{2,30}):\s*(.+)$/u', $texto, $m)) {
                $html = '<strong>' . e($m[1]) . ':</strong> ' . e($m[2]);
                } else {
                $html = e(str_replace('**', '', $texto));
                }

                if ($excluida) {
                $planExcluidas[] = $html;
                } else {
                $planIncluidas[] = $html;
                }
                }

                $planPrecio = (float) $plan->precio;
                $planPrecioTexto = number_format($planPrecio, fmod($planPrecio, 1) == 0 ? 0 : 2);

                $planMensaje = rawurlencode('Hola, me interesa el plan ' . $plan->nombre . ' de ' . $service->nombre .
                '. ¿Me brindan más información?');
                $planEnlace = $planWhatsapp ? 'https://wa.me/' . $planWhatsapp . '?text=' . $planMensaje : '#contacto';
                @endphp

                <article class="pricing-card {{ $plan->destacado ? 'is-featured' : '' }}">

                    @if($plan->destacado)
                    <span class="pricing-badge">Más elegido</span>
                    @endif

                    <h3 class="pricing-name">{{ $plan->nombre }}</h3>

                    @if($planDescripcion)
                    <p class="pricing-desc">{{ $planDescripcion }}</p>
                    @endif

                    <div class="pricing-price">
                        <span class="pricing-currency">S/</span>
                        <span class="pricing-amount">{{ $planPrecioTexto }}</span>
                        <span class="pricing-period">{!! $planPeriodo !!}</span>
                    </div>

                    @if(count($planChips))
                    <div class="pricing-chips">
                        @foreach($planChips as $chip)
                        <span class="pricing-chip">{{ $chip }}</span>
                        @endforeach
                    </div>
                    @endif

                    @if(count($planIncluidas) || count($planExcluidas))
                    <ul class="pricing-features">
                        @foreach($planIncluidas as $html)
                        <li class="pricing-feature">
                            <span class="pricing-feature-icon"><i class="bi bi-check-lg" aria-hidden="true"></i></span>
                            <span>{!! $html !!}</span>
                        </li>
                        @endforeach
                        @foreach($planExcluidas as $html)
                        <li class="pricing-feature is-excluded">
                            <span class="pricing-feature-icon"><i class="bi bi-x-lg" aria-hidden="true"></i></span>
                            <span><span class="visually-hidden">No incluye: </span>{!! $html !!}</span>
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <a href="{{ $planEnlace }}" class="pricing-button" @if($planWhatsapp) target="_blank"
                        rel="noopener noreferrer" @endif>
                        Elegir {{ $plan->nombre }}
                    </a>

                </article>

                @endforeach

            </div>

        </div>


    </section>

    @endif

    {{-- =========================================================
PORTAFOLIO
========================================================= --}}
    @if($portafolios->count())

    <section id="proyectos" class="portfolio-section">


        <div class="service-container">

            <div class="section-heading-center light">

                <span class="section-eyebrow">
                    <i class="bi bi-briefcase"></i>
                    Casos de éxito
                </span>

                <h2>
                    Proyectos desarrollados para
                    <span>marcas y empresas</span>
                </h2>

                <p>
                    Conoce algunos de los proyectos que hemos desarrollado
                    y las soluciones que hemos creado para nuestros clientes.
                </p>

            </div>

            <div class="portfolio-grid">

                @foreach($portafolios as $portafolio)

                <a href="{{ $portafolio->url_demo ?? '#' }}" class="portfolio-card"
                    target="{{ $portafolio->url_demo ? '_blank' : '_self' }}"
                    rel="{{ $portafolio->url_demo ? 'noopener noreferrer' : '' }}">

                    <div class="portfolio-image">

                        @if($portafolio->imagen)

                        <img src="{{ asset($portafolio->imagen) }}" alt="{{ $portafolio->titulo }}" loading="lazy">

                        @else

                        <div class="portfolio-no-image">
                            <i class="bi bi-code-slash"></i>
                        </div>

                        @endif

                        <div class="portfolio-overlay">
                            <span>
                                Ver proyecto
                                <i class="bi bi-arrow-up-right"></i>
                            </span>
                        </div>

                    </div>

                    <div class="portfolio-body">

                        <span class="portfolio-category">
                            {{ ucfirst($portafolio->tipo) }}
                        </span>

                        <h3>
                            {{ $portafolio->titulo }}
                        </h3>

                        @if($portafolio->cliente)

                        <div class="portfolio-client">
                            <i class="bi bi-building"></i>
                            {{ $portafolio->cliente }}
                        </div>

                        @endif

                        <p>
                            {{ limpiarTextoPlano($portafolio->descripcion, 120) }}
                        </p>

                        <span class="portfolio-link">
                            Ver proyecto
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>

                @endforeach

            </div>

        </div>


    </section>

    @endif

</div>

{{-- =========================================================
CONTACTO
========================================================= --}}
@include('sections.contact')

{{-- CSS movido a assets/css/servicios-show.css --}}

{{-- Bootstrap Icons --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

@push('scripts')
<script>
document.querySelectorAll('.service-hero a[href="#servicio"]').forEach(function(link) {
    link.addEventListener('click', function(event) {
        var serviceSection = document.getElementById('servicio');
        if (!serviceSection) return;

        event.preventDefault();

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (window.location.hash !== '#servicio') {
            window.history.pushState(null, '', '#servicio');
        }

        serviceSection.scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'start'
        });

        if (reduceMotion || !('IntersectionObserver' in window)) return;

        var observer = new IntersectionObserver(function(entries) {
            if (!entries[0].isIntersecting) return;

            serviceSection.classList.remove('service-detail-section--arriving');
            window.requestAnimationFrame(function() {
                serviceSection.classList.add('service-detail-section--arriving');
            });
            observer.disconnect();
        }, {
            threshold: 0.1
        });

        observer.observe(serviceSection);
    });
});

// Opción 2: animaciones de la sección descripción + beneficios
var serviceShowcase = document.querySelector('.service-page--option-two .service-showcase');
var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (serviceShowcase && !prefersReducedMotion) {
    var settleShowcase = function() {
        serviceShowcase.classList.add('is-visible');
        // Cuando termina la entrada escalonada empiezan los movimientos continuos
        window.setTimeout(function() {
            serviceShowcase.classList.add('is-settled');
        }, 1700);
    };

    if ('IntersectionObserver' in window) {
        serviceShowcase.classList.add('service-showcase--animate');

        var showcaseObserver = new IntersectionObserver(function(entries) {
            if (!entries[0].isIntersecting) return;

            settleShowcase();
            showcaseObserver.disconnect();
        }, {
            threshold: 0.15
        });

        showcaseObserver.observe(serviceShowcase);
    } else {
        serviceShowcase.classList.add('is-settled');
    }

    // Inclinación 3D de la imagen siguiendo el mouse (solo con mouse, no en táctiles)
    var showcaseFrame = serviceShowcase.querySelector('.service-showcase-image .service-image-frame');

    if (showcaseFrame && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var maxTilt = 8;

        showcaseFrame.addEventListener('mousemove', function(event) {
            var rect = showcaseFrame.getBoundingClientRect();
            var x = (event.clientX - rect.left) / rect.width - 0.5;
            var y = (event.clientY - rect.top) / rect.height - 0.5;

            showcaseFrame.style.setProperty('--showcase-tilt-x', (-y * maxTilt).toFixed(2) + 'deg');
            showcaseFrame.style.setProperty('--showcase-tilt-y', (x * maxTilt).toFixed(2) + 'deg');
        });

        showcaseFrame.addEventListener('mouseleave', function() {
            showcaseFrame.style.removeProperty('--showcase-tilt-x');
            showcaseFrame.style.removeProperty('--showcase-tilt-y');
        });
    }
}
</script>
@endpush

@endsection