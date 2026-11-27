<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolRequest;
use App\Models\Rol;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RolController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::eloquent(Rol::query())->toJson();
        }
        return view('roles.index');
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(RolRequest $request)
    {
        Rol::create($request->validated());
        return redirect()->route('roles.index')->with('success', 'Rol creado exitosamente.');
    }

    public function show(Rol $rol)
    {
        return view('roles.show', compact('rol'));
    }

    public function edit(Rol $rol)
    {
        return view('roles.edit', compact('rol'));
    }

    public function update(RolRequest $request, Rol $rol)
    {
        $rol->update($request->validated());
        return redirect()->route('roles.index')->with('success', 'Rol actualizado exitosamente.');
    }

    public function destroy(Rol $rol)
    {
        $rol->delete();
        return response()->json(['success' => 'Rol eliminado exitosamente.']);
    }
}