@extends('layouts.app')
@section('title','Historial de compras')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Compras</div>
        <h1>Historial de compras</h1>
        <p class="muted">Consulta recepciones y cuentas por pagar.</p>
    </div>
    <a class="button" href="{{ route('purchases.create') }}">+ Nueva compra</a>
</div>
<form class="search" method="get">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar número de compra">
    <input type="date" name="date" value="{{ request('date') }}">
    <button class="button secondary">Filtrar</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Proveedor</th>
                    <th>Estado</th>
                    <th>Pago</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Saldo</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td class="font-mono"><strong>{{ $purchase->number }}</strong></td>
                        <td>{{ $purchase->supplier->name }}</td>
                        <td><span class="pill pill-info">{{ ucfirst($purchase->status) }}</span></td>
                        <td>
                            <span class="pill {{ $purchase->payment_status === 'paid' ? 'pill-success' : ($purchase->payment_status === 'partial' ? 'pill-warning' : 'pill-danger') }}">
                                {{ ucfirst($purchase->payment_status) }}
                            </span>
                        </td>
                        <td class="text-right font-mono"><strong>S/ {{ number_format($purchase->total,2) }}</strong></td>
                        <td class="text-right font-mono">S/ {{ number_format($purchase->balance_due,2) }}</td>
                        <td class="muted">{{ $purchase->received_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No hay compras registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $purchases->links() }}</div>
</section>
@endsection
