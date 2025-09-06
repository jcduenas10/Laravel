<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        // Últimas ventas (más recientes primero)
        $ventas = Venta::with('producto')
            ->orderByDesc('fecha')
            ->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        // Para el select con info visible de stock
        $productos = Producto::where('activo', true)->orderBy('nombre')->get(['codigo','nombre','cantidad','precio']);
        return view('ventas.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'producto_id'      => 'required|exists:productos,codigo',
            'cantidad_vendida' => 'required|integer|min:1',
        ]);

        // Transacción: validar stock, crear venta y descontar inventario
        DB::transaction(function () use ($data) {
            $producto = Producto::lockForUpdate()->findOrFail($data['producto_id']);

            if ($data['cantidad_vendida'] > $producto->cantidad) {
                abort(422, 'No hay stock suficiente.');
            }
            if (!$producto->activo) {
                abort(422, 'El producto está deshabilitado y no se puede vender.');
            }


            $precio = $producto->precio;
            $total  = $precio * $data['cantidad_vendida'];

            Venta::create([
                'producto_id'      => $producto->codigo,
                'cantidad_vendida' => $data['cantidad_vendida'],
                'precio_unitario'  => $precio,
                'total'            => $total,
                'fecha'            => now(), // TIMESTAMP
            ]);

            // Descuenta inventario
            $producto->decrement('cantidad', $data['cantidad_vendida']);
        });

        return redirect()->route('ventas.index')->with('ok','Venta registrada.');
    }
}
