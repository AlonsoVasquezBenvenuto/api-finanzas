@extends('layouts.app')
@section('title', 'Cuentas')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Lista de Cuentas</h1>
    <a href="{{ route('cuentas.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold">
        + Crear nueva cuenta
    </a>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="cuentas-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Moneda</th>
                <th>Saldo Actual</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#cuentas-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('cuentas.index') }}",
            columns: [
                { data: 'id_cuenta', name: 'id_cuenta' },
                { data: 'id_usuario', name: 'id_usuario' },
                { data: 'nombre', name: 'nombre' },
                { data: 'tipo', name: 'tipo' },
                { data: 'moneda', name: 'moneda' },
                { data: 'saldo_actual', name: 'saldo_actual' },
                { data: 'estado', name: 'estado' },
                {
                    data: 'id_cuenta',
                    name: 'acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        let showUrl = "{{ route('cuentas.show', ':id') }}".replace(':id', data);
                        let editUrl = "{{ route('cuentas.edit', ':id') }}".replace(':id', data);
                        return `
                            <a href="${showUrl}" class="px-2 py-1 bg-sky-600 hover:bg-sky-500 text-white rounded text-xs">Ver</a>
                            <a href="${editUrl}" class="px-2 py-1 bg-amber-600 hover:bg-amber-500 text-white rounded text-xs">Editar</a>
                            <button class="px-2 py-1 bg-rose-600 hover:bg-rose-500 text-white rounded text-xs btn-delete" data-id="${data}">Eliminar</button>
                        `;
                    }
                }
            ]
        });

        $(document).on('click', '.btn-delete', function() {
            if (!confirm('¿Estás seguro de eliminar esta cuenta?')) return;
            let id = $(this).data('id');
            let url = "{{ route('cuentas.destroy', ':id') }}".replace(':id', id);
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    alert(response.success);
                    $('#cuentas-table').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endpush