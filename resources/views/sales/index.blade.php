@extends('layouts.app')
@section('title','Historial de ventas')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Ventas</div>
        <h1>Historial de ventas</h1>
        <p class="muted">Consulta las operaciones registradas.</p>
    </div>
    <a class="button" href="{{ route('sales.create') }}">+ Nueva venta</a>
</div>
<form class="search" method="get">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar número de venta">
    <input type="date" name="date" value="{{ request('date') }}">
    <button class="button secondary">Filtrar</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Pago</th>
                    <th class="text-right">Total</th>
                    <th>Fecha</th>
                    <th>Comprobante</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td class="font-mono"><strong>{{ $sale->number }}</strong></td>
                        <td>{{ $sale->customer?->name ?? 'Consumidor final' }}</td>
                        <td><span class="pill pill-success">{{ ucfirst($sale->status) }}</span></td>
                        <td>
                            <span class="pill {{ $sale->payment_status === 'paid' ? 'pill-success' : ($sale->payment_status === 'partial' ? 'pill-warning' : 'pill-danger') }}">
                                {{ ucfirst($sale->payment_status) }}
                            </span>
                        </td>
                        <td class="text-right font-mono"><strong>S/ {{ number_format($sale->total,2) }}</strong></td>
                        <td class="muted">{{ $sale->sold_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if(! auth()->user()->hasPlanFeature('electronic'))
                                <span class="muted">No incluido</span>
                            @elseif($sale->electronicDocuments->isNotEmpty())
                                <a href="{{ route('electronic-documents.index') }}">Ver documento</a>
                            @else
                                @php($isInvoice = $sale->customer && (strtoupper((string) $sale->customer->document_type) === 'RUC' || preg_match('/^\d{11}$/', (string) $sale->customer->document_number)))
                                <form method="post" action="{{ route('electronic-documents.queue', $sale) }}" class="inline-form">
                                    @csrf
                                    <button class="button secondary sm">Emitir {{ $isInvoice ? 'factura' : 'boleta' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No hay ventas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $sales->links() }}</div>
</section>
@endsection
