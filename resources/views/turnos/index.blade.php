@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado Turnos</h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('turnos.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar nuevo Turno
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No.</th>
                                    <th>Turno</th>
                                    <th>Hora de Inicio</th>
                                    <th>Hora de Fin</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($turnos as $turno)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                    
                                    <td>{{$turno->turno}}</td>
                                    <td>{{$turno->hora_inicio}}</td>
                                    <td>{{$turno->hora_fin}}</td>

                                    <td>
                                        <div class="d-flex justify-content-center">
                                            <a href="{{ route('turnos.edit', $turno) }}"
                                            class="btn btn-outline-primary btn-sm me-2">
                                                Editar
                                            </a>

                                            <form action="{{ route('turnos.destroy', $turno) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este turno?')">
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