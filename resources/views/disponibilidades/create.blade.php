@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Disponibilidad</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{url('disponibilidades')}}" method="post">
                        @csrf 

                            <div class="row">
                                <div class="col-md-12 mb-1">
                                    <label for="id_medico" class="form-label fw-bold">Medico</label>
                                        <select class="form-control @error('id_medico') is-invalid @enderror" id="id_medico" name="id_medico"   >
                                            <option value="" selected disabled>Selecciona un valor</option>
                                            
                                            @foreach($medicos as $medico)
                                            <option value="{{$medico->id_medico}}" {{ old('id_medico')==$medico->id_medico ?"selected":"" }}>{{$medico->nombre." ".$medico->apellido_paterno." ".$medico->apellido_materno}}</option>

                                            @endforeach

                                        </select>
                                    @error('id_medico')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">

                            <div class="col-md-6 mb-2">
                                <label for="id_dia" class="form-label fw-bold">Dia</label>
                                    <select class="form-control @error('id_dia') is-invalid @enderror" id="id_dia" name="id_dia"   >
                                        <option value="" selected disabled>Selecciona un valor</option>
                                        
                                        @foreach($dias as $dia)
                                        <option value="{{$dia->id_dia}}" {{ old('id_dia')==$dia->id_dia ?"selected":"" }}>{{$dia->dia}}</option>

                                        @endforeach

                                    </select>
                                @error('id_dia')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                                <div class="col-md-6 mb-2">
                                <label for="id_bloque" class="form-label fw-bold">Horario</label>
                                    <select class="form-control @error('id_bloque') is-invalid @enderror" id="id_bloque" name="id_bloque"   >
                                        <option value="" selected disabled>Selecciona un valor</option>
                                        
                                        @foreach($bloquehorarios as $bloquehorario)
                                        <option value="{{$bloquehorario->id_bloque}}" {{ old('id_bloque')==$bloquehorario->id_bloque ?"selected":"" }}>{{$bloquehorario->hora_inicio." ".$bloquehorario->hora_fin}}</option>

                                        @endforeach

                                    </select>
                                @error('id_bloque')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            
                        </div> 
                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('disponibilidades') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar Campos
                                </button>

                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Asignación
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection