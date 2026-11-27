@extends('layouts.app')
@section('title', 'Historial de Estados')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Historial de Estados</h1>
    <p class="text-slate-400 text-sm">Trazabilidad automática de cambios de estado.</p>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="historials-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Entidad</th>
                <th>ID Entidad</th>
                <th>Estado Anterior</th>
                <th>Estado Nuevo</th>
                <th>Fecha</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#historials-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('historials.index') }}",
            columns: [
                { data: 'id_historial_estado', name: 'id_historial_estado' },
                { data: 'id_usuario', name: 'id_usuario' },
                { data: 'entidad_tipo', name: 'entidad_tipo' },
                { data: 'entidad_id', name: 'entidad_id' },
                { data: 'estado_anterior', name: 'estado_anterior' },
                { data: 'estado_nuevo', name: 'estado_nuevo' },
                { data: 'created_at', name: 'created_at' }
            ]
        });
    });
</script>
@endpush