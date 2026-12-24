@if($trabajosRealizados->count())

@php
    $casosExitoTipo = $config['casos_exito_tipo'] ?? 'opcion_3';
@endphp

@if($casosExitoTipo === 'opcion_3')

@php
    // La lista usa el nombre del cliente; si falta en alguno o se repite, usa el título para poder distinguirlos
    $casosClientes = $trabajosRealizados->map(fn ($trabajo) => trim($trabajo->cliente ?? ''));
    $casosUsarCliente = $casosClientes->every(fn ($cliente) => $cliente !== '')
        && $casosClientes->unique()->count() === $trabajosRealizados->count();
@endphp

<section class="casos_lista_section sec_ptb_50 clearfix">
    <div class="container maxw_1460">
        <div class="casos_lista{{ $trabajosRealizados->count() === 1 ? ' casos_lista--unico' : '' }}">

            <div class="casos_lista_info">
                @if(($config['seccion_testimonios_mostrar_encabezado'] ?? 1) == 1)
                <h2 class="casos_lista_titulo">{{ $config['seccion_testimonios_titulo'] ?? 'Casos de éxito' }}</h2>
                <div class="casos_lista_descripcion">
                    {!! limpiarTextoEditor($config['seccion_testimonios_descripcion'] ?? 'Algunos de nuestros proyectos realizados.') !!}
                </div>
                @endif

                <div class="casos_lista_opciones">
                    @foreach($trabajosRealizados as $trabajo)
                    <button type="button" class="casos_lista_opcion{{ $loop->first ? ' is-active' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $casosUsarCliente ? $trabajo->cliente : $trabajo->titulo }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="casos_lista_visor">
                <div class="casos_lista_ventana">
                    <div class="casos_lista_pista">
                        @foreach($trabajosRealizados as $trabajo)
                        @php
                            $casoDescripcion = limpiarTextoPlano($trabajo->descripcion, 180);
                        @endphp
                        <article class="casos_lista_card{{ $loop->first ? ' is-active' : '' }}">
                            <div class="casos_lista_imagen">
                                @if($trabajo->imagen)
                                <img src="{{ asset($trabajo->imagen) }}" alt="{{ $trabajo->titulo }}" loading="lazy">
                                @else
                                <i class="fal fa-image" aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="casos_lista_texto">
                                <h3>{{ $casosUsarCliente ? $trabajo->cliente : $trabajo->titulo }}</h3>
                                @if($casoDescripcion !== '')
                                <p>{{ $casoDescripcion }}</p>
                                @elseif($casosUsarCliente)
                                <p>{{ $trabajo->titulo }}</p>
                                @endif
                                @if(!$casosUsarCliente && $trabajo->cliente)
                                <strong>{{ $trabajo->cliente }}</strong>
                                @endif
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>

                @if($trabajosRealizados->count() > 1)
                <div class="casos_lista_controles">
                    <div class="casos_lista_puntos">
                        @foreach($trabajosRealizados as $trabajo)
                        <button type="button" class="casos_lista_punto{{ $loop->first ? ' is-active' : '' }}" aria-label="Ver caso {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                    <div class="casos_lista_flechas">
                        <button type="button" data-paso="-1" aria-label="Caso anterior"><i class="far fa-arrow-left" aria-hidden="true"></i></button>
                        <button type="button" data-paso="1" aria-label="Caso siguiente"><i class="far fa-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
                @endif
            </div>

        </div>
    </div>
</section>

@else

<section class="sec_ptb_50 clearfix {{ $casosExitoTipo === 'opcion_1' ? 'success_cases_testimonial' : '' }}">

    <div class="container maxw_1460">

        @if(($config['seccion_testimonios_mostrar_encabezado'] ?? 1) == 1)
        @if($casosExitoTipo === 'opcion_1')
        <div class="casos_testimonial_header">
            <div class="section_heading_title casos_testimonial_heading">
                <span></span>
                <small>{{ $config['seccion_testimonios_titulo'] ?? 'CASOS DE ÉXITO' }}</small>
                <span></span>
            </div>
        </div>
        @else
        <div class="section_heading text-center mb_30">
            <div class="section_heading_title">
                <span></span>
                <small>{{ $config['seccion_testimonios_titulo'] ?? 'CASOS DE ÉXITO' }}</small>
                <span></span>
            </div>
            <p class="section_heading_description">
                {!! limpiarTextoEditor($config['seccion_testimonios_descripcion'] ?? 'Algunos de nuestros proyectos realizados.') !!}
            </p>
        </div>
        @endif
        @endif

        @if($casosExitoTipo === 'opcion_1')

            <div class="casos_testimonial_carousel">
                <div class="casos_testimonial_slider" id="casos-testimonial-slider">
                    @foreach($trabajosRealizados as $trabajo)
                    <div class="casos_testimonial_slide">
                        <article class="casos_testimonial_card">
                            <span class="casos_testimonial_quote" aria-hidden="true">&rdquo;</span>
                            <h3>{{ $trabajo->titulo }}</h3>
                            @if($trabajo->descripcion)
                            <p>{{ limpiarTextoPlano($trabajo->descripcion, 180) }}</p>
                            @endif
                            @if($trabajo->cliente)
                            <strong>{{ $trabajo->cliente }}</strong>
                            @endif
                        </article>
                    </div>
                    @endforeach
                </div>
                <input class="casos_testimonial_scrollbar" type="range" min="0" max="{{ max($trabajosRealizados->count() - 1, 0) }}" value="0" aria-label="Desplazar testimonios" aria-controls="casos-testimonial-slider">
            </div>

        @else

            <div class="row">

                @foreach($trabajosRealizados as $trabajo)

                <div class="col-lg-3 col-md-6 mb-4">

                    <div class="success_case_card">

                        <div class="success_case_image">
                            <img src="{{ asset($trabajo->imagen) }}"
                                alt="{{ $trabajo->titulo }}">
                        </div>

                        <div class="success_case_content">

                            @if(!empty($trabajo->cliente))
                                <span class="case_client">
                                    {{ $trabajo->cliente }}
                                </span>
                            @endif

                            <h4>{{ $trabajo->titulo }}</h4>

                            <p>
                                {{ limpiarTextoPlano($trabajo->descripcion, 100) }}
                            </p>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        @endif

    </div>

</section>

@endif

@endif
