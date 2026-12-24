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
                            {{ $blog->created_at->format('d M Y') }}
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
                @endphp
                <div class="blog_content mb_40">
                    {!! strip_tags($blogContent, $allowedBlogTags) !!}
                </div>

                {{-- CATEGORÍA --}}
                @if(!$isBlogDetailOptionTwo && $blog->category)
                <div class="blog_category mb_35">
                    <a class="category_link"
                        href="{{ route('blog.index', ['category' => $blog->category->id_blogs_categories]) }}">
                        {{ $blog->category->name }}
                    </a>
                </div>
                @endif

                {{-- =====================================================
                COMPARTIR
            ====================================================== --}}
                @php
                $shareUrl = urlencode(Request::url());
                $shareTitle = urlencode($blog->title);
                @endphp

                <div class="post_share_box">

                    <div class="share_content">

                        <div class="share_text">
                            <span class="share_label">
                                Compartir artículo
                            </span>

                            <h3>
                                Comparte este contenido
                            </h3>

                            <p>
                                Ayuda a que más personas conozcan esta información.
                            </p>
                        </div>

                        <ul class="circle_social_links">

                            {{-- FACEBOOK --}}
                            <li>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank"
                                    rel="noopener noreferrer" class="facebook" aria-label="Compartir en Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>

                            {{-- X --}}
                            <!-- <li>
                                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                                    target="_blank" rel="noopener noreferrer" class="twitter"
                                    aria-label="Compartir en X">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </li> -->

                            {{-- LINKEDIN --}}
                            <li>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}"
                                    target="_blank" rel="noopener noreferrer" class="linkedin"
                                    aria-label="Compartir en LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </li>

                            {{-- WHATSAPP --}}
                            <li>
                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank"
                                    rel="noopener noreferrer" class="whatsapp" aria-label="Compartir por WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>

                {{-- =====================================================
                ARTÍCULOS RELACIONADOS
            ====================================================== --}}
                @if($relatedBlogs->count())

                <div class="related_post_carousel position-relative mb_100">

                    <div class="section_heading mb_35">
                        <span class="section_subtitle">
                            También te puede interesar
                        </span>

                        <h2 class="title_text">
                            Artículos relacionados
                        </h2>
                    </div>

                    <!-- SWIPER (igual al carrusel de blog del inicio) -->
                    <div class="swiper relatedBlogSwiper">

                        <div class="swiper-wrapper">

                            @foreach($relatedBlogs as $item)
                            <div class="swiper-slide">

                                <article class="blog_card">

                                    <a href="{{ route('blog.show', $item->slug) }}" class="blog_image"
                                        aria-label="{{ $item->title }}">
                                        <img src="{{ imagenOrDefault($item->image) }}" alt="{{ $item->title }}"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ $defaultBlogImage }}';">
                                        <span class="blog_date">
                                            {{ $item->created_at->format('d M Y') }}
                                        </span>
                                    </a>

                                    <div class="blog_content">

                                        <!-- @if($item->category)
                                        <a href="{{ route('blog.index', ['category' => $item->category->id_blogs_categories]) }}"
                                            class="blog_category">
                                            {{ $item->category->name }}
                                        </a>
                                        @endif -->

                                        <h3 class="blog_title">
                                            <a href="{{ route('blog.show', $item->slug) }}">
                                                {{ $item->title }}
                                            </a>
                                        </h3>

                                            <p class="blog_excerpt">
                                                {{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($item->excerpt ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 140) }}
                                            </p>

                                            <a class="blog_btn" href="{{ route('blog.show', $item->slug) }}">
                                                Leer más →
                                            </a>

                                    </div>

                                </article>

                            </div>
                            @endforeach

                        </div>

                        <!-- FLECHAS -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>

                    </div>

                </div>

                @endif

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
                                        {{ Str::limit($item->title, 55) }}
                                    </a>
                                </h3>

                            </div>

                        </article>

                        @endforeach

                    </div>

                    @endif


                    {{-- CATEGORÍA --}}
                    @if($blog->category)

                    <div class="sb_widget sb_category">

                        <h3 class="sb_widget_title">
                            Categoría
                        </h3>

                        <ul class="ul_li_block clearfix">

                            <li>
                                <a
                                    href="{{ route('blog.index', ['category' => $blog->category->id_blogs_categories]) }}">
                                    <span>
                                        {{ $blog->category->name }}
                                    </span>

                                    <i class="fal fa-long-arrow-right"></i>
                                </a>
                            </li>

                        </ul>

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

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper === 'undefined' || !document.querySelector('.relatedBlogSwiper')) {
        return;
    }

    new Swiper('.relatedBlogSwiper', {
        slidesPerView: 2,
        spaceBetween: 25,
        speed: 700,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: '.related_post_carousel .swiper-button-next',
            prevEl: '.related_post_carousel .swiper-button-prev',
        },
        breakpoints: {
            0: {
                slidesPerView: 1
            },
            768: {
                slidesPerView: 2
            },
            1200: {
                slidesPerView: 3
            }
        }
    });
});
</script>
@endpush