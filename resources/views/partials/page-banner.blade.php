{{-- Título de página con ruta. Recibe: $prefijo (claves {prefijo}_banner_* de configuración), $titulo
     (por defecto), $ruta (texto de la ruta) y $etiqueta ('p' si la página ya tiene su propio h1).
     Para un detalle (p. ej. un artículo): $rutaPadre (['texto' => , 'url' => ]) cierra la ruta con el nivel
     anterior (el título ya va debajo) y hace que se muestre siempre $titulo, sin el título ni la descripción de configuración --}}
@php
$etiqueta = $etiqueta ?? 'h1';
$rutaPadre = $rutaPadre ?? null;
$bannerColor1 = ($config[$prefijo . '_banner_color_1'] ?? '') ?: '#062544';
$bannerColor2 = ($config[$prefijo . '_banner_color_2'] ?? '') ?: $bannerColor1;
$bannerAngulo = ['vertical' => '180deg', 'diagonal' => '135deg'][$config[$prefijo . '_banner_direccion'] ?? ''] ?? '90deg';
$bannerFondo = ($config[$prefijo . '_banner_fondo'] ?? 'solido') === 'degradado'
    ? "linear-gradient({$bannerAngulo}, {$bannerColor1}, {$bannerColor2})"
    : $bannerColor1;
$bannerTitulo = $rutaPadre ? $titulo : (trim($config[$prefijo . '_banner_titulo'] ?? '') ?: $titulo);
$bannerDescripcion = $rutaPadre ? '' : trim($config[$prefijo . '_banner_descripcion'] ?? '');
$bannerImagen = $config[$prefijo . '_banner_imagen'] ?? '';

// Con imagen, los colores pasan a ser una capa que se desvanece hacia la derecha
$bannerEstilo = $bannerImagen
    ? "--banner-color-1: {$bannerColor1}; --banner-color-2: "
        . (($config[$prefijo . '_banner_fondo'] ?? 'solido') === 'degradado' ? $bannerColor2 : $bannerColor1)
        . "; --banner-imagen: url('" . asset($bannerImagen) . "');"
    : "background: {$bannerFondo};";
@endphp

<section class="nosotros-banner{{ $bannerImagen ? ' nosotros-banner--imagen' : '' }}{{ $rutaPadre ? ' nosotros-banner--detalle' : '' }}" style="{{ $bannerEstilo }}">
    <div class="container">
        <nav class="service-breadcrumb" aria-label="breadcrumb">
            <a href="{{ route('home') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            @if($rutaPadre)
            <strong><a href="{{ $rutaPadre['url'] }}">{{ $rutaPadre['texto'] }}</a></strong>
            @else
            <strong aria-current="page">{{ $ruta ?? $titulo }}</strong>
            @endif
        </nav>

        <{{ $etiqueta }} class="nosotros-banner-titulo">{{ $bannerTitulo }}</{{ $etiqueta }}>

        @if($bannerDescripcion !== '')
        <p class="nosotros-banner-descripcion">{{ $bannerDescripcion }}</p>
        @endif
    </div>
</section>
