<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use App\Models\FooterLogo;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configs = Configuracion::orderBy('categoria')
            ->orderBy('orden')
            ->get()
            ->groupBy('categoria');

        $footerLogos = \Schema::hasTable('footer_logos')
            ? FooterLogo::orderBy('orden', 'asc')->get()
            : collect();

        return view('admin.configuracion.index', compact('configs', 'footerLogos'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token', 'quitar_imagen') as $clave => $valor) {

            if ($request->hasFile($clave)) {

                // Los fondos de encabezado ocupan todo el ancho de la página
                $valor = str_ends_with($clave, '_banner_imagen')
                    ? uploadImageOptimized($request->file($clave), 'config', 1920, 80, 300)
                    : uploadImageOptimized($request->file($clave), 'config');
            }

            // Título y descripción del encabezado pueden quedar vacíos
            if ($valor === null && preg_match('/_banner_(titulo|descripcion)$/', $clave)) {
                $valor = '';
            }

            Configuracion::updateOrCreate(
                ['clave' => $clave],
                ['valor' => $valor]
            );
        }

        foreach ((array) $request->input('quitar_imagen', []) as $clave) {
            if (!$request->hasFile($clave)) {
                Configuracion::where('clave', $clave)->where('tipo', 'image')->update(['valor' => '']);
            }
        }

        return back()->with('success', 'Configuración actualizada correctamente');
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required',
            'clave' => 'required|unique:configuraciones,clave',
            'tipo' => 'required'
        ]);

        Configuracion::create([
            'categoria'   => $request->categoria,
            'clave'       => $request->clave,
            'valor'       => $request->valor ?? '',
            'descripcion' => $request->descripcion,
            'tipo'        => $request->tipo,
            'opciones'    => $request->opciones,
            'orden'       => $request->orden ?? 0,
        ]);

        return back()->with('success', 'Configuración creada correctamente');
    }
}