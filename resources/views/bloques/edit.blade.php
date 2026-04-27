@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar Bloque</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{route('bloques.update', $bloqueHorario)}}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-12 mb-6">
                                <label for="hora_inicio" class="form-label fw-bold">Hora de Inicio</label>
                                <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                       id="hora_inicio" name="hora_inicio" 
                                       placeholder="Ej:" required value="{{$bloqueHorario->hora_inicio}}">
                                
                                @error('hora_inicio')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-6">
                                <label for="hora_fin" class="form-label fw-bold">Hora de Termino</label>
                                <input type="time" class="form-control @error('hora_fin') is-invalid @enderror" 
                                       id="hora_fin" name="hora_fin" 
                                       placeholder="Ej:" required value="{{$bloqueHorario->hora_fin}}" >
                                
                                @error('hora_fin')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('bloques') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>

                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Nuevo Bloque 
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection