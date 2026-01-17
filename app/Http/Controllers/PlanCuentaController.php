<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlanCuenta;

class PlanCuentaController extends Controller
{
    /**
     * Muestra el formulario para crear una nueva cuenta.
     */
    public function create()
    {
        // Define las opciones para los campos enum
        $tiposCuenta = ['Activo', 'Pasivo', 'Patrimonio', 'Ingreso', 'Gasto', 'Costo'];
        $naturalezas = ['Debito', 'Credito'];

        return view('configuracion.cuentas.create', compact('tiposCuenta', 'naturalezas'));
    }

    /**
     * Almacena una nueva cuenta en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:10|unique:plan_cuentas,codigo',
            'nombre' => 'required|string|max:255',
            'tipo_cuenta' => 'required|in:Activo,Pasivo,Patrimonio,Ingreso,Gasto,Costo',
            'naturaleza' => 'required|in:Debito,Credito',
            'es_auxiliar' => 'boolean',
        ]);

        PlanCuenta::create($request->only(['codigo','nombre','tipo_cuenta','naturaleza','es_auxiliar']));

        return redirect()->route('cuentas.index')->with('success', 'Cuenta contable creada con éxito.');
    }

    /**
     * Muestra el listado de todas las cuentas.
     */
    public function index()
    {
        $cuentas = PlanCuenta::orderBy('codigo')->get();
        return view('configuracion.cuentas.index', compact('cuentas'));
    }
}