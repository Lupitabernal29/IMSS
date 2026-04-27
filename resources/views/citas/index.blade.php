@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado de Citas Agendadas</h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('citas.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar Nueva Cita
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No. Cita</th>
                                    <th>Fecha</th>
                                    <th>Bloque</th>
                                    <th>Medico</th>
                                    <th>Consultorio</th>
                                    <th>Derechohabiente</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                            @foreach($citas as $cita)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                    <td>{{$cita->fecha}}</td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{ $cita->bloquehorario->hora_inicio?? 'Sin hora' }}, 
                                        <span class="text-muted">{{ $cita->bloquehorario->hora_fin?? 'Sin hora' }}</span>

                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{ $cita->medico->nombre ?? 'Sin nombre' }}, 
                                        <span class="text-muted">{{ $cita->medico->apellido_paterno ?? 'Apellido' }}</span>
                                        <span class="text-muted">{{ $cita->medico->apellido_materno ?? 'Apellido' }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{ $cita->consultorio->numero ?? 'Sin numero' }}, 
                                        <span class="text-muted">{{ $cita->consultorio->unidad->nombre ?? 'No hay unidad' }}</span>
                                        
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt-fill text-danger"></i> 
                                        {{ $cita->derechohabiente->nombre ?? 'Sin nombre' }}, 
                                        <span class="text-muted">{{ $cita->derechohabiente->apellido_paterno ?? 'Apellido' }}</span>
                                        <span class="text-muted">{{ $cita->derechohabiente->apellido_materno ?? 'Apellido' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('citas.edit', $cita) }}" 
                                            class="btn btn-outline-primary btn-sm me-2" 
                                            title="Editar">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('citas.destroy', $cita) }}" method="POST" class="m-0" onsubmit="return confirm('¿Estás seguro de eliminar esta cita?')">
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