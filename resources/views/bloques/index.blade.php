@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-11"> 
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0 fw-bold">Lista: Bloques de Horarios</h4>
            </div>

            <div class="card-body p-4">
                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-primary shadow-sm" href="{{ route('bloques.create') }}">
                        <i class="bi bi-plus-circle"></i> Agregar Bloque
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light border-bottom">
                            <tr class="text-secondary">
                                <th>No. Bloque</th>
                                <th>Hora de inicio</th>
                                <th>Hora de finalización</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($bloques as $bloque)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $loop->index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2">
                                            <i class="bi bi-clock me-1 text-primary"></i> {{ $bloque->hora_inicio}}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2">
                                            <i class="bi bi-clock-fill me-1 text-primary"></i> {{ $bloque->hora_fin}}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('bloques.edit', $bloque) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               title="Editar">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('bloques.destroy', $bloque) }}" method="POST" class="m-0" onsubmit="return confirm('¿Estás seguro de eliminar este bloque?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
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