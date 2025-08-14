<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        return view("productos.index", compact("productos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("productos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate_data = $request->validate([
            "nombre" => "required|string|max:45",
            "descripcion" => "nullable|string",
            "precio" => "required|numeric"
        ]);

        Producto::create($validate_data);
        return redirect()->route("productos.index")->with("success", "Producto creado exitosamente");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        return view("productos.edit", compact("producto"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $validate_data = $request->validate([
            "nombre" => "required|string|max:45",
            "descripcion" => "nullable|string",
            "precio" => "required|numeric"
        ]);

        $producto->update($validate_data);
        return redirect()->route("productos.index")
            ->with("success", "Profucto editado exitosamente");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route("productos.index")
            ->with("success", "Producto eliminado");
    }
}
