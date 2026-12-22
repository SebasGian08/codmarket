{{-- Título de página con ruta. Recibe: $prefijo (claves {prefijo}_banner_* de configuración), $titulo
     (por defecto), $ruta (texto de la ruta) y $etiqueta ('p' si la página ya tiene su propio h1) --}}
@php
$etiqueta = $etiqueta ?? 'h1';
$bannerColor1 = ($config[$prefijo . '_banner_color_1'] ?? '') ?: '#062544';
$bannerColor2 = ($config[$prefijo . '_banner_color_2'] ?? '') ?: $bannerColor1;
$bannerAngulo = ['vertical' => '180deg', 'diagonal' => '135deg'][$config[$prefijo . '_banner_direccion'] ?? ''] ?? '90deg';
$bannerFondo = ($config[$prefijo . '_banner_fondo'] ?? 'solido') === 'degradado'
    ? "linear-gradient({$bannerAngulo}, {$bannerColor1}, {$bannerColor2})"
    : $bannerColor1;
$bannerTitulo = trim($config[$prefijo . '_banner_titulo'] ?? '') ?: $titulo;
$bannerDescripcion = trim($config[$prefijo . '_banner_descripcion'] ?? '');
$bannerImagen = $config[$prefijo . '_banner_imagen'] ?? '';

// Con imagen, los colores pasan a ser una capa que se desvanece hacia la derecha
$bannerEstilo = $bannerImagen
    ? "--banner-color-1: {$bannerColor1}; --banner-color-2: "
        . (($config[$prefijo . '_banner_fondo'] ?? 'solido') === 'degradado' ? $bannerColor2 : $bannerColor1)
        . "; --banner-imagen: url('" . asset($bannerImagen) . "');"
    : "background: {$bannerFondo};";
@endphp

<section class="nosotros-banner{{ $bannerImagen ? ' nosotros-banner--imagen' : '' }}" style="{{ $bannerEstilo }}">
    <div class="container">
        <nav class="service-breadcrumb" aria-label="breadcrumb">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <strong aria-current="page">{{ $ruta ?? $titulo }}</strong>
        </nav>

        <{{ $etiqueta }} class="nosotros-banner-titulo">{{ $bannerTitulo }}</{{ $etiqueta }}>

        @if($bannerDescripcion !== '')
        <p class="nosotros-banner-descripcion">{{ $bannerDescripcion }}</p>
        @endif
    </div>
</section>
