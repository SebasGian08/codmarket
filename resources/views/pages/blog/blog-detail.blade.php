@extends('layouts.appweb')

@section('title', $blog->title)

@section('content')

@php
$defaultBlogImage = asset('assets/images/tienda_virtual/default.png');
$blogImage = imagenOrDefault($blog->image);
$blogDetailOption = $config['blog_detalle_tipo'] ?? 'opcion_1';
$isBlogDetailOptionTwo = $blogDetailOption === 'opcion_2';
@endphp

@if(!$isBlogDetailOptionTwo)
@include('partials.page-banner', [
    'prefijo' => 'blog',
    'titulo' => $blog->title,
    'rutaPadre' => ['texto' => 'Novedades', 'url' => route('blog.index')],
])
@endif

<section class="details_section blog_details {{ $isBlogDetailOptionTwo ? '' : 'blog_details--con-banner' }} clearfix">
    <div class="container">

        @if($isBlogDetailOptionTwo)
        <div class="blog_detail_intro blog_detail_intro--option-two">
            <nav class="blog_breadcrumb" aria-label="breadcrumb">
                <a class="blog_breadcrumb-home" href="{{ route('home') }}" aria-label="Inicio">
                    <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v12h14V9M9 21v-7h6v7"></path>
                    </svg>
                </a>
                <span aria-hidden="true">›</span>
                <a class="blog_back_link" href="{{ route('blog.index') }}">Volver al blog</a>
                <span aria-hidden="true">›</span>
                <span class="blog_breadcrumb-current" aria-current="page">{{ $blog->title }}</span>
            </nav>
            <!-- <span class="blog_detail_kicker">Conocimiento para tu negocio</span> -->
        </div>
        @endif

        <div class="row justify-content-lg-between blog_detail_layout {{ $isBlogDetailOptionTwo ? 'blog_detail_layout--option-two' : '' }}">

            {{-- =====================================================
            CONTENIDO PRINCIPAL
        ====================================================== --}}
            <div class="{{ $isBlogDetailOptionTwo ? 'col-12 blog_detail_option_two' : 'col-lg-9 col-md-12' }}">

                {{-- HERO / IMAGEN --}}
                <div class="details_image mb_30 {{ $isBlogDetailOptionTwo ? 'blog_detail_hero' : '' }}">
                    <img src="{{ $blogImage }}" alt="{{ $blog->title }}" loading="eager"
                        onerror="this.onerror=null;this.src='{{ $defaultBlogImage }}';">
                    @if($isBlogDetailOptionTwo)
                    <div class="blog_detail_hero_overlay">
                        <h1 class="blog_detail_hero_title">{{ $blog->title }}</h1>
                        <time datetime="{{ $blog->created_at->toDateString() }}">
                            {{ $blog->created_at->format('d \d\e ') . ucfirst($blog->created_at->translatedFormat('F')) . $blog->created_at->format(' Y') }}
                        </time>
                    </div>
                    @else
                    <span class="blog_image_badge">Artículo</span>
                    @endif
                </div>

                {{-- INFORMACIÓN DEL ARTÍCULO --}}
                @if(!$isBlogDetailOptionTwo)
                <div class="blog_article_meta mb_20">
                    <ul class="post_meta ul_li clearfix">

                        <li>
                            <i class="fal fa-calendar-alt"></i>
                            {{ $blog->created_at->translatedFormat('d \d\e F \d\e Y') }}
                        </li>

                        <li>
                            <i class="fal fa-folder-open"></i>
                            {{ $blog->category->name ?? 'General' }}
                        </li>

                    </ul>
                </div>

                {{-- RESUMEN --}}
                @if($blog->excerpt)
                <p class="blog_excerpt mb_35">
                    {{ html_entity_decode(strip_tags($blog->excerpt), ENT_QUOTES, 'UTF-8') }}
                </p>
                @endif
                @endif

                {{-- CONTENIDO --}}
                @php
                $blogContent = html_entity_decode($blog->content, ENT_QUOTES, 'UTF-8');
                $allowedBlogTags = '<p><strong><b><em><i><br><ul><ol><li><h1><h2><h3><h4><h5><blockquote><a>';

                if ($isBlogDetailOptionTwo) {
                    $blogContent = preg_replace_callback('/<img\b[^>]*>/i', function ($match) {
                        preg_match("~\\bsrc\\s*=\\s*([\"'])(.*?)\\1~i", $match[0], $srcMatch);
                        if (empty($srcMatch[2])) {
                            return '';
                        }

                        $src = trim(html_entity_decode($srcMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        $scheme = parse_url($src, PHP_URL_SCHEME);
                        if ($src === '' || ($scheme && !in_array(strtolower($scheme), ['http', 'https'], true))) {
                            return '';
                        }

                        preg_match("~\\balt\\s*=\\s*([\"'])(.*?)\\1~i", $match[0], $altMatch);
                        $alt = isset($altMatch[2])
                            ? html_entity_decode($altMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')
                            : '';

                        return '<img src="' . e($src) . '" alt="' . e($alt) . '">';
                    }, $blogContent);
                    $allowedBlogTags .= '<img>';
                }
                $blogContent = strip_tags($blogContent, $allowedBlogTags);

                // Índice: se arma solo con los subtítulos (h2) del artículo
                $blogIndice = [];
                if (!$isBlogDetailOptionTwo) {
                    $blogContent = preg_replace_callback('~<h2\b([^>]*)>(.*?)</h2>~is', function ($match) use (&$blogIndice) {
                        $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($match[2])));
                        if ($texto === '') {
                            return $match[0];
                        }

                        $ancla = 'seccion-' . (count($blogIndice) + 1);
                        $blogIndice[$ancla] = $texto;
                        $atributos = preg_replace('~\sid\s*=\s*("[^"]*"|\'[^\']*\')~i', '', $match[1]);

                        return '<h2' . $atributos . ' id="' . $ancla . '">' . $match[2] . '</h2>';
                    }, $blogContent);
                }
                @endphp

                @if(count($blogIndice) >= 3)
                <nav class="blog_indice" aria-labelledby="blogIndiceTitulo">
                    <p class="blog_indice-titulo" id="blogIndiceTitulo">En este artículo</p>
                    <ul>
                        @foreach($blogIndice as $ancla => $texto)
                        <li><a href="#{{ $ancla }}">{{ $texto }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                @endif

                <div class="blog_content mb_40">
                    {!! $blogContent !!}
                </div>

            </div>


            {{-- =====================================================
            SIDEBAR
        ====================================================== --}}
            @if(!$isBlogDetailOptionTwo)
            <div class="col-lg-3 col-md-12">

                <aside class="sidebar_section clearfix">

                    {{-- BUSCADOR --}}
                    <div class="sb_widget sb_search">

                        <h3 class="sb_widget_title">
                            Buscar contenido
                        </h3>

                        <form method="GET" action="{{ route('blog.index') }}">
                            <div class="form_item mb-0">

                                <input type="search" name="q" placeholder="Buscar artículo..."
                                    value="{{ request('q') }}" aria-label="Buscar artículo">

                                <button type="submit" class="submit_btn" aria-label="Buscar">
                                    <i class="fal fa-search"></i>
                                </button>

                            </div>
                        </form>

                    </div>


                    {{-- ARTÍCULOS RECIENTES --}}
                    @if($recentBlogs->count())

                    <div class="sb_widget sb_recent_post">

                        <h3 class="sb_widget_title">
                            Artículos recientes
                        </h3>

                        @foreach($recentBlogs->take(4) as $item)

                        <article class="small_blog">

                            <a href="{{ route('blog.show', $item->slug) }}" class="item_image">
                                <img src="{{ imagenOrDefault($item->image) }}" alt="{{ $item->title }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ $defaultBlogImage }}';">
                            </a>

                            <div class="item_content">

                                <span class="post_date">
                                    {{ $item->created_at->format('d M Y') }}
                                </span>

                                <h3 class="item_title">
                                    <a href="{{ route('blog.show', $item->slug) }}">
                                        {{ Str::limit($item->title, 90) }}
                                    </a>
                                </h3>

                            </div>

                        </article>

                        @endforeach

                    </div>

                    @endif


                    {{-- CTA CORPORATIVO --}}
                    <!-- <div class="sidebar_cta">

                        <span class="cta_label">
                            ¿Necesitas más información?
                        </span>

                        <h3>
                            Conversemos sobre tu necesidad
                        </h3>

                        <p>
                            Nuestro equipo puede ayudarte a encontrar
                            una solución adecuada para tu empresa.
                        </p>

                        <a href="#contact" class="btn_text">
                            Contáctanos
                            <i class="fal fa-long-arrow-right"></i>
                        </a>

                    </div> -->

                </aside>

            </div>
            @endif

        </div>

    </div>


</section>

{{-- =====================================================
CONTACTO
====================================================== --}}

<!-- <div id="contact">
    @include('sections.contact')
</div> -->

@endsection
