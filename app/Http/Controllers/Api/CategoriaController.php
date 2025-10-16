<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Consultar todos los registros que existen en la tabla categorias
        return Categoria::query()
        ->withCount('productos')
        ->orderBy('id','desc')
        ->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validar la data que nos envía el cliente}
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion'=> 'nullable|string',
            'activa'=> 'boolean',
        ]);

        //Agregar o crear registro como tal en la BD
        $categoria = Categoria::create($data);

        //Devolver una respuesta al cliente
        return response()->json($categoria, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $categoria = Categoria::with('productos')->findOrFail($id);
        return response()->json($categoria, Response::HTTP_OK);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $categoria = \App\Models\Categoria::findOrFail($id);

    $data = $request->validate([
        'nombre' => 'sometimes|required|string|max:255|unique:categorias,nombre,' . $categoria->id,
        'descripcion' => 'nullable|string|max:500',
        'activa' => 'boolean',
        ]);

        $categoria->update($data);
        return response()->json($categoria->fresh(), \Illuminate\Http\Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        //$categoria = delete();
        //return response()->json(null, Response::HTTP_NO_CONTENT);
        $categoria = \App\Models\Categoria::findOrFail($id);
        $categoria->delete(); // 👈 este es el método correcto de Eloquent

        return response()->json(null, \Illuminate\Http\Response::HTTP_NO_CONTENT);

    }
}
