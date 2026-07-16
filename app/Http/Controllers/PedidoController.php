<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = Pedido::with(['productos', 'user'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($pedidos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'direccion' => 'required|string',
        ]);

        $total = 0;
        $productosData = [];

        foreach ($request->productos as $item) {
            $producto = Producto::findOrFail($item['id']);

            if ($producto->stock < $item['cantidad']) {
                return response()->json([
                    'message' => "Stock insuficiente para {$producto->nombre}"
                ], 422);
            }

            $subtotal = $producto->precio * $item['cantidad'];
            $total += $subtotal;

            $productosData[$item['id']] = [
                'cantidad' => $item['cantidad'],
                'precio' => $producto->precio
            ];

            $producto->decrement('stock', $item['cantidad']);
        }

        $pedido = Pedido::create([
            'user_id' => $request->user()->id,
            'total' => $total,
            'direccion' => $request->direccion,
            'estado' => 'pendiente'
        ]);

        $pedido->productos()->attach($productosData);

        return response()->json($pedido->load('productos'), 201);
    }

    public function show(Request $request, Pedido $pedido)
    {
        if ($pedido->user_id !== $request->user()->id) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        return response()->json($pedido->load('productos'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado'
        ]);

        $pedido->update(['estado' => $request->estado]);
        return response()->json($pedido);
    }
}