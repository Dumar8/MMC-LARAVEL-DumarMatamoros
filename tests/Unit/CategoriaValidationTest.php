<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoriaValidationTest extends TestCase
{
    use RefreshDatabase;
    public function test_validacion_categoria_valida()
    {
        $data = [
            'nombre' => 'Electrónica',
            'descripcion' => 'Dispositivos y gadgets',
            'activa' => true,
        ];

        $rules = [
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:500',
            'activa' => 'boolean',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->passes());
    }

    public function test_validacion_categoria_invalida_sin_nombre()
    {
        $data = [
            'descripcion' => 'Sin nombre',
            'activa' => true,
        ];

        $rules = [
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:500',
            'activa' => 'boolean',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('nombre', $validator->errors()->toArray());
    }
}