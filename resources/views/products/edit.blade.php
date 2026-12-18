@extends('layouts.app')
@section('title', 'Editar producto')
@section('content')<div class="toolbar"><div><div class="eyebrow">Inventario</div><h1>Editar producto</h1></div><a href="{{ route('products.index') }}">Volver</a></div>@include('products.form', ['action' => route('products.update', $product), 'method' => 'PUT'])<form method="post" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Desactivar producto?')" style="margin-top:12px">@csrf @method('DELETE')<button class="danger">Desactivar producto</button></form>@endsection
