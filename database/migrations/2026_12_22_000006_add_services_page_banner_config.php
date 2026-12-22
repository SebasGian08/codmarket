<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CONFIGURACIONES = [
        [
            'clave' => 'pagina_servicios_tipo',
            'valor' => 'opcion_2',
            'descripcion' => 'Diseño de la página Servicios',
            'tipo' => 'select',
            'opciones' => 'opcion_1,opcion_2',
            'orden' => 0,
        ],
        [
            'clave' => 'servicios_banner_fondo',
            'valor' => 'solido',
            'descripcion' => 'Opción 2: tipo de fondo del título',
            'tipo' => 'select',
            'opciones' => 'solido,degradado',
            'orden' => 1,
        ],
        [
            'clave' => 'servicios_banner_color_1',
            'valor' => '#062544',
            'descripcion' => 'Opción 2: color de fondo (o inicio del degradado)',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 2,
        ],
        [
            'clave' => 'servicios_banner_color_2',
            'valor' => '#0b5fa5',
            'descripcion' => 'Opción 2: color final del degradado',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 3,
        ],
        [
            'clave' => 'servicios_banner_direccion',
            'valor' => 'horizontal',
            'descripcion' => 'Opción 2: dirección del degradado',
            'tipo' => 'select',
            'opciones' => 'horizontal,vertical,diagonal',
            'orden' => 4,
        ],
    ];

    public function up(): void
    {
        foreach (self::CONFIGURACIONES as $configuracion) {
            if (DB::table('configuraciones')->where('clave', $configuracion['clave'])->exists()) {
                continue;
            }

            DB::table('configuraciones')->insert(array_merge($configuracion, [
                'categoria' => 'servicios',
            ]));
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->whereIn('clave', array_column(self::CONFIGURACIONES, 'clave'))
            ->delete();
    }
};
