<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const CONFIGURACIONES = [
        [
            'clave' => 'blog_banner_fondo',
            'valor' => 'solido',
            'descripcion' => 'Página del blog: tipo de fondo del título',
            'tipo' => 'select',
            'opciones' => 'solido,degradado',
            'orden' => 2,
        ],
        [
            'clave' => 'blog_banner_color_1',
            'valor' => '#062544',
            'descripcion' => 'Página del blog: color de fondo (o inicio del degradado)',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 3,
        ],
        [
            'clave' => 'blog_banner_color_2',
            'valor' => '#0b5fa5',
            'descripcion' => 'Página del blog: color final del degradado',
            'tipo' => 'color',
            'opciones' => null,
            'orden' => 4,
        ],
        [
            'clave' => 'blog_banner_direccion',
            'valor' => 'horizontal',
            'descripcion' => 'Página del blog: dirección del degradado',
            'tipo' => 'select',
            'opciones' => 'horizontal,vertical,diagonal',
            'orden' => 5,
        ],
    ];

    public function up(): void
    {
        foreach (self::CONFIGURACIONES as $configuracion) {
            if (DB::table('configuraciones')->where('clave', $configuracion['clave'])->exists()) {
                continue;
            }

            DB::table('configuraciones')->insert(array_merge($configuracion, [
                'categoria' => 'blog',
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
