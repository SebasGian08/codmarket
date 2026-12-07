<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('configuraciones')->updateOrInsert(
            ['clave' => 'producto_mostrar_formulario_distribuidor'],
            [
                'categoria' => 'producto',
                'valor' => '0',
                'descripcion' => 'Mostrar formulario de distribuidor',
                'tipo' => 'boolean',
                'orden' => 50,
            ]
        );
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->where('clave', 'producto_mostrar_formulario_distribuidor')
            ->delete();
    }
};
