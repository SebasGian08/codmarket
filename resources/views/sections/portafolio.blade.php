@if($portafolios->isNotEmpty())
<section class="portafolio_lista_section sec_ptb_50 clearfix">
    <div class="container maxw_1460">
        @include('sections.partials.portafolio-lista', ['enlacePortafolio' => true])
    </div>
</section>
@endif
