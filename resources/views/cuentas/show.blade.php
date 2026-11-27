@extends('layouts.app')
@section('title', 'Detalle de Cuenta')
@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-indigo-400">Detalle de Cuenta #{{ $cuenta->id_cuenta }}</h1>
        <div class="space-x-2">
            <a href="{{ route('cuentas.edit', $cuenta->id_cuenta) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 rounded-lg text-sm font-semibold">Editar</a>
            <a href="{{ route('cuentas.index') }}" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 rounded-lg text-sm">Volver</a>
        </div>
    </div>
    <dl class="divide-y divide-slate-700 text-sm">
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Propietario</dt><dd>{{ $cuenta->usuario->nombre ?? $cuenta->id_usuario }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Nombre</dt><dd class="font-semibold">{{ $cuenta->nombre }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Tipo / Moneda</dt><dd>{{ $cuenta->tipo }} ({{ $cuenta->moneda }})</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Saldo Inicial</dt><dd>${{ number_format($cuenta->saldo_inicial, 2) }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Saldo Actual</dt><dd class="text-emerald-400 font-bold">${{ number_format($cuenta->saldo_actual, 2) }}</dd></div>
        <div class="py-3 flex justify-between"><dt class="text-slate-400">Visibilidad / Estado</dt><dd>{{ $cuenta->visibilidad }} / {{ $cuenta->estado }}</dd></div>
    </dl>
</div>
@endsection