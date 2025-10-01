<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    /**
     * Mostrar todas las marcas.
     */
    public function index()
    {
       $marcas = Marca::withCount('equipos')->get();
        return view('marcas.index', compact('marcas'));
    }

    /**
     * Mostrar formulario para crear una nueva marca.
     */
    public function create()
    {
        return view('marcas.create');
    }

    /**
     * Guardar una nueva marca en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
        ]);

        Marca::create($request->all());

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca registrada correctamente.');
    }

    /**
     * Mostrar una marca específica.
     */
    public function show($id)
    {
        $marca = Marca::findOrFail($id);
        return view('marcas.show', compact('marca'));
    }

    /**
     * Mostrar formulario para editar una marca.
     */
    public function edit($id)
    {
        $marca = Marca::findOrFail($id);
        return view('marcas.edit', compact('marca'));
    }

    /**
     * Actualizar una marca en la base de datos.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
        ]);

        $marca = Marca::findOrFail($id);
        $marca->update($request->all());

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca actualizada correctamente.');
    }

    /**
     * Eliminar una marca.
     */
    public function destroy($id)
    {
        $marca = Marca::findOrFail($id);
        $marca->delete();

        return redirect()->route('marcas.index')
                         ->with('success', 'Marca eliminada correctamente.');
    }
}
