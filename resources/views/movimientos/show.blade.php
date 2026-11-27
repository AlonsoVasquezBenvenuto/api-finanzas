@extends('layouts.app')
@section('title', 'Detalle de Movimiento')
@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Movimiento #{{ $movimiento->id_movimiento }}</h1>
        <div class="space-x-2">
            <a href="{{ route('movimientos.edit', $movimiento->id_movimiento) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('movimientos.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm">Volver</a>
        </div>
    </div>
    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Tipo</dt><dd class="font-semibold">{{ $movimiento->tipo }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Monto</dt><dd class="text-emerald-400 font-bold">${{ number_format($movimiento->monto, 2) }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Usuario</dt><dd>{{ $movimiento->usuario->nombre ?? $movimiento->id_usuario }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Cuenta Origen</dt><dd>{{ $movimiento->cuenta->nombre ?? $movimiento->id_cuenta }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Categoría</dt><dd>{{ $movimiento->categoria->nombre ?? 'N/A' }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Fecha</dt><dd>{{ $movimiento->fecha }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Estado / Visibilidad</dt><dd>{{ $movimiento->estado }} / {{ $movimiento->visibilidad }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Descripción</dt><dd>{{ $movimiento->descripcion ?? 'Sin descripción' }}</dd></div>
    </dl>
</div>
@endsection