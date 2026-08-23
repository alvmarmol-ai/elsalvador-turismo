<?php

namespace App\Models;

use Illuminate\Support\Facades\File;

class Destino
{
    // Función para obtener todos los destinos del JSON
    public static function obtenerTodos()
    {
        $rutaJson = database_path('data/destinos.json');
        if (!File::exists($rutaJson)) {
            return [];
        }
        $contenido = File::get($rutaJson);
        return json_decode($contenido, true);
    }

    // Función para buscar un destino específico por su ID
    public static function buscarPorId($id)
    {
        $destinos = self::obtenerTodos();
        foreach ($destinos as $destino) {
            if ($destino['id'] == $id) {
                return $destino;
            }
        }
        return null;
    }
}