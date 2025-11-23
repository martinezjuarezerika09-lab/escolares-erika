<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeleccionMateriasBajas extends Model
{
    use HasFactory;

    protected $table = 'seleccion_materias_bajas';

    protected $fillable = [
        'no_de_control',
        'materias',
        'periodo',
        'grupo',
        'repeticion',
        'nopresento',
        'status_seleccion',
        'fecha_hora_seleccion',
        'calificacion',
        'tipo_evaluacion',

    ];

     protected $casts = [
        'fecha_hora_seleccion' => 'datetime',   // <-- solo "datetime"
    ];

}
