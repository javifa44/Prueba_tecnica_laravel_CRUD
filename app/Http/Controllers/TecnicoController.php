<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    /**
     * Mostrar todos los técnicos.
     */
    public function index()
    {
        $tecnicos = Tecnico::all();
        return view('tecnicos.index', compact('tecnicos'));
    }

    /**
     * Mostrar formulario para crear un técnico.
     */
    public function create()
    {
        return view('tecnicos.create');
    }

    /**
     * Guardar un nuevo técnico en la BD.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100',
            'especialidad' => 'nullable|string|max:100',
            'telefono'     => 'required|string|max:15',
            'email'        => 'nullable|email|max:100',
        ]);

        Tecnico::create($request->all());

        return redirect()->route('tecnicos.index')
                         ->with('success', 'Técnico registrado correctamente.');
    }

    /**
     * Mostrar detalle de un técnico.
     */
    public function show($id)
    {
        $tecnico = Tecnico::findOrFail($id);
        return view('tecnicos.show', compact('tecnico'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {
        $tecnico = Tecnico::findOrFail($id);
        return view('tecnicos.edit', compact('tecnico'));
    }

    /**
     * Actualizar un técnico en la BD.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'       => 'required|string|max:100',
            'especialidad' => 'nullable|string|max:100',
            'telefono'     => 'required|string|max:15',
            'email'        => 'nullable|email|max:100',
        ]);

        $tecnico = Tecnico::findOrFail($id);
        $tecnico->update($request->all());

        return redirect()->route('tecnicos.index')
                         ->with('success', 'Técnico actualizado correctamente.');
    }

    /**
     * Eliminar un técnico.
     */
    public function destroy($id)
    {
        $tecnico = Tecnico::findOrFail($id);
        $tecnico->delete();

        return redirect()->route('tecnicos.index')
                         ->with('success', 'Técnico eliminado correctamente.');
    }
}
