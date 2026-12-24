{{-- Lista de proyectos + tarjetas. La usan la página /portafolio y la sección del inicio.
     Recibe: $portafolios (con al menos uno) y, opcional, $enlacePortafolio (muestra el botón a /portafolio) --}}
@php
    // La lista usa el nombre del cliente; si falta en alguno o se repite, usa el título para poder distinguirlos
    $portafolioClientes = $portafolios->map(fn ($portafolio) => trim($portafolio->cliente ?? ''));
    $portafolioUsarCliente = $portafolioClientes->every(fn ($cliente) => $cliente !== '')
        && $portafolioClientes->unique()->count() === $portafolios->count();

    $portafolioIconos = [
        'web' => 'fa-globe',
        'marketing' => 'fa-bullhorn',
        'software' => 'fa-laptop-code',
        'facturacion' => 'fa-file-invoice',
        'app' => 'fa-mobile',
        'otros' => 'fa-folder-open',
    ];
@endphp

<div class="portafolio_lista{{ $portafolios->count() === 1 ? ' portafolio_lista--unico' : '' }}">

    <div class="portafolio_lista_info">
        @if(($config['seccion_portafolio_mostrar_encabezado'] ?? 1) == 1)
        <h2 class="portafolio_lista_titulo">{{ $config['seccion_portafolio_titulo'] ?? 'Proyectos desarrollados para clientes y empresas' }}</h2>
        @if(limpiarTextoPlano($config['seccion_portafolio_descripcion'] ?? '') !== '')
        <div class="portafolio_lista_descripcion">{!! limpiarTextoEditor($config['seccion_portafolio_descripcion']) !!}</div>
        @endif
        @endif

        <div class="portafolio_lista_opciones">
            @foreach($portafolios as $portafolio)
            <button type="button" class="portafolio_lista_opcion{{ $loop->first ? ' is-active' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                <span class="portafolio_lista_icono" aria-hidden="true"><i class="far {{ $portafolioIconos[$portafolio->tipo] ?? 'fa-folder-open' }}"></i></span>
                <span class="portafolio_lista_nombre">
                    <strong>{{ $portafolioUsarCliente ? $portafolio->cliente : $portafolio->titulo }}</strong>
                    <small>{{ \App\Models\Portafolio::TIPOS[$portafolio->tipo] ?? 'Proyecto' }}</small>
                </span>
                <i class="far fa-arrow-right portafolio_lista_flecha" aria-hidden="true"></i>
            </button>
            @endforeach
        </div>

        @if($enlacePortafolio ?? false)
        <a href="{{ route('portafolio.index') }}" class="portafolio_lista_enlace">
            Ver portafolio completo <i class="far fa-arrow-right" aria-hidden="true"></i>
        </a>
        @endif
    </div>

    <div class="portafolio_lista_visor">
        <div class="portafolio_lista_ventana">
            <div class="portafolio_lista_pista">
                @foreach($portafolios as $portafolio)
                @php
                    $portafolioDescripcion = limpiarTextoPlano($portafolio->descripcion, 180);
                @endphp
                <article class="portafolio_lista_card{{ $loop->first ? ' is-active' : '' }}">
                    <div class="portafolio_lista_imagen">
                        @if($portafolio->imagen)
                        <img src="{{ asset($portafolio->imagen) }}" alt="{{ $portafolio->titulo }}"{!! ($enlacePortafolio ?? false) ? ' loading="lazy"' : '' !!}>
                        @else
                        <i class="fal fa-image" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="portafolio_lista_texto">
                        <h3>{{ $portafolio->titulo }}</h3>
                        @if($portafolioDescripcion !== '')
                        <p>{{ $portafolioDescripcion }}</p>
                        @endif
                        @if($portafolio->cliente)
                        <strong>{{ $portafolio->cliente }}</strong>
                        @endif
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        @if($portafolios->count() > 1)
        <div class="portafolio_lista_controles">
            <div class="portafolio_lista_puntos">
                @foreach($portafolios as $portafolio)
                <button type="button" class="portafolio_lista_punto{{ $loop->first ? ' is-active' : '' }}" aria-label="Ver proyecto {{ $loop->iteration }}"></button>
                @endforeach
            </div>
            <div class="portafolio_lista_flechas">
                <button type="button" data-paso="-1" aria-label="Proyecto anterior"><i class="far fa-arrow-left" aria-hidden="true"></i></button>
                <button type="button" data-paso="1" aria-label="Proyecto siguiente"><i class="far fa-arrow-right" aria-hidden="true"></i></button>
            </div>
        </div>
        @endif
    </div>

</div>
