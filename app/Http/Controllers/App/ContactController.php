<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\DocumentoTipo;
use App\Models\Service;
use App\Models\ContactSource;
use App\Models\Priority;
use App\Models\ContactStatus;
use App\Models\Configuracion;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contacto.show', [
            'services' => Service::where('estado', 1)->ordenado()->get(),
            'marcas' => Marca::where('estado', 1)->orderBy('orden')->get(),
            'sources' => ContactSource::where('estado', 1)->get(),
            'priorities' => Priority::all(),
        ]);
    }

    public function store(Request $request)
    {
        $tipoConsulta = $request->input('tipo_consulta', 'servicio');
        $esFormularioWizard = $request->input('formulario_contacto') === 'opcion_4';

        $request->validate([
            'id_documento_tipo' => $esFormularioWizard
                ? 'nullable|exists:documentos_tipo,id_documento_tipo'
                : 'required|exists:documentos_tipo,id_documento_tipo',
            'acepta_privacidad' => 'required|accepted',
            'formulario_contacto' => 'nullable|in:opcion_4',
            'email' => 'required|email|max:120',
            'telefono' => $esFormularioWizard
                ? 'required|regex:/^9[0-9]{8}$/'
                : ($tipoConsulta === 'general'
                    ? 'required|digits:9'
                    : 'required|string|regex:/^[0-9]+$/|max:20'),
            'message' => $esFormularioWizard || $tipoConsulta === 'general'
                ? 'nullable|string|max:1000'
                : 'required|string|max:1000',
            'tipo_consulta' => 'nullable|in:servicio,marca,general',
            'servicio' => $esFormularioWizard
                ? [
                    'nullable',
                    Rule::exists('services', 'id_service')
                        ->where('estado', 1)
                        ->whereNull('deleted_at'),
                    Rule::requiredIf($tipoConsulta === 'servicio'),
                ]
                : [
                    'nullable',
                    'exists:services,id_service',
                    Rule::requiredIf($tipoConsulta === 'servicio'),
                ],
            'id_marca' => [
                'nullable',
                'exists:marcas,id_marca',
                Rule::requiredIf($tipoConsulta === 'marca'),
            ],
            'cf-turnstile-response' => $esFormularioWizard && !config('services.turnstile.site_key')
                ? 'nullable'
                : 'required'
        ]);

        $documentoTipo = $esFormularioWizard
            ? null
            : DocumentoTipo::find($request->id_documento_tipo);
        $esEmpresa = $documentoTipo && strtoupper((string) $documentoTipo->codigo) === 'RUC';

        if ($esEmpresa) {
            $request->validate([
                'razon_social' => 'required|string|max:200',
                'documento_numero' => 'required|digits_between:6,11',
            ]);

            $nombres = $request->razon_social;
            $apellidos = '';
            $razonSocial = $request->razon_social;
            $documentoNumero = $request->documento_numero;
        } else {
            $request->validate([
                'nombre' => 'required|string|max:100',
                'apellidos' => 'required|string|max:100',
            ]);

            $nombres = $request->nombre;
            $apellidos = $request->apellidos;
            $razonSocial = null;
            $documentoNumero = null;
        }

        if ($request->website != null) {
            return back()->withErrors(['error' => 'Bot detectado']);
        }

        if (!$esFormularioWizard || config('services.turnstile.site_key')) {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $request->input('cf-turnstile-response'),
                    'remoteip' => $request->ip(),
                ])
                ->json();

            if (!($response['success'] ?? false)) {
                if ($esFormularioWizard) {
                    return back()
                        ->withErrors(['cf-turnstile-response' => 'No se pudo completar la verificación anti-robot.'])
                        ->withInput($request->except('cf-turnstile-response'));
                }

                return back()->withErrors(['error' => 'Verificación anti-robot fallida']);
            }
        }

        Contact::create([
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'id_documento_tipo' => $esFormularioWizard ? null : $request->id_documento_tipo,
            'razon_social' => $razonSocial,
            'documento_numero' => $documentoNumero,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'id_service' => $tipoConsulta === 'servicio' ? $request->servicio : null,
            'id_marca' => $tipoConsulta === 'marca' ? $request->id_marca : null,
            'id_source' => 1,
            'id_status' => 1,
            'id_priority' => 2,
            'mensaje' => $request->input('message', ''),
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        if ($esFormularioWizard) {
            $servicio = Service::findOrFail($request->input('servicio'));

            return redirect()->back()->with('contact_wizard_success', [
                'name' => $nombres,
                'service' => $servicio->nombre,
            ]);
        }

        return redirect()->back()->with('success', 'Mensaje enviado correctamente');
    }

    public function storeDistribuidor(string $slug, Request $request)
    {
        $mostrarFormulario = Configuracion::where('clave', 'producto_mostrar_formulario_distribuidor')
            ->value('valor');

        abort_unless((string) $mostrarFormulario === '1', 404);

        $producto = Producto::where('slug', $slug)
            ->where('estado', 1)
            ->firstOrFail();

        $request->validate([
            'nombre_empresa' => 'required|string|max:200',
            'correo_distribuidor' => 'required|email|max:120',
            'telefono_distribuidor' => 'required|digits:9',
            'departamento_distribuidor' => 'required|string|max:100',
            'distrito_distribuidor' => 'required|string|max:100',
            'mensaje_distribuidor' => 'nullable|string|max:1000',
            'acepta_privacidad_distribuidor' => 'required|accepted',
            'website' => 'nullable|max:0',
            'cf-turnstile-response' => config('services.turnstile.site_key')
                ? 'required'
                : 'nullable',
        ]);

        if (config('services.turnstile.site_key')) {
            $verification = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => config('services.turnstile.secret_key'),
                    'response' => $request->input('cf-turnstile-response'),
                    'remoteip' => $request->ip(),
                ])
                ->json();

            if (!($verification['success'] ?? false)) {
                return back()
                    ->withErrors(['cf-turnstile-response' => 'No se pudo completar la verificación anti-robot.'])
                    ->withInput($request->except('cf-turnstile-response'));
            }
        }

        $mensaje = implode("\n", array_filter([
            'Solicitud de distribuidor para el producto: ' . $producto->nombre,
            'Departamento: ' . $request->input('departamento_distribuidor'),
            'Distrito: ' . $request->input('distrito_distribuidor'),
            $request->input('mensaje_distribuidor')
                ? 'Mensaje: ' . $request->input('mensaje_distribuidor')
                : null,
        ], function ($linea) {
            return $linea !== null;
        }));

        Contact::create([
            'nombres' => $request->input('nombre_empresa'),
            'apellidos' => 'Solicitud de distribuidor',
            'razon_social' => $request->input('nombre_empresa'),
            'email' => $request->input('correo_distribuidor'),
            'telefono' => $request->input('telefono_distribuidor'),
            'id_source' => 1,
            'id_status' => 1,
            'id_priority' => 2,
            'mensaje' => $mensaje,
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        return back()->with('success', 'Tu solicitud para ser distribuidor fue enviada correctamente.');
    }
}
