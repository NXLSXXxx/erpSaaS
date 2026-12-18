@extends('layouts.app')
@section('title','Mis empresas')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Cuenta</div><h1>{{ auth()->user()->is_platform_admin ? 'Empresas de la plataforma' : 'Mis empresas' }}</h1><p class="muted">{{ auth()->user()->is_platform_admin ? 'Administra los espacios empresariales del sistema.' : 'Consulta los espacios empresariales asociados a tu usuario.' }}</p></div>@if(auth()->user()->is_platform_admin)<a class="button" href="{{ route('companies.create') }}">+ Nueva empresa</a>@endif</div>
<section class="panel"><table><thead><tr><th>EMPRESA</th><th>RUC</th><th>MONEDA</th><th>ESTADO</th></tr></thead><tbody>@forelse($companies as $company)<tr><td>{{ $company->name }}</td><td>{{ $company->tax_id ?? '—' }}</td><td>{{ $company->currency }}</td><td>{{ $company->id == session('company_id') ? 'Activa' : 'Disponible' }}</td></tr>@empty<tr><td colspan="4" class="muted">No tienes empresas asociadas.</td></tr>@endforelse</tbody></table></section>
@endsection
