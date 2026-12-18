@extends('layouts.app')
@section('title','Devoluciones')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Ventas</div><h1>Devoluciones</h1><p class="muted">Historial de productos devueltos.</p></div><a class="button" href="{{ route('returns.create') }}">+ Nueva devolución</a></div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<section class="panel"><table><thead><tr><th>Número</th><th>Venta</th><th>Motivo</th><th>Total</th><th>Fecha</th><th>Comprobante</th></tr></thead><tbody>@forelse($returns as $return)<tr><td>{{ $return->number }}</td><td>{{ $return->sale->number }}</td><td>{{ $return->reason ?: '—' }}</td><td>S/ {{ number_format($return->total,2) }}</td><td>{{ $return->returned_at->format('d/m/Y H:i') }}</td><td>@if(auth()->user()->hasPlanFeature('electronic'))<form method="post" action="{{ route('returns.electronic-document',$return->id) }}" class="inline-form">@csrf<button class="button secondary sm">Emitir nota de crédito</button></form>@else<span class="muted">No incluido</span>@endif</td></tr>@empty<tr><td colspan="6" class="muted">No hay devoluciones registradas.</td></tr>@endforelse</tbody></table>{{ $returns->links() }}</section>
@endsection
