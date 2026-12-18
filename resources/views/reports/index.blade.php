@extends('layouts.app')
@section('title','Reportes')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Análisis</div>
        <h1>Reportes</h1>
        <p class="muted">Resumen del {{ $from->format('d/m/Y') }} al {{ $to->format('d/m/Y') }}</p>
    </div>
    <div class="toolbar-actions">
        <a class="button secondary sm" href="{{ route('reports.export',['type'=>'sales','from'=>$from->format('Y-m-d'),'to'=>$to->format('Y-m-d')]) }}">Exportar ventas</a>
        <a class="button secondary sm" href="{{ route('reports.export',['type'=>'purchases','from'=>$from->format('Y-m-d'),'to'=>$to->format('Y-m-d')]) }}">Exportar compras</a>
        <a class="button secondary sm" href="{{ route('reports.export',['type'=>'expenses','from'=>$from->format('Y-m-d'),'to'=>$to->format('Y-m-d')]) }}">Exportar gastos</a>
    </div>
</div>

<form class="panel search" method="get" style="padding:16px 20px">
    <div>
        <label style="display:block;font-size:12px;font-weight:700;color:var(--text-secondary);margin-bottom:4px">Desde</label>
        <input type="date" name="from" value="{{ $from->format('Y-m-d') }}">
    </div>
    <div>
        <label style="display:block;font-size:12px;font-weight:700;color:var(--text-secondary);margin-bottom:4px">Hasta</label>
        <input type="date" name="to" value="{{ $to->format('Y-m-d') }}">
    </div>
    <button class="button" style="align-self:end">Actualizar</button>
</form>

<section class="cards">
    <div class="card card-emerald">
        <div class="card-header">
            <div class="label">Ventas</div>
            <span class="pill pill-success">{{ $salesCount }} operaciones</span>
        </div>
        <div class="value">S/ {{ number_format($salesTotal,2) }}</div>
    </div>
    <div class="card card-amber">
        <div class="card-header">
            <div class="label">Compras</div>
        </div>
        <div class="value">S/ {{ number_format($purchasesTotal,2) }}</div>
    </div>
    <div class="card card-rose">
        <div class="card-header">
            <div class="label">Cuentas por pagar</div>
        </div>
        <div class="value">S/ {{ number_format($payablesTotal,2) }}</div>
    </div>
</section>

<div class="grid-2">
    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Rentabilidad e impuestos</h2>
            <span class="pill pill-info">IGV & Margen</span>
        </div>
        <table>
            <tbody>
                <tr>
                    <td>Utilidad bruta estimada</td>
                    <td class="text-right font-mono">S/ {{ number_format($financial['gross_profit'],2) }}</td>
                </tr>
                <tr>
                    <td>Margen bruto</td>
                    <td class="text-right font-mono">{{ number_format($financial['gross_margin_pct'],2) }}%</td>
                </tr>
                <tr>
                    <td>Impuesto de ventas</td>
                    <td class="text-right font-mono">S/ {{ number_format($financial['sales_tax'],2) }}</td>
                </tr>
                <tr>
                    <td>Impuesto de compras</td>
                    <td class="text-right font-mono">S/ {{ number_format($financial['purchase_tax'],2) }}</td>
                </tr>
                <tr>
                    <td><strong>Saldo tributario estimado</strong></td>
                    <td class="text-right font-mono"><strong>S/ {{ number_format($financial['tax_balance'],2) }}</strong></td>
                </tr>
            </tbody>
        </table>
        <p class="muted" style="font-size:12px;margin-top:12px">Estimación operativa; debe validarse con contabilidad antes de presentar declaraciones.</p>
    </section>

    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Flujo de caja</h2>
            <span class="pill pill-success">Tesorería</span>
        </div>
        <table>
            <tbody>
                <tr>
                    <td>Entradas</td>
                    <td class="text-right font-mono" style="color:var(--success)">+ S/ {{ number_format($financial['cash_in'],2) }}</td>
                </tr>
                <tr>
                    <td>Salidas</td>
                    <td class="text-right font-mono" style="color:var(--danger)">- S/ {{ number_format($financial['cash_out'],2) }}</td>
                </tr>
                <tr>
                    <td><strong>Flujo neto</strong></td>
                    <td class="text-right font-mono"><strong>S/ {{ number_format($financial['net_cash'],2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </section>
</div>

<section class="panel">
    <div class="panel-header">
        <h2>Productos más vendidos</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Unidades</th>
                    <th class="text-right">Importe</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topProducts as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td><span class="pill pill-info">{{ number_format($product->quantity,0) }}</span></td>
                        <td class="text-right font-mono"><strong>S/ {{ number_format($product->total,2) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">No hay ventas en el período.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
