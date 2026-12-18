@extends('layouts.app')
@section('title','Auditoría')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Seguridad</div><h1>Auditoría</h1><p class="muted">Historial de cambios realizados en la empresa.</p></div></div>
<form class="search" method="get"><select name="action"><option value="">Todas las acciones</option>@foreach(['created','updated','deleted'] as $action)<option value="{{ $action }}" @selected(request('action') === $action)>{{ ucfirst($action) }}</option>@endforeach</select><button class="button secondary">Filtrar</button></form>
<section class="panel"><table><thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Entidad</th><th>ID</th></tr></thead><tbody>@forelse($logs as $log)<tr><td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $log->user?->name ?? 'Sistema' }}</td><td>{{ ucfirst($log->action) }}</td><td>{{ class_basename($log->auditable_type) }}</td><td>{{ $log->auditable_id }}</td></tr>@empty<tr><td colspan="5" class="muted">No hay eventos registrados.</td></tr>@endforelse</tbody></table>{{ $logs->links() }}</section>
@endsection
