@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Generar Nueva Especialidad</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{url('especialidades')}}" method="post">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="especialidad" class="form-label fw-bold">Nombre de la Especialidad</label>
                                <input type="text" class="form-control @error('especialidad') is-invalid @enderror" 
                                       id="especialidad" name="especialidad" 
                                       placeholder="Ej: Cardiología, Pediatría, Ginecología" required>
                                
                                @error('especialidad')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('especialidades') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar Campos
                                </button>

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