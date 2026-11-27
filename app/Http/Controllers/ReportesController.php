<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReporteRequest;
use App\Models\Reporte;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReportesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Reporte::with('usuario'))->toJson();
        }
        return view('reportes.index');
    }

    public function create()
    {
        $usuarios = Usuario::all();
        return view('reportes.create', compact('usuarios'));
    }

    public function store(ReporteRequest $request)
    {
        Reporte::create($request->validated());
        return redirect()->route('reportes.index')->with('success', 'Reporte creado exitosamente.');
    }

    public function show(Reporte $reporte)
    {
        $reporte->load('usuario');
        return view('reportes.show', compact('reporte'));
    }

    public function edit(Reporte $reporte)
    {
        $usuarios = Usuario::all();
        return view('reportes.edit', compact('reporte', 'usuarios'));
    }

    public function update(ReporteRequest $request, Reporte $reporte)
    {
        $reporte->update($request->validated());
        return redirect()->route('reportes.index')->with('success', 'Reporte actualizado exitosamente.');
    }

    public function destroy(Reporte $reporte)
    {
        $reporte->delete();
        return response()->json(['success' => 'Reporte eliminado exitosamente.']);
    }
}