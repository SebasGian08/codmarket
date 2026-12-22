<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CONFIGURACIONES = [
        [
            'clave' => 'contacto_banner_fondo',
            'valor' => 'solido',
            'descripcion' => 'Página de contacto: tipo de fondo del título',
            'tipo' => 'select',
            'opciones' => 'solido,degradado',
            'orden' => 6,
        ],
        [
            'clave' => 'contacto_banner_color_1',
            'valor' => '#062544',
            'descripcion' => 'Página de contacto: color de fondo (o inicio del degradado)',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 7,
        ],
        [
            'clave' => 'contacto_banner_color_2',
            'valor' => '#0b5fa5',
            'descripcion' => 'Página de contacto: color final del degradado',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 8,
        ],
        [
            'clave' => 'contacto_banner_direccion',
            'valor' => 'horizontal',
            'descripcion' => 'Página de contacto: dirección del degradado',
            'tipo' => 'select',
            'opciones' => 'horizontal,vertical,diagonal',
            'orden' => 9,
        ],
    ];

    public function up(): void
    {
        foreach (self::CONFIGURACIONES as $configuracion) {
            if (DB::table('configuraciones')->where('clave', $configuracion['clave'])->exists()) {
                continue;
            }

            DB::table('configuraciones')->insert(array_merge($configuracion, [
                'categoria' => 'contacto',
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
