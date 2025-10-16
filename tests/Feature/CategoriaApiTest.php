<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_creacion_categoria_via_api()
    {
        $response = $this->postJson('/api/guardar-todas-categorias', [
            'nombre' => 'Electrónica',
            'descripcion' => 'Dispositivos y gadgets',
            'activa' => true,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre' => 'Electrónica']);
    }

    public function test_listado_categorias_via_api()
    {
        Categoria::factory()->count(3)->create();

        $response = $this->getJson('/api/consultar-todas-categorias');

        $response->assertStatus(200)
         ->assertJsonCount(3, 'data');
    }

    public function test_mostrar_categoria_via_api()
    {
        $categoria = Categoria::factory()->create([
            'nombre' => 'Hogar',
        ]);

        $response = $this->getJson("/api/consultar-una-categoria/{$categoria->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Hogar']);
    }

    public function test_actualizacion_categoria_via_api()
    {
        $categoria = Categoria::factory()->create([
            'nombre' => 'Hogar',
        ]);

        $response = $this->putJson("/api/actualizar-todas-categorias/{$categoria->id}", [
            'nombre' => 'Hogar y Decoración',
        ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nombre' => 'Hogar y Decoración']);
    }

    public function test_eliminacion_categoria_via_api()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->deleteJson("/api/eliminar-todas-categorias/{$categoria->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('categorias', ['id' => $categoria->id]);
    }
}