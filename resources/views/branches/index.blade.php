@extends('layouts.app')
@section('title','Sucursales')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Administración</div><h1>Sucursales</h1><p class="muted">Gestiona los locales y sus almacenes.</p></div><a class="button" href="{{ route('branches.create') }}">+ Nueva sucursal</a></div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<section class="panel"><table><thead><tr><th>Nombre</th><th>Código</th><th>Dirección</th><th>Almacenes</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($branches as $branch)<tr><td>{{ $branch->name }}</td><td>{{ $branch->code }}</td><td>{{ $branch->address ?: '—' }}</td><td>{{ $branch->warehouses_count }}</td><td>{{ $branch->active ? 'Activa' : 'Inactiva' }}</td><td><a href="{{ route('branches.edit',$branch) }}">Editar</a></td></tr>@empty<tr><td colspan="6" class="muted">No hay sucursales.</td></tr>@endforelse</tbody></table></section>
@endsection
