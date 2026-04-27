@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Editar:Unidad Médica{{$unidad->nombre}} </h4>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('unidades.update',$unidad) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="nombre" class="form-label fw-bold">Nombre de la Unidad</label>
                                <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" placeholder="Ej. Unidad Centro" required value="{{$unidad->nombre}}">
                                @error('nombre')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div> 

                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="id_direccion" class="form-label fw-bold">Dirección</label>
                                    <select class="form-control @error('id_direccion') is-invalid @enderror" id="id_direccion" name="id_direccion" >
                                            <option value="" selected disabled>Selecciona un valor</option>
                                            
                                            @foreach($direcciones as $direccion)
                                        <option value="{{ $direccion->id_direccion }}" 
                                        {{ old('id_direccion', $unidad->id_direccion) == $direccion->id_direccion ? 'selected' : '' }}>
                                        {{ $direccion->calle }} #{{ $direccion->numero }} - {{ $direccion->municipio->nombre }}
                                    </option>
                                            @endforeach

                                    </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_tipo" class="form-label fw-bold">Clasificación de la Unidad</label>
                                 <select class="form-control @error('id_tipo') is-invalid @enderror" id="id_tipo" name="id_tipo">
                                @foreach($tipos as $tipo)
                                    <option value="{{ $tipo->id_tipo }}" 
                                        {{ old('id_tipo', $unidad->id_tipo) == $tipo->id_tipo ? 'selected' : '' }}>
                                        {{ $tipo->tipo }}
                                    </option>
                                @endforeach
                                 </select>
                        </div>

                        

                        <div class="d-flex justify-content-between border-top pt-3">
                            <a href="{{ url('unidades') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Cancelar
                            </a>

                            <div>
                                <button type="reset" class="btn btn-light border px-4 me-2">
                                    Limpiar
                                </button>
                                <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                    Actualizar Unidad 
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection