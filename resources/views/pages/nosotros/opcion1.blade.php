<section class="about-hero scroll-reveal reveal-scale"
    style="background-image: url('{{ asset($empresa->portada_empresarial ?? '') }}');">
    <div class="about-hero-overlay"></div>
    <div class="about-hero-container">
        <div class="about-hero-content">
            <span class="about-label">
                <span></span>
                QUIÉNES SOMOS
            </span>
            <h1>
                Sobre <strong>Nosotros</strong>
            </h1>
            <div class="about-line"></div>
            <p>
                {!! $empresa->descripcion ??
                'Somos una empresa comprometida con brindar soluciones profesionales de alta calidad, enfocadas en
                generar valor y resultados sostenibles para nuestros clientes.' !!}
            </p>
            <a href="#nuestra-esencia" class="about-btn">
                Conoce más
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="about-hero-visual">
            <div class="visual-circle visual-circle-1"></div>
            <div class="visual-circle visual-circle-2"></div>
            <div class="visual-image">
                @if(!empty($empresa->imagen_empresarial))
                <img src="{{ asset($empresa->imagen_empresarial) }}" alt="Equipo profesional">
                @else
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop"
                    alt="Equipo profesional">
                @endif
            </div>

            <div class="experience-badge">
                <strong>{{ $empresa->indicador_1_valor ?? '+7' }}</strong>
                <span>{!! nl2br(e($empresa->indicador_1_titulo ?? 'Años de experiencia')) !!}</span>
            </div>

        </div>

    </div>

</section>

<section class="about-section scroll-reveal" id="nuestra-esencia">
    <div class="about-container">
        <div class="about-content">
            <span class="section-tag">
                CONÓCENOS
            </span>
            <h2>
                Comprometidos con la
                <span>excelencia</span>
            </h2>
            <div class="section-decoration"></div>
            <div class="about-description">
                {!! $empresa->descripcion_empresarial ??
                'Somos una empresa comprometida con brindar soluciones profesionales de alta calidad, enfocadas en
                generar valor y resultados sostenibles para nuestros clientes.' !!}
            </div>

        </div>

        <div class="about-side">

            <div class="about-side-card">

                <i class="bi bi-award"></i>

                <div>
                    <strong>Experiencia</strong>
                    <span>Profesionales especializados</span>
                </div>

            </div>

            <div class="about-side-card">

                <i class="bi bi-shield-check"></i>

                <div>
                    <strong>Compromiso</strong>
                    <span>Soluciones confiables y seguras</span>
                </div>

            </div>

            <div class="about-side-card">

                <i class="bi bi-graph-up-arrow"></i>

                <div>
                    <strong>Resultados</strong>
                    <span>Orientados a la mejora continua</span>
                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     INDICADORES
========================================================= --}}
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
                <span class="stat-number" data-value="{{ $indicador['valor'] ?? '' }}"
                    aria-label="{{ $indicador['valor'] ?? '' }}"></span>
                <span class="stat-label">{{ $indicador['titulo'] ?? '' }}</span>
            </span>
        </div>
        @endforeach

    </div>

</section>


{{-- =========================================================
     MISIÓN / VISIÓN / VALORES
========================================================= --}}
<section class="mvv-section scroll-reveal reveal-left">
    <div class="mvv-container">
        <div class="mvv-heading">
            <span class="section-tag">
                NUESTRA ESENCIA
            </span>
            <h2>Los pilares que <span>nos definen</span></h2>
            <p>
                Nuestro trabajo se construye sobre principios que nos
                permiten ofrecer un servicio profesional, responsable
                y orientado a resultados.
            </p>
        </div>

        <div class="mvv-grid">
            {{-- MISIÓN --}}
            <article class="mvv-card">
                <div class="mvv-number">
                    01
                </div>

                <div class="mvv-icon">
                    <i class="bi bi-bullseye"></i>
                </div>

                <h3>
                    Misión
                </h3>

                <p>
                    {!! $empresa->mision_empresarial ??
                    'Brindar soluciones especializadas y eficientes que contribuyan al desarrollo y crecimiento
                    sostenible de nuestros clientes.' !!}
                </p>

            </article>


            {{-- VISIÓN --}}
            <article class="mvv-card">

                <div class="mvv-number">
                    02
                </div>

                <div class="mvv-icon">
                    <i class="bi bi-eye"></i>
                </div>

                <h3>
                    Visión
                </h3>

                <p>
                    {!! $empresa->vision_empresarial ??
                    'Ser reconocidos como una empresa referente por nuestra excelencia profesional, innovación y
                    compromiso con nuestros clientes.' !!}
                </p>

            </article>


            {{-- VALORES --}}
            <article class="mvv-card">

                <div class="mvv-number">
                    03
                </div>

                <div class="mvv-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <h3>
                    Valores
                </h3>

                @forelse($empresa->empresa_valores ?? [] as $valor)
                <p>
                    @if(!empty($valor['titulo']))
                    <strong>{{ $valor['titulo'] }}{{ !empty($valor['descripcion']) ? ':' : '' }}</strong>
                    @endif
                    {{ $valor['descripcion'] ?? '' }}
                </p>
                @empty
                <p>
                    Integridad, responsabilidad, excelencia, compromiso, innovación y orientación al cliente.
                </p>
                @endforelse

            </article>

        </div>

    </div>

</section>


{{-- =========================================================
     CTA
========================================================= --}}
<section class="about-cta scroll-reveal reveal-right"
    style="background-image: linear-gradient(rgba(10,15,20,.9), rgba(10,15,20,.9)), url('{{ asset($empresa->portada_empresarial ?? '') }}'); background-size: cover; background-position: center;">
    <div class="about-cta-overlay"></div>

    <div class="about-cta-content">

        <span class="section-tag">
            TRABAJEMOS JUNTOS
        </span>

        <h2>
            ¿Necesitas más información
            <span>personalizada?</span>
        </h2>

        <p>
            Nuestro equipo está preparado para ayudarte.
        </p>

        <a href="{{ route('contact.index') }}" class="about-btn">
            Contáctanos
            <i class="bi bi-arrow-right"></i>
        </a>

    </div>

</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reveals = document.querySelectorAll('.scroll-reveal');
    if (!reveals.length) return;

    const typeIndicator = (element) => {
        if (element.dataset.animated === 'true') return;

        element.dataset.animated = 'true';
        const value = element.dataset.value || '';
        let position = 0;

        const write = () => {
            element.textContent = value.slice(0, position);
            position++;

            if (position <= value.length) {
                setTimeout(write, 100);
            }
        };

        write();
    };

    const animateIndicators = (element) => {
        if (!element.classList.contains('about-stats')) return;
        element.querySelectorAll('.stat-number').forEach((stat, index) => {
            setTimeout(() => typeIndicator(stat), index * 180);
        });
    };

    const showReveal = (element) => {
        element.classList.add('reveal-visible');
        animateIndicators(element);
    };

    if (!('IntersectionObserver' in window)) {
        reveals.forEach(showReveal);
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                showReveal(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
    });

    reveals.forEach(element => observer.observe(element));
});
</script>
@endpush
