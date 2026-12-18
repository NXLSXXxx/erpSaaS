@extends('layouts.app')
@section('title','Caja')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Operación</div><h1>Caja</h1><p class="muted">Controla la apertura y cierre de tu jornada.</p></div></div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
@if($open)
    <section class="panel">
        <h2>Caja abierta</h2>
        <p>Abierta el {{ $open->opened_at->format('d/m/Y H:i') }} con S/ {{ number_format($open->opening_amount, 2) }}.</p>
        <p class="muted">El saldo esperado se calculará con las ventas y movimientos registrados.</p>
        <form method="post" action="{{ route('cash.close', $open) }}" class="form-grid">
            @csrf
            <div><label>Monto de cierre</label><input name="closing_amount" type="number" step="0.01" min="0" required></div>
            <div style="align-self:end"><button class="button">Cerrar caja</button></div>
        </form>
    </section>
@else
    <section class="panel">
        <h2>Abrir caja</h2>
        <form method="post" action="{{ route('cash.open') }}" class="form-grid">
            @csrf
            <div><label>Almacén</label><select name="warehouse_id" required>@foreach($warehouses as $warehouse)<option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>@endforeach</select></div>
            <div><label>Monto inicial</label><input name="opening_amount" type="number" step="0.01" min="0" value="0" required></div>
            <div class="full"><button class="button">Abrir caja</button></div>
        </form>
    </section>
@endif
@endsection
