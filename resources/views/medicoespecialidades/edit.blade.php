@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar una Asiganción</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('medicoespecialidades.update', $medicoEspecialidad) }}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="id_medico" class="form-label fw-bold">Medico</label>
                                    <select class="form-control @error('id_medico') is-invalid @enderror" id="id_medico" name="id_medico">
                                        <option value="" disabled>Selecciona un valor</option>
                                        @foreach($medicos as $medico)
                                            <option value="{{ $medico->id_medico }}" 
                                                {{ old('id_medico', $medicoEspecialidad->id_medico) == $medico->id_medico? 'selected' : '' }}>
                                                {{ $medico->nombre }}{{ $medico->pellido_paterno }}{{ $medico->apellido_materno }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_medico')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_especialidad" class="form-label fw-bold">Especialidad</label>
                                    <select class="form-control @error('id_especialidad') is-invalid @enderror" id="id_especialidad" name="id_especialidad">
                                        <option value="" disabled>Selecciona un valor</option>
                                        @foreach($especialidades as $especialidad)
                                            <option value="{{ $especialidad->id_especialidad }}" 
                                                {{ old('id_especialidad', $medicoEspecialidad->id_especialidad) == $especialidad->id_especialidad ? 'selected' : '' }}>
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