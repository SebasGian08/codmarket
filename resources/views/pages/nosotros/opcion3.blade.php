{{-- Opción 3 de la página Nosotros (en desarrollo): misma cabecera que la opción 2 --}}
@include('partials.page-banner', ['prefijo' => 'nosotros', 'titulo' => 'Nosotros'])

{{-- Misión, visión, propósito y valores: solo se muestran los que tengan contenido --}}
@php
$tarjetasNosotros = array_filter([
    ['Misión', 'fal fa-bullseye-arrow', $empresa->mision_empresarial ?? ''],
    ['Visión', 'fal fa-lightbulb-on', $empresa->vision_empresarial ?? ''],
    ['Propósito', 'fal fa-bullseye-arrow', $empresa->proposito_empresarial ?? ''],
], fn ($tarjeta) => preg_match('/\S/u', limpiarTextoPlano($tarjeta[2])));
$valoresNosotros = $empresa->empresa_valores ?? [];
@endphp

@if($tarjetasNosotros || $valoresNosotros)
<section class="nosotros-mvv">
    <div class="container">
        <div class="nosotros-mvv-grid{{ $tarjetasNosotros && $valoresNosotros ? '' : ' nosotros-mvv-grid--unica' }}">
            @if($tarjetasNosotros)
            <div class="nosotros-mvv-columna">
                @foreach($tarjetasNosotros as [$tituloTarjeta, $iconoTarjeta, $textoTarjeta])
                <article class="nosotros-mvv-card">
                    <header>
                        <h2>{{ $tituloTarjeta }}</h2>
                        <i class="{{ $iconoTarjeta }}" aria-hidden="true"></i>
                    </header>
                    <div class="nosotros-mvv-texto">{!! $textoTarjeta !!}</div>
                </article>
                @endforeach
            </div>
            @endif

            @if($valoresNosotros)
            <article class="nosotros-mvv-card">
                <header>
                    <h2>Valores</h2>
                    <i class="fal fa-hand-holding-heart" aria-hidden="true"></i>
                </header>
                @foreach($valoresNosotros as $valor)
                <div class="nosotros-mvv-valor">
                    @if(!empty($valor['titulo']))
                    <h3>{{ $valor['titulo'] }}</h3>
                    @endif
                    @if(!empty($valor['descripcion']))
                    <p>{{ $valor['descripcion'] }}</p>
                    @endif
                </div>
                @endforeach
            </article>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Ventajas de la empresa (misma sección que la portada) --}}
@include('sections.steps')
