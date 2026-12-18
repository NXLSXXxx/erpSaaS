@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Resumen de negocio</div>
        <h1>{{ $company->name }}</h1>
        <p class="muted">Indicadores del mes actual</p>
    </div>
    <div class="toolbar-actions">
        @if(auth()->user()->hasPermission('sales.create'))
            <a class="button secondary" href="{{ route('sales.create') }}">+ Nueva venta</a>
        @endif
        <a class="button" href="{{ route('reports.index') }}">Ver reportes</a>
    </div>
</div>

<section class="cards">
    <div class="card card-emerald">
        <div class="card-header">
            <div class="label">Ventas del mes</div>
            <div class="card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            </div>
        </div>
        <div class="value">S/ {{ number_format($summary['sales_total'], 2) }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="label">Número de ventas</div>
            <div class="card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
            </div>
        </div>
        <div class="value">{{ $summary['sales_count'] }}</div>
    </div>

    <div class="card card-amber">
        <div class="card-header">
            <div class="label">Compras del mes</div>
            <div class="card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            </div>
        </div>
        <div class="value">S/ {{ number_format($summary['purchases_total'], 2) }}</div>
    </div>

    <div class="card card-rose">
        <div class="card-header">
            <div class="label">Por pagar</div>
            <div class="card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
        </div>
        <div class="value">S/ {{ number_format($summary['payables_total'], 2) }}</div>
    </div>
</section>

<div class="grid">
    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Productos más vendidos</h2>
            <a href="{{ route('products.index') }}" class="button secondary sm">Ver catálogo</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary['top_products'] as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td><span class="pill pill-info">{{ number_format($product->quantity, 0) }} und.</span></td>
                            <td class="text-right font-mono"><strong>S/ {{ number_format($product->total, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted">Aún no hay ventas este mes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Estado del inventario</h2>
            <a href="{{ route('inventory-alerts.index') }}" class="button secondary sm">Ver alertas</a>
        </div>
        <div style="display:grid;gap:14px">
            <div style="background:var(--bg-subtle);border:1px solid var(--border-color);border-radius:12px;padding:16px;display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div class="muted" style="font-size:12px;margin:0">Catálogo activo</div>
                    <strong style="font-size:22px">{{ $summary['products_count'] }}</strong> <span class="muted">productos activos</span>
                </div>
                <span class="pill pill-success">Operativo</span>
            </div>

            <div style="background:var(--warning-soft);border:1px solid var(--warning-border);border-radius:12px;padding:16px;display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-size:12px;color:var(--warning);font-weight:700">Reposición pendiente</div>
                    <span class="pill pill-warning" style="margin-top:6px">{{ $summary['low_stock_count'] }} con stock bajo</span>
                </div>
                <a href="{{ route('inventory-alerts.index') }}" class="button secondary sm">Revisar</a>
            </div>

            <p class="muted" style="margin:0">Revisa las alertas antes de generar nuevas compras.</p>
        </div>
    </section>
</div>
@endsection
