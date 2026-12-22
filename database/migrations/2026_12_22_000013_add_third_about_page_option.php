<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('configuraciones')
            ->where('clave', 'pagina_nosotros_tipo')
            ->update(['opciones' => 'opcion_1,opcion_2,opcion_3']);

        $this->cambiarInicioDescripcion('Opción 2: ', 'Opciones 2 y 3: ');
    }

    public function down(): void
    {
        DB::table('configuraciones')
            ->where('clave', 'pagina_nosotros_tipo')
            ->update(['opciones' => 'opcion_1,opcion_2']);

        DB::table('configuraciones')
            ->where('clave', 'pagina_nosotros_tipo')
            ->where('valor', 'opcion_3')
            ->update(['valor' => 'opcion_2']);

        $this->cambiarInicioDescripcion('Opciones 2 y 3: ', 'Opción 2: ');
    }

    /** La cabecera (nosotros_banner_*) es la misma en las opciones 2 y 3 */
    private function cambiarInicioDescripcion(string $anterior, string $nuevo): void
    {
        $configuraciones = DB::table('configuraciones')
            ->where('clave', 'like', 'nosotros_banner_%')
            ->get(['clave', 'descripcion']);

        foreach ($configuraciones as $config) {
            if (str_starts_with((string) $config->descripcion, $anterior)) {
                DB::table('configuraciones')->where('clave', $config->clave)->update([
                    'descripcion' => $nuevo . substr($config->descripcion, strlen($anterior)),
                ]);
            }
        }
    }
};
