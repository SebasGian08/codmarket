@extends('admin.layouts.app')

@section('title', 'Gestión de Servicios')

@section('content')

<div class="page-inner">

    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            @include('admin.partials.page_heading', [
                'icon' => 'fas fa-concierge-bell',
                'title' => 'Gestión de Servicios',
                'description' => 'Administra los servicios que ofreces a tus clientes.',
            ])
        </div>

        <button class="btn btn-primary btn-round" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="fa fa-plus"></i> Nuevo Servicio
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="basic-datatables"
                    data-initial-order='[[1, "asc"]]'>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Orden</th>
                            <th>Nombre</th>
                            <th>Grupo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($services as $service)
                        <tr>
                            <td>{{ $service->id_service }}</td>
                            <td>{{ $service->orden }}</td>
                            <td>{{ $service->nombre }}</td>
                            <td>{{ $service->grupo }}</td>
                            <td>
                                <span class="badge {{ $service->estado ? 'bg-success' : 'bg-danger' }}">
                                    {{ $service->estado ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>{{ $service->created_at ? $service->created_at->format('d/m/Y') : '-' }}</td>

                            <td>
                                <button class="btn btn-sm mt-2 btn-primary btn-border btn-round" data-bs-toggle="modal"
                                    data-bs-target="#edit{{ $service->id_service }}">
                                    <i class="fa fa-edit"></i>
                                </button>

                                <form action="{{ route('admin.servicios.destroy', $service->id_service) }}"
                                    method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm mt-2 btn-danger btn-border btn-round btn-delete" data-id="{{ $service->id_service }}" data-name="{{ $service->nombre }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        @include('admin.services.modals.edit')

                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@include('admin.services.modals.create')

@include('admin.services.partials.guia-iconos')

@push('scripts')
<script>
$(document).ready(function() {
    // Contadores correlativos globales para la sección de "CREAR NUEVO"
    var i = 1; 
    var p = 1;

    /* ==========================================================================
       1. FUNCIONES PARA CREAR UN NUEVO SERVICIO (VISTA CREAR / MODAL CREAR)
       ========================================================================== */

    window.addBeneficio = function() {
        let detalleContainerId = `beneficio-detalles-create-${i}`;
        let html = `
        <div class="card p-3 mb-3 border shadow-sm animated fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-primary">Nuevo Beneficio</h6>
                <button type="button" class="btn btn-danger btn-xs" onclick="this.closest('.card').remove()">
                    <i class="fa fa-trash"></i> Eliminar Beneficio
                </button>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <label class="small">Título del Beneficio</label>
                    <input type="text" name="beneficios[${i}][titulo]" class="form-control mb-2" placeholder="Ej: Atención personalizada">
                </div>
                <div class="col-md-8">
                    <label class="small">Descripción</label>
                    <textarea name="beneficios[${i}][descripcion]" class="form-control mb-2" rows="2" placeholder="Describe brevemente el beneficio"></textarea>
                </div>
            </div>
            <label class="small">Detalles</label>
            <div id="${detalleContainerId}" class="servicio-beneficio-detalles mb-2" data-input-name="beneficios[${i}][detalles]">
                <div class="input-group mb-1">
                    <input type="text" name="beneficios[${i}][detalles][0][descripcion]" class="form-control" maxlength="500" placeholder="Ej: Atención personalizada durante todo el proceso">
                    <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()" aria-label="Eliminar detalle"><i class="fa fa-times"></i></button>
                </div>
            </div>
            <button type="button" class="btn btn-outline-success btn-xs mb-3" onclick="addDetalleBeneficio('${detalleContainerId}')"><i class="fa fa-plus"></i> Añadir detalle</button>
            <div class="row">
                <div class="col-md-6">
                    <label class="small">Icono</label>
                    <div class="input-group mb-2">
                        <input type="text" name="beneficios[${i}][icono]" class="form-control" placeholder="Ej: fa fa-check">
                        <span class="input-group-text servicio-beneficio-iconos" data-bs-toggle="modal" data-bs-target="#modalGuiaIconos" onclick="prepararIcono(this)" title="Ver guía de iconos"><i class="fa fa-th"></i></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="small">Imagen (opcional)</label>
                    <input type="file" name="beneficios[${i}][imagen]" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" aria-label="Imagen del beneficio">
                </div>
            </div>
        </div>`;
        $('#beneficios-container').append(html);
        i++;
    };

    window.addDetalleBeneficio = function(containerId) {
        let container = document.getElementById(containerId);
        if (!container) return;

        let detailIndex = `${Date.now()}_${Math.floor(Math.random() * 1000)}`;
        let input = document.createElement('input');
        input.type = 'text';
        input.name = `${container.dataset.inputName}[${detailIndex}][descripcion]`;
        input.className = 'form-control';
        input.maxLength = 500;
        input.placeholder = 'Añade un detalle del beneficio';

        let group = document.createElement('div');
        group.className = 'input-group mb-1';
        group.appendChild(input);

        let removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'btn btn-outline-danger';
        removeButton.setAttribute('aria-label', 'Eliminar detalle');
        removeButton.innerHTML = '<i class="fa fa-times"></i>';
        removeButton.addEventListener('click', function() {
            group.remove();
        });
        group.appendChild(removeButton);
        container.appendChild(group);
    };

    window.addPlan = function() {
        let html = `
        <div class="card p-3 mb-3 border shadow-sm animated fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-primary">Nuevo Plan</h6>
                <button type="button" class="btn btn-danger btn-xs" onclick="this.closest('.card').remove()"><i class="fa fa-trash"></i> Eliminar</button>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <label class="small">Nombre del Plan</label>
                    <input type="text" name="planes[${p}][nombre]" class="form-control mb-2" placeholder="Ej: Plan Pro">
                </div>
                <div class="col-md-4">
                    <label class="small">Precio</label>
                    <input type="number" step="0.01" name="planes[${p}][precio]" class="form-control mb-2" placeholder="0.00">
                </div>
            </div>
            <label class="small">Descripción Corta</label>
            <textarea name="planes[${p}][descripcion]" class="form-control mb-2 editor" rows="2" placeholder="Resumen del plan..."></textarea>
            <div class="bg-light p-2 rounded mb-2">
                <div id="features-container-${p}" class="mb-2">
                    <div class="input-group mb-1">
                        <input type="text" name="planes[${p}][features][]" class="form-control form-control-sm" placeholder="Ej: Soporte 24/7">
                        <button class="btn btn-outline-danger btn-sm" type="button" onclick="this.closest('.input-group').remove()">×</button>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-success btn-xs mt-1" onclick="addFeature(${p})"><i class="fa fa-plus"></i> Añadir característica</button>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="planes[${p}][destacado]" value="1" id="destacado${p}">
                <label class="form-check-label" for="destacado${p}">Marcar como Plan Destacado</label>
            </div>
        </div>`;
        $('#planes-container').append(html);
        p++;
    };

    window.addFeature = function(planIdx) {
        let featureHtml = `
        <div class="input-group mb-1 animated fadeIn">
            <input type="text" name="planes[${planIdx}][features][]" class="form-control form-control-sm" placeholder="Nueva característica">
            <button class="btn btn-outline-danger btn-sm" type="button" onclick="this.closest('.input-group').remove()">×</button>
        </div>`;
        $(`#features-container-${planIdx}`).append(featureHtml);
    };


    /* ==========================================================================
       2. FUNCIONES PARA EDICIÓN DE SERVICIOS EXISTENTES (MODAL EDITAR)
       ========================================================================== */

    /**
     * Añadir Beneficio en Modal de Edición
     */
    window.addBeneficioEdit = function(id_service) {
        let uniqueIdx = 'new_' + Date.now() + '_' + Math.floor(Math.random() * 100);
        let detalleContainerId = `beneficio-detalles-edit-${id_service}-${uniqueIdx}`;

        let html = `
        <div class="card p-3 mb-3 border shadow-sm animated fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-primary">Nuevo Beneficio</h6>
                <button type="button" class="btn btn-danger btn-xs" onclick="this.closest('.card').remove()">
                    <i class="fa fa-trash"></i> Eliminar Beneficio
                </button>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <label class="small">Título del Beneficio</label>
                    <input type="text" name="beneficios[${uniqueIdx}][titulo]" class="form-control mb-2" placeholder="Ej: Atención personalizada">
                </div>
                <div class="col-md-8">
                    <label class="small">Descripción</label>
                    <textarea name="beneficios[${uniqueIdx}][descripcion]" class="form-control mb-2" rows="2" placeholder="Describe brevemente el beneficio"></textarea>
                </div>
            </div>
            <label class="small">Detalles</label>
            <div id="${detalleContainerId}" class="servicio-beneficio-detalles mb-2" data-input-name="beneficios[${uniqueIdx}][detalles]">
                <div class="input-group mb-1">
                    <input type="text" name="beneficios[${uniqueIdx}][detalles][0][descripcion]" class="form-control" maxlength="500" placeholder="Ej: Atención personalizada durante todo el proceso">
                    <button type="button" class="btn btn-outline-danger" onclick="this.closest('.input-group').remove()" aria-label="Eliminar detalle"><i class="fa fa-times"></i></button>
                </div>
            </div>
            <button type="button" class="btn btn-outline-success btn-xs mb-3" onclick="addDetalleBeneficio('${detalleContainerId}')"><i class="fa fa-plus"></i> Añadir detalle</button>
            <div class="row">
                <div class="col-md-6">
                    <label class="small">Icono</label>
                    <div class="input-group mb-2">
                        <input type="text" name="beneficios[${uniqueIdx}][icono]" class="form-control" placeholder="Ej: fa fa-check">
                        <span class="input-group-text servicio-beneficio-iconos" data-bs-toggle="modal" data-bs-target="#modalGuiaIconos" onclick="prepararIcono(this)" title="Ver guía de iconos"><i class="fa fa-th"></i></span>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="small">Imagen (opcional)</label>
                    <input type="file" name="beneficios[${uniqueIdx}][imagen]" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" aria-label="Imagen del beneficio">
                </div>
            </div>
        </div>`;

        $(`#beneficios-container-edit-${id_service}`).append(html);
    };

    /**
     * Añadir Plan Completo en Modal de Edición
     */
    window.addPlanEdit = function(id_service) {
        let uniquePlanIdx = 'new_plan_' + Date.now() + '_' + Math.floor(Math.random() * 100);

        let html = `
        <div class="card p-3 mb-3 border shadow-sm animated fadeIn">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-primary">Nuevo Plan</h6>
                <button type="button" class="btn btn-danger btn-xs" onclick="this.closest('.card').remove()">
                    <i class="fa fa-trash"></i> Eliminar Plan
                </button>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <label class="small">Nombre del Plan</label>
                    <input type="text" name="planes[${uniquePlanIdx}][nombre]" class="form-control mb-2" placeholder="Ej: Plan Pro" required>
                </div>
                <div class="col-md-4">
                    <label class="small">Precio</label>
                    <input type="number" step="0.01" name="planes[${uniquePlanIdx}][precio]" class="form-control mb-2" placeholder="0.00" required>
                </div>
            </div>

            <label class="small">Descripción Corta</label>
            <textarea name="planes[${uniquePlanIdx}][descripcion]" class="form-control mb-2" rows="2" placeholder="Resumen..."></textarea>

            <div class="bg-light p-2 rounded">
                <div id="features-container-edit-${id_service}-${uniquePlanIdx}">
                    <div class="input-group mb-1">
                        <input type="text" name="planes[${uniquePlanIdx}][features][]" class="form-control form-control-sm editor" placeholder="Característica">
                        <button class="btn btn-outline-danger btn-sm" type="button" onclick="this.closest('.input-group').remove()">×</button>
                    </div>
                </div>

                <button type="button" class="btn btn-outline-success btn-xs mt-1"
                    onclick="addFeatureEdit(${id_service}, '${uniquePlanIdx}')">
                    <i class="fa fa-plus"></i> Añadir característica
                </button>
            </div>

            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="planes[${uniquePlanIdx}][destacado]" value="1" id="destEditNew${id_service}_${uniquePlanIdx}">
                <label class="form-check-label" for="destEditNew${id_service}_${uniquePlanIdx}">
                    Marcar como Plan Destacado
                </label>
            </div>
        </div>`;

        $(`#planes-container-edit-${id_service}`).append(html);
    };

    /**
     * Añadir sub-características (features) a un plan dentro del Modal de Edición
     */
    window.addFeatureEdit = function(id_service, planIdx) {
        let html = `
        <div class="input-group mb-1 animated fadeIn">
            <input type="text" name="planes[${planIdx}][features][]" class="form-control form-control-sm editor" placeholder="Nueva característica">
            <button class="btn btn-outline-danger btn-sm" type="button" onclick="this.closest('.input-group').remove()">×</button>
        </div>`;

        $(`#features-container-edit-${id_service}-${planIdx}`).append(html);
    };


    /* ==========================================================================
       3. SEGURO INTERCEPTOR REFORZADO PARA FORMULARIOS EN ESPAÑOL (SERVICIOS)
       ========================================================================== */
    
    $(document).on('submit', 'form', function(e) {
        let $form = $(this);
        let actionAttr = $form.attr('action') || '';

        // Se ejecuta si la ruta contiene 'servicios' o 'services'
        if (actionAttr.includes('servicios') || actionAttr.includes('services')) {
            let $modal = $form.closest('.modal');

            if ($modal.length > 0) {
                $modal.find('input[name^="beneficios"], textarea[name^="beneficios"], input[name^="planes"], textarea[name^="planes"], input[name^="features_nuevas"]').each(function() {
                    // El modal de edición está dentro de la tabla: el navegador saca el <form>
                    // y deja los campos fuera, pero los campos originales siguen asociados al
                    // formulario (this.form) y ya se envían solos. Solo se copian los que no
                    // pertenecen a ningún formulario (los agregados con JS), para no duplicarlos.
                    if (this.form === $form[0] || $.contains($form[0], this)) {
                        return;
                    }

                    if (this.type === 'file') {
                        return;
                    }

                    if ((this.type === 'checkbox' || this.type === 'radio') && !this.checked) {
                        return;
                    }

                    $('<input>').attr({
                        type: 'hidden',
                        name: $(this).attr('name'),
                        value: $(this).val()
                    }).appendTo($form);
                });
            }
        }
    });
});
</script>
@endpush

@endsection
