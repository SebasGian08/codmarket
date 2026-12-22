{{-- Lista de valores. Recibe: $campo (nombre del input), $etiqueta, $maximo y $valores (guardados) --}}
@php
    $itemsValores = collect($valores)->take($maximo)->values()->pad($maximo, []);
@endphp

<div class="row">
    @foreach($itemsValores as $index => $valor)
    <div class="col-lg-4 col-md-6">
        <div class="card border mb-3">
            <div class="card-header">
                <strong>{{ $etiqueta }} {{ $index + 1 }}</strong>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Ícono</label>
                    <div class="input-group">
                        <input type="text" name="{{ $campo }}[{{ $index }}][icono]" class="form-control"
                            value="{{ $valor['icono'] ?? '' }}" maxlength="100" placeholder="fa fa-star">
                        <span class="input-group-text" style="cursor: pointer;"
                            data-bs-toggle="modal" data-bs-target="#modalGuiaIconos"
                            onclick="prepararIcono(this)" title="Ver guía de iconos">
                            <i class="fa fa-th"></i>
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Título</label>
                    <input type="text" name="{{ $campo }}[{{ $index }}][titulo]" class="form-control"
                        value="{{ $valor['titulo'] ?? '' }}" maxlength="150">
                </div>
                <div class="form-group mb-0">
                    <label>Descripción</label>
                    <textarea name="{{ $campo }}[{{ $index }}][descripcion]" class="form-control" rows="3"
                        maxlength="1000">{{ $valor['descripcion'] ?? '' }}</textarea>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
