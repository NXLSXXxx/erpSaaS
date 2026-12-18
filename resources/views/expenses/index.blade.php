@extends('layouts.app')
@section('title','Gastos')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Finanzas</div><h1>Gastos operativos</h1><p class="muted">Controla salidas y gastos del negocio.</p></div><a class="button" href="{{ route('expenses.create') }}">+ Registrar gasto</a></div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<section class="panel"><table><thead><tr><th>Fecha</th><th>Categoría</th><th>Descripción</th><th>Método</th><th>Importe</th></tr></thead><tbody>@forelse($expenses as $expense)<tr><td>{{ $expense->expense_date->format('d/m/Y') }}</td><td>{{ $expense->category }}</td><td>{{ $expense->description }}</td><td>{{ ucfirst($expense->payment_method) }}</td><td>S/ {{ number_format($expense->amount,2) }}</td></tr>@empty<tr><td colspan="5" class="muted">No hay gastos registrados.</td></tr>@endforelse</tbody></table>{{ $expenses->links() }}</section>
@endsection
