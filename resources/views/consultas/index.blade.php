@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado de Consultas</h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('consultas.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar Consulta
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No. Consultas</th>
                                    <th>Cita</th>
                                    <th>Diagnostico</th>
                                    <th>Tratamiento</th>
                                    <th>Accion</th>
                                </tr>
                            </thead>

                            <tbody>
                            @foreach($consultas as $consulta)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{$consulta->cita->derechohabiente->NSS ?? 'Sin NNS' }},
                                        <span class="text-muted">{{ $consulta->cita->derechohabiente->nombre ?? 'Sin nombre' }}</span>,
                                        <span class="text-muted">{{ $consulta->cita->derechohabiente->apellido_paterno ?? 'Apellido' }}</span>
                                        <span class="text-muted">{{ $consulta->cita->derechohabiente->apellido_materno ?? 'Apellido' }}</span> 
                                        
                                    </td>
                                    <td>{{$consulta->diagnostico}}</td>

                                    <td>{{$consulta->tratamiento}}</td>
                                    
                                     <td>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('consultas.edit', $consulta) }}" 
                                            class="btn btn-outline-primary btn-sm me-2" 
                                            title="Editar">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('consultas.destroy', $consulta) }}" method="POST" class="m-0" onsubmit="return confirm('¿Estás seguro de eliminar esta consulta?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm" >
                                                    <i class="bi bi-trash"></i> Eliminar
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