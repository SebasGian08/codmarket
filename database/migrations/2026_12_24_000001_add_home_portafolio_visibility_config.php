<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('configuraciones')->updateOrInsert(
            ['clave' => 'home_mostrar_portafolio'],
            [
                'categoria' => 'home',
                'valor' => '1',
                'descripcion' => 'Mostrar Portafolio',
                'tipo' => 'boolean',
                'orden' => 2,
            ]
        );
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->where('clave', 'home_mostrar_portafolio')
            ->delete();
    }
};
