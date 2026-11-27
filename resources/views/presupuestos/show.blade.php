@extends('layouts.app')
@section('title', 'Detalle de Presupuesto')
@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Presupuesto #{{ $presupuesto->id_presupuesto }}</h1>
        <div class="space-x-2">
            <a href="{{ route('presupuestos.edit', $presupuesto->id_presupuesto) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('presupuestos.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm">Volver</a>
        </div>
    </div>
    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Nombre</dt><dd class="font-semibold">{{ $presupuesto->nombre }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Usuario</dt><dd>{{ $presupuesto->usuario->nombre ?? $presupuesto->id_usuario }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Monto Total</dt><dd class="text-emerald-400 font-bold">${{ number_format($presupuesto->monto_total, 2) }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Vigencia</dt><dd>{{ $presupuesto->fecha_inicio }} al {{ $presupuesto->fecha_fin }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Estado / Visibilidad</dt><dd>{{ $presupuesto->estado }} / {{ $presupuesto->visibilidad }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Descripción</dt><dd>{{ $presupuesto->descripcion ?? 'Sin descripción' }}</dd></div>
    </dl>
</div>
@endsection