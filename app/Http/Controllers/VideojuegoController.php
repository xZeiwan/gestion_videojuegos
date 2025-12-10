<?php

namespace App\Http\Controllers;

use App\Models\Videojuego;
use Illuminate\Http\Request;

class VideojuegoController extends Controller
{
    public function index()
    {
        $videojuegos = Videojuego::all();
        return view('videojuegos.index', compact('videojuegos'));
    }

    public function create()
    {
        return view('videojuegos.create');
    }

    //Método para guardar un nuevo videojuego
    public function store(Request $request)
    {
        //Validaciones
        $validatedData = $request->validate([
            'titulo' => 'required|string|min:3|max:255', //Texto obligatorio, mínimo 3 letras
            'plataforma' => 'required|string|max:100',
            'desarrollador' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0|max:9999.99', //Numérico, no negativo
            'fecha_lanzamiento' => 'required|date', //Formato fecha válido
            'puntuacion' => 'nullable|integer|min:0|max:10', //Entre 0 y 10
        ]);

        //Si pasa la validación, crea el registro
        Videojuego::create($validatedData);

        return redirect()->route('videojuegos.index')
            ->with('success', 'Videojuego creado correctamente.');
    }

    //Método edit para mostrar el formulario de edición
    public function edit(Videojuego $videojuego)
    {
        return view('videojuegos.edit', compact('videojuego'));
    }

    //Método update para actualizar un videojuego existente
    public function update(Request $request, Videojuego $videojuego)
    {
        //Repetimos las validaciones para asegurar que al editar no rompan los datos
        $validatedData = $request->validate([
            'titulo' => 'required|string|min:3|max:255',
            'plataforma' => 'required|string|max:100',
            'desarrollador' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'fecha_lanzamiento' => 'required|date',
            'puntuacion' => 'nullable|integer|min:0|max:10',
        ]);

        $videojuego->update($validatedData);

        return redirect()->route('videojuegos.index')
            ->with('success', 'Videojuego actualizado correctamente.');
    }

    //Método destroy para eliminar un videojuego
    public function destroy(Videojuego $videojuego)
    {
        $videojuego->delete();
        return redirect()->route('videojuegos.index')->with('success', 'Juego eliminado.');
    }
}
