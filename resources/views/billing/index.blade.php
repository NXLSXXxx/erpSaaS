@extends('layouts.app')
@section('title','Mi suscripción')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Cuenta</div>
        <h1>Mi suscripción</h1>
        <p class="muted">Administra el plan de {{ $company->name }}.</p>
    </div>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
@if($subscription)
    <section class="panel" style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="eyebrow" style="margin-bottom:4px">Suscripción activa</div>
            <h2 style="margin-bottom:4px">Plan actual: {{ $subscription->plan->name }}</h2>
            <p class="muted" style="margin:0">{{ $subscription->plan->description }}</p>
        </div>
        <div style="text-align:right">
            <div class="font-mono" style="font-size:22px;font-weight:800;color:var(--primary)">S/ {{ number_format($subscription->plan->monthly_price,2) }} <small style="font-size:13px;color:var(--text-muted);font-weight:600">/ mes</small></div>
            <span class="pill {{ $subscription->status === 'active' ? 'pill-success' : 'pill-warning' }}" style="margin-top:6px">
                Estado: {{ ucfirst($subscription->status) }}
            </span>
        </div>
    </section>
@endif
<div class="grid-3">
    @foreach($plans as $plan)
        <section class="panel" style="display:flex;flex-direction:column;justify-content:space-between;margin-bottom:0">
            <div>
                <div class="panel-header">
                    <h2>{{ $plan->name }}</h2>
                    @if($subscription && $subscription->plan_id === $plan->id)
                        <span class="pill pill-info">Actual</span>
                    @endif
                </div>
                <p style="font-size:26px;font-weight:800;margin:8px 0;color:var(--text-main)">
                    S/ {{ number_format($plan->monthly_price,2) }} <span class="muted" style="font-size:13px;font-weight:600">/ mes</span>
                </p>
                <p class="muted" style="margin-bottom:14px">{{ $plan->description }}</p>
                <ul style="padding-left:18px;margin:0 0 16px;color:var(--text-secondary);font-size:13.5px;display:grid;gap:6px">
                    @foreach($plan->features ?? [] as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="muted" style="font-size:12.5px;margin-bottom:14px;padding-top:12px;border-top:1px solid var(--border-subtle)">
                    {{ $plan->max_users ?? 'Ilimitados' }} usuarios · {{ $plan->max_branches >= 999 ? 'Ilimitadas' : $plan->max_branches }} sucursales
                </p>
                <form method="post" action="{{ route('billing.checkout') }}">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    <button class="button" style="width:100%">Elegir plan</button>
                </form>
            </div>
        </section>
    @endforeach
</div>
@endsection
