<?php

use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\DB;

if (!function_exists('generarNumeroDocumento')) {

    /**
     * Genera la numeración correlativa por tienda.
     * Formato: {PREFIJO}-{CODIGO_TIENDA}-{correlativo de 5 dígitos}
     * Ej: VTA-T01-00012, ING-T02-00001, TRF-T01-00003
     */
    function generarNumeroDocumento($prefijo, $tabla, $idTienda, $campoTienda = 'id_tienda')
    {
        $correlativo = (int) DB::table($tabla)->where($campoTienda, $idTienda)->max('correlativo');
        $correlativo++;

        $codigoTienda = DB::table('tiendas')->where('id_tienda', $idTienda)->value('codigo') ?: '00';

        return [
            'numero'      => $prefijo . '-' . $codigoTienda . '-' . str_pad($correlativo, 5, '0', STR_PAD_LEFT),
            'correlativo' => $correlativo,
        ];
    }
}

if (!function_exists('imagenOrDefault')) {

    /**
     * Devuelve la URL de una imagen dada, o una imagen por defecto
     * si está vacía. Sirve para mostrar un placeholder genérico en
     * toda la web cuando un registro no tiene imagen cargada.
     */
    function imagenOrDefault($imagen, $default = 'assets/images/tienda_virtual/default.png')
    {
        return !empty($imagen) ? asset($imagen) : asset($default);
    }
}

if (!function_exists('limpiarTextoEditor')) {

    /**
     * Limpia el HTML producido por el editor TinyMCE para mostrarlo
     * dentro de un contenedor <p>/texto simple: elimina todos los <p>
     * envolventes (apertura/cierre), dejando solo el contenido interno.
     */
    function limpiarTextoEditor($text)
    {
        if (empty($text)) {
            return '';
        }

        $text = trim($text);

        // Elimina TODOS los <p> (apertura y cierre) para evitar <p> anidados
        // cuando el editor guarda varios párrafos o etiquetas con atributos.
        $text = preg_replace('/\s*<p[^>]*>\s*/i', ' ', $text);
        $text = preg_replace('/\s*<\/p>\s*/i', ' ', $text);

        return trim($text);
    }
}

if (!function_exists('limpiarTextoPlano')) {

    /**
     * Convierte contenido HTML/tinymce a texto plano seguro para la web.
     * Quita etiquetas HTML y decodifica entidades (&oacute;, &ntilde;, etc.)
     * para que se muestren correctamente acentos y caracteres especiales
     * cuando el texto se imprime con el escape de Blade ({{ }}).
     */
    function limpiarTextoPlano($text, $limite = null)
    {
        if (empty($text)) {
            return '';
        }

        $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
        $text = trim($text);

        if ($limite) {
            return \Illuminate\Support\Str::limit($text, $limite);
        }

        return $text;
    }
}

if (!function_exists('numeroWhatsapp')) {

    /**
     * Devuelve el número listo para enlaces de WhatsApp (solo dígitos).
     * Los celulares peruanos de 9 dígitos reciben el código de país 51.
     */
    function numeroWhatsapp($numero)
    {
        $numero = preg_replace('/[^0-9]/', '', (string) $numero);

        return preg_match('/^9\d{8}$/', $numero) ? '51' . $numero : $numero;
    }
}

if (!function_exists('generarNombreDisponible')) {

    /**
     * Devuelve un nombre de archivo libre en la carpeta destino, basado en un
     * nombre base. Si ya existe, agrega sufijo numérico: "-1", "-2", etc.
     */
    function generarNombreDisponible($carpeta, $baseName, $ext)
    {
        $fileName = $baseName . '.' . $ext;
        $i = 1;

        while (file_exists($carpeta . '/' . $fileName)) {
            $fileName = $baseName . '-' . $i . '.' . $ext;
            $i++;
        }

        return $fileName;
    }
}

if (!function_exists('generarNombreBaseImagenSeo')) {

    /**
     * Convierte el nombre descriptivo de una imagen en una base segura para URL.
     */
    function generarNombreBaseImagenSeo($nombre)
    {
        return \Illuminate\Support\Str::slug((string) $nombre) ?: 'imagen';
    }
}

if (!function_exists('uploadImageWithSeoName')) {

    /**
     * Guarda una imagen conservando su formato y usando un nombre SEO único.
     */
    function uploadImageWithSeoName($file, $folder = 'general', $seoName = null)
    {
        $destinationPath = base_path('uploads/' . $folder);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $sourceName = $seoName ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = generarNombreBaseImagenSeo($sourceName);
        $fileName = generarNombreDisponible($destinationPath, $baseName, $extension);

        $file->move($destinationPath, $fileName);

        return 'uploads/' . $folder . '/' . $fileName;
    }
}

if (!function_exists('uploadImageOptimized')) {

    function uploadImageOptimized($file, $folder = 'general', $width = 1200, $quality = 80, $maxKb = 100, $seoName = null)
    {
        $destinationPath = base_path('uploads/' . $folder);

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $sourceName = $seoName ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = generarNombreBaseImagenSeo($sourceName);

        // SVG: GD no puede convertirlo, se guarda tal cual
        if ($extension === 'svg') {
            $fileName = generarNombreDisponible($destinationPath, $baseName, 'svg');
            $file->move($destinationPath, $fileName);

            return 'uploads/' . $folder . '/' . $fileName;
        }

        $fileName = generarNombreDisponible($destinationPath, $baseName, 'webp');

        $img = Image::gd()->read($file->getPathname());

        if ($width) {
            $img->scaleDown(width: $width);
        }

        $maxBytes = $maxKb * 1024;
        $encoded = $img->toWebp($quality);

        while ($quality > 30 && strlen($encoded) > $maxBytes) {
            $quality -= 10;
            $encoded = $img->toWebp($quality);
        }

        $encoded->save($destinationPath . '/' . $fileName);

        return 'uploads/' . $folder . '/' . $fileName;
    }
}