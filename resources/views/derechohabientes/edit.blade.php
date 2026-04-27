@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Ediar Derenchohabiente:{{$derechohabiente->nombre}}</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('derechohabientes.update', $derechohabiente) }}" method="Post">
                        @csrf
                        @method('PUT') {{-- Esto soluciona el error de "Método POST no compatible" --}}

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="NSS" class="form-label fw-bold">NSS (Seguro Social)</label>
                                <input type="text" name="NSS" class="form-control" value="{{ old('NSS', $derechohabiente->NSS) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="nombre" class="form-label fw-bold">Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $derechohabiente->nombre) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="apellido_paterno" class="form-label fw-bold">Apellido Paterno</label>
                                <input type="text" name="apellido_paterno" class="form-control" value="{{ old('apellido_paterno', $derechohabiente->apellido_paterno) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="apellido_materno" class="form-label fw-bold">Apellido Materno</label>
                                <input type="text" name="apellido_materno" class="form-control" value="{{ old('apellido_materno', $derechohabiente->apellido_materno) }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="sexo" class="form-label fw-bold">Sexo</label>
                                <select name="sexo" class="form-select" required>
                                    <option value="M" @selected(old('sexo', $derechohabiente->sexo) == 'M')>Masculino</option>
                                    <option value="F" @selected(old('sexo', $derechohabiente->sexo) == 'F')>Femenino</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="telefono" class="form-label fw-bold">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $derechohabiente->telefono) }}" required>
                            </div>
                        </div>
                        <div class="row">
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('derechohabientes') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Derechohabiente
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection