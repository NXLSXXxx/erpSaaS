@extends('layouts.app')
@section('title','Roles y permisos')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Administración</div><h1>Roles y permisos</h1><p class="muted">Define qué puede hacer cada usuario dentro de la empresa.</p></div><a href="{{ route('company-users.index') }}">Volver a usuarios</a></div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
<section class="panel">
    <h2>Nuevo rol</h2>
    <form class="form-grid" method="post" action="{{ route('roles.store') }}">
        @csrf
        <div><label>Nombre</label><input name="name" placeholder="Ej. Vendedor" required></div>
        <div><label>Descripción</label><input name="description" placeholder="Responsabilidades del rol"></div>
        @foreach($permissions as $module => $items)
            <div><strong>{{ ucfirst($module) }}</strong>@foreach($items as $permission)<label style="display:block;margin-top:6px;font-weight:400"><input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}"> {{ $permission->name }}</label>@endforeach</div>
        @endforeach
        <div class="full"><button class="button">Crear rol</button></div>
    </form>
</section>
@foreach($roles as $role)
<section class="panel">
    <div class="panel-header"><h2>{{ $role->name }}</h2><span class="muted">{{ $role->description }}</span></div>
    <form class="form-grid" method="post" action="{{ route('roles.update', $role) }}">
        @csrf @method('PUT')
        <div><label>Nombre</label><input name="name" value="{{ $role->name }}" required></div>
        <div><label>Descripción</label><input name="description" value="{{ $role->description }}"></div>
        @foreach($permissions as $module => $items)
            <div><strong>{{ ucfirst($module) }}</strong>@foreach($items as $permission)<label style="display:block;margin-top:6px;font-weight:400"><input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" @checked($role->permissions->contains('id',$permission->id))> {{ $permission->name }}</label>@endforeach</div>
        @endforeach
        <div class="full"><button class="button secondary">Guardar permisos</button></div>
    </form>
    <form method="post" action="{{ route('roles.destroy', $role) }}" style="margin-top:10px">@csrf @method('DELETE')<button class="danger" onclick="return confirm('¿Eliminar este rol?')">Eliminar rol</button></form>
</section>
@endforeach
@endsection
