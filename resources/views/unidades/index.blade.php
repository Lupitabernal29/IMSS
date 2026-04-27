@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado Unidades Medicas<h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('unidades.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar Nueva Unidad
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No.</th>
                                    <th>Nombre de la Unidad</th>
                                    <th>Direccion</th>
                                    <th>Clasificacion de la Unidad</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($unidades as $unidad)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                    
                                    <td>{{$unidad->nombre}}</td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{ $unidad->direccion->calle ?? 'Sin calle' }}, 
                                        <span class="text-muted">{{ $unidad->direccion->municipio->nombre ?? 'Sin municipio' }}</span>
                                    </td>
                                    <td>{{$unidad->tipo->tipo ?? 'Sin tipo' }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('unidades.edit', $unidad) }}"
                                            class="btn btn-outline-primary btn-sm me-2">
                                                Editar
                                            </a>

                                            <form action="{{ route('unidades.destroy', $unidad) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tipo de unidad?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection