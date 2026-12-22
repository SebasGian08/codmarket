<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $configuracion = DB::table('configuraciones')->where('clave', 'footer_theme')->first();

        if ($configuracion) {
            $opciones = array_filter(array_map('trim', explode(',', $configuracion->opciones ?? '')));

            DB::table('configuraciones')->where('clave', 'footer_theme')->update([
                'opciones' => implode(',', array_unique([...$opciones, 'compacto'])),
            ]);
        }

        if (!DB::table('configuraciones')->where('clave', 'footer_horario')->exists()) {
            DB::table('configuraciones')->insert([
                'clave' => 'footer_horario',
                'valor' => '',
                'categoria' => 'home',
                'descripcion' => 'Pie de página (Opción 3): horario de atención',
                'tipo' => 'text',
                'opciones' => null,
                'orden' => 2,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')->where('clave', 'footer_horario')->delete();

        $configuracion = DB::table('configuraciones')->where('clave', 'footer_theme')->first();

        if (!$configuracion) {
            return;
        }

        $opciones = array_filter(
            array_map('trim', explode(',', $configuracion->opciones ?? '')),
            static fn ($opcion) => $opcion !== '' && $opcion !== 'compacto'
        );

        DB::table('configuraciones')->where('clave', 'footer_theme')->update([
            'opciones' => implode(',', $opciones),
            'valor' => $configuracion->valor === 'compacto' ? 'light' : $configuracion->valor,
        ]);
    }
};
