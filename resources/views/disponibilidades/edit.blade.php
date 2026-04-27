@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar Disponibilidad Médica</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('disponibilidades.update', $disponibilidadMedico) }}" method="POST">
                        @csrf 
                        @method('PUT')

                        <div class="row">
                            {{-- Selector de Médico --}}
                            <div class="col-md-12 mb-3">
                                <label for="id_medico" class="form-label fw-bold">Médico</label>
                                <select class="form-select @error('id_medico') is-invalid @enderror" id="id_medico" name="id_medico">
                                    <option value="" disabled>Selecciona un médico</option>
                                    @foreach($medicos as $medico)
                                        <option value="{{ $medico->id_medico }}" 
                                            {{ old('id_medico', $disponibilidadMedico->id_medico) == $medico->id_medico ? 'selected' : '' }}>
                                            {{ $medico->nombre }} {{ $medico->apellido_paterno }} {{ $medico->apellido_materno }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_medico')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Selector de Día --}}
                            <div class="col-md-6 mb-3">
                                <label for="id_dia" class="form-label fw-bold">Día</label>
                                <select class="form-select @error('id_dia') is-invalid @enderror" id="id_dia" name="id_dia">
                                    <option value="" disabled>Selecciona un día</option>
                                    @foreach($dias as $dia)
                                        <option value="{{ $dia->id_dia }}" 
                                            {{ old('id_dia', $disponibilidadMedico->id_dia) == $dia->id_dia ? 'selected' : '' }}>
                                            {{ $dia->dia }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_dia')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Selector de Horario (Bloque) --}}
                            <div class="col-md-6 mb-3">
                                <label for="id_bloque" class="form-label fw-bold">Horario</label>
                                <select class="form-select @error('id_bloque') is-invalid @enderror" id="id_bloque" name="id_bloque">
                                    <option value="" disabled>Selecciona un horario</option>
                                    @foreach($bloquehorarios as $bloque)
                                        <option value="{{ $bloque->id_bloque }}" 
                                            {{ old('id_bloque', $disponibilidadMedico->id_bloque) == $bloque->id_bloque ? 'selected' : '' }}>
                                            {{ $bloque->hora_inicio }} - {{ $bloque->hora_fin }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_bloque')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div> 

                        <div class="d-flex justify-content-between border-top pt-3 mt-2">
                            <a href="{{ url('disponibilidades') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Disponibilidad
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection