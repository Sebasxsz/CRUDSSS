<?php

namespace App\Http\Controllers;


use App\Models\Musica;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function ListarRegistros()
    {
        $musicas = Musica::all();
        return response()->json($musicas, 200);
    }

    public function CrearRegistro(Request $request)
    {
        $validated = $request->validate([
            'nombre'   => 'required|string|max:255',
            'duracion' => 'required|string|max:50',
            'genero'   => 'required|string|max:100',
            'artista'  => 'required|string|max:255',
        ]);

        $musica = Musica::create($validated);

        return response()->json([
            'message' => 'Registro creado con éxito',
            'data' => $musica
        ], 201);
    }

    public function ConsultarRegistro($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        return response()->json($musica, 200);
    }

    public function ActualizarRegistro(Request $request, $id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre'   => 'sometimes|required|string|max:255',
            'duracion' => 'sometimes|required|string|max:50',
            'genero'   => 'sometimes|required|string|max:100',
            'artista'  => 'sometimes|required|string|max:255',
        ]);

        $musica->update($validated);

        return response()->json([
            'message' => 'Registro actualizado con éxito',
            'data' => $musica
        ], 200);
    }

    public function EliminarRegistros($id)
    {
        $musica = Musica::find($id);

        if (!$musica) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $musica->delete();

        return response()->json(['message' => 'Registro eliminado correctamente'], 200);
    }
}