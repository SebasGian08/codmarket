<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pasa el texto de "valores_empresariales" a la lista "empresa_valores" y elimina la columna antigua.
     * Si la lista ya tiene valores cargados, se respetan.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('empresa', 'valores_empresariales')) {
            return;
        }

        foreach (DB::table('empresa')->get(['id_empresa', 'valores_empresariales', 'empresa_valores']) as $empresa) {
            if (!empty(json_decode($empresa->empresa_valores ?? '', true))) {
                continue;
            }

            $valores = $this->convertir($empresa->valores_empresariales ?? '');

            if ($valores) {
                DB::table('empresa')->where('id_empresa', $empresa->id_empresa)->update([
                    'empresa_valores' => json_encode($valores, JSON_UNESCAPED_UNICODE),
                ]);
            }
        }

        Schema::table('empresa', function (Blueprint $table) {
            $table->dropColumn('valores_empresariales');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('empresa', 'valores_empresariales')) {
            return;
        }

        Schema::table('empresa', function (Blueprint $table) {
            $table->text('valores_empresariales')->nullable();
        });

        foreach (DB::table('empresa')->get(['id_empresa', 'empresa_valores']) as $empresa) {
            $html = collect(json_decode($empresa->empresa_valores ?? '', true) ?: [])
                ->map(fn ($valor) => '<p><strong>' . e($valor['titulo'] ?? '') . ':</strong> ' . e($valor['descripcion'] ?? '') . '</p>')
                ->implode('');

            DB::table('empresa')->where('id_empresa', $empresa->id_empresa)->update([
                'valores_empresariales' => $html ?: null,
            ]);
        }
    }

    /** Cada párrafo, línea o elemento de lista es un valor: "1. Título: descripción". */
    private function convertir(string $html): array
    {
        $texto = preg_replace('/<br\s*\/?>|<\/(?:p|li|div|h[1-6])>/i', "\n", preg_replace('/\s+/u', ' ', $html));
        $texto = str_replace("\u{00A0}", ' ', html_entity_decode(strip_tags($texto), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $valores = [];

        foreach (explode("\n", $texto) as $linea) {
            $linea = trim(preg_replace('/^\s*(?:\d+\s*[.)-]|[•·-])\s*/u', '', $linea));

            if ($linea === '') {
                continue;
            }

            $partes = preg_match('/^([^:]{1,150}):\s*(.*)$/u', $linea, $coincide)
                ? [trim($coincide[1]), trim($coincide[2])]
                : ['', $linea];

            $valores[] = ['icono' => '', 'titulo' => $partes[0], 'descripcion' => $partes[1]];
        }

        return $valores;
    }
};
