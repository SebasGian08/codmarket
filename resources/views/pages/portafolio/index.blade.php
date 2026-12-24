@extends('layouts.appweb')

@section('title', 'Portafolio - ' . ($empresa->nombre ?? 'Mi Empresa'))

@section('content')

<main>
    @include('partials.page-banner', ['prefijo' => 'portafolio', 'titulo' => 'Portafolio'])

    <section class="portafolio_lista_section sec_ptb_50 clearfix">
        <div class="container maxw_1460">

            @if($portafolios->isEmpty())
            <p class="text-center">Aún no hay proyectos publicados.</p>
            @else
            @include('sections.partials.portafolio-lista')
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
