@extends('layouts.appweb')

@section('title', 'Portafolio - ' . ($empresa->nombre ?? 'Mi Empresa'))

@section('content')

@php
    // La lista usa el nombre del cliente; si falta en alguno o se repite, usa el título para poder distinguirlos
    $portafolioClientes = $portafolios->map(fn ($portafolio) => trim($portafolio->cliente ?? ''));
    $portafolioUsarCliente = $portafolioClientes->every(fn ($cliente) => $cliente !== '')
        && $portafolioClientes->unique()->count() === $portafolios->count();
@endphp

<main>
    @include('partials.page-banner', ['prefijo' => 'portafolio', 'titulo' => 'Portafolio'])

    <section class="portafolio_lista_section sec_ptb_50 clearfix">
        <div class="container maxw_1460">

            @if($portafolios->isEmpty())
            <p class="text-center">Aún no hay proyectos publicados.</p>
            @else
            <div class="portafolio_lista{{ $portafolios->count() === 1 ? ' portafolio_lista--unico' : '' }}">

                <div class="portafolio_lista_info">
                    <h2 class="portafolio_lista_titulo">Proyectos desarrollados para clientes y empresas</h2>

                    <div class="portafolio_lista_opciones">
                        @foreach($portafolios as $portafolio)
                        <button type="button" class="portafolio_lista_opcion{{ $loop->first ? ' is-active' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            {{ $portafolioUsarCliente ? $portafolio->cliente : $portafolio->titulo }}
                        </button>
                        @endforeach
                    </div>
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
                                    <img src="{{ asset($portafolio->imagen) }}" alt="{{ $portafolio->titulo }}">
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
            @endif

            @if($portafolios->hasPages())
            <nav class="blog_archive_pagination" aria-label="Paginación del portafolio">
                {{ $portafolios->links('pagination::bootstrap-4') }}
            </nav>
            @endif

        </div>
    </section>
</main>

@endsection
