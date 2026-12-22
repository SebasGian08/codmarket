<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $clave = 'pagina_nosotros_tipo';

        if (DB::table('configuraciones')->where('clave', $clave)->exists()) {
            return;
        }

        DB::table('configuraciones')->insert([
            'clave' => $clave,
            'valor' => 'opcion_1',
            'categoria' => 'nosotros',
            'descripcion' => 'Diseño de la página Nosotros',
            'tipo' => 'select',
            'opciones' => 'opcion_1,opcion_2',
            'orden' => 0,
        ]);
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->where('clave', 'pagina_nosotros_tipo')
            ->delete();
    }
};
