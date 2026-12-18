@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Inventario</div>
        <h1>Productos</h1>
        <p class="muted">Catálogo de productos de tu empresa</p>
    </div>
    <a class="button" href="{{ route('products.create') }}">+ Nuevo producto</a>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
<form class="search" method="get">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o SKU">
    <button class="button secondary">Buscar</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>SKU</th>
                    <th>Categoría</th>
                    <th class="text-right">Precio venta</th>
                    <th>Estado</th>
                    <th class="text-right">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td class="font-mono">{{ $product->sku }}</td>
                        <td>{{ $product->category?->name ?? '—' }}</td>
                        <td class="text-right font-mono"><strong>S/ {{ number_format($product->sale_price, 2) }}</strong></td>
                        <td>
                            <span class="pill {{ $product->active ? 'pill-success' : 'pill-neutral' }}">
                                {{ $product->active ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td class="text-right"><a class="button secondary sm" href="{{ route('products.edit', $product) }}">Editar</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links() }}</div>
</section>
@endsection
