<?php

namespace App\Http\Controllers\Api;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;

class ProductoController extends Controller
{
    /**
     * Mostrar todos los productos con su categoría.
     */
    public function index()
    {
        return Producto::with('categoria')
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    /**
     * Guardar un nuevo producto.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'sku' => 'required|string|max:100|unique:productos,sku',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ]);

        $producto = Producto::create($data);

        return response()->json($producto, Response::HTTP_CREATED);
    }

    /**
     * Mostrar un producto específico con su categoría.
     */
    public function show($id){
        $producto = \App\Models\Producto::with('categoria')->findOrFail($id);
        return response()->json($producto, Response::HTTP_OK);
    }

    /**
     * Actualizar un producto específico.
     */
    public function update(Request $request, $id)
    {
        $producto = \App\Models\Producto::findOrFail($id);

        $data = $request->validate([
        'categoria_id' => 'sometimes|exists:categorias,id',
        'nombre' => 'sometimes|required|string|max:255|unique:productos,nombre,' . $producto->id,
        'sku' => 'sometimes|required|string|max:100|unique:productos,sku,' . $producto->id,
        'precio' => 'sometimes|required|numeric|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'activo' => 'boolean',
        ]);

        $producto->update($data);

        return response()->json($producto->fresh()->load('categoria'), 200);
    }

    /**
     * Eliminar un producto.
     */
    public function destroy($id)
    {
        $producto = \App\Models\Producto::findOrFail($id);
        $producto->delete();

        return response()->json(null, \Illuminate\Http\Response::HTTP_NO_CONTENT);
    }
}