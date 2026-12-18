@extends('layouts.app')
@section('title','Usuarios')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Administración</div>
        <h1>Usuarios y accesos</h1>
        <p class="muted">Administra roles y sucursales por usuario. <a href="{{ route('roles.index') }}">Configurar roles</a></p>
    </div>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
<section class="panel">
    <div class="panel-header">
        <h2>Agregar usuario</h2>
        <p class="muted">Si el correo ya existe, se vinculará ese usuario a esta empresa.</p>
    </div>
    <form class="form-grid" method="post" action="{{ route('company-users.store') }}">
        @csrf
        <div><label>Nombre (solo usuario nuevo)</label><input name="name"></div>
        <div><label>Correo</label><input type="email" name="email" required></div>
        <div><label>Contraseña temporal (solo usuario nuevo)</label><input type="password" name="password" minlength="8"></div>
        <div><label>Rol</label><select name="role_id"><option value="">Sin rol</option>@foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach</select></div>
        <div><label>Sucursal</label><select name="branch_id"><option value="">Todas</option>@foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach</select></div>
        <div style="align-self:end"><button class="button">Crear usuario</button></div>
    </form>
</section>
<section class="panel">
    <div class="panel-header">
        <h2>Usuarios actuales</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Sucursal</th>
                    <th>Estado</th>
                    <th class="text-right">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->email }}</td>
                        <td><span class="pill pill-info">{{ $roles->firstWhere('id',$member->pivot->role_id)?->name ?? ($member->pivot->is_owner ? 'Propietario' : 'Sin rol') }}</span></td>
                        <td>{{ $branches->firstWhere('id',$member->pivot->branch_id)?->name ?? 'Todas' }}</td>
                        <td>
                            <span class="pill {{ $member->pivot->active ? 'pill-success' : 'pill-neutral' }}">
                                {{ $member->pivot->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <form method="post" action="{{ route('company-users.update',$member) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="role_id" value="{{ $member->pivot->role_id }}">
                                <input type="hidden" name="branch_id" value="{{ $member->pivot->branch_id }}">
                                <input type="hidden" name="active" value="{{ $member->pivot->active ? 0 : 1 }}">
                                <button class="button secondary sm">{{ $member->pivot->active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No hay usuarios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
