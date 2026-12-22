<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Prefijo de las claves (y categoría) => [texto inicial de la descripción, título, primer orden] */
    private const PAGINAS = [
        'nosotros' => ['Opción 2', 'Nosotros', 5],
        'servicios' => ['Opción 2', 'Nuestros Servicios', 5],
        'blog' => ['Página del blog', 'Novedades', 6],
        'contacto' => ['Página de contacto', 'Contacto', 10],
    ];

    public function up(): void
    {
        foreach (self::PAGINAS as $pagina => [$etiqueta, $titulo, $orden]) {
            $campos = [
                ['titulo', $titulo, 'título del encabezado', 'text'],
                ['descripcion', '', 'texto debajo del título (opcional)', 'text'],
                ['imagen', '', 'imagen de fondo del encabezado (opcional)', 'image'],
            ];

            foreach ($campos as $indice => [$campo, $valor, $descripcion, $tipo]) {
                $clave = "{$pagina}_banner_{$campo}";

                if (DB::table('configuraciones')->where('clave', $clave)->exists()) {
                    continue;
                }

                DB::table('configuraciones')->insert([
                    'clave' => $clave,
                    'valor' => $valor,
                    'categoria' => $pagina,
                    'descripcion' => "{$etiqueta}: {$descripcion}",
                    'tipo' => $tipo,
                    'opciones' => null,
                    'orden' => $orden + $indice,
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (array_keys(self::PAGINAS) as $pagina) {
            DB::table('configuraciones')
                ->whereIn('clave', ["{$pagina}_banner_titulo", "{$pagina}_banner_descripcion", "{$pagina}_banner_imagen"])
                ->delete();
        }
    }
};
