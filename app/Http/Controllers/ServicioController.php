<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Equipo;
use App\Models\Tecnico;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::with(['equipo', 'tecnico'])->get();
        return view('servicios.index', compact('servicios'));
    }

    public function create()
    {
        $equipos = Equipo::all();
        $tecnicos = Tecnico::all();
        return view('servicios.create', compact('equipos', 'tecnicos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipo,id',
            'tecnico_id' => 'required|exists:tecnico,id',
            'fecha_recepcion' => 'required|date',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'solucion' => 'nullable|string',
        ]);

        Servicio::create($request->all());

        return redirect()->route('servicios.index')->with('success', 'Servicio registrado correctamente.');
    }

    public function show($id)
    {
        $servicio = Servicio::with(['equipo', 'tecnico'])->findOrFail($id);
        return view('servicios.show', compact('servicio'));
    }

    public function edit($id)
    {
        $servicio = Servicio::findOrFail($id);
        $equipos = Equipo::all();
        $tecnicos = Tecnico::all();
        return view('servicios.edit', compact('servicio', 'equipos', 'tecnicos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'equipo_id' => 'required|exists:equipo,id',
            'tecnico_id' => 'required|exists:tecnico,id',
            'fecha_recepcion' => 'required|date',
            'estado' => 'required|string|max:50',
            'diagnostico' => 'nullable|string',
            'solucion' => 'nullable|string',
        ]);

        $servicio = Servicio::findOrFail($id);
        $servicio->update($request->all());

        return redirect()->route('servicios.index')->with('success', 'Servicio actualizado correctamente.');
    }

    public function destroy($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->delete();

        return redirect()->route('servicios.index')->with('success', 'Servicio eliminado correctamente.');
    }
}
