@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar Medico: {{$medico->nombre}}</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('medicos.update',$medico)}}" method="post">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nombre" class="form-label fw-bold">Nombre</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre"  placeholder="Nombre" required value="{{$medico->nombre}}">
                                @error('nombre')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="apellido_paterno" class="form-label fw-bold">Apellido Paterno</label>
                                <input type="text" class="form-control @error('apellido_paterno') is-invalid @enderror" id="apellido_paterno" name="apellido_paterno"  placeholder="Ej: Rosas" required value="{{$medico->apellido_paterno}}" >
                                @error('apellido_paterno')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="apellido_materno" class="form-label fw-bold">Apellido Materno</label>
                                <input type="text" class="form-control @error('apellido_materno') is-invalid @enderror" id="apellido_materno" name="apellido_materno" placeholder="Ej: Lopez" required value="{{$medico->apellido_materno}}">
                                @error('apellido_materno')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                              <div class="col-md-6 mb-3">
                                <label for="id_turno" class="form-label fw-bold">Turno</label>
                                <select class="form-select @error('id_turno') is-invalid @enderror" id="id_turno" name="id_turno" required>
                                    <option value="" disabled>Selecciona un turno</option>
                                    @foreach($turnos as $turno)
                                        <option value="{{ $turno->id_turno }}" 
                                            {{ old('id_turno', $medico->id_turno) == $medico->id_turno ? 'selected' : '' }}>
                                            {{ $turno->turno }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_turno')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_unidad" class="form-label fw-bold">Unidad Médica</label>
                                <select class="form-select @error('id_unidad') is-invalid @enderror" id="id_unidad" name="id_unidad" required>
                                    <option value="" disabled>Selecciona una unidad</option>
                                    @foreach($unidades as $unidad)
                                        <option value="{{ $unidad->id_unidad }}" 
                                            {{ old('id_unidad', $medico->id_unidad) == $unidad->id_unidad ? 'selected' : '' }}>
                                            {{ $unidad->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_unidad')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            </div>
                            
                        </div>

                        

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('medicos') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Medico
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection