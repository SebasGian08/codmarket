<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** [clave, valor, descripción, tipo, opciones] */
    private const CONFIGURACIONES = [
        ['reclamaciones_banner_fondo', 'solido', 'Libro de Reclamaciones: tipo de fondo del título', 'select', 'solido,degradado'],
        ['reclamaciones_banner_color_1', '#062544', 'Libro de Reclamaciones: color de fondo (o inicio del degradado)', 'color', null],
        ['reclamaciones_banner_color_2', '#0b5fa5', 'Libro de Reclamaciones: color final del degradado', 'color', null],
        ['reclamaciones_banner_direccion', 'horizontal', 'Libro de Reclamaciones: dirección del degradado', 'select', 'horizontal,vertical,diagonal'],
        ['reclamaciones_banner_titulo', 'Libro de Reclamaciones', 'Libro de Reclamaciones: título del encabezado', 'text', null],
        ['reclamaciones_banner_descripcion', '', 'Libro de Reclamaciones: texto debajo del título (opcional)', 'text', null],
        ['reclamaciones_banner_imagen', '', 'Libro de Reclamaciones: imagen de fondo del encabezado (opcional)', 'image', null],
    ];

    public function up(): void
    {
        foreach (self::CONFIGURACIONES as $orden => [$clave, $valor, $descripcion, $tipo, $opciones]) {
            if (DB::table('configuraciones')->where('clave', $clave)->exists()) {
                continue;
            }

            DB::table('configuraciones')->insert([
                'clave' => $clave,
                'valor' => $valor,
                'categoria' => 'reclamaciones',
                'descripcion' => $descripcion,
                'tipo' => $tipo,
                'opciones' => $opciones,
                'orden' => $orden,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->whereIn('clave', array_column(self::CONFIGURACIONES, 0))
            ->delete();
    }
};
