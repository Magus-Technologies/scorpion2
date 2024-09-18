@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Empresa</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Empresa</div>
                                <div class="card-tools">
                                    <button class="btn btn-label-success btn-round btn-sm me-2" data-bs-toggle="modal"
                                        data-bs-target="#createEmpleadoModal">
                                        Agregar Empresa
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="table">
                                    <thead>
                                        <tr>
                                            <th style="text-align: center;">DNI</th>
                                            <th style="text-align: center;">Nombre Completo</th>
                                            <th style="text-align: center;">Empresa</th>
                                            <th style="text-align: center;">Sede/Planta</th>
                                            <th style="text-align: center;">Cargo</th>
                                            <th style="text-align: center;">Status</th>
                                            <th style="text-align: center;">Acciones</th>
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
    @include('components.modal-create-empresa')
    {{-- @include('components.modal-edit-empleado') --}}


    @include('partials.empresa-script')
    @stack('empresa-script')
@endsection
