@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Empleados</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Empleados</div>
                                <div class="card-tools">
                                    <button class="btn btn-label-success btn-round btn-sm me-2" data-bs-toggle="modal"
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
                                            <th>DNI</th>
                                            <th>Nombre Completo</th>
                                            <th>Status</th>
                                            <th>Operación</th>
                                            <th>F.Nac.</th>
                                            <th>Edad</th>
                                            <th>Sexo</th>
                                            <th>Estado Civil</th>
                                            <th>Cargo</th>
                                            <th>Jornada</th>
                                            <th>Acciones</th>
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

    <!-- Modal para agregar empleado -->
    @include('components.modal-create-empleado')
    @include('components.modal-edit-empleado')


    @include('partials.empleado-script')
    @stack('empleado-script')
@endsection
