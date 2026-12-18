@extends('layouts.app')
@section('title','Cuentas')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Finanzas</div>
        <h1>Cuentas por cobrar y pagar</h1>
        <p class="muted">Administra saldos y registra abonos.</p>
    </div>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
<section class="panel">
    <div class="panel-header">
        <h2>Cuentas por cobrar</h2>
        <span class="pill pill-info">Clientes</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Venta</th>
                    <th>Cliente</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Saldo</th>
                    <th>Registrar abono</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receivables as $sale)
                    <tr>
                        <td class="font-mono"><strong>{{ $sale->number }}</strong></td>
                        <td>{{ $sale->customer?->name ?? 'Consumidor final' }}</td>
                        <td class="text-right font-mono">S/ {{ number_format($sale->total,2) }}</td>
                        <td class="text-right font-mono"><span class="pill pill-warning">S/ {{ number_format($sale->balance_due,2) }}</span></td>
                        <td>
                            <form class="inline-form" method="post" action="{{ route('accounts.sales.payment',$sale) }}">
                                @csrf
                                <input name="amount" type="number" step="0.01" min="0.01" max="{{ $sale->balance_due }}" placeholder="Importe" required>
                                <select name="method">
                                    <option value="cash">Efectivo</option>
                                    <option value="transfer">Transferencia</option>
                                    <option value="card">Tarjeta</option>
                                </select>
                                <button class="button secondary sm">Abonar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay cuentas por cobrar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $receivables->links() }}
</section>

<section class="panel">
    <div class="panel-header">
        <h2>Cuentas por pagar</h2>
        <span class="pill pill-danger">Proveedores</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Compra</th>
                    <th>Proveedor</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Saldo</th>
                    <th>Registrar pago</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payables as $purchase)
                    <tr>
                        <td class="font-mono"><strong>{{ $purchase->number }}</strong></td>
                        <td>{{ $purchase->supplier->name }}</td>
                        <td class="text-right font-mono">S/ {{ number_format($purchase->total,2) }}</td>
                        <td class="text-right font-mono"><span class="pill pill-danger">S/ {{ number_format($purchase->balance_due,2) }}</span></td>
                        <td>
                            <form class="inline-form" method="post" action="{{ route('accounts.purchases.payment',$purchase) }}">
                                @csrf
                                <input name="amount" type="number" step="0.01" min="0.01" max="{{ $purchase->balance_due }}" placeholder="Importe" required>
                                <select name="method">
                                    <option value="transfer">Transferencia</option>
                                    <option value="cash">Efectivo</option>
                                    <option value="card">Tarjeta</option>
                                </select>
                                <button class="button secondary sm">Registrar pago</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay cuentas por pagar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $payables->links() }}
</section>
@endsection
