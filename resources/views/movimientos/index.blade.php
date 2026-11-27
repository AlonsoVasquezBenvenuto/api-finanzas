@extends('layouts.app')
@section('title', 'Movimientos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Lista de Movimientos</h1>
    <a href="{{ route('movimientos.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold">
        + Crear nuevo movimiento
    </a>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="movimientos-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Cuenta</th>
                <th>Fecha</th>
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
        $('#movimientos-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('movimientos.index') }}",
            columns: [
                { data: 'id_movimiento', name: 'id_movimiento' },
                { data: 'tipo', name: 'tipo' },
                { data: 'monto', name: 'monto' },
                { data: 'id_cuenta', name: 'id_cuenta' },
                { data: 'fecha', name: 'fecha' },
                { data: 'estado', name: 'estado' },
                {
                    data: 'id_movimiento',
                    name: 'acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        let showUrl = "{{ route('movimientos.show', ':id') }}".replace(':id', data);
                        let editUrl = "{{ route('movimientos.edit', ':id') }}".replace(':id', data);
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
            if (!confirm('¿Estás seguro de eliminar este movimiento?')) return;
            let id = $(this).data('id');
            let url = "{{ route('movimientos.destroy', ':id') }}".replace(':id', id);
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    alert(response.success);
                    $('#movimientos-table').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endpush