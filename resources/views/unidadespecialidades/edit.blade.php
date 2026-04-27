@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar una Asiganción</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('unidadespecialidades.update', $unidadEspecialidad) }}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="id_unidad" class="form-label fw-bold">Unidad Médica</label>
                                    <select class="form-control @error('id_unidad') is-invalid @enderror" id="id_unidad" name="id_unidad">
                                        <option value="" disabled>Selecciona un valor</option>
                                        @foreach($unidades as $unidad)
                                            <option value="{{ $unidad->id_unidad }}" 
                                                {{ old('id_unidad', $unidadEspecialidad->id_unidad) == $unidad->id_unidad ? 'selected' : '' }}>
                                                {{ $unidad->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_unidad')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_especialidad" class="form-label fw-bold">Especialidad</label>
                                    <select class="form-control @error('id_especialidad') is-invalid @enderror" id="id_especialidad" name="id_especialidad">
                                        <option value="" disabled>Selecciona un valor</option>
                                        @foreach($especialidades as $especialidad)
                                            <option value="{{ $especialidad->id_especialidad }}" 
                                                {{ old('id_especialidad', $unidadEspecialidad->id_especialidad) == $especialidad->id_especialidad ? 'selected' : '' }}>
                                                {{ $especialidad->especialidad }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_especialidad')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div> 

                        

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('unidadespecialidades') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Especialidad
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection