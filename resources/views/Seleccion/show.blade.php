@extends('layouts.app')

@section('title', 'Detalle de Seleccion Materias Bajas ')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalle de Seleccion Materias Bajas</h4>
                    <div>
                        <a href="{{ route('Seleccion.edit', $materia->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('Seleccion.index') }}"
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%" class="bg-light">no_de_control</th>
                                <td>{{ $materia->no_de_control}}</td>
                            </tr>

                            <tr>
            .                    <th class="bg-light">materias</th>
                                <td>{{ $materia->materias}}</td>
                            </tr>


                            <tr>
                                <th class="bg-light">periodo</th>
                                <td>{{ $materia->periodo}}</td>
                            </tr>


                            <tr>
                                <th class="bg-light">grupo</th>
                                <td>{{ $materia->grupo}}</td>
                            </tr>


                            <tr>
                                <th class="bg-light">repeticion</th>
                                <td>{{ $materia->repeticion}}</td>
                            </tr>

                             <tr>
                                <th class="bg-light">nopresento</th>
                                <td>{{ $materia->nopresento}}</td>
                            </tr>

                             <tr>
                                <th class="bg-light">status_seleccion</th>
                                <td>{{ $materia->status_seleccion}}</td>
                            </tr>

                             <tr>
                                <th class="bg-light">fecha_hora_seleccion</th>
                                <td>{{ $materia->fecha_hora_seleccion}}</td>
                            </tr>

                             <tr>
                                <th class="bg-light">calificacion</th>
                                <td>{{ $materia->calificacion}}</td>
                            </tr>

                             <tr>
                                <th class="bg-light">tipo_evaluacion</th>
                                <td>{{ $materia->tipo_evaluacion}}</td>
                            </tr>


                            <tr>
                                <th class="bg-light">Creado</th>
                                <td>{{ $materia->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Última Actualización</th>
                                <td>{{ $materia->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Botón de eliminar -->
                    <div class="mt-3">
                        <form action="{{ route('Seleccion.destroy', $materia->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Está seguro de eliminar Seleccion Materias Bajas?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Seleccion Materias Bajas
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
