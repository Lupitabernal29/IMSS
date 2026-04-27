@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar el turno {{$turno->turno}}</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{route('turnos.update',$turno)}}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                           
                            <div class="col-md-4 mb-4">
                                <label for="turno" class="form-label fw-bold">Nombre del Turno</label>
                                <input type="text" class="form-control @error('turno') is-invalid @enderror" 
                                       id="turno" name="turno" 
                                       placeholder="Ej. Matutino, Nocturno" required value="{{$turno->turno}}">
                                @error('turno')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                               
                            </div>

                            
                            <div class="col-md-4 mb-4">
                                <label for="hora_inicio" class="form-label fw-bold">Hora de Inicio</label>
                                <input type="time" class="form-control @error('hora_inicio') is-invalid @enderror" 
                                       id="hora_inicio" name="hora_inicio"  required value="{{$turno->hora_inicio}}">
                                @error('hora_inicio')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-4">
                                <label for="hora_fin" class="form-label fw-bold">Hora de Término</label>
                                <input type="time" class="form-control @error('hora_fin') is-invalid @enderror" 
                                       id="hora_fin" name="hora_fin"  required value="{{$turno->hora_fin}}">
                                @error('hora_fin')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('turnos') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>

                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Nuvo Turno
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection