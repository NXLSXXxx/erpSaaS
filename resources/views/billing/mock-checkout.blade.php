@extends('layouts.app')
@section('title','Pago de prueba')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Simulador local</div>
        <h1>Confirmar pago</h1>
        <p class="muted">Esta pantalla no realiza ningún cobro real.</p>
    </div>
</div>
<section class="panel" style="max-width:560px">
    <div class="panel-header">
        <h2>{{ $plan->name }}</h2>
        <span class="pill pill-info">Pasarela de prueba</span>
    </div>
    <p class="muted" style="margin-bottom:16px">{{ $plan->description }}</p>
    <div class="summary-banner">
        <div>
            <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase">Importe mensual</div>
            <div class="muted" style="font-size:12.5px">Empresa: {{ $company->name }}</div>
        </div>
        <div class="total-amount">S/ {{ number_format($plan->monthly_price,2) }}</div>
    </div>
    <form method="post" action="{{ route('billing.mock-pay') }}" style="display:flex;gap:10px;margin-top:18px">
        @csrf
        <button class="button">Simular pago aprobado</button>
        <a class="button secondary" href="{{ route('billing.index') }}">Cancelar</a>
    </form>
</section>
@endsection
