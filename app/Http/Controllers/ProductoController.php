<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function index(): JsonResponse
    {
        $productos = Producto::all();
        
        return response()->json([
            'success' => true,
            'data' => $productos,
            'total' => $productos->count(),
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'categoria' => 'nullable|string|max:100',
            'activo' => 'nullable|boolean',
        ]);

        $producto = Producto::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Producto creado exitosamente',
            'data' => $producto,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $producto = Producto::find($id);
        
        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $producto,
        ], 200);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $producto = Producto::find($id);
        
        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }
        
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'sometimes|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'categoria' => 'nullable|string|max:100',
            'activo' => 'nullable|boolean',
        ]);
        
        $producto->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Producto actualizado exitosamente',
            'data' => $producto,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $producto = Producto::find($id);
        
        if (!$producto) {
            return response()->json([
                'success' => false,
                'message' => 'Producto no encontrado',
            ], 404);
        }
        
        $producto->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado exitosamente',
        ], 200);
    }
}