@if($portafolios->isNotEmpty())
<section class="portafolio_lista_section sec_ptb_50 clearfix">
    <div class="container">
        @include('sections.partials.portafolio-lista', ['enlacePortafolio' => true])
    </div>
</section>
@endif
