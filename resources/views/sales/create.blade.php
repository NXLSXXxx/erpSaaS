@extends('layouts.app')
@section('title','Punto de venta')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Ventas</div>
        <h1>Punto de venta</h1>
        <p class="muted">Agrega uno o varios productos a la venta.</p>
    </div>
    <a class="button secondary" href="{{ route('sales.index') }}">Historial de ventas</a>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
<form class="panel" method="post" action="{{ route('sales.store') }}">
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
            <label>Cliente</label>
            <select name="customer_id">
                <option value="">Consumidor final</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="panel-header" style="margin-top:22px">
        <h2>Detalle de productos</h2>
        <button type="button" class="button secondary sm" id="add-line">+ Agregar producto</button>
    </div>

    <div id="lines" style="margin:14px 0">
        <div class="line form-grid line-item">
            <div>
                <label>Producto</label>
                <select name="product_id[]" required>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->sale_price }}">{{ $product->name }} · S/ {{ number_format($product->sale_price,2) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Cantidad</label>
                <input name="quantity[]" type="number" step="0.001" min="0.001" value="1" required>
            </div>
            <div>
                <label>Precio unitario (S/)</label>
                <input name="unit_price[]" type="number" step="0.01" min="0" value="{{ $products->first()?->sale_price ?? 0 }}" required>
            </div>
            <div>
                <button type="button" class="danger remove-line">Quitar</button>
            </div>
        </div>
    </div>

    <div class="summary-banner">
        <div>
            <div style="font-size:12px;font-weight:700;color:var(--text-muted);text-transform:uppercase">Total estimado de la venta</div>
            <div class="muted" style="font-size:12.5px">Se actualiza automáticamente según cantidades y precios</div>
        </div>
        <div class="total-amount" id="pos-total">S/ 0.00</div>
    </div>

    <div class="form-grid" style="margin-top:18px">
        <div>
            <label>Medio de pago</label>
            <select name="payment_method" id="payment_method">
                <option value="cash">Efectivo</option>
                <option value="card">Tarjeta</option>
                <option value="transfer">Transferencia</option>
                <option value="credit">Crédito</option>
            </select>
        </div>
        <div>
            <label>Importe pagado (S/)</label>
            <input id="payment_amount" name="payment_amount" type="number" step="0.01" min="0" required>
        </div>
        <div class="full">
            <button class="button">Registrar venta</button>
        </div>
    </div>
</form>
<script>
const line = document.querySelector('.line');
const totalEl = document.getElementById('pos-total');
const paymentInput = document.getElementById('payment_amount');
const paymentMethod = document.getElementById('payment_method');

function updatePosTotal() {
    let sum = 0;
    document.querySelectorAll('.line').forEach(row => {
        const qty = parseFloat(row.querySelector('[name="quantity[]"]').value) || 0;
        const price = parseFloat(row.querySelector('[name="unit_price[]"]').value) || 0;
        sum += qty * price;
    });
    totalEl.textContent = 'S/ ' + sum.toFixed(2);
    if (!paymentInput.dataset.touched) {
        paymentInput.value = sum.toFixed(2);
    }
}

paymentInput.addEventListener('input', () => { paymentInput.dataset.touched = '1'; });
paymentMethod.addEventListener('change', () => {
    if (paymentMethod.value === 'credit') {
        paymentInput.value = '0';
        paymentInput.dataset.touched = '1';
    } else {
        delete paymentInput.dataset.touched;
        updatePosTotal();
    }
});

document.getElementById('add-line').onclick = () => {
    const clone = line.cloneNode(true);
    clone.querySelectorAll('input').forEach(i => {
        if (i.name.startsWith('quantity')) i.value = '1';
    });
    const sel = clone.querySelector('select');
    const firstOpt = sel.options[sel.selectedIndex] || sel.options[0];
    clone.querySelector('[name="unit_price[]"]').value = firstOpt ? (firstOpt.dataset.price || '0') : '0';
    document.getElementById('lines').appendChild(clone);
    bind(clone);
    updatePosTotal();
};

function bind(el) {
    el.querySelector('.remove-line').onclick = () => {
        if (document.querySelectorAll('.line').length > 1) {
            el.remove();
            updatePosTotal();
        }
    };
    el.querySelector('select').onchange = e => {
        el.querySelector('[name="unit_price[]"]').value = e.target.selectedOptions[0].dataset.price;
        updatePosTotal();
    };
    el.querySelectorAll('input').forEach(inp => inp.addEventListener('input', updatePosTotal));
}

bind(line);
updatePosTotal();
</script>
@endsection
