<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{

    //esta funcion muestra todos los clientes y crea un array
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }


    //este metodo muestra el formulario creado en blade para ingresar un nuevo cliente
    public function create()
    {
        return view('clientes.create');
    }

   //guarda los datos ingresados para nuevo cliente
    public function store(Request $request)
    {
        // creamos unas Validaciones
        $request->validate([
            'nombre'   => 'required|string|max:100',
             'telefono' => 'required|digits:8',
            'email'    => 'required|email|max:100|unique:cliente,email',
        ]);

        Cliente::create($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente registrado correctamente.');
    }

   //mostramos un cliente en especifico usando el id y trayendo clientes.index
    public function show($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.show', compact('cliente'));
    }

    //buscamos por el id para editarlo y si encuentra aparece clientes.edit
    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    //primero validamos los datos luego lo mandamos a la base de datos como actualizacion
    public function update(Request $request, $id)
    {
        // ✅ Validaciones (igual que en store, pero ignorando el email del mismo cliente)
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'telefono' => 'nullable|digits:8',
            'email'    => 'nullable|email|max:100|unique:cliente,email,' . $id . ',id',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente actualizado correctamente.');
    }

   //por el id buscamos al cliente lo eliminamos y volvemos a la vista clientes.index
    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente eliminado correctamente.');
    }
}
