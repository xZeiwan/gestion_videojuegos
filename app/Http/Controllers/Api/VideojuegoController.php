<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Videojuego;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    //SUBIR NOTA Añadir búsqueda y filtrado
    public function index(Request $request)
    {
        $query = Videojuego::query();

        //Filtro por plataforma
        if ($request->has('plataforma')) {
            $query->where('plataforma', 'like', '%' . $request->plataforma . '%');
        }

        //Filtro por título
        if ($request->has('titulo')) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }

        return response()->json($query->paginate(10), 200);
    }

    //POST /api/videojuegos
    public function store(Request $request)
    {
        //Validaciones
        $validatedData = $request->validate([
            'titulo' => 'required|string|min:3|max:255',
            'plataforma' => 'required|string|max:100',
            'desarrollador' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'fecha_lanzamiento' => 'required|date',
            'puntuacion' => 'nullable|integer|min:0|max:10',
        ]);

        $videojuego = Videojuego::create($request->all());

        //Devolver código 201 (Created) y el objeto creado en JSON
        return response()->json([
            'message' => 'Videojuego creado con éxito',
            'data' => $videojuego
        ], 201);
    }

    public function show($id)
    {
        $videojuego = Videojuego::find($id);
        if (!$videojuego) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        return response()->json($videojuego, 200);
    }

    //PUT/PATCH /api/videojuegos/{id}
    public function update(Request $request, string $id)
    {
        //Primero buscamos el juego, si no existe devolvemos error
        $videojuego = Videojuego::find($id);
        
        if (!$videojuego) {
            return response()->json([
                'message' => 'Videojuego no encontrado'
            ], 404);
        }

        //Validamos
        $validatedData = $request->validate([
            'titulo' => 'required|string|min:3|max:255',
            'plataforma' => 'required|string|max:100',
            'desarrollador' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'fecha_lanzamiento' => 'required|date',
            'puntuacion' => 'nullable|integer|min:0|max:10',
        ]);

        $videojuego->update($request->all());

        //Devolver código 200 (OK) y el objeto actualizado
        return response()->json([
            'message' => 'Videojuego actualizado correctamente',
            'data' => $videojuego
        ], 200);
    }

    public function destroy($id)
    {
        $videojuego = Videojuego::find($id);
        if(!$videojuego) return response()->json(['error' => 'No encontrado'], 404);

        $videojuego->delete();
        return response()->json(null, 204);
    }
}
