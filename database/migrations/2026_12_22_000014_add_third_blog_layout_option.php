<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $configuracion = DB::table('configuraciones')->where('clave', 'blog_tipo')->first();

        if (!$configuracion) {
            return;
        }

        $opciones = array_filter(array_map('trim', explode(',', $configuracion->opciones ?? '')));

        DB::table('configuraciones')->where('clave', 'blog_tipo')->update([
            'opciones' => implode(',', array_unique([...$opciones, 'opcion_3'])),
        ]);
    }

    public function down(): void
    {
        $configuracion = DB::table('configuraciones')->where('clave', 'blog_tipo')->first();

        if (!$configuracion) {
            return;
        }

        $opciones = array_filter(
            array_map('trim', explode(',', $configuracion->opciones ?? '')),
            static fn ($opcion) => $opcion !== '' && $opcion !== 'opcion_3'
        );

        DB::table('configuraciones')->where('clave', 'blog_tipo')->update([
            'opciones' => implode(',', $opciones),
            'valor' => $configuracion->valor === 'opcion_3' ? 'opcion_1' : $configuracion->valor,
        ]);
    }
};
