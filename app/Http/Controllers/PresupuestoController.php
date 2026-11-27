<?php

namespace App\Http\Controllers;

use App\Http\Requests\PresupuestoRequest;
use App\Models\Presupuesto;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PresupuestoController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Presupuesto::with('usuario'))->toJson();
        }
        return view('presupuestos.index');
    }

    public function create()
    {
        $usuarios = Usuario::all();
        return view('presupuestos.create', compact('usuarios'));
    }

    public function store(PresupuestoRequest $request)
    {
        Presupuesto::create($request->validated());
        return redirect()->route('presupuestos.index')->with('success', 'Presupuesto creado exitosamente.');
    }

    public function show(Presupuesto $presupuesto)
    {
        $presupuesto->load(['usuario', 'items.categoria']);
        return view('presupuestos.show', compact('presupuesto'));
    }

    public function edit(Presupuesto $presupuesto)
    {
        $usuarios = Usuario::all();
        return view('presupuestos.edit', compact('presupuesto', 'usuarios'));
    }

    public function update(PresupuestoRequest $request, Presupuesto $presupuesto)
    {
        $presupuesto->update($request->validated());
        return redirect()->route('presupuestos.index')->with('success', 'Presupuesto actualizado exitosamente.');
    }

    public function destroy(Presupuesto $presupuesto)
    {
        $presupuesto->delete();
        return response()->json(['success' => 'Presupuesto eliminado exitosamente.']);
    }
}