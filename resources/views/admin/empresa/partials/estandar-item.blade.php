<div class="col-lg-4 col-md-6 empresa-valores-item">
    <div class="card border mb-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            <strong class="empresa-valores-numero">{{ $etiqueta }} {{ $numero }}</strong>
            <button type="button" class="btn btn-sm btn-outline-danger empresa-valores-quitar" title="Quitar"
                aria-label="Quitar">
                <i class="fa fa-trash"></i>
            </button>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Título</label>
                <input type="text" name="{{ $campo }}[{{ $index }}][titulo]" class="form-control"
                    value="{{ $valor['titulo'] ?? '' }}" maxlength="150" placeholder="Ej: ISO 9001">
            </div>
            <div class="form-group mb-0">
                <label>Logo</label>
                <input type="file" name="{{ $campo }}[{{ $index }}][logo]" class="form-control" accept="image/*">
                @if(!empty($valor['logo']))
                <img src="{{ asset($valor['logo']) }}" alt="{{ $valor['titulo'] ?? '' }}"
                    class="empresa-estandar-preview">
                @endif
            </div>
        </div>
    </div>
</div>
