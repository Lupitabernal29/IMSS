@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar una Direccion </h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('direcciones.update', $direccion)}}" method="POST">
                        @csrf

                        @method('PUT')
                        

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="calle" class="form-label fw-bold">Calle</label>
                                <input type="text" class="form-control @error('calle') is-invalid @enderror" id="calle" name="calle" placeholder="Ej. Av. Toluca" required value="{{$direccion->calle}}">
                                @error('calle')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="numero" class="form-label fw-bold">Numero</label>
                                <input type="text" class="form-control @error('numero') is-invalid @enderror" id="numero" name="numero" placeholder="" required value="{{$direccion->numero}}">
                                @error('numero')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>   
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="calle" class="form-label fw-bold">Municipio</label>
                                    <select class="form-control @error('id_muni') is-invalid @enderror" id="id_muni" name="id_muni"  required value="{{$direccion->id_muni}}" >
                                        <option value="" selected disabled>Selecciona un valor</option>
                                        
                                        @foreach($municipios as $municipio)
                                        <option value="{{ $municipio->id_muni }}" 
                                            {{ $direccion->id_muni == $municipio->id_muni ? 'selected' : '' }}>
                                            {{ $municipio->nombre }}
                                        </option>

                                        @endforeach

                                    </select>
                                @error('id_municipio')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div> 

                        

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('direcciones') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Guardar direccion 
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection