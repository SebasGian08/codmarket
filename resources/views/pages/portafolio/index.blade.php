@extends('layouts.appweb')

@section('title', 'Portafolio - ' . ($empresa->nombre ?? 'Mi Empresa'))

@section('content')

<main class="portafolio_page">
    @include('partials.page-banner', ['prefijo' => 'portafolio', 'titulo' => 'Portafolio'])

    <section class="sec_ptb_50 clearfix">
        <div class="container maxw_1460">

            <div class="row">
                @forelse($portafolios as $portafolio)
                @php
                    $portafolioUrl = preg_match('~^https?://~i', $portafolio->url_demo ?? '') ? $portafolio->url_demo : null;
                @endphp
                <div class="col-lg-4 col-md-6 mb-4">
                    <{{ $portafolioUrl ? 'a' : 'div' }} class="success_case_card" @if($portafolioUrl) href="{{ $portafolioUrl }}" target="_blank" rel="noopener" @endif>
                        <div class="success_case_image">
                            @if($portafolio->imagen)
                            <img src="{{ asset($portafolio->imagen) }}" alt="{{ $portafolio->titulo }}" loading="lazy">
                            @endif
                        </div>

                        <div class="success_case_content">
                            @if($portafolio->cliente)
                            <span class="case_client">{{ $portafolio->cliente }}</span>
                            @endif

                            <h2>{{ $portafolio->titulo }}</h2>
                            <p>{{ limpiarTextoPlano($portafolio->descripcion, 120) }}</p>
                        </div>
                    </{{ $portafolioUrl ? 'a' : 'div' }}>
                </div>
                @empty
                <div class="col-12">
                    <p class="portafolio_page_vacio">Aún no hay proyectos publicados.</p>
                </div>
                @endforelse
            </div>

            @if($portafolios->hasPages())
            <nav class="blog_archive_pagination" aria-label="Paginación del portafolio">
                {{ $portafolios->links('pagination::bootstrap-4') }}
            </nav>
            @endif

        </div>
    </section>
</main>

@endsection
