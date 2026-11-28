<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $categoria = DB::table('configuraciones')
            ->where('clave', 'seo_title')
            ->value('categoria') ?: 'seo';

        $items = [
            [
                'clave' => 'home_meta_title',
                'descripcion' => 'Título SEO específico de la página de inicio',
                'orden' => 20,
            ],
            [
                'clave' => 'home_meta_description',
                'descripcion' => 'Meta descripción específica de la página de inicio',
                'orden' => 21,
            ],
            [
                'clave' => 'home_h1_title',
                'descripcion' => 'Título H1 principal de la página de inicio',
                'orden' => 22,
            ],
        ];

        foreach ($items as $item) {
            DB::table('configuraciones')->updateOrInsert(
                ['clave' => $item['clave']],
                [
                    'categoria' => $categoria,
                    'valor' => '',
                    'descripcion' => $item['descripcion'],
                    'tipo' => $item['clave'] === 'home_meta_description' ? 'textarea' : 'text',
                    'orden' => $item['orden'],
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->whereIn('clave', ['home_meta_title', 'home_meta_description', 'home_h1_title'])
            ->delete();
    }
};
