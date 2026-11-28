<section class="about-stats scroll-reveal reveal-scale" aria-label="Indicadores de Grupo Codware">
    <div class="stats-container">
        @foreach($indicadores as $index => $indicador)
        @php
            $iconosIndicadores = ['bi bi-display', 'bi bi-heart', 'bi bi-clock', 'bi bi-headphones'];
            $iconoIndicador = $indicador['icono'] ?? $empresa->{'indicador_' . ($index + 1) . '_icono'} ?? ($iconosIndicadores[$index] ?? 'bi bi-graph-up-arrow');
        @endphp
        <div class="stat">
            <span class="stat-icon" aria-hidden="true">
                <i class="{{ $iconoIndicador }}"></i>
            </span>
            <span class="stat-copy">
                <span class="stat-number" data-value="{{ $indicador['valor'] ?? '' }}" aria-label="{{ $indicador['valor'] ?? '' }}">{{ $indicador['valor'] ?? '' }}</span>
                <span class="stat-label">{{ $indicador['titulo'] ?? '' }}</span>
            </span>
        </div>
        @endforeach
    </div>
</section>
