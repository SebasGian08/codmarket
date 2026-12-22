@extends('layouts.appweb')

@section('title', 'Nosotros')

@section('content')

@if(($config['pagina_nosotros_tipo'] ?? 'opcion_1') === 'opcion_2')
    @include('pages.nosotros.opcion2')
@else
    @include('pages.nosotros.opcion1')
@endif

@endsection
