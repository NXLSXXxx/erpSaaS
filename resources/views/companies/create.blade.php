@extends('layouts.app')
@section('title','Nueva empresa')
@section('content')
<div class="toolbar"><div><div class="eyebrow">Cuenta</div><h1>Nueva empresa</h1><p class="muted">Se creará una sucursal y un almacén principal automáticamente.</p></div><a class="button secondary" href="{{ route('companies.index') }}">Volver</a></div>
<section class="panel"><form class="form-grid" method="post" action="{{ route('companies.store') }}">@csrf<div><label>Nombre comercial</label><input name="name" value="{{ old('name') }}" required></div><div><label>Razón social</label><input name="legal_name" value="{{ old('legal_name') }}"></div><div><label>RUC</label><input name="tax_id" value="{{ old('tax_id') }}" maxlength="11"></div><div><label>Correo</label><input type="email" name="email" value="{{ old('email') }}"></div><div><label>Teléfono</label><input name="phone" value="{{ old('phone') }}"></div><div style="align-self:end"><button class="button">Crear empresa</button></div></form></section>
@endsection
