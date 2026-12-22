{{-- Lista de valores. Recibe: $campo (nombre del input), $etiqueta, $maximo y $valores (guardados) --}}
@php
    $itemsValores = collect($valores)->take($maximo)->values();
    $itemsValores = $itemsValores->isEmpty() ? collect([[]]) : $itemsValores;
@endphp

<div class="empresa-valores" data-etiqueta="{{ $etiqueta }}" data-maximo="{{ $maximo }}">
    <div class="row empresa-valores-lista">
        @foreach($itemsValores as $index => $valor)
        @include('admin.empresa.partials.valor-item', ['index' => $index, 'numero' => $index + 1, 'valor' => $valor])
        @endforeach

        <div class="col-lg-4 col-md-6 empresa-valores-nuevo">
            <button type="button" class="empresa-valores-agregar">
                <span class="empresa-valores-agregar-icono"><i class="fa fa-plus" aria-hidden="true"></i></span>
                <strong>Añadir {{ mb_strtolower($etiqueta) }}</strong>
            </button>
        </div>
    </div>

    <template class="empresa-valores-plantilla">
        @include('admin.empresa.partials.valor-item', ['index' => '__INDEX__', 'numero' => '', 'valor' => []])
    </template>
</div>
