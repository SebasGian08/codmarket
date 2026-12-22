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

@php
$proposito = preg_replace('/^[\s"“”]+|[\s"“”]+$/u', '', limpiarTextoPlano($empresa->proposito_empresarial ?? ''));
$descripcionNosotros = ($empresa->descripcion_empresarial ?? '') ?: ($empresa->descripcion ?? '');
$indicadoresNosotros = collect($indicadores ?? [])->filter(fn ($indicador) => !empty($indicador['valor']) || !empty($indicador['titulo']));
@endphp

@if($proposito !== '' || $descripcionNosotros || $indicadoresNosotros->isNotEmpty())
<section class="nosotros-proposito">
    <div class="container">
        @if($proposito !== '')
        <h2 class="section_heading_title">
            <small>Nuestro Propósito</small>
        </h2>
        <p class="nosotros-proposito-frase">“{{ $proposito }}”</p>
        @endif

        <div class="nosotros-proposito-detalle">
            @if($descripcionNosotros)
            <div class="nosotros-proposito-descripcion">{!! $descripcionNosotros !!}</div>
            @endif

            @if($indicadoresNosotros->isNotEmpty())
            <ul class="nosotros-indicadores">
                @foreach($indicadoresNosotros as $indicador)
                <li>
                    <strong>{{ $indicador['valor'] ?? '' }}</strong>
                    <span>{{ $indicador['titulo'] ?? '' }}</span>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
</section>
@endif

@php
$valoresAspiracionales = collect($empresa->empresa_valores_aspiracionales ?? [])->values();
$totalDerecha = (int) ceil($valoresAspiracionales->count() / 2);

// Reparte los valores en dos arcos alrededor del logo: primero el derecho, luego el izquierdo.
$valoresOrbita = $valoresAspiracionales->map(function ($valor, $index) use ($totalDerecha, $valoresAspiracionales) {
    $esDerecha = $index < $totalDerecha;
    $enLado = $esDerecha ? $totalDerecha : $valoresAspiracionales->count() - $totalDerecha;
    $posicion = $esDerecha ? $index : $index - $totalDerecha;
    $desdeCentro = $posicion - ($enLado - 1) / 2;

    if ($enLado <= 4) {
        $angulo = deg2rad($desdeCentro * 36);
        $x = cos($angulo) * 245;
        $y = sin($angulo) * 245;
    } else {
        // Con más valores el arco se alarga en vertical para que las tarjetas no tapen otros botones.
        $y = $desdeCentro * 100;
        $x = 245 * sqrt(1 - ($y / (($enLado - 1) * 50 + 60)) ** 2);
    }

    return $valor + [
        'lado' => $esDerecha ? 'derecha' : 'izquierda',
        'x' => round($x * ($esDerecha ? 1 : -1)),
        'y' => round($y),
    ];
});
$altoOrbita = max(540, ($totalDerecha - 1) * 100 + 140);
@endphp

@if($valoresOrbita->isNotEmpty())
<section class="nosotros-aspiraciones" aria-labelledby="nosotrosAspiracionesTitulo">
    <div class="container">
        <h2 class="section_heading_title" id="nosotrosAspiracionesTitulo">
            <small>Valores aspiracionales</small>
        </h2>

        <div class="nosotros-orbita" style="--alto: {{ $altoOrbita }}px;">
            <div class="nosotros-orbita-centro">
                @if(!empty($empresa->logo_header))
                <img src="{{ asset($empresa->logo_header) }}" alt="{{ $empresa->nombre_comercial ?: $empresa->nombre }}">
                @else
                <strong>{{ $empresa->nombre_comercial ?: $empresa->nombre }}</strong>
                @endif
            </div>

            <ul class="nosotros-orbita-lista">
                @foreach($valoresOrbita as $valor)
                <li class="nosotros-orbita-item nosotros-orbita-item--{{ $valor['lado'] }} {{ $loop->first ? 'is-open' : '' }}"
                    style="--x: {{ $valor['x'] }}px; --y: {{ $valor['y'] }}px;">
                    <button type="button" class="nosotros-orbita-boton"
                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                        aria-controls="nosotrosAspiracion{{ $loop->iteration }}"
                        aria-label="{{ ($valor['titulo'] ?? '') ?: 'Valor ' . $loop->iteration }}"></button>

                    <div class="nosotros-orbita-tarjeta" id="nosotrosAspiracion{{ $loop->iteration }}">
                        @if(!empty($valor['titulo']))
                        <strong>{{ $valor['titulo'] }}</strong>
                        @endif
                        @if(!empty($valor['descripcion']))
                        <p>{{ $valor['descripcion'] }}</p>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.querySelectorAll('.nosotros-orbita-boton').forEach(function (boton) {
    boton.addEventListener('click', function () {
        const item = boton.closest('.nosotros-orbita-item');
        const abrir = !item.classList.contains('is-open');

        item.parentElement.querySelectorAll('.nosotros-orbita-item').forEach(function (otro) {
            const abierto = otro === item && abrir;
            otro.classList.toggle('is-open', abierto);
            otro.querySelector('.nosotros-orbita-boton').setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    });
});
</script>
@endpush
@endif

@php
$estandares = collect($empresa->empresa_estandares ?? []);
@endphp

@if($estandares->isNotEmpty())
<section class="nosotros-estandares" aria-labelledby="nosotrosEstandaresTitulo">
    <div class="container">
        <h2 class="section_heading_title" id="nosotrosEstandaresTitulo">
            <small>Estándares de calidad</small>
        </h2>

        <ul class="nosotros-estandares-lista">
            @foreach($estandares as $estandar)
            <li>
                @if(!empty($estandar['logo']))
                <img src="{{ asset($estandar['logo']) }}" alt="{{ $estandar['titulo'] ?? '' }}"
                    title="{{ $estandar['titulo'] ?? '' }}" loading="lazy">
                @else
                <strong>{{ $estandar['titulo'] }}</strong>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- Ventajas de la empresa (misma sección que la portada) --}}
@include('sections.steps')
