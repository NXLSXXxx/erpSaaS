@extends('layouts.app')
@section('title','Conciliación bancaria')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Finanzas</div>
        <h1>Conciliación bancaria</h1>
        <p class="muted">Registra movimientos y relaciónalos con caja.</p>
    </div>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif

<div class="grid">
    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Registrar movimiento bancario</h2>
        </div>
        <form class="form-grid" method="post" action="{{ route('bank-transactions.store') }}">
            @csrf
            <div><label>Banco</label><input name="bank_name" placeholder="Ej. BCP, BBVA, Interbank" required></div>
            <div><label>Cuenta</label><input name="account_number" placeholder="N° de cuenta / CCI"></div>
            <div><label>Fecha</label><input type="date" name="transaction_date" value="{{ now()->format('Y-m-d') }}" required></div>
            <div><label>Referencia</label><input name="reference" placeholder="N° operación"></div>
            <div><label>Ingreso (S/)</label><input name="income" type="number" step="0.01" min="0" value="0"></div>
            <div><label>Egreso (S/)</label><input name="expense" type="number" step="0.01" min="0" value="0"></div>
            <div class="full"><label>Descripción</label><input name="description" placeholder="Concepto o glosa del movimiento"></div>
            <div class="full"><button class="button">Guardar movimiento</button></div>
        </form>
    </section>

    <section class="panel" style="margin-bottom:0">
        <div class="panel-header">
            <h2>Importar CSV</h2>
            <span class="pill pill-info">Carga masiva</span>
        </div>
        <p class="muted" style="margin-bottom:16px">Columnas obligatorias: <code>bank_name, transaction_date, income, expense</code>. Opcionales: <code>account_number, reference, description</code>.</p>
        <form class="form-grid" method="post" action="{{ route('bank-transactions.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="full">
                <label>Archivo de extracto bancario (.csv o .txt)</label>
                <input type="file" name="file" accept=".csv,.txt" required>
            </div>
            <div class="full">
                <button class="button secondary">Importar movimientos</button>
            </div>
        </form>
    </section>
</div>

<section class="panel">
    <div class="panel-header">
        <h2>Movimientos bancarios</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Banco</th>
                    <th>Referencia</th>
                    <th class="text-right">Importe</th>
                    <th>Estado</th>
                    <th>Conciliar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->transaction_date->format('d/m/Y') }}</td>
                        <td><strong>{{ $transaction->bank_name }}</strong></td>
                        <td class="font-mono">{{ $transaction->reference ?: '—' }}</td>
                        <td class="text-right font-mono"><strong>S/ {{ number_format($transaction->income - $transaction->expense,2) }}</strong></td>
                        <td>
                            <span class="pill {{ $transaction->reconciled ? 'pill-success' : 'pill-warning' }}">
                                {{ $transaction->reconciled ? 'Conciliado' : 'Pendiente' }}
                            </span>
                        </td>
                        <td>
                            @if(!$transaction->reconciled)
                                <form class="inline-form" method="post" action="{{ route('bank-transactions.reconcile',$transaction) }}">
                                    @csrf
                                    <select name="cash_movement_id" required>
                                        <option value="">Movimiento de caja</option>
                                        @foreach($unreconciledCash as $movement)
                                            <option value="{{ $movement->id }}">{{ $movement->occurred_at->format('d/m H:i') }} · {{ $movement->type }} · S/ {{ number_format($movement->amount,2) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="button secondary sm">Conciliar</button>
                                </form>
                            @else
                                <span class="muted">Listo</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No hay movimientos bancarios.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $transactions->links() }}
</section>
@endsection
