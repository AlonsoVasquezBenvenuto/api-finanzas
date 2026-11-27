@extends('layouts.app')
@section('title', 'Detalle de Usuario')
@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Detalle del Usuario #{{ $usuario->id_usuario }}</h1>
        <div class="space-x-2">
            <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('usuarios.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm">Volver</a>
        </div>
    </div>
    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Nombre</dt><dd class="font-semibold">{{ $usuario->nombre }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Email</dt><dd>{{ $usuario->email }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Rol</dt><dd>{{ $usuario->rol->nombre ?? $usuario->rol_id }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Estado</dt><dd>{{ $usuario->estado }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Creado</dt><dd>{{ $usuario->created_at }}</dd></div>
    </dl>
</div>
@endsection