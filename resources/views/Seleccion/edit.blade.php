@extends('layouts.app')

@section('title', 'Seleccion Materias Bajas')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Editar Seleccion Materias Bajas </h4>
                </div>
                <div class="card-body">

                    <!-- Mostrar errores de validación -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Por favor corrija los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario -->
                    <form action="{{ route('Seleccion.update', $materia->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- no_de_control (Solo lectura) -->
                        <div class="mb-3">
                            <label for="no_de_control" class="form-label">
                                no_de_control
                            </label>
                            <input
                                type="text"
                                class="form-control bg-light"
                                id="no_de_control"
                                 name="no_de_control"
                                value="{{ $materia->no_de_control }}"
                                readonly
                                disable
                                >
                            <small class="text-muted">La clave no se puede modificar</small>
                        </div>

                        <!-- periodo-->
                        <div class="mb-3">
                            <label for="periodo" class="form-label">
                                periodo <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('periodo') is-invalid @enderror"
                                id="periodo"
                                name="periodo"
                                value="{{ old('periodo', $materia->periodo) }}"
                                required>
                            @error('periodo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- materias -->
                        <div class="mb-3">
                            <label for="materias" class="form-label">
                                materias <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('materias') is-invalid @enderror"
                                id="materias"
                                name="materias"
                                value="{{ old('materias', $materia->materias) }}"
                                required>
                            @error('materias')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- grupo -->
                        <div class="mb-3">
                            <label for="grupo" class="form-label">
                                grupo <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('grupo') is-invalid @enderror"
                                id="grupo"
                                name="grupo"
                                value="{{ old('grupo', $materia->grupo) }}"
                                required>
                            @error('grupo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>




                        <!-- repeticion-->
                        <div class="mb-3">
                            <label for="repeticion" class="form-label">
                                repeticion <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('repeticion') is-invalid @enderror"
                                id="repeticion"
                                name="repeticion"
                                value="{{ old('repeticion', $materia->repeticion) }}"
                                required>
                            @error('repeticion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- nopresento-->
                        <div class="mb-3">
                            <label for="nopresento" class="form-label">
                                nopresento <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                class="form-control @error('nopresento') is-invalid @enderror"
                                id="nopresento"
                                name="nopresento"
                                value="{{ old('nopresento', $materia->nopresento) }}"
                                required>
                            @error('nopresento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- status_seleccion-->
                        <div class="mb-3">
                            <label for="status_seleccion" class="form-label">
                                status_seleccion <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                class="form-control @error('status_seleccion') is-invalid @enderror"
                                id="status_seleccion"
                                name="status_seleccion"
                                value="{{ old('status_seleccion', $materia->status_seleccion) }}"
                                required>
                            @error('status_seleccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- fecha_hora_seleccion-->
                        <div class="mb-3">
                            <label for="fecha_hora_seleccion" class="form-label">
                                fecha_hora_seleccion <span class="text-danger">*</span>
                            </label>
                            <input
                                type="datetime-local"
                                class="form-control @error('fecha_hora_seleccion') is-invalid @enderror"
                                id="fecha_hora_seleccion"
                                name="fecha_hora_seleccion"
                                value="{{ old('fecha_hora_seleccion', $materia->fecha_hora_seleccion) }}"
                                required>
                            @error('fecha_hora_seleccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- calificacion-->
                        <div class="mb-3">
                            <label for="calificacion" class="form-label">
                                calificacion <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('calificacion') is-invalid @enderror"
                                id="calificacion"
                                name="calificacion"
                                value="{{ old('calificacion', $materia->calificacion) }}"
                                required>
                            @error('calificacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- tipo_evaluacion-->
                        <div class="mb-3">
                            <label for="tipo_evaluacion" class="form-label">
                                tipo_evaluacion <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control @error('tipo_evaluacion') is-invalid @enderror"
                                id="tipo_evaluacion"
                                name="tipo_evaluacion"
                                value="{{ old('tipo_evaluacion', $materia->tipo_evaluacion) }}"
                                required>
                            @error('tipo_evaluacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Información adicional -->
                        <div class="alert alert-info">
                            <small>
                                <strong>Fecha de creación:</strong> {{ $materia->created_at->format('d/m/Y H:i') }}<br>
                                <strong>Última actualización:</strong> {{ $materia->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('Seleccion.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar Seleccion Materias Bajas
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
