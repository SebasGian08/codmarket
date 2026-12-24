<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portafolio extends Model
{
    use SoftDeletes;

    protected $table = 'portafolios';
    
    // Valores que admite la columna `tipo` y el nombre que se muestra
    public const TIPOS = [
        'web' => 'Página web',
        'marketing' => 'Marketing',
        'software' => 'Software',
        'facturacion' => 'Facturación electrónica',
        'app' => 'Aplicación',
        'otros' => 'Otros',
    ];

    protected $fillable = [
        'service_id',
        'titulo',
        'slug',
        'cliente',
        'categoria',
        'tipo',
        'descripcion',
        'imagen',
        'url_demo',
        'estado'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id_service');
    }
}