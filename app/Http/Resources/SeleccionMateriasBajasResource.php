<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeleccionMateriasBajasResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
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
        ];
    }
}
