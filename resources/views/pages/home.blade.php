@extends('layouts.appweb')

@php
$brandName = trim($config['seo_author'] ?? '') ?: trim($empresa->nombre_comercial ?? '') ?: trim($empresa->nombre ?? '') ?: 'Mi Empresa';
$homeSeoTitle = trim(strip_tags(html_entity_decode($config['home_meta_title'] ?? '')));
$homeSeoDescription = trim(strip_tags(html_entity_decode($config['home_meta_description'] ?? '')));
$homeH1 = trim(strip_tags(html_entity_decode($config['home_h1_title'] ?? '')));

$homeSeoTitle = $homeSeoTitle ?: trim($config['seo_title'] ?? '') ?: $brandName;
$homeSeoDescription = $homeSeoDescription ?: trim(strip_tags(html_entity_decode($config['seo_description'] ?? ''))) ?: 'Conoce los productos y servicios de ' . $brandName . '.';
$homeH1 = $homeH1 ?: $brandName;
@endphp

@section('title', $homeSeoTitle)
@section('meta_title', $homeSeoTitle)
@section('meta_description', $homeSeoDescription)
@section('meta_h1', $homeH1)

@section('content')

<div class="home-page">
@php
    $mostrarCategorias = $config['home_mostrar_categorias'] ?? 1;
    $mostrarBlogs = $config['home_mostrar_blogs'] ?? 1;
    $mostrarMarcas = $config['home_mostrar_marcas'] ?? 1;
    $mostrarServicios = $config['home_mostrar_servicios'] ?? 1;
    $mostrarPreguntas = $config['home_mostrar_preguntas'] ?? 1;
    $mostrarSuscripcion = $config['home_mostrar_suscripcion'] ?? 1;
    $mostrarSteps = $config['home_mostrar_steps'] ?? 1;
    $mostrarProductos = $config['home_mostrar_productos'] ?? 1;
    $mostrarBanner = $config['home_mostrar_banner'] ?? 1;
    $mostrarPromociones = $config['home_mostrar_promociones'] ?? 1;
    $mostrarProductosDestacados = $config['home_mostrar_productos_destacados'] ?? 1;
    $mostrarRubros = $config['home_mostrar_rubros'] ?? 1;
    $mostrarClientes = $config['home_mostrar_clientes'] ?? 0;
    $mostrarCtaAyuda = $config['home_mostrar_cta_ayuda'] ?? 1;
    $mostrarTestimonios = $config['home_mostrar_testimonios'] ?? 1;
    $mostrarPortafolio = $config['home_mostrar_portafolio'] ?? 1;
    $mostrarContacto = $config['home_mostrar_contacto'] ?? 1;
    $mostrarNosotros = $config['home_mostrar_nosotros'] ?? 1;
    $mostrarIndicadores = $config['home_mostrar_indicadores'] ?? 1;
    $mostrarBeneficios = $config['home_mostrar_beneficios'] ?? 1;
@endphp


<div class="scroll-reveal">{{-- Banner: fade scale suave --}}
    @include('sections.banner')
</div>

@if($mostrarIndicadores == 1)
    @include('sections.indicadores')
@endif

@if($mostrarBeneficios == 1)
    <div class="scroll-reveal">
        @include('sections.beneficios')
    </div>
@endif


@if($mostrarRubros == 1)
    <div class="scroll-reveal reveal-scale">{{-- Rubros: escala --}}
        @include('sections.rubros')
    </div>
@endif

@if($mostrarCategorias == 1)
    <div class="scroll-reveal">{{-- Categorías: fade up --}}
        @include('sections.categorias')
    </div>
@endif

@if($mostrarPromociones == 1)
    <div class="scroll-reveal reveal-scale">{{-- Promociones: escala --}}
        @include('sections.promociones')
    </div>
@endif

@if($mostrarServicios == 1)
    <div class="scroll-reveal">{{-- Servicios: fade up --}}
        @include('sections.services')
    </div>
@endif

@if($mostrarNosotros == 1)
    <div class="scroll-reveal reveal-scale">{{-- Nosotros: hero institucional --}}
        @include('sections.about')
    </div>
@endif

@if($mostrarSteps == 1)
    <div class="scroll-reveal reveal-right">{{-- Steps: derecha --}}
        @include('sections.steps')
    </div>
@endif

@if($mostrarMarcas == 1)
    <div class="scroll-reveal reveal-left">{{-- Marcas: deslizar desde izquierda --}}
        @include('sections.marcas')
    </div>
@endif

@if($mostrarClientes == 1)
    <div class="scroll-reveal reveal-right mt-2">{{-- Clientes: carrusel --}}
        @include('sections.clientes')
    </div>
@endif


@if($mostrarProductos == 1)
    <div class="scroll-reveal">{{-- Productos: fade up --}}
        @include('sections.products')
    </div>
@endif


@if($mostrarProductosDestacados == 1)
    <div class="scroll-reveal reveal-left">{{-- Productos destacados: izquierda --}}
        @include('sections.products_destacados', ['productos' => $productosDestacados])
    </div>
@endif




@if($mostrarCtaAyuda == 1)
<div class="scroll-reveal">{{-- CTA Ayuda --}}
    @include('sections.cta-ayuda')
</div>
@endif

@if($mostrarContacto == 1)
    <div class="scroll-reveal reveal-right">{{-- Contacto --}}
        @include('sections.contact')
    </div>
@endif

@if($mostrarSuscripcion == 1)
    <div class="scroll-reveal">{{-- Suscripción: fade up --}}
        @include('sections.suscripcion')
    </div>
@endif


@if($mostrarBlogs == 1)
    <div class="scroll-reveal">{{-- Blog: fade up --}}
        @include('sections.blog')
    </div>
@endif

@if($mostrarPreguntas == 1)
    <div class="scroll-reveal reveal-right">{{-- Preguntas: derecha --}}
        @include('sections.preguntas-frecuentes')
    </div>
@endif


@if($mostrarPortafolio == 1)
<div class="scroll-reveal">{{-- Portafolio: fade up --}}
    @include('sections.portafolio')
</div>
@endif

@if($mostrarTestimonios == 1)
<div class="scroll-reveal reveal-left">{{-- Testimonios: izquierda --}}
    @include('sections.testimonios')
</div>
@endif

    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reveals = document.querySelectorAll('.home-page .scroll-reveal');
    if (!reveals.length) return;

    const typeIndicator = (element) => {
        if (element.dataset.animated === 'true') return;

        element.dataset.animated = 'true';
        const value = element.dataset.value || '';
        let position = 0;

        const write = () => {
            element.textContent = value.slice(0, position);
            position++;

            if (position <= value.length) {
                setTimeout(write, 100);
            }
        };

        write();
    };

    const showReveal = (element) => {
        element.classList.add('reveal-visible');

        if (element.classList.contains('about-stats')) {
            element.querySelectorAll('.stat-number').forEach((stat, index) => {
                setTimeout(() => typeIndicator(stat), index * 180);
            });
        }
    };

    if (!('IntersectionObserver' in window)) {
        reveals.forEach(showReveal);
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                showReveal(entry.target);
            } else {
                entry.target.classList.remove('reveal-visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
    });

    let loadRevealIndex = 0;

    reveals.forEach(element => {
        const bounds = element.getBoundingClientRect();

        if (bounds.top < window.innerHeight * 0.92 && bounds.bottom > 0) {
            const delay = loadRevealIndex * 65;
            loadRevealIndex++;
            window.setTimeout(() => {
                const currentBounds = element.getBoundingClientRect();
                if (currentBounds.top < window.innerHeight * 0.92 && currentBounds.bottom > 0) {
                    showReveal(element);
                }
                observer.observe(element);
            }, delay);
        } else {
            observer.observe(element);
        }
    });
});
</script>
@endpush
