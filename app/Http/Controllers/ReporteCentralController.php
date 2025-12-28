<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factura;
use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Proveedor;
use Illuminate\Support\Facades\DB;

class ReporteCentralController extends Controller
{
    public function index()
    {
        // 1. Estadísticas de Ventas (Últimos 6 meses)
        $dbDriver = DB::connection()->getDriverName();
        $dateFormat = $dbDriver === 'sqlite' ? 'strftime("%Y-%m", fecha_emision)' : 'DATE_FORMAT(fecha_emision, "%Y-%m")';

        $ventasMes = DB::table('factura')
            ->select(DB::raw("$dateFormat as mes"), DB::raw('sum(total_factura) as total'))
            ->where('estado', '!=', 'anulado')
            ->where('fecha_emision', '>=', now()->subMonths(6))
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $chartVentas = [
            'labels' => $ventasMes->pluck('mes')->toArray(),
            'data' => $ventasMes->pluck('total')->toArray()
        ];

        // 2. Artículos más vendidos (Top 5)
        $topArticulos = DB::table('detalle_factura')
            ->join('articulo', 'detalle_factura.cod_articulo', '=', 'articulo.id')
            ->select('articulo.descripcion', DB::raw('sum(detalle_factura.cantidad) as total_vendido'))
            ->groupBy('articulo.id', 'articulo.descripcion')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        $chartArticulos = [
            'labels' => $topArticulos->pluck('descripcion')->toArray(),
            'data' => $topArticulos->pluck('total_vendido')->toArray()
        ];

        // 3. Mejores Clientes (Top 5 por monto)
        $topClientes = DB::table('factura')
            ->join('cliente', 'factura.cod_cliente', '=', 'cliente.id')
            ->select('cliente.nombre', 'cliente.apellido', DB::raw('sum(factura.total_factura) as total_comprado'))
            ->groupBy('cliente.id', 'cliente.nombre', 'cliente.apellido')
            ->orderByDesc('total_comprado')
            ->limit(5)
            ->get();

        $chartClientes = [
            'labels' => $topClientes->map(fn($c) => $c->nombre . ' ' . $c->apellido)->toArray(),
            'data' => $topClientes->pluck('total_comprado')->toArray()
        ];

        // 4. Proveedores con más artículos (Top 5)
        $topProveedores = DB::table('articulo')
            ->join('proveedor', 'articulo.cod_proveedor', '=', 'proveedor.id')
            ->select('proveedor.nombre', DB::raw('count(articulo.id) as articulos_count'))
            ->groupBy('proveedor.id', 'proveedor.nombre')
            ->orderByDesc('articulos_count')
            ->limit(5)
            ->get();

        $chartProveedores = [
            'labels' => $topProveedores->pluck('nombre')->toArray(),
            'data' => $topProveedores->pluck('articulos_count')->toArray()
        ];

        return view('reportes.index', compact('chartVentas', 'chartArticulos', 'chartClientes', 'chartProveedores'));
    }
}
