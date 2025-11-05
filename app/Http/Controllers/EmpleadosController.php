<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

use App\Models\Empleados;

class EmpleadosController extends Controller
{
    //
    public function index()
    {
        $empleados = Empleados::all();
        return response()->json($empleados);
    }

    public function store(Request $request)
    {
        
        $validated_data = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:empleados',
            'telefono' => 'nullable|string|max:20',
            'fecha_contratacion' => 'required|date',
            'salario' => 'required|numeric|min:0',
        ])->validateWithBag('post');
        $empleado = Empleados::create($validated_data);
        return response()->json($empleado, 201);
    }
}
