<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Portafolio;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('estado', 1)->ordenado()->get();
        return view('pages.servicios.index', compact('services'));
    }

    public function show($slug)
    {
        $service = Service::with(['plans.features', 'benefits.details'])
            ->where('slug', $slug)
            ->where('estado', 1)
            ->firstOrFail();

        $services = Service::where('estado', 1)
            ->where('slug', '!=', $slug)
            ->ordenado()
            ->get();

        $portafolios = Portafolio::where('estado', 1)
            ->where(function ($q) use ($service) {
                $q->where('service_id', $service->id_service)
                ->orWhereNull('service_id');
            })
            ->latest()
            ->get();

        return view('pages.servicios.show', compact('service', 'services', 'portafolios'));
    }
}