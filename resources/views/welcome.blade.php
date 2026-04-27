@extends("layouts.template")

@section("content")
    <div class="text-center py-5">
        <h2 class="fw-bold">Bienvenido al Sistema IMSS</h2>
        <hr class="w-25 mx-auto">
        
        <p class="lead text-muted px-5">
            El propósito de este sistema es apoyar la organización y el control de la información médica de una manera práctica y accesible. 
            Ayudando a mantener un mejor seguimiento de las actividades.
        </p>

        <div class="mt-4">
            <img src="{{ asset('img/IMSS.png') }}" class="img-fluid p-3 bg-white border rounded shadow-sm" style="max-width: 380px;">
        </div>

        <div class="mt-5">
            <button class="btn btn-primary px-4 py-2 fw-bold">Gestión Médica</button>
        </div>
    </div>
@endsection