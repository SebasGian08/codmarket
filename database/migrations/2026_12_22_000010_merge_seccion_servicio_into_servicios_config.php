<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Los ajustes del detalle del servicio van después de los de la página Servicios */
    private const DESPLAZAMIENTO = 20;

    public function up(): void
    {
        foreach (DB::table('configuraciones')->where('categoria', 'seccion_servicio')->get(['clave', 'orden']) as $config) {
            DB::table('configuraciones')->where('clave', $config->clave)->update([
                'categoria' => 'servicios',
                'orden' => (int) $config->orden + self::DESPLAZAMIENTO,
            ]);
        }

        $this->cambiarInicioDescripcion('Opción 2: ', 'Página Servicios (Opción 2): ');
    }

    public function down(): void
    {
        $configuraciones = DB::table('configuraciones')
            ->where('categoria', 'servicios')
            ->get(['clave', 'orden'])
            ->filter(fn ($config) => (int) $config->orden >= self::DESPLAZAMIENTO);

        foreach ($configuraciones as $config) {
            DB::table('configuraciones')->where('clave', $config->clave)->update([
                'categoria' => 'seccion_servicio',
                'orden' => (int) $config->orden - self::DESPLAZAMIENTO,
            ]);
        }

        $this->cambiarInicioDescripcion('Página Servicios (Opción 2): ', 'Opción 2: ');
    }

    private function cambiarInicioDescripcion(string $anterior, string $nuevo): void
    {
        $configuraciones = DB::table('configuraciones')
            ->where('clave', 'like', 'servicios_banner_%')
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
