@extends('layouts.app')
@section('title', 'Detalle de Reporte')

@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Detalle de Reporte #{{ $reporte->id_reporte_guardado }}</h1>
        <div class="space-x-2">
            <a href="{{ route('reportes.edit', $reporte->id_reporte_guardado) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('reportes.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm">Volver</a>
        </div>
    </div>
    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between"><dt class="text-slate-400">ID</dt><dd class="font-semibold">{{ $reporte->id_reporte_guardado }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Nombre</dt><dd class="font-semibold">{{ $reporte->nombre }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Usuario</dt><dd>{{ $reporte->usuario->nombre ?? $reporte->id_usuario }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Tipo</dt><dd>{{ $reporte->tipo }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Visibilidad</dt><dd>{{ $reporte->visibilidad }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Parámetros</dt><dd class="font-mono text-xs text-slate-300">{{ $reporte->parametros }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Fecha Creación</dt><dd>{{ $reporte->created_at }}</dd></div>
    </dl>
</div>
@endsection