@extends('layouts.app')
@section('title', 'Categorías')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Lista de Categorías</h1>
    <a href="{{ route('categorias.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold">
        + Crear nueva categoría
    </a>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="categorias-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Visibilidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#categorias-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('categorias.index') }}",
            columns: [
                { data: 'id_categoria', name: 'id_categoria' },
                { data: 'nombre', name: 'nombre' },
                { data: 'tipo', name: 'tipo' },
                { data: 'visibilidad', name: 'visibilidad' },
                {
                    data: 'id_categoria',
                    name: 'acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        let showUrl = "{{ route('categorias.show', ':id') }}".replace(':id', data);
                        let editUrl = "{{ route('categorias.edit', ':id') }}".replace(':id', data);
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
            if (!confirm('¿Estás seguro de eliminar esta categoría?')) return;
            let id = $(this).data('id');
            let url = "{{ route('categorias.destroy', ':id') }}".replace(':id', id);
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    alert(response.success);
                    $('#categorias-table').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endpush