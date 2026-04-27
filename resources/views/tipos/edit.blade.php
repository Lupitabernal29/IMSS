@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar un Tipo {{$tipo->tipo}}</h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('tipos.update', $tipo)}}" method="POST">
                        @csrf
                         @method('PUT')
                        <div class="row">

                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="tipo" class="form-label fw-bold">Tipo de Unidad Medica</label>
                                <input type="text" class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" placeholder="Ej. Clinica Familiar" required value="{{$tipo->tipo}}">
                                @error('tipo')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>   

                        

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('tipos') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar Clasificación 
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection