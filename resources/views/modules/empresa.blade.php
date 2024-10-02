@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">EMPRESA</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Empresa</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{route('dashboard')}}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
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
                                            <th class="emcabezado">DNI</th>
                                            <th class="emcabezado">Nombre Completo</th>
                                            <th class="emcabezado">Empresa</th>
                                            <th class="emcabezado">Sede/Planta</th>
                                            <th class="emcabezado">Cargo</th>
                                            <th class="emcabezado">Status</th>
                                            <th class="emcabezado">Acciones</th>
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
