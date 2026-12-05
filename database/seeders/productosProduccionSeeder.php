<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class productosProduccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path('json-produccion/productos_202608040016.json');

        if (!File::exists($path)) {
            $this->command->warn('No se encontró el archivo JSON de productos.');
            return;
        }

        $payload = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);

        foreach ($payload['productos'] ?? [] as $producto) {
            Producto::withTrashed()->updateOrCreate(
                ['id' => $producto['id']],
                [
                    'id' => $producto['id'],
                    'nombre' => $producto['nombre'],
                    'descripcion' => $producto['descripcion'],
                    'precio_venta' => (float) ($producto['precio_venta'] ?? 0),
                    'stock_actual' => (int) ($producto['stock_actual'] ?? 0),
                    'stock_minimo' => (int) ($producto['stock_minimo'] ?? 0),
                    'activo' => (bool) ($producto['activo'] ?? 1),
                    'categoria_id' => $producto['categoria_id'],
                    'imagen_url' => $producto['imagen_url'] ?? null,
                    'created_at' => $producto['created_at'] ?? null,
                    'updated_at' => $producto['updated_at'] ?? null,
                    'deleted_at' => $producto['deleted_at'] ?? null,
                ]
            );
        }
    }
}
