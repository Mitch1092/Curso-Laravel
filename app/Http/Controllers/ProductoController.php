<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\Producto;
use App\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto()::all();
        return response()->json($productos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        try{
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
        ]);
        $producto =Producto::create($request->all());
        return response()->json(['Producto: ' => $producto,201 => ' creado correctamente']);
        }catch(\Exception $e){
            return response() -> json (['error' => 'Error al crear producto', 'message' => $e-> getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::find($id);
        if ($producto){
            return response()->json($producto);
        }else {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try{
            $producto = Producto::find($id);
            if (!$producto){
                return response()->json(['error'=>'Producto no encontrado'], 404);
            }
            $request->validate([
                'nombre' => 'string|max:255',
                'descripcion' => 'string|nullable',
                'precio' => 'numeric',
            ]);
            $request->update($request->all());
            return response()->json([
                'mensaje: ' => 'Producto actualizado correctamente'
            ],201);
        }catch(\Exception $e){
            return response() -> json (['error' => 'Error al actualizar producto', 'message' => $e-> getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try{
            $producto = Producto::find($id);
            if (!$producto){
                return response()->json(['error'=>'Producto no encontrado'], 404);
            }
            
            $producto->delete();
            return response()->json([
                'mensaje: ' => 'Producto eliminado correctamente'

            ],201);
        }catch(\Exception $e){
            return response() -> json (['error' => 'Error al eliminar producto', 'message' => $e-> getMessage()], 500);
        }
    }
}
