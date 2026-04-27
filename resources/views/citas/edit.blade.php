@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar Cita Médica</h4>
                </div>

                <div class="card-body p-4">
                    
                    <form action="{{ route('citas.update', $cita) }}" method="post">
                        @csrf
                        @method('PUT')
                        
                       
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label fw-bold">Fecha de la Cita</label>
                                <input type="date" class="form-control @error('fecha') is-invalid @enderror" 
                                    id="fecha" name="fecha" value="{{ old('fecha', $cita->fecha) }}" required>
                                @error('fecha')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="id_bloque" class="form-label fw-bold">Horario</label>
                                <select class="form-control @error('id_bloque') is-invalid @enderror" id="id_bloque" name="id_bloque">
                                    <option value="" disabled>Selecciona un valor</option>
                                    @foreach($bloquehorarios as $bloquehorario)
                                        <option value="{{$bloquehorario->id_bloque}}" 
                                            {{ old('id_bloque', $cita->id_bloque) == $bloquehorario->id_bloque ? "selected" : "" }}>
                                            {{$bloquehorario->hora_inicio." ".$bloquehorario->hora_fin}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_bloque')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="id_medico" class="form-label fw-bold">Médico</label>
                                <select class="form-control @error('id_medico') is-invalid @enderror" id="id_medico" name="id_medico">
                                    <option value="" disabled>Selecciona un valor</option>
                                    @foreach($medicos as $medico)
                                        <option value="{{$medico->id_medico}}" 
                                            {{ old('id_medico', $cita->id_medico) == $medico->id_medico ? "selected" : "" }}>
                                            {{$medico->nombre." ".$medico->apellido_paterno." ".$medico->apellido_materno}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_medico')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                      
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="id_consultorio" class="form-label fw-bold">Consultorio</label>
                                <select class="form-control @error('id_consultorio') is-invalid @enderror" id="id_consultorio" name="id_consultorio">
                                    <option value="" disabled>Selecciona un valor</option>
                                    @foreach($consultorios as $consultorio)
                                        <option value="{{$consultorio->id_consultorio}}" 
                                            {{ old('id_consultorio', $cita->id_consultorio) == $consultorio->id_consultorio ? "selected" : "" }}>
                                            {{$consultorio->numero." - ".$consultorio->unidad->nombre." (".$consultorio->especialidad->especialidad.")"}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_consultorio')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                      
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="id_derechohabiente" class="form-label fw-bold">Derechohabiente (Paciente)</label>
                                <select class="form-control @error('id_derechohabiente') is-invalid @enderror" id="id_derechohabiente" name="id_derechohabiente">
                                    <option value="" disabled>Selecciona un valor</option>
                                    @foreach($derechohabientes as $derechohabiente)
                                        <option value="{{$derechohabiente->id_derechohabiente}}" 
                                            {{ old('id_derechohabiente', $cita->id_derechohabiente) == $derechohabiente->id_derechohabiente ? "selected" : "" }}>
                                            {{$derechohabiente->nombre." ".$derechohabiente->apellido_paterno." ".$derechohabiente->apellido_materno}}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_derechohabiente')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Botones de Acción --}}
                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('citas') }}" class="btn btn-outline-secondary px-4">
                                Cancelar
                            </a>

                            <div>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Cita
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection