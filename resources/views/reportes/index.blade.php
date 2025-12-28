@extends('layouts.app')

@section('title', 'Reportes y Estadísticas')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-graph-up-arrow me-2" style="color: #166866;"></i>Reportes y Estadísticas</h2>
    </div>

    <!-- Sección Ventas -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted mb-4">Evolución de Ventas (Últimos 6 Meses)</h5>
                    <canvas id="chartVentas"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle p-3 bg-info bg-opacity-10 text-info me-3">
                            <i class="bi bi-cash-coin fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0">Ventas</h5>
                    </div>
                    <p class="card-text text-muted small">Genera reportes detallados de ingresos por periodo, analizando el desempeño mensual y diario.</p>
                    <button class="btn btn-outline-info w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalReporteVenta">
                        Generar Reporte Completo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Artículos -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted mb-4">Top 5 Artículos Más Vendidos</h5>
                    <canvas id="chartArticulos"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle p-3 bg-warning bg-opacity-10 text-warning me-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0">Artículos</h5>
                    </div>
                    <p class="card-text text-muted small">Analiza rotación de inventario, stock bajo y valoración de mercancía.</p>
                    <button class="btn btn-outline-warning w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalReporteArticulo">
                        Generar Reporte de Stock
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Clientes -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted mb-4">Mejores Clientes (Por Monto Comprado)</h5>
                    <canvas id="chartClientes"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle p-3 bg-primary bg-opacity-10 text-primary me-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0">Clientes</h5>
                    </div>
                    <p class="card-text text-muted small">Identifica a tus clientes VIP y analiza patrones de compra.</p>
                    <button class="btn btn-outline-primary w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalReporteCliente">
                        Generar Reporte Clientes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección Proveedores -->
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted mb-4">Proveedores con Mayor Catálogo</h5>
                    <canvas id="chartProveedores"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm border-start border-4 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle p-3 bg-success bg-opacity-10 text-success me-3">
                            <i class="bi bi-truck fs-4"></i>
                        </div>
                        <h5 class="card-title mb-0">Proveedores</h5>
                    </div>
                    <p class="card-text text-muted small">Distribución de productos por proveedor y análisis de abastecimiento.</p>
                    <button class="btn btn-outline-success w-100 mt-3" data-bs-toggle="modal" data-bs-target="#modalReporteProveedor">
                        Generar Reporte Proveedores
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modales -->
@include('reportes.modales.cliente')
@include('reportes.modales.proveedor')
@include('reportes.modales.articulo')
@include('reportes.modales.venta')

@endsection

@push('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ---------------- VENTAS CHART (Line) ----------------
    const ctxVentas = document.getElementById('chartVentas').getContext('2d');
    new Chart(ctxVentas, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartVentas['labels']) !!},
            datasets: [{
                label: 'Ventas (S/.)',
                data: {!! json_encode($chartVentas['data']) !!},
                borderColor: '#0dcaf0', // border-info color
                backgroundColor: 'rgba(13, 202, 240, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: { responsive: true }
    });

    // ---------------- ARTICULOS CHART (Bar) ----------------
    const ctxArticulos = document.getElementById('chartArticulos').getContext('2d');
    new Chart(ctxArticulos, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartArticulos['labels']) !!},
            datasets: [{
                label: 'Unidades Vendidas',
                data: {!! json_encode($chartArticulos['data']) !!},
                backgroundColor: '#ffc107' // warning
            }]
        },
        options: { 
            responsive: true,
            indexAxis: 'y' // Horizontal bar
        }
    });

    // ---------------- CLIENTES CHART (Bar/Pie) ----------------
    const ctxClientes = document.getElementById('chartClientes').getContext('2d');
    new Chart(ctxClientes, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartClientes['labels']) !!},
            datasets: [{
                label: 'Total Comprado (S/.)',
                data: {!! json_encode($chartClientes['data']) !!},
                backgroundColor: '#0d6efd' // primary
            }]
        },
        options: { responsive: true }
    });

    // ---------------- PROVEEDORES CHART (Doughnut) ----------------
    const ctxProveedores = document.getElementById('chartProveedores').getContext('2d');
    new Chart(ctxProveedores, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($chartProveedores['labels']) !!},
            datasets: [{
                label: 'Cantidad Artículos',
                data: {!! json_encode($chartProveedores['data']) !!},
                backgroundColor: [
                    '#198754', '#20c997', '#0dcaf0', '#ffc107', '#dc3545'
                ]
            }]
        },
        options: { 
            responsive: true,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });

    // --- Logic for Modals (Existing) ---
    const periodoSelects = document.querySelectorAll('.periodo-select');
    periodoSelects.forEach(select => {
        select.addEventListener('change', function() {
            const modal = this.closest('.modal');
            const selected = this.value;
            modal.querySelectorAll('.input-periodo').forEach(el => {
                el.classList.add('d-none');
                el.querySelectorAll('input, select').forEach(i => i.disabled = true);
            });
            const activeInput = modal.querySelector(`.input-${selected}`);
            if(activeInput) {
                activeInput.classList.remove('d-none');
                activeInput.querySelectorAll('input, select').forEach(i => i.disabled = false);
            }
        });
        select.dispatchEvent(new Event('change'));
    });
});
</script>
@endpush
