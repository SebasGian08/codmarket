<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        $columns = [
            'indicador_1_icono',
            'indicador_2_icono',
            'indicador_3_icono',
            'indicador_4_icono',
        ];

        foreach ($columns as $column) {
            if (!Schema::hasColumn('empresa', $column)) {
                Schema::table('empresa', function (Blueprint $table) use ($column) {
                    $table->string($column, 100)->nullable();
                });
            }
        }

        $defaults = [
            'bi bi-award',
            'bi bi-people',
            'bi bi-grid',
            'bi bi-shield-check',
        ];

        $empresa = DB::table('empresa')->first();
        if (!$empresa) {
            return;
        }

        $indicadores = json_decode((string) ($empresa->empresa_indicadores ?? ''), true);
        $updates = [];

        foreach ($defaults as $index => $fallback) {
            $number = $index + 1;
            $icon = $indicadores[$index]['icono'] ?? $fallback;
            $updates["indicador_{$number}_icono"] = $icon;
        }

        DB::table('empresa')
            ->where('id_empresa', $empresa->id_empresa)
            ->update($updates);
    }

    public function down()
    {
        Schema::table('empresa', function (Blueprint $table) {
            $table->dropColumn([
                'indicador_1_icono',
                'indicador_2_icono',
                'indicador_3_icono',
                'indicador_4_icono',
            ]);
        });
    }
};
