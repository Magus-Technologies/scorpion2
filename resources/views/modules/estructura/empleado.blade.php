@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">{{ strtoupper('Empleados') }}</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Empleados</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createEmpleadoModal">
                                        Agregar Empleado
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th class="emcabezado">{{ strtoupper('DNI') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Nombre') }}
                                                Completo</th>
                                            <th class="emcabezado">{{ strtoupper('Empresa') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Sede') }}/Planta
                                            </th>
                                            <th class="emcabezado">{{ strtoupper('Cargo') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Status') }}</th>
                                            <th class="emcabezado">{{ strtoupper('Acciones') }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="qr-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Qr Empleado</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="display: flex; justify-content: center;">
                    <img id="qr-code" src="" alt="Código QR" />
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addTipoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTipoModalLabel">Agregar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="modelo" hidden>
                    <input type="text" id="select" hidden>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombreT" name="nombre" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="saveTipoBtn">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para agregar empleado -->
    @include('components.modal-create-empleado')
    @include('components.modal-edit-empleado')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @include('partials.empleado-script')
    @stack('empleado-script')
@endsection
