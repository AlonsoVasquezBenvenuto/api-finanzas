@extends('layouts.app')
@section('title', 'Detalle de Rol')

@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Detalle del Rol #{{ $rol->rol_id }}</h1>
        <div class="space-x-2">
            <a href="{{ route('roles.edit', $rol->rol_id) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-sm">Volver</a>
        </div>
    </div>

    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between">
            <dt class="text-slate-400">ID</dt>
            <dd class="font-semibold">{{ $rol->rol_id }}</dd>
        </div>
        <div class="py-3 flex justify-between">
            <dt class="text-slate-400">Nombre</dt>
            <dd class="font-semibold">{{ $rol->nombre }}</dd>
        </div>
        <div class="py-3 flex justify-between">
            <dt class="text-slate-400">Descripción</dt>
            <dd>{{ $rol->description }}</dd>
        </div>
        <div class="py-3 flex justify-between">
            <dt class="text-slate-400">Creado</dt>
            <dd>{{ $rol->created_at }}</dd>
        </div>
        <div class="py-3 flex justify-between">
            <dt class="text-slate-400">Última actualización</dt>
            <dd>{{ $rol->updated_at }}</dd>
        </div>
    </dl>
</div>
@endsection