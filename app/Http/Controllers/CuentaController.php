<?php

namespace App\Http\Controllers;

use App\Http\Requests\CuentaRequest;
use App\Models\Cuenta;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CuentaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Cuenta::with('usuario'))->toJson();
        }
        return view('cuentas.index');
    }

    public function create()
    {
        $usuarios = Usuario::all();
        return view('cuentas.create', compact('usuarios'));
    }

    public function store(CuentaRequest $request)
    {
        $data = $request->validated();
        $data['saldo_actual'] = $data['saldo_inicial'];
        Cuenta::create($data);
        return redirect()->route('cuentas.index')->with('success', 'Cuenta creada exitosamente.');
    }

    public function show(Cuenta $cuenta)
    {
        $cuenta->load('usuario');
        return view('cuentas.show', compact('cuenta'));
    }

    public function edit(Cuenta $cuenta)
    {
        $usuarios = Usuario::all();
        return view('cuentas.edit', compact('cuenta', 'usuarios'));
    }

    public function update(CuentaRequest $request, Cuenta $cuenta)
    {
        $cuenta->update($request->validated());
        return redirect()->route('cuentas.index')->with('success', 'Cuenta actualizada exitosamente.');
    }

    public function destroy(Cuenta $cuenta)
    {
        $cuenta->delete();
        return response()->json(['success' => 'Cuenta eliminada exitosamente.']);
    }
}