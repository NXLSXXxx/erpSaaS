@extends('layouts.app')
@section('title', 'Nuevo producto')
@section('content')<div class="toolbar"><div><div class="eyebrow">Inventario</div><h1>Nuevo producto</h1></div><a href="{{ route('products.index') }}">Volver</a></div>@include('products.form', ['product' => null, 'action' => route('products.store'), 'method' => 'POST'])@endsection
