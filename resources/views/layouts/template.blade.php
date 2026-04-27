<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sistema Médico IMSS</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body { background-color: #f0f2f5; }
        .sidebar { min-vh-100; background-color: white; shadow: 0 0 10px rgba(0,0,0,0.1); }
        .nav-link { color: #333; padding: 12px 20px; display: flex; align-items: center; }
        .nav-link:hover { background-color: #f8f9fa; color: #0d6efd; }
        .nav-link img { width: 25px; margin-right: 15px; }
        .header-azul { background-color: #0d6efd; color: white; padding: 15px 25px; }
    </style>
</head>
<body>

    <div class="header-azul shadow-sm">
        <h4 class="m-0 fw-bold">Sistema de Gestión Médica</h4>
    </div>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 d-md-block sidebar shadow-sm p-0">
                <div class="position-sticky">
                    <h6 class="text-center py-4 fw-bold text-muted border-bottom">Operación a realizar</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('tipos') }}">
                                <img src="{{ asset('img/tipo.png') }}"> Tipos de Unidad
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('unidades') }}">
                                <img src="{{ asset('img/unidad.png') }}"> Unidad
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('derechohabientes') }}">
                                <img src="{{ asset('img/derecho.jpg') }}"> Derechohabientes
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('medicos') }}">
                                <img src="{{ asset('img/medico.png') }}"> Medicos
                            </a>
                        </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ url('especialidades') }}">
                                  <img src="{{ asset('img/especialidad.png') }}"> Especialidad Medica
                              </a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ url('consultorios') }}">
                                  <img src="{{ asset('img/consultorio.png') }}"> Consultorios
                              </a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ url('turnos') }}">
                                  <img src="{{ asset('img/turno.png') }}"> Turnos
                              </a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="{{ url('citas') }}">
                                  <img src="{{ asset('img/cita.png') }}"> Agenda Citas
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('consultas') }}">
                                  <img src="{{ asset('img/consulta.jpg') }}"> Consulta
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('municipios') }}">
                                  <img src="{{ asset('img/Municipio.png') }}"> Municipio
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('unidadespecialidades') }}">
                                  <img src="{{ asset('img/unidad_especialidad.jpg') }}"> Asignar Especialidad a Unidad
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('medicoespecialidades') }}">
                                  <img src="{{ asset('img/Especialidad_medica.png') }}">Asignar  Especialidad a Medico
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('dias') }}">
                                  <img src="{{ asset('img/Dia.png') }}"> Día 
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('disponibilidades') }}">
                                  <img src="{{ asset('img/disponobilidad.png') }}"> Disponibilidad de Medico
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('direcciones') }}">
                                  <img src="{{ asset('img/Direccion.png') }}"> Direccion
                              </a>
                            </li>
                            <li class="nav-item">
                              <a class="nav-link" href="{{ url('bloques') }}">
                                  <img src="{{ asset('img/bloque.png') }}"> Bloque de Horario
                              </a>
                            </li>
                        </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    @yield("content")
                </div>
            </main>
        </div>
    </div>

</body>
</html>