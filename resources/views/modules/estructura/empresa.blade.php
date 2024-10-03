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
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#createOrganizacionModal">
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
                                            <th class="emcabezado">RUC</th>
                                            <th class="emcabezado">Razón Social</th>
                                            <th class="emcabezado">Dirección</th>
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

    <div class="modal fade" id="createOrganizacionModal" tabindex="-1" aria-labelledby="createEmpleadoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createEmpleadoModalLabel">Grupo/Organización</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formOranizacion" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="text" name="id_organizacion" id="id_organizacion" hidden>
                        <div class="row">
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Ruc</label>
                                <div class="input-group">
                                    <input type="text" class="form-control documento" id="ruc_grupo" name="ruc"
                                        required>
                                    <button class="btn btn-primary mt-2y search-btn" type="button" data-tipo="ruc"
                                        data-razon="razon_social_grupo" data-dirreccion="direccion_grupo">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="nombre_completo">Razón Social</label>
                                <input type="text" class="form-control" id="razon_social_grupo" name="razon_social"
                                    required readonly>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="lugar_nacimiento">Dirección</label>
                                <input type="text" class="form-control" id="direccion_grupo" name="direccion">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="listadoEmpresaModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Empresa / Compañía</h5>
                    <div class="ms-auto">
                        <button data-bs-toggle="tooltip" title="Nueva Empresa" class="btn btn-info addEmpresa"><i
                                class="bi bi-plus-circle"></i>Nueva Empresa/Compañía</button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table" id="tableResiduo">
                            <input type="text" value="" hidden id="idOrganizacion">
                            <thead>
                                <tr>
                                    <th scope="col" style="font-size: 10px">Razón Social</th>
                                    <th scope="col" style="font-size: 10px">RUC</th>
                                    <th scope="col" style="font-size: 10px">Dirección</th>
                                    <th scope="col" style="font-size: 10px">Telefono</th>
                                    <th scope="col" style="font-size: 10px">Correo</th>
                                    <th scope="col" style="font-size: 10px">Condición</th>
                                    <th scope="col" style="font-size: 10px">DNI / C.E.</th>
                                    <th scope="col" style="font-size: 10px">Nombres y Apellidos</th>
                                    <th scope="col" style="font-size: 10px">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retornar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="createEmpresaModal" tabindex="-1" aria-labelledby="createEmpleadoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createEmpleadoModalLabel">Crear Empresa</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEmpresa" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="text" name="id_organizacion" id="idOrganizacionN">
                        <input type="text" name="id_empresa" id="idEmpresa">
                        <div class="row">
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Ruc</label>
                                <div class="input-group">
                                    <input type="text" class="form-control documento" id="ruc_empresa"
                                        name="ruc" required>
                                    <button class="btn btn-primary mt-2y search-btn" type="button" data-tipo="ruc"
                                        data-razon="razon_social_empresa" data-dirreccion="direccion_empresa">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="fecha_fin_contrato">Razón Social</label>
                                <input type="text" class="form-control" id="razon_social_empresa"
                                    name="razon_social" readonly>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="direccion">Dirección</label>
                                <input type="text" class="form-control" id="direccion_empresa"
                                    name="direccion">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="fecha_fin_contrato">Telefono</label>
                                <input type="text" class="form-control" id="telefono_empresa"
                                    name="telefono">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="correo">Correo</label>
                                <input type="email" class="form-control" id="correo_empresa" name="correo">
                            </div>
                            <div class="form-group col-md-4">
                                <label for="condicion">Condición</label>
                                <select name="condicion" id="condicion_empresa" class="form-control">
                                    <option value="titular">Titular</option>
                                    <option value="contratista">Contratista</option>
                                    <option value="otros">Otros</option>
                                </select>
                            </div>
                            <h5>Representante legal</h5>
                            <hr>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">DNI / C.E.</label>
                                <div class="input-group">
                                    <input type="text" class="form-control documento" id="dni_empresa"
                                        name="dni" required>
                                    <button class="btn btn-primary mt-2y search-btn" type="button" id="search-btn"
                                        data-tipo="dni" data-razon="nombres_empresa" data-dirreccion="">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3 form-group col-md-4">
                                <label for="dni" class="form-label">Nombres y Apellidos</label>
                                <input type="text" class="form-control" id="nombres_empresa" name="nombre"
                                    required readonly>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para agregar empleado -->
    {{-- @include('components.modal-create-organizacion') --}}
    {{-- @include('components.modal-edit-empleado') --}}

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @include('partials.empresa-script')
    @stack('empresa-script')
@endsection
