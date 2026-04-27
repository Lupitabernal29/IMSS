@extends("layouts.template")

@section("content")

        <div class="row justify-content-center">
            <div class="col-md-11"> 
                <div class="card shadow border-0 rounded-3">

                    
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h5 class="mb-0 fw-bold">Listado de Municipios</h5>
                    </div>

                    
                    <div class="card-body p-4">

                        
                        <div class="d-flex justify-content-end mb-3">
                            <a class="btn btn-primary" href="{{ route('municipios.create') }}">
                                Agregar Nuevo Municipio
                            </a>
                        </div>

                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-center">

                                <thead class="table-light">
                                    <tr class="text-secondary">
                                        <th>#</th>
                                        <th>Nombre del Municipio</th>
                                        <th style="width: 180px;">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($municipios as $municipio)
                                        <tr>
                                            <td class="fw-bold">{{$loop->iteration}}</td>

                                            <td class="fw-semibold">
                                                {{$municipio->nombre}}
                                            </td>

                                            <td>
                                                <div class="d-flex justify-content-center gap-2">

                                                    <a href="{{ route('municipios.edit', $municipio) }}" 
                                                    class="btn btn-sm btn-outline-primary">
                                                        Editar
                                                    </a>

                                                    <form action="{{ route('municipios.destroy', $municipio) }}" 
                                                        method="POST"
                                                        onsubmit="return confirm('¿Eliminar este municipio?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-danger">
                                                            Eliminar
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>
                                        </tr>

                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-muted py-4">
                                                    No hay municipios registrados
                                                </td>
                                            </tr>
                                        @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

@endsection