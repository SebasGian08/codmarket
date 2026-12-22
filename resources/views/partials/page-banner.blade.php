{{-- Título de página con ruta. Recibe: $prefijo (claves {prefijo}_banner_* de configuración), $titulo,
     $ruta (texto de la ruta) y $etiqueta ('p' si la página ya tiene su propio h1) --}}
@php
$etiqueta = $etiqueta ?? 'h1';
$bannerColor1 = ($config[$prefijo . '_banner_color_1'] ?? '') ?: '#062544';
$bannerColor2 = ($config[$prefijo . '_banner_color_2'] ?? '') ?: $bannerColor1;
$bannerAngulo = ['vertical' => '180deg', 'diagonal' => '135deg'][$config[$prefijo . '_banner_direccion'] ?? ''] ?? '90deg';
$bannerFondo = ($config[$prefijo . '_banner_fondo'] ?? 'solido') === 'degradado'
    ? "linear-gradient({$bannerAngulo}, {$bannerColor1}, {$bannerColor2})"
    : $bannerColor1;
@endphp

<section class="nosotros-banner" style="background: {{ $bannerFondo }};">
    <div class="container">
        <nav class="service-breadcrumb" aria-label="breadcrumb">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <strong aria-current="page">{{ $ruta ?? $titulo }}</strong>
        </nav>

        <{{ $etiqueta }} class="nosotros-banner-titulo">{{ $titulo }}</{{ $etiqueta }}>
    </div>
</section>
