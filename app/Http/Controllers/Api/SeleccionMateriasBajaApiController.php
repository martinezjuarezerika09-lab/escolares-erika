<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SeleccionMateriasBajas;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class SeleccionMateriasBajaApiController extends Controller
{
    
    public function index(): JsonResponse
    {
        $seleccion = SeleccionMateriasBajas::all();
        return response()->json($seleccion);
    }

    
    public function store(Request $request): JsonResponse
    {
        $request->validate([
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
        ]);

        $Seleccion = SeleccionMateriasBajas::create($request->all());
        return response()->json($Seleccion, 201);
    }

    
    public function show(string $id): JsonResponse
    {
        try {
            $Seleccion = SeleccionMateriasBajas::findOrFail($id);
            return response()->json($Seleccion);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Aseguradora no encontrada'], 404);
        }
    }

  
    public function update(Request $request, string $id): JsonResponse
    {
        $request->validate([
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
        ]);

        $Seleccion = SeleccionMateriasBajas::findOrFail($id);
        $Seleccion->update($request->all());
        return response()->json($Seleccion);
    }

    
    public function destroy(string $id): JsonResponse
    {
        SeleccionMateriasBajas::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}