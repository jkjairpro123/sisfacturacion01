<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Articulo;
use Illuminate\Support\Facades\Storage;

class CompraController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cod_articulo' => 'required|exists:articulo,id',
            'cantidad' => 'required|integer|min:1',
            'fecha_compra' => 'required|date',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'nullable|numeric|min:0',
            'comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        // File Upload
        $path = null;
        if ($request->hasFile('comprobante')) {
            $path = $request->file('comprobante')->store('comprobantes', 'public');
        }

        // Create Purchase Record
        $compra = Compra::create([
            'cod_articulo' => $validated['cod_articulo'],
            'cantidad' => $validated['cantidad'],
            'fecha_compra' => $validated['fecha_compra'],
            'precio_compra' => $validated['precio_compra'],
            'precio_venta' => $validated['precio_venta'] ?? 0,
            'comprobante_path' => $path,
        ]);

        // Update Article Stock and Prices
        $articulo = Articulo::findOrFail($validated['cod_articulo']);
        $articulo->stock += $validated['cantidad'];
        $articulo->precio_costo = $validated['precio_compra'];
        
        if (!empty($validated['precio_venta'])) {
            $articulo->precio_venta = $validated['precio_venta'];
        }
        
        $articulo->save();

        return redirect()->route('articulos.index')->with('success', 'Stock reabastecido y precios actualizados exitosamente.');
    }
}
