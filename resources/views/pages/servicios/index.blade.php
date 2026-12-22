@extends('layouts.appweb')

@php
$brandName = trim($config['seo_author'] ?? '') ?: trim($empresa->nombre_comercial ?? '') ?: trim($empresa->nombre ?? '') ?: 'Mi Empresa';
$servicesSeoTitle = trim($config['services_meta_title'] ?? '');
$servicesSeoDescription = trim(strip_tags(html_entity_decode($config['services_meta_description'] ?? '')));
$servicesH1 = trim(strip_tags(html_entity_decode($config['services_h1_title'] ?? '')));

$servicesSeoTitle = $servicesSeoTitle ?: 'Servicios de ' . $brandName;
$servicesSeoDescription = $servicesSeoDescription ?: 'Conoce los servicios profesionales de ' . $brandName . '.';
$servicesH1 = $servicesH1 ?: 'Servicios profesionales';
@endphp

@section('title', $servicesSeoTitle)
@section('meta_title', $servicesSeoTitle)
@section('meta_description', $servicesSeoDescription)
@section('meta_h1', $servicesH1)

@section('content')
<main>
    <h1 class="sr-only">{{ $servicesH1 }}</h1>
    @if(($config['pagina_servicios_tipo'] ?? 'opcion_2') === 'opcion_2')
    @include('partials.page-banner', [
        'prefijo' => 'servicios',
        'titulo' => 'Nuestros Servicios',
        'ruta' => 'Servicios',
        'etiqueta' => 'p',
    ])
    @endif
    @include('sections.services')
</main>
@endsection
