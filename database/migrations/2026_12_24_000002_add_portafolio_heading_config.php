<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $configs = [
            ['seccion_portafolio_titulo', 'Proyectos desarrollados para clientes y empresas', 'Título de la sección Portafolio', 'text', 21],
            ['seccion_portafolio_descripcion', '', 'Descripción de la sección Portafolio', 'textarea', 22],
            ['seccion_portafolio_mostrar_encabezado', '1', 'Mostrar encabezado de Portafolio', 'boolean', 42],
        ];

        foreach ($configs as [$clave, $valor, $descripcion, $tipo, $orden]) {
            DB::table('configuraciones')->insertOrIgnore([
                'categoria' => 'secciones_inicio',
                'clave' => $clave,
                'valor' => $valor,
                'descripcion' => $descripcion,
                'tipo' => $tipo,
                'orden' => $orden,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')->whereIn('clave', [
            'seccion_portafolio_titulo',
            'seccion_portafolio_descripcion',
            'seccion_portafolio_mostrar_encabezado',
        ])->delete();
    }
};
