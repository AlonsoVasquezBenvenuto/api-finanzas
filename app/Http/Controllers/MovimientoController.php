<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovimientoRequest;
use App\Models\Movimiento;
use App\Models\Cuenta;
use App\Models\Usuario;
use App\Models\Categoria;
use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Movimiento::with(['cuenta', 'categoria']))->toJson();
        }
        return view('movimientos.index');
    }

    public function create()
    {
        $usuarios = Usuario::all();
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        $presupuestos = Presupuesto::all();
        return view('movimientos.create', compact('usuarios', 'cuentas', 'categorias', 'presupuestos'));
    }

    public function store(MovimientoRequest $request)
    {
        $data = $request->validated();

        if ($data['tipo'] === 'EGRESO') {
            $cuenta = Cuenta::find($data['id_cuenta']);
            if ($cuenta && $cuenta->saldo_actual < $data['monto']) {
                return back()->withErrors(['monto' => 'Saldo insuficiente en la cuenta.'])->withInput();
            }
        }

        Movimiento::create($data);
        return redirect()->route('movimientos.index')->with('success', 'Movimiento registrado exitosamente.');
    }

    public function show(Movimiento $movimiento)
    {
        $movimiento->load(['usuario', 'cuenta', 'cuentaDestino', 'categoria', 'presupuesto']);
        return view('movimientos.show', compact('movimiento'));
    }

    public function edit(Movimiento $movimiento)
    {
        $usuarios = Usuario::all();
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        $presupuestos = Presupuesto::all();
        return view('movimientos.edit', compact('movimiento', 'usuarios', 'cuentas', 'categorias', 'presupuestos'));
    }

    public function update(MovimientoRequest $request, Movimiento $movimiento)
    {
        $movimiento->update($request->validated());
        return redirect()->route('movimientos.index')->with('success', 'Movimiento actualizado exitosamente.');
    }

    public function destroy(Movimiento $movimiento)
    {
        $movimiento->delete();
        return response()->json(['success' => 'Movimiento eliminado exitosamente.']);
    }
}