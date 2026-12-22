<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COLUMNAS = [
        'proposito_empresarial',
        'empresa_valores',
        'empresa_valores_aspiracionales',
    ];

    public function up(): void
    {
        foreach (self::COLUMNAS as $columna) {
            if (!Schema::hasColumn('empresa', $columna)) {
                Schema::table('empresa', function (Blueprint $table) use ($columna) {
                    $table->longText($columna)->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNAS as $columna) {
            if (Schema::hasColumn('empresa', $columna)) {
                Schema::table('empresa', function (Blueprint $table) use ($columna) {
                    $table->dropColumn($columna);
                });
            }
        }
    }
};
