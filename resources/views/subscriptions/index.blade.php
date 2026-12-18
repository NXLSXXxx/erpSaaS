@extends('layouts.app')
@section('title','Suscripciones')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Plataforma</div>
        <h1>Suscripciones</h1>
        <p class="muted">Revisa solicitudes y activa el plan de cada empresa.</p>
    </div>
</div>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>EMPRESA</th>
                    <th>PLAN</th>
                    <th class="text-right">PRECIO</th>
                    <th>ESTADO</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $subscription)
                    <tr>
                        <td><strong>{{ $subscription->company->name }}</strong></td>
                        <td><span class="pill pill-info">{{ $subscription->plan->name }}</span></td>
                        <td class="text-right font-mono">S/ {{ number_format($subscription->plan->monthly_price,2) }}</td>
                        <td>
                            <span class="pill {{ $subscription->status === 'active' ? 'pill-success' : ($subscription->status === 'pending' ? 'pill-warning' : 'pill-danger') }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </td>
                        <td>
                            <form class="inline-form" method="post" action="{{ route('subscriptions.update',$subscription) }}">
                                @csrf
                                @method('PUT')
                                <select name="status">
                                    <option value="pending" @selected($subscription->status==='pending')>Pendiente</option>
                                    <option value="active" @selected($subscription->status==='active')>Activa</option>
                                    <option value="trialing" @selected($subscription->status==='trialing')>Prueba</option>
                                    <option value="past_due" @selected($subscription->status==='past_due')>Vencida</option>
                                    <option value="canceled" @selected($subscription->status==='canceled')>Cancelada</option>
                                </select>
                                <button class="button secondary sm">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">No hay suscripciones.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $subscriptions->links() }}
</section>
@endsection
