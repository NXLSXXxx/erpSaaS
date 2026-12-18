@extends('layouts.app')
@section('title','Leads')
@section('content')
<div class="toolbar">
    <div>
        <div class="eyebrow">CRM / Web</div>
        <h1>Solicitudes recibidas</h1>
        <p class="muted">Consultas que llegaron desde la web de TRAMADO.</p>
    </div>
</div>
@if(session('success'))<div class="success">{{ session('success') }}</div>@endif
<form class="search">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, correo o teléfono">
    <select name="status">
        <option value="">Todos los estados</option>
        @foreach(['new' => 'Nuevo', 'contacted' => 'Contactado', 'qualified' => 'Calificado', 'won' => 'Ganado', 'lost' => 'Descartado'] as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="button secondary">Filtrar</button>
</form>
<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Contacto</th><th>Servicio</th><th>Mensaje</th><th>Recibido</th><th>Estado</th></tr></thead>
            <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td><strong>{{ $lead->name }}</strong><br><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>@if($lead->phone)<br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $lead->phone) }}" class="muted">{{ $lead->phone }}</a>@endif</td>
                    <td>{{ $lead->service ?: 'Sin especificar' }}@if($lead->project_type)<br><span class="muted">{{ $lead->project_type }}</span>@endif</td>
                    <td style="max-width:260px">{{ $lead->message ?: 'Sin mensaje adicional' }}</td>
                    <td class="muted">{{ $lead->created_at?->format('d/m/Y H:i') }}</td>
                    <td>
                        <form method="post" action="{{ route('leads.status', $lead) }}" class="inline-form">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()">
                                @foreach(['new' => 'Nuevo', 'contacted' => 'Contactado', 'qualified' => 'Calificado', 'won' => 'Ganado', 'lost' => 'Descartado'] as $value => $label)
                                    <option value="{{ $value }}" @selected($lead->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Todavía no hay solicitudes recibidas desde la web.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $leads->links() }}
</section>
@endsection
