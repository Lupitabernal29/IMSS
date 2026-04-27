@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar Consultorio: {{ $consultorio->numero }}</h4>
                </div>

                <div class="card-body p-4">
                    
                    <form action="{{ route('consultorios.update', $consultorio) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="row">
                           
                            <div class="col-md-12 mb-3">
                                <label for="numero" class="form-label fw-bold">Número del Consultorio</label>
                                <input type="text" class="form-control @error('numero') is-invalid @enderror" 
                                       id="numero" name="numero" placeholder="Ej. 102" required 
                                       value="{{ old('numero', $consultorio->numero) }}">
                                
                                @error('numero')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>  

                          
                            <div class="col-md-6 mb-3">
                                <label for="id_unidad" class="form-label fw-bold">Unidad Médica</label>
                                <select class="form-select @error('id_unidad') is-invalid @enderror" id="id_unidad" name="id_unidad" required>
                                    <option value="" disabled>Selecciona una unidad</option>
                                    @foreach($unidades as $unidad)
                                        <option value="{{ $unidad->id_unidad }}" 
                                            {{ old('id_unidad', $consultorio->id_unidad) == $unidad->id_unidad ? 'selected' : '' }}>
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
                                <select class="form-select @error('id_especialidad') is-invalid @enderror" id="id_especialidad" name="id_especialidad" required>
                                    <option value="" disabled>Selecciona una especialidad</option>
                                    @foreach($especialidades as $especialidad)
                                        <option value="{{ $especialidad->id_especialidad }}" 
                                            {{ old('id_especialidad', $consultorio->id_especialidad) == $especialidad->id_especialidad ? 'selected' : '' }}>
                                            {{ $especialidad->especialidad }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_especialidad')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div> 

                        <div class="d-flex justify-content-between border-top pt-3 mt-2">
                            <a href="{{ url('consultorios') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>

                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Consultorio
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection