<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

@php
    $seoTitleFromPage = trim($__env->yieldContent('meta_title'));
    $seoDescriptionFromPage = trim($__env->yieldContent('meta_description'));
    $brandName = trim($config['seo_author'] ?? '') ?: trim($empresa->nombre_comercial ?? '') ?: trim($empresa->nombre ?? '') ?: 'Mi Empresa';
    $seoTitleFallback = $brandName;
    $seoDescriptionFallback = trim(strip_tags(html_entity_decode($config['seo_description'] ?? '')));
    $seoTitle = $seoTitleFromPage ?: trim(strip_tags(html_entity_decode($config['seo_title'] ?? $seoTitleFallback)));
    $seoDescription = $seoDescriptionFromPage ?: $seoDescriptionFallback;

    $seoTitle = mb_substr(preg_replace('/\s+/u', ' ', $seoTitle), 0, 60);
    $seoDescription = mb_substr(preg_replace('/\s+/u', ' ', $seoDescription), 0, 160);
@endphp

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}">
<meta name="author" content="{{ $brandName }}">
<meta property="og:site_name" content="{{ $brandName }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ asset($config['seo_image'] ?? 'assets/images/logo-principal.png') }}">

<meta name="robots" content="{{ $config['seo_robots'] ?? 'index, follow' }}">
<meta name="theme-color" content="{{ $config['tema_color_primario'] ?? '#21c36c' }}">
<link rel="canonical" href="{{ url()->current() }}">

@if(!empty($config['google_site_verification'] ?? null))
<meta name="google-site-verification" content="{{ $config['google_site_verification'] }}">
@endif
@if(!empty($config['bing_site_verification'] ?? null))
<meta name="msvalidate.01" content="{{ $config['bing_site_verification'] }}">
@endif

<!-- Open Graph -->
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:image" content="{{ asset($config['seo_image'] ?? 'assets/images/logo-principal.png') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:locale" content="es_PE">

@php
    $seoLogo = asset($config['seo_image'] ?? 'assets/images/logo-principal.png');
    $seoSameAs = collect([
        $empresa->facebook ?? null,
        $empresa->instagram ?? null,
        $empresa->tiktok ?? null,
        $empresa->linkedin ?? null,
        $config['youtube_url'] ?? null,
        $config['twitter_url'] ?? null,
    ])->filter()->values()->all();

    $seoOrganization = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $brandName,
        'url' => url('/'),
        'logo' => $seoLogo,
        'image' => $seoLogo,
        'email' => $empresa->correo ?? null,
        'telephone' => $empresa->telefono ?? null,
        'address' => !empty($empresa->direccion ?? null)
            ? ['@type' => 'PostalAddress', 'streetAddress' => $empresa->direccion]
            : null,
        'sameAs' => $seoSameAs,
    ]);

    $seoWebsite = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $brandName,
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => route('productos.buscar') . '?search={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp

<!-- Datos estructurados -->
<script type="application/ld+json">{!! json_encode($seoOrganization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($seoWebsite, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<!-- Favicon -->
<link rel="shortcut icon" href="{{ asset($empresa->favicon ?? 'assets/images/logo/a.png') }}">
<link rel="icon" href="{{ asset($empresa->favicon ?? 'assets/images/favicon.png') }}">

<!-- Framework -->
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

<!-- Iconos -->
<link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Animaciones -->
<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

<!-- Plugins -->
<link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/slick-theme.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">

<!-- Estilos -->
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<!-- <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}"> -->

<link rel="stylesheet" href="{{ asset('assets/css/principal.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/banner.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/personalizado.css') }}?v={{ filemtime(base_path('assets/css/personalizado.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/services.css') }}?v={{ filemtime(base_path('assets/css/services.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/preguntas-frecuentes.css') }}?v={{ filemtime(base_path('assets/css/preguntas-frecuentes.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/categorias.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/sobre-nosotros.css') }}?v={{ filemtime(base_path('assets/css/sobre-nosotros.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/testimonios.css') }}?v={{ filemtime(base_path('assets/css/testimonios.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/rubros.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/products.css') }}?v={{ filemtime(base_path('assets/css/products.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/products-destacados.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/contacto.css') }}?v={{ filemtime(base_path('assets/css/contacto.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/reclamaciones.css') }}?v={{ filemtime(base_path('assets/css/reclamaciones.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/steps.css') }}?v={{ filemtime(base_path('assets/css/steps.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/blog-detail.css') }}?v={{ filemtime(base_path('assets/css/blog-detail.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/servicios-show.css') }}?v={{ filemtime(base_path('assets/css/servicios-show.css')) }}">
<link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --color-fondo: {{ $config['tema_color_fondo'] ?? '#ffffff' }};
    --color-primario: {{ $config['tema_color_primario'] ?? '#21c36c' }};
    --color-secundario: {{ $config['tema_color_secundario'] ?? '#0ea5e9' }};
    --color-texto: {{ $config['tema_color_texto'] ?? '#333333' }};
    --header_color: {{ $config['header_color'] ?? '#2e2e2e' }};
}
</style>
<script>
(function() {
    function initializePreloader() {
        const preloader = document.getElementById('preloader');
        if (!preloader) return;

        const progress = preloader.querySelector('.loader-progress');
        const percentage = preloader.querySelector('.loader-percentage');
        let progressValue = 0;
        let progressInterval;

        if (preloader.classList.contains('loader-mode-opcion_3') && progress && percentage) {
            progressInterval = window.setInterval(function() {
                progressValue = Math.min(progressValue + 1, 90);
                progress.style.width = progressValue + '%';
                percentage.textContent = progressValue + '%';
            }, 100);
        }

        function hidePreloader() {
            if (progressInterval) window.clearInterval(progressInterval);
            if (progress && percentage && preloader.classList.contains('loader-mode-opcion_3')) {
                progress.style.width = '100%';
                percentage.textContent = '100%';
            }

            preloader.style.opacity = '0';
            preloader.style.transition = '0.5s ease';
            window.setTimeout(function() {
                preloader.style.display = 'none';
            }, 500);
        }

        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader, { once: true });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializePreloader, { once: true });
    } else {
        initializePreloader();
    }
})();
</script>
@php
    $loadingType = $config['sistema_loading_tipo'] ?? 'opcion_1';
@endphp
<div id="preloader" class="loader-mode-{{ $loadingType }}">
    <div class="loader-wrapper">
        @if($loadingType === 'opcion_4')
        <div class="loader-shimmer-logo" aria-label="Cargando">
            <img src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="" aria-hidden="true">
            <img src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="Cargando...">
        </div>
        @elseif($loadingType === 'opcion_5')
        <img class="loader-flip-logo" src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="Cargando...">
        @elseif($loadingType === 'opcion_6')
        <div class="loader-ripple" aria-label="Cargando">
            <img src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="Cargando...">
        </div>
        @elseif($loadingType === 'opcion_7')
        <div class="loader-orbit" aria-label="Cargando">
            <img src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="Cargando...">
        </div>
        @elseif($loadingType !== 'opcion_2')
        <div class="loader-logo">
            <img src="{{ asset($config['empresa_logo_loading'] ?? 'assets/images/logo-principal.png') }}" alt="Cargando...">
        </div>
        @endif

        @if(!in_array($loadingType, ['opcion_4', 'opcion_5', 'opcion_6', 'opcion_7']))
        <div class="loader-bar">
            <div class="loader-progress"></div>
        </div>

        <div class="loader-text">Cargando ...</div>
        @if($loadingType === 'opcion_3')
        <div class="loader-percentage" aria-live="polite">0%</div>
        @endif
        @endif
    </div>
</div>