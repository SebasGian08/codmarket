{{-- Opción 3 de la página Nosotros (en desarrollo): misma cabecera que la opción 2 --}}
@include('partials.page-banner', ['prefijo' => 'nosotros', 'titulo' => 'Nosotros'])

{{-- Ventajas de la empresa (misma sección que la portada) --}}
@include('sections.steps')
