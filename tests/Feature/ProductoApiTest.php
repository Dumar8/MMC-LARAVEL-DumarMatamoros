<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_creacion_producto_via_api()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->postJson('/api/guardar-todos-productos', [
            'categoria_id' => $categoria->id,
            'nombre' => 'Tablet X',
            'sku' => 'TBX-2025',
            'precio' => 499.99,
            'stock' => 30,
            'activo' => true,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre' => 'Tablet X']);
    }

    public function test_listado_productos_via_api()
    {
        Producto::factory()->count(3)->create();

        $response = $this->getJson('/api/consultar-todos-productos');

$response->assertStatus(200)
         ->assertJsonCount(3, 'data'); //Contar dentro de "data"
    }

    public function test_mostrar_producto_via_api()
    {
        $producto = Producto::factory()->create([
            'nombre' => 'Laptop Gamer',
        ]);

        $response = $this->getJson("/api/consultar-un-producto/{$producto->id}");

$response->assertStatus(200)
         ->assertJsonPath('nombre', 'Laptop Gamer'); //Busca el campo exacto
    }

    public function test_actualizacion_producto_via_api()
    {
        $producto = Producto::factory()->create([
            'nombre' => 'Laptop Básica',
        ]);

        $response = $this->putJson("/api/actualizar-todos-productos/{$producto->id}", [
            'nombre' => 'Laptop Avanzada',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Laptop Avanzada']);
    }

    public function test_eliminacion_producto_via_api()
    {
        $producto = Producto::factory()->create();

        $response = $this->deleteJson("/api/eliminar-todos-productos/{$producto->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }
}