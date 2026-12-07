@extends('layouts.appweb')

@section('title')
{{ $producto->nombre }} - {{ $empresa->nombre ?? 'Mi Empresa' }}
@endsection

@section('content')

@php
$mostrarPrecio = $config['producto_mostrar_precio'] ?? 1;
$mostrarMarca = $config['producto_mostrar_marca'] ?? 1;
$mostrarFormularioDistribuidor = (int) ($config['producto_mostrar_formulario_distribuidor'] ?? 0) === 1;
$variantesSelector = $variantes->map(function ($variante) {
return [
'id' => (int) $variante->id_variante,
'valores_ids' => $variante->atributos->pluck('id_valor')->map(function ($id) {
return (int) $id;
})->values(),
];
})->values();
@endphp

<div class="container breadcrumb-wrap">
    <div class="f2_breadcrumb_nav_wrap sec_ptb_30" style="margin-top: 40px;">
        <ul class="ce_breadcrumb_nav ul_li clearfix">
            <li>
                <a href="{{ url('/') }}" aria-label="Inicio" title="Inicio">
                    <i class="fas fa-home" aria-hidden="true"></i>
                </a>
            </li>

            @if($categorias->count())
            <li>
                <a href="{{ route('productos.categoria', $categorias->first()->slug) }}">
                    {{ $categorias->first()->nombre }}
                </a>
            </li>
            @else
            <li><a href="{{ route('productos.index') }}">Productos</a></li>
            @endif

            <li>{{ $producto->nombre }}</li>
        </ul>
    </div>
</div>

<section class="details_section shop_details clearfix mt-5">
    <div class="container">
        <div class="row mb_100 justify-content-lg-between">

            <!-- IMÁGENES -->
            <div class="col-lg-5 col-md-5">
                <div class="shop_details_image product-variant-gallery" style="border: 1px solid #eee; padding: 10px;"
                    aria-busy="false">

                    <div class="tab-content" id="galeriaTabContent">
                        @forelse($imagenes as $key => $img)
                        <div id="tab_{{ $key + 1 }}" class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}">
                            <div class="zoom-container">
                                <img src="{{ asset($img->url) }}" alt="{{ $producto->nombre }}" role="button"
                                    tabindex="0" aria-label="Ampliar imagen del producto">
                            </div>
                        </div>
                        @empty
                        <div class="tab-pane fade show active">
                            <img src="{{ asset('assets/images/tienda_virtual/default.png') }}" alt="sin imagen">
                        </div>
                        @endforelse
                    </div>

                    <ul class="nav ul_li clearfix" role="tablist" id="galeriaTabList">
                        @forelse($imagenes as $key => $img)
                        <li>
                            <a class="{{ $key == 0 ? 'active' : '' }}" data-toggle="tab" href="#tab_{{ $key + 1 }}">
                                <img src="{{ asset($img->url) }}"
                                    style="width:100px;height:100px;object-fit:cover;border:1px solid #eee;padding:2px;">
                            </a>
                        </li>
                        @empty
                        <li>
                            <a class="active" data-toggle="tab">
                                <img src="{{ asset('assets/images/tienda_virtual/default.png') }}">
                            </a>
                        </li>
                        @endforelse
                    </ul>

                    <div class="product-variant-skeleton" aria-hidden="true">
                        <div class="product-variant-skeleton__image"></div>
                        <div class="product-variant-skeleton__thumbnails">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- DETALLES -->
            <div class="col-lg-7 col-md-7">
                <div class="shop_details_content">

                    <!-- MARCA + SKU -->
                    <div class="d-flex justify-content-between align-items-center mb-2">

                        @if($mostrarMarca)
                        <span class="text-muted" style="font-size: 14px; letter-spacing: 1px;">
                            {{ $producto->marca->nombre ?? 'Sin marca' }}
                        </span>
                        @endif
                    </div>

                    <h2 class="item_title">{{ $producto->nombre }}</h2>
                    <span style="font-size: 11px;" id="skuActivo">
                        Código: {{ $varianteActiva->sku }}
                    </span>

                    <!-- @if($producto->categorias->count())

                    <div class="product-categories mb-3">

                        @foreach($producto->categorias as $cat)
                        <a href="" class="badge-category">
                            {{ $cat->nombre }}
                        </a>
                        @endforeach

                    </div>

                    @endif -->

                    @php
                    $precioRegular = $varianteActiva->precio;
                    $precioPromo = $varianteActiva->precio_oferta ?? $varianteActiva->precio;

                    $descuento = $precioRegular > 0
                    ? round((($precioRegular - $precioPromo) / $precioRegular) * 100)
                    : 0;
                    @endphp

                    <hr>

                    @if($mostrarPrecio)

                    <div class="product-price-box mb-3" id="precioBox">

                        @if($descuento > 0)

                        <div class="price-row">
                            <span class="label">Precio regular</span>
                            <span class="old-price" id="precioRegular">S/ {{ number_format($precioRegular, 2) }}</span>
                        </div>

                        <div class="price-row">
                            <span class="label">Precio promocional</span>

                            <div class="d-flex align-items-center gap-2">
                                <span class="new-price" id="precioPromo">
                                    S/ {{ number_format($precioPromo, 2) }}
                                </span>

                                <div class="badge-discount-black" id="badgeDescuento">
                                    -{{ $descuento }}%
                                </div>
                            </div>
                        </div>

                        @else

                        <div class="price-row">
                            <span class="label">Precio</span>
                            <span class="new-price" id="precioPromo">
                                S/ {{ number_format($precioRegular, 2) }}
                            </span>
                        </div>

                        @endif

                    </div>

                    @endif

                    <p>{!! $producto->descripcion_corta ?? 'Sin descripción' !!}</p>

                    <hr>

                    <!-- VARIANTES -->
                    @php
                    $imgVarianteActiva = $varianteActiva->imagenes->firstWhere('principal', 1)
                    ?? $varianteActiva->imagenes->first();
                    @endphp

                    <div id="miniaturaVarianteActiva" class="mb-4">
                        @if($imgVarianteActiva)
                        <span class="thumbnail-border thumbnail-border-selected d-inline-block">
                            <img src="{{ asset($imgVarianteActiva->url) }}" width="52" height="52"
                                alt="Imagen de la variante seleccionada">
                        </span>
                        @endif
                    </div>

                    <!-- ATRIBUTOS -->
                    @php
                    $atributosProducto = [];

                    foreach ($producto->variantes as $var) {
                    foreach ($var->atributos as $atVal) {
                    $nombre = $atVal->atributo->nombre ?? 'Atributo';
                    $idAtributo = $atVal->atributo->id_atributo ?? 0;
                    $atributosProducto[$idAtributo]['nombre'] = $nombre;
                    $atributosProducto[$idAtributo]['valores'][$atVal->id_valor] = [
                    'valor' => $atVal->valor,
                    ];
                    }
                    }
                    @endphp

                    @if($atributosProducto)
                    <div class="product-attributes mb-3">

                        @foreach($atributosProducto as $idAtributo => $atributo)

                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">

                            <span class="fw-semibold" style="min-width: 70px;">
                                {{ $atributo['nombre'] }}:
                            </span>

                            <div class="d-flex flex-wrap gap-2">
                                @foreach($atributo['valores'] as $idValor => $info)
                                <button type="button"
                                    class="attribute-chip {{ $varianteActiva->atributos->contains('id_valor', $idValor) ? 'attribute-chip-selected' : '' }}"
                                    data-atributo-id="{{ $idAtributo }}" data-valor-id="{{ $idValor }}">
                                    {{ $info['valor'] }}
                                </button>
                                @endforeach
                            </div>

                        </div>

                        @endforeach

                    </div>
                    @endif

                    <!-- CANTIDAD -->
                    <ul class="btns_group_1 ul_li mb_30 clearfix product-actions">

                        <!--  <li>
                            <div class="quantity_input custom-qty">
                                <span class="input_number_decrement">–</span>
                                <input id="cantidad" class="input_number" type="text" value="1">
                                <span class="input_number_increment">+</span>
                            </div>
                        </li>

                        <li>
                            <a class="btn-cart" href="#!">
                                <i class="fal fa-shopping-bag mr-2"></i> Agregar
                            </a>
                        </li> -->

                        @php
                        $telefono = preg_replace('/[^0-9]/', '', $empresa->telefono ?? '');

                        $mensaje = urlencode(
                        "Hola, quiero este producto:\n" .
                        "• Producto: {$producto->nombre}\n" .
                        "• Precio: S/" . number_format($precioPromo, 2) . "\n" .
                        "• Cantidad: "
                        );
                        @endphp

                        <li>
                            <a class="btn-whatsapp" id="btnWhatsapp" target="_blank" data-telefono="{{ $telefono }}"
                                data-producto="{{ $producto->nombre }}" data-empresa="{{ $empresa->nombre ?? '' }}"
                                data-mostrar-precio="{{ $mostrarPrecio ? 1 : 0 }}" onclick="enviarWhatsApp(this)">
                                <i class="fab fa-whatsapp mr-2"></i> Solicitar Cotización
                            </a>
                        </li>
                        @if($mostrarFormularioDistribuidor)
                        <li>
                            <a class="distributor-form-label" href="#modalDistribuidor" data-toggle="modal"
                                role="button" aria-haspopup="dialog" aria-controls="modalDistribuidor">
                                <i class="fas fa-handshake" aria-hidden="true"></i>
                                Quiero ser distribuidor
                            </a>
                        </li>
                        @endif
                        @if($producto->ficha_pdf)
                        <li>
                            <a href="{{ asset($producto->ficha_pdf) }}" class="btn-product-pdf"
                                target="_blank" rel="noopener">
                                <i class="far fa-file-pdf" aria-hidden="true"></i> Instructivo de uso (PDF)
                            </a>
                        </li>
                        @endif
                    </ul>

                    @if($mostrarFormularioDistribuidor)
                    <div class="modal fade distributor-modal" id="modalDistribuidor" tabindex="-1" role="dialog"
                        aria-labelledby="modalDistribuidorTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <button type="button" class="distributor-modal-close" data-dismiss="modal"
                                    aria-label="Cerrar">
                                    <i class="fal fa-times" aria-hidden="true"></i>
                                </button>
                                <div class="modal-body">
                                    <h2 id="modalDistribuidorTitle">Quiero ser distribuidor</h2>
                                    <p class="distributor-modal-product">
                                        Solicitud para <strong>{{ $producto->nombre }}</strong>
                                    </p>

                                    <form method="POST" action="{{ route('distribuidor.store', $producto->slug) }}">
                                        @csrf

                                        <div class="distributor-form-field">
                                            <label for="distribuidorEmpresa">Nombre de Empresa<span>*</span></label>
                                            <input id="distribuidorEmpresa" type="text" name="nombre_empresa"
                                                value="{{ old('nombre_empresa') }}" maxlength="200"
                                                placeholder="Nombre" required>
                                        </div>

                                        <div class="distributor-form-field">
                                            <label for="distribuidorCorreo">Correo electrónico<span>*</span></label>
                                            <input id="distribuidorCorreo" type="email" name="correo_distribuidor"
                                                value="{{ old('correo_distribuidor') }}" maxlength="120"
                                                placeholder="Correo" required>
                                        </div>

                                        <div class="distributor-form-field">
                                            <label for="distribuidorTelefono">Teléfono<span>*</span></label>
                                            <input id="distribuidorTelefono" type="tel" name="telefono_distribuidor"
                                                value="{{ old('telefono_distribuidor') }}" maxlength="9"
                                                pattern="[0-9]{9}" inputmode="numeric" placeholder="Número" required>
                                        </div>

                                        <div class="distributor-form-field">
                                            <label for="distribuidorDepartamento">Departamento<span>*</span></label>
                                            <select id="distribuidorDepartamento" name="departamento_distribuidor" required>
                                                <option value="">Seleccionar un departamento</option>
                                                @foreach([
                                                    'Amazonas', 'Áncash', 'Apurímac', 'Arequipa', 'Ayacucho', 'Cajamarca',
                                                    'Callao', 'Cusco', 'Huancavelica', 'Huánuco', 'Ica', 'Junín', 'La Libertad',
                                                    'Lambayeque', 'Lima', 'Loreto', 'Madre de Dios', 'Moquegua', 'Pasco',
                                                    'Piura', 'Puno', 'San Martín', 'Tacna', 'Tumbes', 'Ucayali'
                                                ] as $departamento)
                                                <option value="{{ $departamento }}"
                                                    {{ old('departamento_distribuidor') === $departamento ? 'selected' : '' }}>
                                                    {{ $departamento }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="distributor-form-field">
                                            <label for="distribuidorDistrito">Distrito<span>*</span></label>
                                            <input id="distribuidorDistrito" type="text" name="distrito_distribuidor"
                                                value="{{ old('distrito_distribuidor') }}" maxlength="100"
                                                placeholder="Escribe tu distrito" required>
                                        </div>

                                        <div class="distributor-form-field">
                                            <label for="distribuidorMensaje">Mensaje</label>
                                            <textarea id="distribuidorMensaje" name="mensaje_distribuidor" rows="3"
                                                maxlength="1000" placeholder="Escribe tu mensaje aquí...">{{ old('mensaje_distribuidor') }}</textarea>
                                        </div>

                                        <p class="distributor-required-note">(*) Campos obligatorios</p>

                                        @include('partials.privacy-consent', [
                                            'consentName' => 'acepta_privacidad_distribuidor',
                                            'consentText' => 'He leído y acepto el tratamiento de mis datos. Consulta nuestra',
                                        ])

                                        <div class="honeypot" aria-hidden="true">
                                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                                        </div>

                                        @if(config('services.turnstile.site_key'))
                                        <div class="cf-turnstile distributor-turnstile"
                                            data-sitekey="{{ config('services.turnstile.site_key') }}"
                                            data-theme="auto" data-size="normal"></div>
                                        @endif

                                        @error('cf-turnstile-response')
                                        <p class="distributor-form-error">{{ $message }}</p>
                                        @enderror

                                        <button type="submit" class="distributor-submit">Enviar</button>
                                    </form>

                                    <p class="distributor-privacy-note">
                                        {{ trim($empresa->nombre_comercial ?? '') ?: trim($empresa->nombre ?? '') ?: config('app.name') }}
                                        quiere tratar la información que nos facilita con el fin de
                                        fidelizarlo como cliente y comunicarle ofertas comerciales sobre nuestros
                                        productos y servicios. Los datos proporcionados se conservarán mientras no
                                        solicite el cese de la actividad. Los datos no se cederán a terceros salvo en
                                        los casos en que exista una obligación legal.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($errors->has('nombre_empresa') || $errors->has('correo_distribuidor')
                        || $errors->has('telefono_distribuidor') || $errors->has('departamento_distribuidor')
                        || $errors->has('distrito_distribuidor') || $errors->has('mensaje_distribuidor')
                        || $errors->has('acepta_privacidad_distribuidor') || $errors->has('cf-turnstile-response'))
                    @push('scripts')
                    <script>
                        $(function () {
                            $('#modalDistribuidor').modal('show');
                        });
                    </script>
                    @endpush
                    @endif
                    @endif

                    @php
                    $ventajas = $empresa->empresa_ventajas ?: [
                    ['icono' => 'fas fa-shipping-fast', 'titulo' => 'Envíos Rápidos', 'descripcion' => 'Realizamos
                    entregas ágiles y seguras.'],
                    ['icono' => 'fas fa-shield-alt', 'titulo' => 'Compra 100% Segura', 'descripcion' => 'Protegemos cada
                    transacción.'],
                    ['icono' => 'fab fa-whatsapp', 'titulo' => 'Atención Personalizada', 'descripcion' => 'Estamos
                    listos para ayudarte.'],
                    ];
                    @endphp

                    <div class="product-benefits-box mt-4">
                        @foreach($ventajas as $ventaja)
                        <div class="product-benefit-card">
                            <div
                                class="product-benefit-icon {{ $loop->first ? 'shipping' : ($loop->iteration === 2 ? 'fast' : 'support') }}">
                                <i class="{{ $ventaja['icono'] ?? '' }}"></i>
                            </div>

                            <div class="product-benefit-content">
                                <h4>{{ $ventaja['titulo'] ?? '' }}</h4>
                                <span>{{ $ventaja['descripcion'] ?? '' }}</span>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- DESCRIPCIÓN -->
            <div class="col-lg-12 mt-4">
                <div class="product_description_card">
                    @if($producto->especificaciones->isNotEmpty())
                    @php
                    $descripcionTabId = 'producto-descripcion-' . $producto->id_producto;
                    $especificacionesTabId = 'producto-especificaciones-' . $producto->id_producto;
                    @endphp

                    <ul class="nav nav-tabs product-info-tabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="{{ $descripcionTabId }}-link" data-toggle="tab"
                                href="#{{ $descripcionTabId }}" role="tab" aria-controls="{{ $descripcionTabId }}"
                                aria-selected="true">
                                Descripción del producto
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="{{ $especificacionesTabId }}-link" data-toggle="tab"
                                href="#{{ $especificacionesTabId }}" role="tab"
                                aria-controls="{{ $especificacionesTabId }}" aria-selected="false">
                                Especificaciones
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="{{ $descripcionTabId }}" role="tabpanel"
                            aria-labelledby="{{ $descripcionTabId }}-link">
                            <div class="product_description_body">
                                {!! $producto->descripcion ?? 'Sin descripción' !!}
                            </div>
                        </div>

                        <div class="tab-pane fade" id="{{ $especificacionesTabId }}" role="tabpanel"
                            aria-labelledby="{{ $especificacionesTabId }}-link">
                            <div class="product_description_body">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0 product-specifications-table">
                                        <tbody>
                                            @foreach($producto->especificaciones as $especificacion)
                                            <tr>
                                                <th scope="row">{{ $especificacion->nombre }}</th>
                                                <td>{{ $especificacion->valor }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="product_description_header">
                        <h2 class="product_title">Descripción del producto</h2>
                    </div>

                    <div class="product_description_body">
                        {!! $producto->descripcion ?? 'Sin descripción' !!}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product_section sec_ptb_50 clearfix">
    <div class="container">

        <div class="section_heading text-center mb_30">
            <div class="section_heading_title">
                <span></span>
                <small>Productos Relacionados</small>
                <span></span>
            </div>
        </div>

        <div class="tab-content has_multy_carousel">
            <div id="productos_relacionados_tab" class="tab-pane active">
                <div class="product_carousel arrow_ycenter">
                    <div class="slideshow4_slider medical_product_group" data-slick='{"dots":false}'>

                        @foreach($relacionados as $producto)

                        @php
                        $variante = $producto->primera_variante_con_imagen;
                        $imagenes = $variante && $variante->imagenes->count()
                        ? $variante->imagenes->sortBy('orden')->take(2)
                        : collect();
                        $descripcionProducto = trim(strip_tags((string) (
                        $producto->descripcion_corta ?: $producto->descripcion
                        )));
                        @endphp

                        <div class="item">
                            <article class="catalogo-producto-card product_link_card">
                                <div class="catalogo-producto-imagen slideshow_producto">
                                    <a class="catalogo-producto-imagen-link"
                                        href="{{ route('producto.show', $producto->slug) }}"
                                        aria-label="Ver producto: {{ $producto->nombre }}">
                                        @if($imagenes->count())
                                        @foreach($imagenes as $key => $img)
                                        <img src="{{ asset($img->url) }}"
                                            class="img_producto {{ $key === 0 ? 'img_principal' : 'img_hover' }}"
                                            alt="{{ $producto->nombre }}" loading="lazy">
                                        @endforeach

                                        @if($imagenes->count() === 1)
                                        <img src="{{ asset($imagenes->first()->url) }}" class="img_producto img_hover"
                                            alt="{{ $producto->nombre }}" loading="lazy">
                                        @endif
                                        @else
                                        <img src="{{ asset('assets/images/tienda_virtual/default.png') }}"
                                            class="img_producto img_principal" alt="{{ $producto->nombre }}"
                                            loading="lazy">
                                        <img src="{{ asset('assets/images/tienda_virtual/default.png') }}"
                                            class="img_producto img_hover" alt="{{ $producto->nombre }}" loading="lazy">
                                        @endif
                                    </a>

                                    @include('sections.partials.product-quick-view-button', [
                                    'producto' => $producto,
                                    'varianteInicial' => $variante,
                                    ])

                                    <span class="catalogo-producto-etiquetas">
                                        @if($producto->destacado)
                                        <span class="catalogo-producto-etiqueta catalogo-producto-etiqueta-destacado">
                                            Más vendido
                                        </span>
                                        @endif
                                        @if($producto->nuevo)
                                        <span class="catalogo-producto-etiqueta catalogo-producto-etiqueta-nuevo">
                                            Nuevo
                                        </span>
                                        @endif
                                    </span>
                                </div>

                                <div class="catalogo-producto-contenido">
                                    <div class="catalogo-producto-categoria">
                                        {{ $producto->categorias->first()->nombre ?? 'Producto' }}
                                    </div>

                                    <h2 class="catalogo-producto-titulo">
                                        <a href="{{ route('producto.show', $producto->slug) }}">
                                            {{ $producto->nombre }}
                                        </a>
                                    </h2>

                                    @if($mostrarMarca && $producto->marca)
                                    <div class="catalogo-producto-marca">{{ $producto->marca->nombre }}</div>
                                    @endif

                                    <p class="catalogo-producto-descripcion">
                                        {{ $descripcionProducto !== '' ? \Illuminate\Support\Str::limit($descripcionProducto, 92) : 'Conoce más sobre este producto.' }}
                                    </p>

                                    <div class="catalogo-producto-pie">
                                        @if($mostrarPrecio)
                                        <div class="catalogo-producto-precio">
                                            <span class="catalogo-producto-precio-label">Precio</span>
                                            @if($variante)
                                            @if($variante->precio_oferta !== null)
                                            <span class="catalogo-producto-precio-anterior">
                                                S/ {{ number_format($variante->precio, 2) }}
                                            </span>
                                            <span class="catalogo-producto-precio-actual">
                                                S/ {{ number_format($variante->precio_oferta, 2) }}
                                            </span>
                                            @else
                                            <span class="catalogo-producto-precio-actual">
                                                S/ {{ number_format($variante->precio, 2) }}
                                            </span>
                                            @endif
                                            @else
                                            <span class="catalogo-producto-precio-actual">Consultar</span>
                                            @endif
                                        </div>
                                        @endif

                                        <a href="{{ route('producto.show', $producto->slug) }}"
                                            class="catalogo-producto-boton">
                                            Ver producto <i class="fal fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>

                        @endforeach

                    </div>

                    <div class="carousel_nav">
                        <button type="button" class="ss4_left_arrow">
                            <i class="fal fa-angle-left"></i>
                        </button>
                        <button type="button" class="ss4_right_arrow">
                            <i class="fal fa-angle-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php
$mostrarSuscripcion = $config['home_mostrar_suscripcion'] ?? 1;
@endphp

@if($mostrarSuscripcion == 1)
@include('sections.suscripcion')
@endif

<script>
const DEFAULT_IMG = "{{ asset('assets/images/tienda_virtual/default.png') }}";

function initZoom() {
    document.querySelectorAll('.zoom-container').forEach(container => {
        const img = container.querySelector('img');
        if (!img) return;

        container.addEventListener('mousemove', (e) => {
            const rect = container.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;

            img.style.transformOrigin = `${x}% ${y}%`;
            img.style.transform = "scale(2)";
        });

        container.addEventListener('mouseleave', () => {
            img.style.transform = "scale(1)";
            img.style.transformOrigin = "center";
        });
    });
}

function updateGaleria(imagenes) {
    const tabContent = document.getElementById('galeriaTabContent');
    const tabList = document.getElementById('galeriaTabList');
    if (!tabContent || !tabList) return;

    const lista = imagenes && imagenes.length ? imagenes : [{
        url: DEFAULT_IMG
    }];

    tabContent.innerHTML = lista.map((img, i) => `
        <div id="tabv_${i}" class="tab-pane fade ${i === 0 ? 'show active' : ''}">
            <div class="zoom-container">
                <img src="${escAttr(img.url)}" alt="" role="button" tabindex="0"
                    aria-label="Ampliar imagen del producto">
            </div>
        </div>
    `).join('');

    tabList.innerHTML = lista.map((img, i) => `
        <li>
            <a class="${i === 0 ? 'active' : ''}" data-toggle="tab" href="#tabv_${i}">
                <img src="${escAttr(img.url)}" style="width:100px;height:100px;object-fit:cover;border:1px solid #eee;padding:2px;">
            </a>
        </li>
    `).join('');

    initZoom();
}

function actualizarMiniaturaVariante(imagenes) {
    const contenedor = document.getElementById('miniaturaVarianteActiva');
    if (!contenedor) return;

    const imagen = imagenes && (imagenes.find(img => Number(img.principal) === 1) || imagenes[0]);
    contenedor.innerHTML = '';

    if (!imagen) return;

    const marco = document.createElement('span');
    marco.className = 'thumbnail-border thumbnail-border-selected d-inline-block';

    const img = document.createElement('img');
    img.src = imagen.url;
    img.width = 52;
    img.height = 52;
    img.alt = 'Imagen de la variante seleccionada';

    marco.appendChild(img);
    contenedor.appendChild(marco);
}

function escAttr(t) {
    return String(t == null ? '' : t).replace(/"/g, '&quot;');
}

function formatearPrecio(n) {
    return Number(n).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function actualizarPrecios(data) {
    const box = document.getElementById('precioBox');
    if (!box) return;

    const precioPromo = data.precio_oferta != null ? data.precio_oferta : data.precio;

    if (data.descuento > 0) {
        box.innerHTML = `
            <div class="price-row">
                <span class="label">Precio regular</span>
                <span class="old-price" id="precioRegular">S/ ${formatearPrecio(data.precio)}</span>
            </div>
            <div class="price-row">
                <span class="label">Precio promocional</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="new-price" id="precioPromo">S/ ${formatearPrecio(precioPromo)}</span>
                    <div class="badge-discount-black" id="badgeDescuento">-${data.descuento}%</div>
                </div>
            </div>`;
    } else {
        box.innerHTML = `
            <div class="price-row">
                <span class="label">Precio</span>
                <span class="new-price" id="precioPromo">S/ ${formatearPrecio(precioPromo)}</span>
            </div>`;
    }
}

function enviarWhatsApp(btn) {
    const input = document.getElementById('cantidad');
    const cantidad = input ? input.value : 1;

    const producto = btn.getAttribute('data-producto');
    const empresa = btn.getAttribute('data-empresa');

    let base = "Hola, " + (empresa ? "soy de " + empresa + ", quiero este producto:\n" : "quiero este producto:\n");

    base += "• Producto: " + producto + "\n";

    const skuEl = document.getElementById('skuActivo');
    const sku = skuEl ? skuEl.textContent.replace('SKU:', '').trim() : '';
    if (sku) base += "• SKU: " + sku + "\n";

    const atributos = Array.from(document.querySelectorAll('.attribute-chip-selected'))
        .map(chip => chip.textContent.trim())
        .filter(Boolean);
    if (atributos.length) base += "• Variante: " + atributos.join(', ') + "\n";

    if (btn.getAttribute('data-mostrar-precio') === '1') {
        const precio = document.getElementById('precioPromo');
        base += "• Precio: S/" + (precio ? precio.textContent.trim() : '') + "\n";
    }

    base += "• Cantidad: " + cantidad + "\n";
    base += "• Ver producto: " + window.location.href;

    btn.href = 'https://wa.me/' + btn.getAttribute('data-telefono') + '?text=' + encodeURIComponent(base);
}

let variantLoading = false;

function setVariantLoading(loading) {
    const gallery = document.querySelector('.product-variant-gallery');
    const priceBox = document.getElementById('precioBox');

    if (gallery) {
        gallery.classList.toggle('is-variant-loading', loading);
        gallery.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    if (priceBox) priceBox.classList.toggle('is-variant-loading', loading);

    document.querySelectorAll('.attribute-chip').forEach(function(chip) {
        chip.disabled = loading;
    });
}

function cambiarVariante(id) {
    id = parseInt(id, 10);
    if (isNaN(id) || id === window.currentVariantId || variantLoading) return;

    const url = new URL(window.location.href);
    url.searchParams.set('variante', id);

    variantLoading = true;
    setVariantLoading(true);

    fetch(url.pathname + '/variante/' + id, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function(response) {
            if (!response.ok) throw new Error('HTTP ' + response.status);
            return response.json();
        })
        .then(data => {
            if (!data || data.error) {
                throw new Error(data && data.error ? data.error : 'Respuesta de variante inválida');
            }

            window.currentVariantId = data.id;
            history.replaceState(null, '', url.toString());

            const skuEl = document.getElementById('skuActivo');
            if (skuEl) skuEl.textContent = 'SKU: ' + data.sku;

            actualizarPrecios(data);

            updateGaleria(data.imagenes);
            actualizarMiniaturaVariante(data.imagenes);

            document.querySelectorAll('.attribute-chip').forEach(function(chip) {
                const idValor = parseInt(chip.getAttribute('data-valor-id'), 10);
                chip.classList.toggle('attribute-chip-selected', data.valores_ids.indexOf(idValor) !== -1);
            });

        })
        .catch(function(error) {
            console.error('No se pudo actualizar la variante del producto.', error);
        })
        .finally(function() {
            variantLoading = false;
            setVariantLoading(false);
        });
}

function cambiarAtributo(idAtributo, idValor) {
    idAtributo = parseInt(idAtributo, 10);
    idValor = parseInt(idValor, 10);

    if (isNaN(idAtributo) || isNaN(idValor)) return;

    const valoresSeleccionados = Array.from(document.querySelectorAll('.attribute-chip-selected'))
        .filter(function(chip) {
            return parseInt(chip.getAttribute('data-atributo-id'), 10) !== idAtributo;
        })
        .map(function(chip) {
            return parseInt(chip.getAttribute('data-valor-id'), 10);
        });

    valoresSeleccionados.push(idValor);

    const variante = window.productVariantOptions.find(function(opcion) {
        return valoresSeleccionados.every(function(valor) {
            return opcion.valores_ids.indexOf(valor) !== -1;
        });
    });

    if (variante) cambiarVariante(variante.id);
}

document.querySelectorAll('.attribute-chip').forEach(function(chip) {
    chip.addEventListener('click', function() {
        cambiarAtributo(
            chip.getAttribute('data-atributo-id'),
            chip.getAttribute('data-valor-id')
        );
    });
});

window.productVariantOptions = @json($variantesSelector);
window.currentVariantId = @json((int) $varianteActiva->id_variante);
initZoom();
</script>

@endsection