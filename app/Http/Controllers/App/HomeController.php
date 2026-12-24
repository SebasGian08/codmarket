<?php

namespace App\Http\Controllers\App;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Blog;
use App\Models\BannerPrincipal;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Empresa;
use App\Models\Marca;
use App\Models\Cliente;
use App\Models\TrabajoRealizado;
use App\Models\Portafolio;
use App\Models\Rubro;
use App\Models\PreguntaFrecuente;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('estado', 1)->ordenado()->get();
        $servicesByGroup = $services->groupBy(function ($service) {
            return trim($service->grupo ?? '');
        });

        $blogs = Blog::with('category')
            ->where('status', 1)
            ->latest('id_blog')
            ->take(6)
            ->get();

        $now = now();

        $categorias = Categoria::whereNull('id_categoria_padre')
            ->with(['hijos' => function ($q) {
                $q->where('estado', 1)->orderBy('orden', 'asc');
            }])
            ->where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();

        $allCategorias = Categoria::where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();


        $categoriasProductos = Categoria::with([
                'productos' => function ($q) {
                    $q->with([
                            'marca',
                            'variantes.imagenes',
                            'variantes.atributos.atributo',
                            'imagenes',
                            'categorias'
                        ])
                        ->where('estado', 1)
                        ->orderBy('orden')
                        ->orderByDesc('id_producto')
                        ->take(12);
                }
            ])
            ->where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();

        $banners = BannerPrincipal::where('estado', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_inicio')->orWhere('fecha_inicio', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_fin')->orWhere('fecha_fin', '>=', $now);
            })
            ->orderBy('orden')
            ->get();

        $productos = Producto::with([
                'marca',
                'variantes.imagenes',
                'variantes.atributos.atributo',
                'imagenes',
                'categorias'
            ])
            ->where('estado', 1)
            ->orderBy('orden')
            ->take(10)
            ->get();

        $productosDestacados = Producto::with([
                'marca',
                'variantes.imagenes',
                'variantes.atributos.atributo',
                'imagenes',
                'categorias'
            ])
            ->where('estado', 1)
            ->orderByDesc('nuevo')
            ->orderByDesc('destacado')
            ->orderBy('orden')
            ->orderByDesc('id_producto')
            ->take(12)
            ->get();

        $promociones = Promocion::where('estado', 1)
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_inicio')
                ->orWhere('fecha_inicio', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('fecha_fin')
                ->orWhere('fecha_fin', '>=', $now);
            })
            ->orderBy('orden', 'asc')
            ->get();

        $marcas = Marca::where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();

        $trabajosRealizados = TrabajoRealizado::where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();

        $portafolios = Portafolio::where('estado', 1)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $rubros = Rubro::where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();
                
        $clientes = Cliente::where('estado', 1)
            ->orderBy('nombre', 'asc')
            ->get();

        $preguntas = PreguntaFrecuente::where('estado', 1)
            ->orderBy('orden', 'asc')
            ->get();

        $empresa = Empresa::first();
        $indicadores = $this->indicadoresEmpresa($empresa);

        return view('pages.home', compact(
            'services',
            'servicesByGroup',
            'blogs',
            'banners',
            'categorias',
            'allCategorias',
            'productos',
            'productosDestacados',
            'categoriasProductos',
            'promociones',
            'marcas',
            'trabajosRealizados',
            'portafolios',
            'rubros',
            'clientes',
            'preguntas',
            'indicadores'
        ));
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Mensaje enviado');
    }

    public function nosotros()
    {
        $empresa = Empresa::first();
        $indicadores = $this->indicadoresEmpresa($empresa);

        return view('pages.nosotros.index', compact('empresa', 'indicadores'));
    }

    private function indicadoresEmpresa(Empresa $empresa): array
    {
        return $empresa->empresa_indicadores ?: [
            ['valor' => $empresa->indicador_1_valor ?? '+10', 'titulo' => $empresa->indicador_1_titulo ?? 'Años de experiencia', 'icono' => 'bi bi-award'],
            ['valor' => $empresa->indicador_2_valor ?? '100%', 'titulo' => $empresa->indicador_2_titulo ?? 'Compromiso profesional', 'icono' => 'bi bi-people'],
            ['valor' => $empresa->indicador_3_valor ?? '360°', 'titulo' => $empresa->indicador_3_titulo ?? 'Soluciones integrales', 'icono' => 'bi bi-grid'],
            ['valor' => $empresa->indicador_4_valor ?? 'ISO', 'titulo' => $empresa->indicador_4_titulo ?? 'Estándares internacionales', 'icono' => 'bi bi-shield-check'],
        ];
    }
}
