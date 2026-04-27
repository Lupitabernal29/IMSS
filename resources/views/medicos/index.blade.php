@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado de Medicos</h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('medicos.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar Nuevo Medico
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No</th>
                                    <th>Nombre</th>
                                    <th>Apellido Paterno</th>
                                    <th>Apellido Materno</th>
                                    <th>Turno</th>
                                    <th>Unidad</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                            @foreach($medicos as $medico)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                    <td>{{$medico->nombre}}</td>
                                    <td>{{$medico->apellido_paterno}}</td>
                                     <td>{{$medico->apellido_materno}}</td>
                                    <td>{{$medico->turno->turno ?? 'Sin turno'}}</td>
                                    <td>{{$medico->unidad->nombre ?? 'Sin unidad'}}</td>
                                    
                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('medicos.edit', $medico) }}"
                                            class="btn btn-outline-primary btn-sm me-2">
                                                Editar
                                            </a>

                                            <form action="{{ route('medicos.destroy', $medico) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este medico?')">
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