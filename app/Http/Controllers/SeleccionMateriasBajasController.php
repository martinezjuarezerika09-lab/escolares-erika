<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeleccionMateriasBajas;

class SeleccionMateriasBajasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Materias = SeleccionMateriasBajas::orderBy('id')->get();

        return view('Seleccion.index', compact('Materias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Seleccion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'no_de_control' => 'required|string|max:255',
            'materias' => 'required|string|max:255',
            'periodo' => 'required|string|max:255',
            'grupo' => 'required|string|max:255',
            'repeticion' => 'required|string|max:255',
            'nopresento' => 'required|integer|min:1',
            'status_seleccion' => 'required|integer|min:1',
            'fecha_hora_seleccion' => 'required|date',
            'calificacion' => 'required|string|max:255',
            'tipo_evaluacion' => 'required|string|max:255',

        ], [

            'no_de_control' => 'El número de no_de_control es obligatorio',
            'materias' => ' materia es obligatorio',
            'periodo' => 'El número de periodo es obligatorio',
            'grupo' => 'El número de tipo_curp es obligatorio',
            'repeticion' => 'El nombre_abreviado_materia es obligatorio',
            'nopresento' => 'creditos_materia es obligatorio',
            'status_seleccion' => 'semestre_reticular es obligatorio',
            'fecha_hora_seleccion' => 'El número de renglon es obligatorio',
            'calificacion' => 'El número de calificacion es obligatorio',
            'tipo_evaluacion' => 'tipo_evaluacion es obligatorio',

        ]);

        try {
            SeleccionMateriasBajas::create($validatedData);

            return redirect()
                ->route('Seleccion.index')
                ->with('success', 'Registro creado exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear el registro: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $materia = SeleccionMateriasBajas::findOrFail($id);
    return view('Seleccion.show', compact('materia'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $materia = SeleccionMateriasBajas::findOrFail($id);
        return view('Seleccion.edit', compact('materia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'no_de_control' => 'required|string|max:255',
            'materias' => 'required|string|max:255',
            'periodo' => 'required|string|max:255',
            'grupo' => 'required|string|max:255',
            'repeticion' => 'required|string|max:255',
            'nopresento' => 'required|integer|min:1',
            'status_seleccion' => 'required|integer|min:1',
            'fecha_hora_seleccion' => 'required|date',
            'calificacion' => 'required|string|max:255',
            'tipo_evaluacion' => 'required|string|max:255',

        ], [

            'no_de_control' => 'El número de no_de_control es obligatorio',
            'materias' => ' materia es obligatorio',
            'periodo' => 'El número de periodo es obligatorio',
            'grupo' => 'El número de tipo_curp es obligatorio',
            'repeticion' => 'El nombre_abreviado_materia es obligatorio',
            'nopresento' => 'creditos_materia es obligatorio',
            'status_seleccion' => 'semestre_reticular es obligatorio',
            'fecha_hora_seleccion' => 'la fecha es obligatoria',
            'calificacion' => 'El número de calificacion es obligatorio',
            'tipo_evaluacion' => 'tipo_evaluacion es obligatorio',

        ]);

        try {
            $materia = SeleccionMateriasBajas::findOrFail($id);
            $materia->update($validatedData);

            return redirect()
                ->route('Seleccion.index')
                ->with('success', 'Registro actualizado exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $materia = SeleccionMateriasBajas::findOrFail($id);
            $materia->delete();

            return redirect()
                ->route('Seleccion.index')
                ->with('success', 'Registro eliminado exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}
