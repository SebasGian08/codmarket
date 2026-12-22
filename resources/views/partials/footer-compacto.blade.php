{{-- Pie de página claro compacto: enlaces, Libro de Reclamaciones, contacto y redes --}}
@php
$whatsappFooter = preg_replace('/[^0-9]/', '', $empresa->whatsapp ?? '');
$telefonoFooter = trim($empresa->telefono ?? '');
$horarioFooter = trim($config['footer_horario'] ?? '');
// El WhatsApp solo se lista si es distinto del teléfono
$mostrarWhatsappFooter = $whatsappFooter !== ''
    && substr($whatsappFooter, -9) !== substr(preg_replace('/[^0-9]/', '', $telefonoFooter), -9);
$redesFooter = array_filter([
    ['YouTube', 'fab fa-youtube', $config['youtube_url'] ?? null],
    ['Facebook', 'fab fa-facebook-f', $facebookUrl],
    ['Instagram', 'fab fa-instagram', $instagramUrl],
    ['LinkedIn', 'fab fa-linkedin-in', $linkedinUrl],
    ['TikTok', 'fab fa-tiktok', $tiktokUrl],
    ['Twitter / X', 'fab fa-x-twitter', $config['twitter_url'] ?? null],
], fn ($red) => !empty($red[2]));
@endphp

<footer class="footer_section fashion_minimal_footer light_footer footer_compacto clearfix">

    {{-- BACK TO TOP --}}
    <div class="backtotop" data-background="{{ asset('assets/images/shape_01.png') }}"
        style="background-image: url('{{ asset('assets/images/shape_01.png') }}'); display: block;">
        <a href="#" class="scroll">
            <i class="far fa-arrow-up"></i>
        </a>
    </div>

    <div class="container">
        <div class="footer_compacto_top">

            <div>
                <h3>Menú</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Inicio</a></li>
                    @if($mostrarProductos == 1)
                    <li><a href="{{ route('productos.index') }}">Productos</a></li>
                    @endif
                    @if($mostrarServicios == 1)
                    <li><a href="{{ route('services.index') }}">Servicios</a></li>
                    @endif
                    <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
                    @if($mostrarBlogs == 1)
                    <li><a href="{{ route('blog.index') }}">Novedades</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h3>Recursos y contacto</h3>
                <ul>
                    <li><a href="{{ route('contact.index') }}">Contáctenos</a></li>
                    <li><a href="{{ route('privacy.policy') }}">Política de privacidad</a></li>
                    <li><button type="button" data-cookie-settings-open>Preferencias de cookies</button></li>
                </ul>
            </div>

            <div class="footer_compacto_libro_wrap">
                <a class="footer_compacto_libro" href="{{ route('reclamaciones.index') }}">
                    <i class="bi bi-book" aria-hidden="true"></i>
                    <span>Libro de<br>Reclamaciones</span>
                </a>
            </div>

            <div>
                <h3>Contáctanos</h3>
                <ul class="footer_compacto_contacto">
                    @if($empresa->direccion ?? false)
                    <li>{!! $empresa->direccion !!}</li>
                    @endif
                    @if($telefonoFooter !== '')
                    <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $telefonoFooter) }}">{{ $telefonoFooter }}</a></li>
                    @endif
                    @if($mostrarWhatsappFooter)
                    <li><a href="https://wa.me/{{ strlen($whatsappFooter) === 9 ? '51' . $whatsappFooter : $whatsappFooter }}"
                            target="_blank" rel="noopener noreferrer">{{ $empresa->whatsapp }}</a></li>
                    @endif
                    @if($empresa->correo ?? false)
                    <li><a href="mailto:{{ $empresa->correo }}">{{ $empresa->correo }}</a></li>
                    @endif
                    @if($horarioFooter !== '')
                    <li>{{ $horarioFooter }}</li>
                    @endif
                </ul>
            </div>

        </div>

        <div class="footer_compacto_bottom">
            <a class="footer_compacto_logo" href="{{ route('home') }}">
                <img src="{{ asset($empresa->logo_footer ?? $empresa->logo_header ?? 'assets/images/logo.png') }}"
                    alt="{{ $empresa->nombre ?? 'Logo' }}">
            </a>

            <p>© {{ date('Y') }} {{ $empresa->nombre ?? '' }}. Todos los derechos reservados.</p>

            <div class="footer_compacto_redes" aria-label="Redes sociales">
                @foreach($redesFooter as [$nombreRed, $iconoRed, $urlRed])
                <a href="{{ $urlRed }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $nombreRed }}">
                    <i class="{{ $iconoRed }}" aria-hidden="true"></i>
                </a>
                @endforeach
            </div>
        </div>
    </div>

</footer>
