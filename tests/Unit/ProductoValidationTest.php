<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductoValidationTest extends TestCase
{
    use RefreshDatabase;
    public function test_validacion_producto_valido()
    {
        $data = [
            'categoria_id' => 1,
            'nombre' => 'Laptop Pro 2025',
            'sku' => 'LP2025-001',
            'precio' => 1299.99,
            'stock' => 10,
            'activo' => true,
        ];

        $rules = [
            'categoria_id' => 'required|integer',
            'nombre' => 'required|string|max:255',
            'sku' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->passes());
    }
}