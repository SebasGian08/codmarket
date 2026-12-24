<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portafolio;
use App\Models\Service;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortafolioController extends Controller
{
    public function index()
    {
        $portafolios = Portafolio::with('service')
            ->whereNull('deleted_at')
            ->latest()
            ->get();

        $services = Service::whereNull('deleted_at')->ordenado()->get();

        return view('admin.portafolios.index', compact('portafolios', 'services'));
    }

    private function uploadImage($file, $folder = 'portafolios', $seoName = null)
    {
        return uploadImageWithSeoName($file, $folder, $seoName);
    }

    private function validar(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:200',
            'service_id' => 'required|exists:services,id_service',
            'cliente' => 'nullable|string|max:200',
            'categoria' => 'required|string|max:200',
            'tipo' => ['required', Rule::in(array_keys(Portafolio::TIPOS))],
            'url_demo' => 'nullable|string|max:200',
            'imagen' => 'nullable|image',
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'max' => 'El campo :attribute admite como máximo :max caracteres.',
            'tipo.in' => 'Elige un tipo de la lista.',
            'service_id.exists' => 'Elige un servicio de la lista.',
            'imagen.image' => 'El archivo de imagen no es válido.',
        ], [
            'titulo' => 'título',
            'service_id' => 'servicio',
            'categoria' => 'categoría',
            'url_demo' => 'URL demo',
        ]);
    }

    // El slug es único en la tabla, también frente a los proyectos eliminados
    private function slugDisponible($titulo, $idActual = null)
    {
        $base = Str::limit(Str::slug($titulo) ?: 'proyecto', 190, '');
        $slug = $base;
        $numero = 2;

        while (DB::table('portafolios')->where('slug', $slug)->where('id', '!=', $idActual ?? 0)->exists()) {
            $slug = $base . '-' . $numero++;
        }

        return $slug;
    }

    public function store(Request $request)
    {
        $this->validar($request);

        try {
            DB::beginTransaction();

            $imagen = null;

            if ($request->hasFile('imagen')) {
                $imagen = $this->uploadImage($request->file('imagen'), 'portafolios', $request->input('titulo'));
            }

            Portafolio::create([
                'service_id' => $request->service_id,
                'titulo' => $request->titulo,
                'slug' => $this->slugDisponible($request->titulo),
                'cliente' => $request->cliente,
                'categoria' => $request->categoria,
                'tipo' => $request->tipo,
                'descripcion' => $request->descripcion,
                'imagen' => $imagen,
                'url_demo' => $request->url_demo,
                'estado' => 1
            ]);

            DB::commit();

            return back()->with('success', 'Portafolio creado');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $portafolio = Portafolio::findOrFail($id);

        $this->validar($request);

        $imagen = $portafolio->imagen;

        if ($request->hasFile('imagen')) {
            $imagen = $this->uploadImage($request->file('imagen'), 'portafolios', $request->input('titulo'));
        }

        $portafolio->update([
            'service_id' => $request->service_id,
            'titulo' => $request->titulo,
            'slug' => $this->slugDisponible($request->titulo, $portafolio->id),
            'cliente' => $request->cliente,
            'categoria' => $request->categoria,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'imagen' => $imagen,
            'url_demo' => $request->url_demo,
        ]);

        return back()->with('success', 'Actualizado correctamente');
    }

    public function destroy($id)
    {
        Portafolio::findOrFail($id)->delete();
        return back()->with('delete', 'Eliminado');
    }
}