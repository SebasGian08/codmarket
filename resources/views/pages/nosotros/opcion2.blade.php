{{-- Opción 2 de la página Nosotros (en desarrollo) --}}
@php
$bannerColor1 = ($config['nosotros_banner_color_1'] ?? '') ?: '#062544';
$bannerColor2 = ($config['nosotros_banner_color_2'] ?? '') ?: $bannerColor1;
$bannerAngulo = ['vertical' => '180deg', 'diagonal' => '135deg'][$config['nosotros_banner_direccion'] ?? ''] ?? '90deg';
$bannerFondo = ($config['nosotros_banner_fondo'] ?? 'solido') === 'degradado'
    ? "linear-gradient({$bannerAngulo}, {$bannerColor1}, {$bannerColor2})"
    : $bannerColor1;
@endphp

<section class="nosotros-banner" style="background: {{ $bannerFondo }};">
    <div class="container">
        <nav class="service-breadcrumb" aria-label="breadcrumb">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <strong aria-current="page">Nosotros</strong>
        </nav>

        <h1>Nosotros</h1>
    </div>
</section>
