@extends('layouts.app')
@section('title', 'Ítems de Presupuesto')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Lista de Ítems de Presupuesto</h1>
    <a href="{{ route('presupuesto-items.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold">
        + Crear nuevo ítem
    </a>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="items-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Presupuesto</th>
                <th>Categoría</th>
                <th>Monto Asignado</th>
                <th>Monto Ejecutado</th>
                <th>Acciones</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#items-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('presupuesto-items.index') }}",
            columns: [
                { data: 'id_presupuesto_item', name: 'id_presupuesto_item' },
                { data: 'id_presupuesto', name: 'id_presupuesto' },
                { data: 'id_categoria', name: 'id_categoria' },
                { data: 'monto_asignado', name: 'monto_asignado' },
                { data: 'monto_ejecutado', name: 'monto_ejecutado' },
                {
                    data: 'id_presupuesto_item',
                    name: 'acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        let showUrl = "{{ route('presupuesto-items.show', ':id') }}".replace(':id', data);
                        let editUrl = "{{ route('presupuesto-items.edit', ':id') }}".replace(':id', data);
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
            if (!confirm('¿Estás seguro de eliminar este ítem?')) return;
            let id = $(this).data('id');
            let url = "{{ route('presupuesto-items.destroy', ':id') }}".replace(':id', id);
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    alert(response.success);
                    $('#items-table').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endpush