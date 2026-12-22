@extends('layouts.appweb')

@section('title', $empresa->nombre ?? 'Mi Empresa')

@section('content')

    {{-- El formulario por pasos (opción 4) ya tiene su propio h1 --}}
    @include('partials.page-banner', [
        'prefijo' => 'contacto',
        'titulo' => 'Contacto',
        'etiqueta' => ($config['contacto_tipo_formulario'] ?? 'opcion_1') === 'opcion_4' ? 'p' : 'h1',
    ])

    @include('sections.contact', ['enPaginaContacto' => true])

    @php
        $mostrarSteps = $config['home_mostrar_steps'] ?? 1;
    @endphp

   <!--  @if($mostrarSteps)
        @include('sections.steps')
    @endif -->
    
@endsection