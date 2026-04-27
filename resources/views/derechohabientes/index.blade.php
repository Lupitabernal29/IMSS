@extends("layouts.template")

@section("content")

    <div class="row justify-content-center">
        <div class="col-md-11"> <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold">Listado de Derechohabientes</h4>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-end mb-3">
                        <a class="btn btn-primary shadow-sm" href="{{route('derechohabientes.create')}}">
                            <i class="bi bi-plus-circle"></i> Agregar Nuevo Derechoabiente
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light border-bottom">
                                <tr class="text-secondary">
                                    <th>No. Derechohabiente</th>
                                    <th>NSS</th>
                                    <th>Nombre</th>
                                    <th>Apellido Paterno</th>
                                    <th>Apellido Materno</th>
                                    <th>Sexo</th>
                                    <th>Telefono</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                            @foreach($derechohabientes as $derechohabiente)
                                <tr>
                                    <td class="fw-bold text-primary">{{$loop->index+1}}</td>
                                  
                                    <td>{{$derechohabiente->NSS}}</td>
                                    <td>{{$derechohabiente->nombre}}</td>
                                    <td>{{$derechohabiente->apellido_paterno}}</td>
                                     <td>{{$derechohabiente->apellido_materno}}</td>
                                    <td>{{$derechohabiente->sexo}}</td>
                                    <td>{{$derechohabiente->telefono}}</td>
                                    
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="{{ route('derechohabientes.edit', $derechohabiente) }}" 
                                            class="btn btn-outline-primary btn-sm me-2" 
                                            title="Editar">
                                                <i class="bi bi-pencil-square"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('derechohabientes.destroy', $derechohabiente) }}" method="POST" class="m-0" onsubmit="return confirm('¿Estás seguro de eliminar este derechohabiente?')">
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