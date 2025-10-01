<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Cliente;
use App\Models\Marca;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Mostrar todos los equipos.
     */
    public function index()
    {
        // Traemos equipos con su cliente y marca
        $equipos = Equipo::with(['cliente', 'marca'])->get();
        return view('equipos.index', compact('equipos'));
    }

    /**
     * Mostrar formulario para crear un equipo.
     */
    public function create()
    {
        // Necesitamos clientes y marcas para los select
        $clientes = Cliente::all();
        $marcas = Marca::all();
        return view('equipos.create', compact('clientes', 'marcas'));
    }

    /**
     * Guardar un nuevo equipo en la BD.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:cliente,id',
            'marca_id'   => 'required|exists:marca,id',
            'tipo'       => 'required|string|max:50',
            'modelo'     => 'nullable|string|max:50',
            'fecha_ingreso' => 'required|date',
        ]);

        Equipo::create($request->all());

        return redirect()->route('equipos.index')
                         ->with('success', 'Equipo registrado correctamente.');
    }

    /**
     * Mostrar detalle de un equipo.
     */
    public function show($id)
    {
        $equipo = Equipo::with(['cliente', 'marca'])->findOrFail($id);
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);
        $clientes = Cliente::all();
        $marcas = Marca::all();
        return view('equipos.edit', compact('equipo', 'clientes', 'marcas'));
    }

    /**
     * Actualizar un equipo en la BD.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'cliente_id' => 'required|exists:cliente,id',
            'marca_id'   => 'required|exists:marca,id',
            'tipo'       => 'required|string|max:50',
            'modelo'     => 'nullable|string|max:50',
            'fecha_ingreso' => 'required|date',
        ]);

        $equipo = Equipo::findOrFail($id);
        $equipo->update($request->all());

        return redirect()->route('equipos.index')
                         ->with('success', 'Equipo actualizado correctamente.');
    }

    /**
     * Eliminar un equipo.
     */
    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);
        $equipo->delete();

        return redirect()->route('equipos.index')
                         ->with('success', 'Equipo eliminado correctamente.');
    }
}
