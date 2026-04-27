@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar consulta</h4>
                </div>

                <div class="card-body p-4">
                    {{-- Verifica que el nombre de la ruta sea consultas.update --}}
                    <form action="{{ route('consultas.update', $consulta) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                         <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="id_cita" class="form-label fw-bold">Cita del Derechohabiente </label>
                                <select class="form-control @error('id_cita') is-invalid @enderror" id="id_cita" name="id_cita">
                                    <option value="" disabled>Selecciona un valor</option>
                                    @foreach($citas as $cita)
                                        <option value="{{$cita->id_cita}}" {{ old('id_cita', $consulta->id_cita) == $cita->id_cita ? "selected" : "" }}>
                                            {{$cita->derechohabiente->NSS." ".$cita->derechohabiente->nombre." ".$cita->derechohabiente->apellido_paterno." ".$cita->derechohabiente->apellido_materno}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_cita')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="diagnostico" class="form-label fw-bold">Diagnostico</label>
                                <input type="text" class="form-control @error('diagnostico') is-invalid @enderror" id="diagnostico" name="diagnostico" placeholder="Resfriado" required value="{{ $consulta->diagnostico }}">
                                
                                @error('diagnostico')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tratamiento" class="form-label fw-bold">Tratamiento</label>
                                <input type="text" class="form-control @error('tratamiento') is-invalid @enderror" id="tratamiento" name="tratamiento" placeholder="ej.Paracetamol" required value="{{ $consulta->tratamiento }}">
                                
                                @error('tratamiento')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between border-top pt-3 mt-3">
                            <a href="{{ url('consultas') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Consulta
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection