<?php

namespace App\Http\Controllers;

use App\Http\Requests\PresupuestoItemRequest;
use App\Models\PresupuestoItem;
use App\Models\Presupuesto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PresupuestoItemController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(PresupuestoItem::with(['presupuesto', 'categoria']))->toJson();
        }
        return view('presupuesto-items.index');
    }

    public function create()
    {
        $presupuestos = Presupuesto::all();
        $categorias = Categoria::all();
        return view('presupuesto-items.create', compact('presupuestos', 'categorias'));
    }

    public function store(PresupuestoItemRequest $request)
    {
        PresupuestoItem::create($request->validated());
        return redirect()->route('presupuesto-items.index')->with('success', 'Ítem creado exitosamente.');
    }

    public function show(PresupuestoItem $presupuestoItem)
    {
        $presupuestoItem->load(['presupuesto', 'categoria']);
        return view('presupuesto-items.show', compact('presupuestoItem'));
    }

    public function edit(PresupuestoItem $presupuestoItem)
    {
        $presupuestos = Presupuesto::all();
        $categorias = Categoria::all();
        return view('presupuesto-items.edit', compact('presupuestoItem', 'presupuestos', 'categorias'));
    }

    public function update(PresupuestoItemRequest $request, PresupuestoItem $presupuestoItem)
    {
        $presupuestoItem->update($request->validated());
        return redirect()->route('presupuesto-items.index')->with('success', 'Ítem actualizado exitosamente.');
    }

    public function destroy(PresupuestoItem $presupuestoItem)
    {
        $presupuestoItem->delete();
        return response()->json(['success' => 'Ítem eliminado exitosamente.']);
    }
}