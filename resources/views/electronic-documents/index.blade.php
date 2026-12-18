@extends('layouts.app')
@section('title','Documentos electrónicos')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">Facturación</div>
        <h1>Documentos electrónicos</h1>
        <p class="muted">Consulta el estado de comprobantes y envíos.</p>
    </div>
</div>
@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="error">{{ $errors->first() }}</div>
@endif
<form class="search" method="get">
    <select name="status">
        <option value="">Todos los estados</option>
        @foreach(['pending','sent','accepted','error'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <button class="button secondary">Filtrar</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Comprobante</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                    <th>Proveedor</th>
                    <th>Creado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $document)
                    <tr>
                        <td class="font-mono"><strong>{{ $document->series }}-{{ str_pad($document->correlative,8,'0',STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $document->customer?->name ?? 'Consumidor final' }}</td>
                        <td>
                            <span class="pill {{ $document->status === 'accepted' ? 'pill-success' : ($document->status === 'error' ? 'pill-danger' : ($document->status === 'sent' ? 'pill-info' : 'pill-warning')) }}">
                                {{ ucfirst($document->status) }}
                            </span>
                            @if($document->error_message)
                                <br><small class="muted">{{ $document->error_message }}</small>
                            @endif
                        </td>
                        <td>{{ $document->provider ?: 'Pendiente de configurar' }}</td>
                        <td class="muted">{{ $document->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if(in_array($document->status,['pending','error'],true))
                                <form method="post" action="{{ route('electronic-documents.send',$document) }}">
                                    @csrf
                                    <button class="button secondary sm">Enviar / reintentar</button>
                                </form>
                            @else
                                <span class="muted">Sin acción</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No hay documentos electrónicos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $documents->links() }}
</section>
@endsection
