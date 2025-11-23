@extends('layouts.app')

@section('title', 'Seleccion Materias Bajas')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Lista de Seleccion Materias Bajas</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('Seleccion.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Seleccion Materias Bajas
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla de Alumnos Materias Inscripcion -->
    <div class="card">
        <div class="card-body">
            @if($Materias->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No de Control</th>
                                <th>Materias</th>
                                <th>periodo</th>
                                <th>Grupo</th>
                                <th>Repeticion</th>
                                <th>No presento</th>
                                <th>status_seleccion</th>
                                <th>fecha_hora_seleccion</th>
                                <th>Calificacion</th>
                                <th>Tipo_evaluacion</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($Materias as $Inscripcion)
                                <tr>
                                    <td>{{ $Inscripcion->no_de_control}}</td>
                                    <td>{{ $Inscripcion->materias}}</td>
                                    <td>{{ $Inscripcion->periodo}}</td>
                                    <td>{{ $Inscripcion->grupo}}</td>
                                    <td>{{ $Inscripcion->repeticion}}</td>
                                    <td>{{ $Inscripcion->nopresento}}</td>
                                    <td>{{ $Inscripcion->status_seleccion}}</td>
                                    <td>{{ $Inscripcion->fecha_hora_seleccion->format('d/m/Y H:i')}}</td>
                                    <td>{{ $Inscripcion->calificacion}}</td>
                                    <td>{{ $Inscripcion->tipo_evaluacion}}</td>

                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('Seleccion.show',  $Inscripcion->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('Seleccion.edit', $Inscripcion->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                            <form action="{{ route('Seleccion.destroy', $Inscripcion->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('¿Está seguro de eliminar Seleccion Materias Bajas?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay Seleccion Materias Bajas registradas.
                    <a href="{{ route('Seleccion.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .sistema-header select option {
        background-color: #2c3e50;
        color: white;
    }
</style>
@endsection