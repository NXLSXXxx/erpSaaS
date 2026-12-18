@extends('layouts.app')
@section('title','Nueva compra')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Compras</div>
        <h1>Recibir compra</h1>
        <p class="muted">Agrega varios productos y actualiza existencias.</p>
    </div>
    <a class="button secondary" href="{{ route('purchases.index') }}">Historial de compras</a>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
<form class="panel" method="post" action="{{ route('purchases.store') }}">
    @csrf
    <div class="form-grid">
        <div>
            <label>Almacén</label>
            <select name="warehouse_id" required>
                @foreach($warehouses as $warehouse)
                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Proveedor</label>
            <select name="supplier_id" required>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="panel-header" style="margin-top:22px">
        <h2>Productos recibidos</h2>
        <button type="button" class="button secondary sm" id="add-line">+ Agregar producto</button>
    </div>

    <div id="lines" style="margin:14px 0">
        <div class="line form-grid line-item">
            <div>
                <label>Producto</label>
                <select name="product_id[]" required>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Cantidad</label>
                <input name="quantity[]" type="number" step="0.001" min="0.001" value="1" required>
            </div>
            <div>
                <label>Costo unitario (S/)</label>
                <input name="unit_cost[]" type="number" step="0.01" min="0" required>
            </div>
            <div>
                <button type="button" class="danger remove-line">Quitar</button>
            </div>
        </div>
    </div>

    <div class="summary-banner">
        <div>
            <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase">Total estimado de compra</div>
            <div class="muted" style="font-size:12.5px">Calculado a partir de las cantidades y costos ingresados</div>
        </div>
        <div class="total-amount" id="purchase-total">S/ 0.00</div>
    </div>

    <div class="form-grid" style="margin-top:18px">
        <div>
            <label>Forma de pago</label>
            <select name="payment_method">
                <option value="credit">Crédito</option>
                <option value="cash">Efectivo</option>
                <option value="transfer">Transferencia</option>
            </select>
        </div>
        <div>
            <label>Importe pagado (S/)</label>
            <input name="payment_amount" type="number" step="0.01" min="0" value="0" required>
        </div>
        <div class="full">
            <button class="button">Recibir compra</button>
        </div>
    </div>
</form>
<script>
const line = document.querySelector('.line');
const totalEl = document.getElementById('purchase-total');

function updatePurchaseTotal() {
    let sum = 0;
    document.querySelectorAll('.line').forEach(row => {
        const qty = parseFloat(row.querySelector('[name="quantity[]"]').value) || 0;
        const cost = parseFloat(row.querySelector('[name="unit_cost[]"]').value) || 0;
        sum += qty * cost;
    });
    totalEl.textContent = 'S/ ' + sum.toFixed(2);
}

document.getElementById('add-line').onclick = () => {
    const clone = line.cloneNode(true);
    clone.querySelectorAll('input').forEach(i => i.value = i.name.startsWith('quantity') ? '1' : '0');
    document.getElementById('lines').appendChild(clone);
    bind(clone);
    updatePurchaseTotal();
};

function bind(el) {
    el.querySelector('.remove-line').onclick = () => {
        if (document.querySelectorAll('.line').length > 1) {
            el.remove();
            updatePurchaseTotal();
        }
    };
    el.querySelectorAll('input').forEach(inp => inp.addEventListener('input', updatePurchaseTotal));
}

bind(line);
updatePurchaseTotal();
</script>
@endsection
