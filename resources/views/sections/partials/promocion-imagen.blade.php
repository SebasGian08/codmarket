{{-- Imagen de una promoción: en celular usa la imagen móvil si se subió una. Recibe: $promocion --}}
<picture>
    @if($promocion->imagen_mobile)
    <source media="(max-width: 768px)" srcset="{{ asset($promocion->imagen_mobile) }}">
    @endif
    <img src="{{ asset($promocion->imagen ?: 'assets/images/tienda_virtual/default.png') }}"
        alt="{{ $promocion->titulo ?: 'Promoción' }}">
</picture>
