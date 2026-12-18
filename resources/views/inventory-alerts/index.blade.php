@extends('layouts.app')
@section('title','Alertas de inventario')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Inventario</div>
        <h1>Alertas de inventario</h1>
        <p class="muted">Revisa existencias críticas y vencimientos próximos.</p>
    </div>
    <a class="button secondary" href="{{ route('purchases.create') }}">+ Generar compra</a>
</div>
<section class="panel">
    <div class="panel-header">
        <h2>Stock bajo</h2>
        <span class="pill pill-warning">{{ count($lowStock) }} alerta(s)</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Almacén</th>
                    <th class="text-right">Stock actual</th>
                    <th class="text-right">Mínimo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lowStock as $item)
                    <tr>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td class="font-mono">{{ $item->sku }}</td>
                        <td>{{ $item->warehouse_name }}</td>
                        <td class="text-right font-mono"><span class="pill pill-danger">{{ number_format($item->quantity,3) }}</span></td>
                        <td class="text-right font-mono">{{ number_format($item->min_stock,3) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay productos con stock bajo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<section class="panel">
    <div class="panel-header">
        <h2>Próximos vencimientos</h2>
        <span class="pill pill-info">Próximos 30 días</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Lote</th>
                    <th>Almacén</th>
                    <th>Vence</th>
                    <th class="text-right">Cantidad</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expiring as $item)
                    <tr>
                        <td><strong>{{ $item->product->name }}</strong></td>
                        <td class="font-mono">{{ $item->lot_number ?: '—' }}</td>
                        <td>{{ $item->warehouse->name }}</td>
                        <td><span class="pill pill-warning">{{ $item->expires_at->format('d/m/Y') }}</span></td>
                        <td class="text-right font-mono">{{ number_format($item->quantity,3) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay vencimientos en los próximos 30 días.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
