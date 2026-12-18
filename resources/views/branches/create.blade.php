@extends('layouts.app')
@section('title', $branch ? 'Editar sucursal' : 'Nueva sucursal')
@section('content')
<div class="toolbar"><h1>{{ $branch ? 'Editar sucursal' : 'Nueva sucursal' }}</h1><a href="{{ route('branches.index') }}">Volver</a></div>
<form class="panel form-grid" method="post" action="{{ $branch ? route('branches.update',$branch) : route('branches.store') }}">@csrf @if($branch) @method('PUT') @endif @if($errors->any())<div class="error full">{{ $errors->first() }}</div>@endif<div><label>Nombre</label><input name="name" value="{{ old('name',$branch?->name) }}" required></div><div><label>Código</label><input name="code" value="{{ old('code',$branch?->code) }}" required></div><div><label>Dirección</label><input name="address" value="{{ old('address',$branch?->address) }}"></div><div><label>Teléfono</label><input name="phone" value="{{ old('phone',$branch?->phone) }}"></div><div class="full"><label><input type="checkbox" name="is_main" value="1" @checked(old('is_main',$branch?->is_main))> Sucursal principal</label></div><div class="full"><button class="button">Guardar sucursal</button></div></form>
@endsection
