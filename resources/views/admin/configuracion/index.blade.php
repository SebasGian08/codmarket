@extends('admin.layouts.app')

@section('title', 'Configuraciones')

@section('content')

<div class="page-inner">

    {{-- HEADER --}}
    <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        @include('admin.partials.page_heading', [
            'icon' => 'fas fa-cog',
            'title' => 'Configuraciones',
            'description' => 'Gestiona los ajustes del sistema.',
        ])
        <button class="btn btn-primary btn-round shadow-sm" data-bs-toggle="modal" data-bs-target="#modalConfig">
            <i class="fa fa-plus"></i> Nueva Configuración
        </button>
    </div>

    {{-- BUSCADOR --}}
    <div class="card mb-3">
        <div class="card-body">

            <input type="text" id="searchConfig" class="form-control" placeholder="Buscar configuración...">

        </div>
    </div>

    {{-- TABS --}}
    <div class="card admin-module-tabs-card">

        <div class="card-header py-4">
            <ul class="nav nav-tabs admin-module-tabs" role="tablist">

                @foreach($configs as $categoria => $items)
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab"
                        href="#tab-{{ $categoria }}" role="tab" aria-controls="tab-{{ $categoria }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                        <span>{{ ucfirst(str_replace('_', ' ', $categoria)) }}</span>
                    </a>
                </li>
                @endforeach

            </ul>
        </div>

        <div class="card-body p-4">

            <form method="POST" action="{{ route('admin.config.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="tab-content">

                    @foreach($configs as $categoria => $items)

                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $categoria }}">

                        <div class="row g-3">

                            @foreach($items as $config)

                            <div class="col-md-3 config-item">

                                <div class="card border-0 shadow-sm rounded-4 h-100 config-card hover-shadow">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <small class="text-muted">{{ strtoupper($categoria) }}</small>

                                            <span class="badge bg-light text-dark">
                                                {{ $config->tipo }}
                                            </span>
                                        </div>

                                        <label class="fw-semibold mb-2 d-block">
                                            {{ $config->descripcion }}
                                        </label>

                                        {{-- COLOR --}}
                                        @if($config->tipo == 'color')

                                        <div class="d-flex align-items-center gap-2">

                                            <input type="color" name="{{ $config->clave }}" value="{{ $config->valor }}"
                                                class="form-control form-control-color color-input">

                                            <div class="color-preview rounded-3 border"
                                                style="width:40px;height:40px;background:{{ $config->valor }};">
                                            </div>

                                            <input type="text" class="form-control form-control-sm"
                                                value="{{ $config->valor }}" readonly>
                                        </div>

                                        {{-- TEXTAREA --}}
                                        @elseif($config->tipo == 'textarea')

                                        <textarea name="{{ $config->clave }}" class="form-control rounded-3 editor"
                                            rows="3">{{ $config->valor }}</textarea>

                                        {{-- BOOLEAN --}}
                                        @elseif($config->tipo == 'boolean')

                                        <select name="{{ $config->clave }}" class="form-select rounded-3">
                                            <option value="1" {{ $config->valor == 1 ? 'selected' : '' }}>Sí</option>
                                            <option value="0" {{ $config->valor == 0 ? 'selected' : '' }}>No</option>
                                        </select>

                                        {{-- SELECT --}}
                                        @elseif($config->tipo == 'select')

                                        <select name="{{ $config->clave }}" class="form-select rounded-3">
                                            @if($config->clave === 'sistema_loading_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Actual con logo
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Sin logo
                                            </option>
                                            <option value="opcion_3" {{ $config->valor === 'opcion_3' ? 'selected' : '' }}>
                                                Con porcentaje
                                            </option>
                                            <option value="opcion_4" {{ $config->valor === 'opcion_4' ? 'selected' : '' }}>
                                                Logo con brillo animado
                                            </option>
                                            <option value="opcion_5" {{ $config->valor === 'opcion_5' ? 'selected' : '' }}>
                                                Logo volteado
                                            </option>
                                            <option value="opcion_6" {{ $config->valor === 'opcion_6' ? 'selected' : '' }}>
                                                Ondas alrededor del logo
                                            </option>
                                            <option value="opcion_7" {{ $config->valor === 'opcion_7' ? 'selected' : '' }}>
                                                Logo con puntos orbitando
                                            </option>
                                            @elseif($config->clave === 'header_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Header actual
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Header con redes y botón de llamada
                                            </option>
                                            @elseif($config->clave === 'contacto_tipo_formulario')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Opción 1
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Opción 2
                                            </option>
                                            <option value="opcion_3" {{ $config->valor === 'opcion_3' ? 'selected' : '' }}>
                                                Opción 3
                                            </option>
                                            <option value="opcion_4" {{ $config->valor === 'opcion_4' ? 'selected' : '' }}>
                                                Opción 4 - Formulario interactivo
                                            </option>
                                            @elseif($config->clave === 'seccion_servicios_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Tarjetas actuales
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Tarjetas expandibles al pasar el mouse
                                            </option>
                                            <option value="opcion_3" {{ $config->valor === 'opcion_3' ? 'selected' : '' }}>
                                                Tarjetas en carrusel
                                            </option>
                                            @elseif($config->clave === 'seccion_nosotros_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Diseño actual
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Diseño con misión y visión
                                            </option>
                                            @elseif(in_array($config->clave, ['pagina_nosotros_tipo', 'pagina_servicios_tipo']))
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Opción 1
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Opción 2
                                            </option>
                                            @if($config->clave === 'pagina_nosotros_tipo')
                                            <option value="opcion_3" {{ $config->valor === 'opcion_3' ? 'selected' : '' }}>
                                                Opción 3
                                            </option>
                                            @endif
                                            @elseif(in_array($config->clave, ['nosotros_banner_fondo', 'servicios_banner_fondo', 'blog_banner_fondo', 'contacto_banner_fondo', 'reclamaciones_banner_fondo']))
                                            <option value="solido" {{ $config->valor === 'solido' ? 'selected' : '' }}>
                                                Color sólido
                                            </option>
                                            <option value="degradado" {{ $config->valor === 'degradado' ? 'selected' : '' }}>
                                                Degradado
                                            </option>
                                            @elseif($config->clave === 'seccion_preguntas_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Acordeón actual
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Acordeón en dos columnas
                                            </option>
                                            @elseif($config->clave === 'seccion_steps_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Tarjetas con icono flotante
                                            </option>
                                            <option value="opcion_2" {{ $config->valor === 'opcion_2' ? 'selected' : '' }}>
                                                Tarjetas compactas
                                            </option>
                                            <option value="opcion_3" {{ $config->valor === 'opcion_3' ? 'selected' : '' }}>
                                                Cuadrícula de ventajas
                                            </option>
                                            <option value="opcion_4" {{ $config->valor === 'opcion_4' ? 'selected' : '' }}>
                                                Tarjetas modernas con icono de color
                                            </option>
                                            @elseif($config->clave === 'footer_theme')
                                            <option value="dark" {{ $config->valor === 'dark' ? 'selected' : '' }}>
                                                Opción 1 — Oscuro
                                            </option>
                                            <option value="light" {{ $config->valor === 'light' ? 'selected' : '' }}>
                                                Opción 2 — Claro
                                            </option>
                                            <option value="compacto" {{ $config->valor === 'compacto' ? 'selected' : '' }}>
                                                Opción 3 — Claro compacto
                                            </option>
                                            @elseif($config->clave === 'seccion_servicio_tipo')
                                            <option value="opcion_1" {{ $config->valor === 'opcion_1' ? 'selected' : '' }}>
                                                Opción 1 — Diseño actual
                                            </option>
                                            @else
                                            @foreach(explode(',', $config->opciones ?? '') as $opcion)
                                            <option value="{{ $opcion }}"
                                                {{ $config->valor == $opcion ? 'selected' : '' }}>
                                                {{ preg_replace('/^opcion_(\d+)$/i', 'Opción $1', $opcion) ?: ucfirst(str_replace('_', ' ', $opcion)) }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>

                                        {{-- IMAGE --}}
                                        @elseif($config->tipo == 'image')

                                        <input type="file" name="{{ $config->clave }}" class="form-control rounded-3"
                                            accept="image/*">

                                        @if($config->valor)
                                        <img src="{{ asset($config->valor) }}" class="img-fluid rounded mt-2"
                                            style="max-height: 90px;">
                                        <div class="form-check mt-2 p-0">
                                            <label>
                                                <input type="checkbox" name="quitar_imagen[]" value="{{ $config->clave }}">
                                                Quitar imagen
                                            </label>
                                        </div>
                                        @endif

                                        {{-- NUMBER --}}
                                        @elseif($config->tipo == 'number')

                                        <input type="number" name="{{ $config->clave }}" value="{{ $config->valor }}"
                                            class="form-control rounded-3">

                                        {{-- DEFAULT --}}
                                        @else

                                        <input type="text" name="{{ $config->clave }}" value="{{ $config->valor }}"
                                            class="form-control rounded-3">

                                        @endif

                                    </div>
                                </div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                    @endforeach

                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-success btn-lg px-5 rounded-3 shadow-sm">
                        <i class="fa fa-save me-1"></i> Guardar cambios
                    </button>
                </div>

            </form>

        </div>
    </div>

    {{-- LOGOS / CERTIFICACIONES DEL FOOTER --}}
    <div class="card mt-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0"><i class="fa fa-certificate me-1"></i> Logos del Footer</h5>
            </div>

            <button class="btn btn-primary btn-round" data-bs-toggle="modal" data-bs-target="#modalFooterLogo">
                <i class="fa fa-plus"></i> Nuevo Logo
            </button>
        </div>

        <div class="card-body">

            @if($footerLogos->count())

            <div class="footer-logos-admin-grid">

                @foreach($footerLogos as $logo)

                <div class="footer-logo-admin-item {{ $logo->estado ? '' : 'is-inactive' }}">

                    <div class="footer-logo-admin-img">
                        <img src="{{ asset($logo->imagen) }}" alt="{{ $logo->titulo ?? 'Logo' }}">
                    </div>

                    <div class="footer-logo-admin-info">
                        <strong>{{ $logo->titulo ?: 'Sin título' }}</strong>
                        @if($logo->url)
                        <a href="{{ $logo->url }}" target="_blank" rel="noopener"
                            class="small text-truncate d-block">{{ $logo->url }}</a>
                        @else
                        <small class="text-muted d-block">Sin enlace</small>
                        @endif
                        <small class="text-muted">Orden: {{ $logo->orden }}</small>
                    </div>

                    <div class="footer-logo-admin-actions">
                        <button class="btn btn-sm btn-primary btn-round" data-bs-toggle="modal"
                            data-bs-target="#editFooterLogo{{ $logo->id }}">
                            <i class="fa fa-edit"></i>
                        </button>

                        <form action="{{ route('admin.footer-logos.destroy', $logo->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger btn-round btn-delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </div>

                </div>

                @include('admin.configuracion.modals.footer-logo-edit')

                @endforeach

            </div>

            @else

            <p class="text-muted mb-0">Aún no hay logos. Agrega el primero.</p>

            @endif

        </div>

    </div>

</div>


{{-- FILTRO JS --}}
<script>
document.getElementById('searchConfig').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('.config-item').forEach(el => {
        el.style.display = el.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>

@include('admin.configuracion.modals.create')

@include('admin.configuracion.modals.footer-logo-create')

@endsection