@extends('layouts.app')
@section('title', 'Usuarios')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-indigo-400">Lista de Usuarios</h1>
    <a href="{{ route('usuarios.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold">
        + Crear nuevo usuario
    </a>
</div>

<div class="bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <table id="usuarios-table" class="display w-full text-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Rol</th>
                <th>Nombre</th>
                <th>Email</th>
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
        $('#usuarios-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('usuarios.index') }}",
            columns: [
                { data: 'id_usuario', name: 'id_usuario' },
                { data: 'rol_id', name: 'rol_id' },
                { data: 'nombre', name: 'nombre' },
                { data: 'email', name: 'email' },
                { data: 'estado', name: 'estado' },
                {
                    data: 'id_usuario',
                    name: 'acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        let showUrl = "{{ route('usuarios.show', ':id') }}".replace(':id', data);
                        let editUrl = "{{ route('usuarios.edit', ':id') }}".replace(':id', data);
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
            if (!confirm('¿Estás seguro de eliminar este usuario?')) return;
            let id = $(this).data('id');
            let url = "{{ route('usuarios.destroy', ':id') }}".replace(':id', id);
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    alert(response.success);
                    $('#usuarios-table').DataTable().ajax.reload();
                }
            });
        });
    });
</script>
@endpush