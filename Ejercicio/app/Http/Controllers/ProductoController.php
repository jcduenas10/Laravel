<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::orderBy('nombre')->paginate(10);
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        return view('productos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo'      => 'required|string|max:50|unique:productos,codigo',
            'nombre'      => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'cantidad'    => 'required|integer|min:0',
            'precio'      => 'required|numeric|min:0',
        ]);
        Producto::create($data);
        return redirect()->route('productos.index')->with('ok','Producto creado.');
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'cantidad'    => 'required|integer|min:0',
            'precio'      => 'required|numeric|min:0',
        ]);
        $producto->update($data);
        return redirect()->route('productos.index')->with('ok','Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();
        return back()->with('ok','Producto eliminado.');
    }
}
