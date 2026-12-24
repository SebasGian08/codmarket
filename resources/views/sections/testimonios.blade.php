@if($trabajosRealizados->count())

@php
    $casosExitoTipo = $config['casos_exito_tipo'] ?? 'opcion_3';
@endphp

@if($casosExitoTipo === 'opcion_3')

<section class="casos_citas_section sec_ptb_50 clearfix">
    <div class="container">

        @if(($config['seccion_testimonios_mostrar_encabezado'] ?? 1) == 1)
        <h2 class="casos_citas_titulo">{{ $config['seccion_testimonios_titulo'] ?? 'Casos de éxito' }}</h2>
        @endif

        {{-- El primero (según el orden del panel) va destacado --}}
        <div class="casos_citas_lista">
            @foreach($trabajosRealizados as $trabajo)
            @php
                $casoCita = trim(limpiarTextoPlano($trabajo->descripcion, $loop->first ? 280 : 180), " \t\n\r\"“”");
            @endphp
            <figure class="casos_cita{{ $loop->first ? ' casos_cita--destacada' : '' }}">
                {{-- Sin descripción se muestra el título, sin comillas: no es una frase del cliente --}}
                @if($casoCita !== '')
                <blockquote>“{{ $casoCita }}”</blockquote>
                @else
                <p class="casos_cita_texto">{{ $trabajo->titulo }}</p>
                @endif

                @if($trabajo->cliente || $casoCita !== '')
                <figcaption>
                    @if($trabajo->cliente)
                    <strong>{{ $trabajo->cliente }}</strong>
                    @endif
                    @if($casoCita !== '')
                    <span>{{ $trabajo->titulo }}</span>
                    @endif
                </figcaption>
                @endif
            </figure>
            @endforeach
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
