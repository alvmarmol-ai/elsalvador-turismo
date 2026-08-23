<?php

namespace App\Http\Controllers; // ← Asegúrate de usar \ en lugar de /

use App\Models\Destino;
use Illuminate\Http\Request;

class DestinoController extends Controller
{
    // Muestra la lista de todos los destinos
    public function index()
    {
        $destinos = Destino::obtenerTodos();
        return view('destinos.index', compact('destinos'));
    }

    // Muestra el detalle de un solo destino
    public function show($id)
    {
        $destino = Destino::buscarPorId($id);
        
        if (!$destino) {
            abort(404, 'Lugar turístico no encontrado');
        }

        return view('destinos.show', compact('destino'));
    }
}