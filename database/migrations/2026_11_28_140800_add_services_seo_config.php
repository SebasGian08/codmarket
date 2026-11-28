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
                'clave' => 'services_meta_title',
                'descripcion' => 'Título SEO de la página de servicios',
                'tipo' => 'text',
                'orden' => 23,
            ],
            [
                'clave' => 'services_meta_description',
                'descripcion' => 'Meta descripción de la página de servicios',
                'tipo' => 'textarea',
                'orden' => 24,
            ],
            [
                'clave' => 'services_h1_title',
                'descripcion' => 'Título H1 principal de la página de servicios',
                'tipo' => 'text',
                'orden' => 25,
            ],
        ];

        foreach ($items as $item) {
            DB::table('configuraciones')->updateOrInsert(
                ['clave' => $item['clave']],
                [
                    'categoria' => $categoria,
                    'valor' => '',
                    'descripcion' => $item['descripcion'],
                    'tipo' => $item['tipo'],
                    'orden' => $item['orden'],
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->whereIn('clave', ['services_meta_title', 'services_meta_description', 'services_h1_title'])
            ->delete();
    }
};
