@extends('layouts.app')
@section('title', 'Editar Reporte')

@section('content')
<div class="max-w-2xl mx-auto bg-slate-800/60 border border-slate-700 rounded-xl p-6">
    <h1 class="text-2xl font-bold text-indigo-400 mb-6">Editar Reporte #{{ $reporte->id_reporte_guardado }}</h1>

    <form action="{{ route('reportes.update', $reporte->id_reporte_guardado) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Usuario</label>
            <select name="id_usuario" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white">
                @foreach($usuarios as $u)
                    <option value="{{ $u->id_usuario }}" {{ old('id_usuario', $reporte->id_usuario) == $u->id_usuario ? 'selected' : '' }}>
                        {{ $u->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Nombre del Reporte</label>
            <input type="text" name="nombre" value="{{ old('nombre', $reporte->nombre) }}" required
                   class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Tipo de Reporte</label>
            <select name="tipo" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white">
                <option value="FLUJO_CAJA" {{ old('tipo', $reporte->tipo) == 'FLUJO_CAJA' ? 'selected' : '' }}>FLUJO_CAJA</option>
                <option value="GASTOS_CATEGORIA" {{ old('tipo', $reporte->tipo) == 'GASTOS_CATEGORIA' ? 'selected' : '' }}>GASTOS_CATEGORIA</option>
                <option value="PRESUPUESTO_VS_REAL" {{ old('tipo', $reporte->tipo) == 'PRESUPUESTO_VS_REAL' ? 'selected' : '' }}>PRESUPUESTO_VS_REAL</option>
                <option value="GENERAL" {{ old('tipo', $reporte->tipo) == 'GENERAL' ? 'selected' : '' }}>GENERAL</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Parámetros (JSON o filtros)</label>
            <textarea name="parametros" rows="3" required
                      class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono text-sm">{{ old('parametros', $reporte->parametros) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-300 mb-1">Visibilidad</label>
            <select name="visibilidad" required class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white">
                <option value="PRIVADO" {{ old('visibilidad', $reporte->visibilidad) == 'PRIVADO' ? 'selected' : '' }}>PRIVADO</option>
                <option value="PUBLICO" {{ old('visibilidad', $reporte->visibilidad) == 'PUBLICO' ? 'selected' : '' }}>PUBLICO</option>
            </select>
        </div>

        <div class="flex items-center space-x-3 pt-4">
            <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-lg text-sm font-semibold">
                Actualizar Reporte
            </button>
            <a href="{{ route('reportes.index') }}" class="px-5 py-2 bg-slate-700 hover:bg-slate-600 text-slate-200 rounded-lg text-sm">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection