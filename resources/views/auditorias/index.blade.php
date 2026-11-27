@extends('layouts.app')
@section('title', 'Auditorías')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Registro de Auditorías</h1>
    <p class="text-slate-400 text-sm">Bitácora de solo lectura del sistema.</p>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="auditorias-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Evento</th>
                <th>Entidad</th>
                <th>ID Entidad</th>
                <th>Fecha</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#auditorias-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('auditorias.index') }}",
            columns: [
                { data: 'id_auditoria', name: 'id_auditoria' },
                { data: 'id_usuario', name: 'id_usuario' },
                { data: 'evento', name: 'evento' },
                { data: 'entidad_tipo', name: 'entidad_tipo' },
                { data: 'entidad_id', name: 'entidad_id' },
                { data: 'created_at', name: 'created_at' }
            ]
        });
    });
</script>
@endpush