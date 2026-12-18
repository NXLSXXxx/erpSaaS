@extends('layouts.app')
@section('title','Almacenes')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Inventario</div><h1>Almacenes</h1><p class="muted">Gestiona existencias por local y sucursal.</p></div><a class="button" href="{{ route('warehouses.create') }}">+ Nuevo almacén</a></div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<section class="panel"><table><thead><tr><th>Nombre</th><th>Código</th><th>Sucursal</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($warehouses as $warehouse)<tr><td>{{ $warehouse->name }}</td><td>{{ $warehouse->code }}</td><td>{{ $warehouse->branch?->name ?? 'Sin sucursal' }}</td><td>{{ $warehouse->active ? 'Activo' : 'Inactivo' }}</td><td><a href="{{ route('warehouses.edit',$warehouse) }}">Editar</a></td></tr>@empty<tr><td colspan="5" class="muted">No hay almacenes registrados.</td></tr>@endforelse</tbody></table></section>
@endsection
