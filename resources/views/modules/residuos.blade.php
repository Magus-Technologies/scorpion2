@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">Residuos</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Listado de Residuos</div>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#residuoModal">
                                        Añadir Residuo
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="tablaResiduos" class="display">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Tipo</th>
                                            <th>Por Peligrosidad</th>
                                            <th>Por Valorización</th>
                                            <th>Estado</th>
                                            <th>Código Basilea</th>
                                            <th>Sub Código Basilea</th>
                                            <th>UM</th>
                                            <th>Descripción</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($residuos as $residuo)
                                            <tr>
                                                <td>{{ $residuo->nombre }}</td>
                                                <td>{{ $residuo->tipo }}</td>
                                                <td>{{ $residuo->por_peligrosidad }}</td>
                                                <td>{{ $residuo->por_valorizacion }}</td>
                                                <td>{{ $residuo->estado }}</td>
                                                <td>{{ $residuo->codigo_basilea }}</td>
                                                <td>{{ $residuo->sub_cod_basilea }}</td>
                                                <td>{{ $residuo->um }}</td>
                                                <td>{{ $residuo->descripcion }}</td>
                                                <td>
                                                    <button class="btn btn-warning editResiduoBtn"
                                                        data-id="{{ $residuo->id }}"><i
                                                            class="bi bi-pencil-square"></i></button>
                                                    <button class="btn btn-danger deleteResiduoBtn"
                                                        data-id="{{ $residuo->id }}"><i
                                                            class="bi bi-trash-fill"></i></button>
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
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="residuoModal" tabindex="-1" aria-labelledby="residuoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="residuoModalLabel">Añadir Residuo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="residuoForm">
                        @csrf
                        <input type="hidden" id="residuoId">
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="nombre" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="nombre" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="tipo" class="form-label">Tipo</label>
                                <select name="tipo" id="tipo" class="form-control">
                                    @foreach ($tipoResiduo as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="por_peligrosidad" class="form-label">Por Peligrosidad</label>
                                <select class="form-control" id="por_peligrosidad" name="por_peligrosidad" required>
                                    <option value="NO PELIGROSOS">NO PELIGROSOS</option>
                                    <option value="PELIGROSOS">PELIGROSOS</option>
                                    <option value="REGIMEN ESPECIAL">REGIMEN ESPECIAL</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="por_valorizacion" class="form-label">Por Valorización</label>
                                <select class="form-control" id="por_valorizacion" name="por_valorizacion" required>
                                    <option value="REAPROVECHABLES">REAPROVECHABLES</option>
                                    <option value="NO REAPROVECHABLES">NO REAPROVECHABLES</option>
                                    <option value="RAEE">RAEE</option>
                                    <option value="NFU">NFU</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="estado" class="form-label">Estado</label>
                                <select class="form-control" id="estado" name="estado" required>
                                    <option value="SOLIDO">SOLIDO</option>
                                    <option value="SEMISOLIDO">SEMISOLIDO</option>
                                    <option value="LIQUIDO">LIQUIDO</option>
                                    <option value="GAS">GAS</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="codigo_basilea" class="form-label">Código Basilea</label>
                                <input type="text" class="form-control" id="codigo_basilea" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="sub_cod_basilea" class="form-label">Sub Código Basilea</label>
                                <input type="text" class="form-control" id="sub_cod_basilea" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="um" class="form-label">Unidad de Medida (UM)</label>
                                <select name="um" id="um" class="form-control">
                                    @foreach ($medidas as $medida)
                                        <option value="{{ $medida->id }}">{{ $medida->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" id="descripcion" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="saveResiduoBtn">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let token = "{{ csrf_token() }}";

        $(document).ready(function() {
            $('#tablaResiduos').DataTable();
        });

        $(document).ready(function() {
            // Crear o editar residuo
            $('#residuoForm').on('submit', function(e) {
                e.preventDefault();

                let id = $('#residuoId').val();
                let url = id ? `{{ env('APP_URL') }}/residuos/${id}` : '{{ env('APP_URL') }}/residuos';
                let method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    type: method,
                    data: {
                        _token: token,
                        nombre: $('#nombre').val(),
                        tipo: $('#tipo').val(),
                        por_peligrosidad: $('#por_peligrosidad').val(),
                        por_valorizacion: $('#por_valorizacion').val(),
                        estado: $('#estado').val(),
                        codigo_basilea: $('#codigo_basilea').val(),
                        sub_cod_basilea: $('#sub_cod_basilea').val(),
                        um: $('#um').val(),
                        descripcion: $('#descripcion').val(),
                    },
                    success: function(response) {
                        $('#residuoModal').modal('hide');
                        location.reload(); // Recargar la página o actualizar la tabla
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al guardar el residuo');
                    }
                });
            });

            // Llenar el modal para editar residuo
            $('.editResiduoBtn').on('click', function() {
                let id = $(this).data('id');

                $.ajax({
                    url: `{{ env('APP_URL') }}/residuos/${id}`,
                    type: 'GET',
                    success: function(residuo) {
                        $('#residuoId').val(residuo.id);
                        $('#nombre').val(residuo.nombre);
                        $('#tipo').val(residuo.tipo);
                        $('#por_peligrosidad').val(residuo.por_peligrosidad);
                        $('#por_valorizacion').val(residuo.por_valorizacion);
                        $('#estado').val(residuo.estado);
                        $('#codigo_basilea').val(residuo.codigo_basilea);
                        $('#sub_cod_basilea').val(residuo.sub_cod_basilea);
                        $('#um').val(residuo.um);
                        $('#descripcion').val(residuo.descripcion);
                        $('#created_at').val(residuo.created_at);
                        $('#updated_at').val(residuo.updated_at);

                        $('#residuoModalLabel').text('Editar Residuo');
                        $('#residuoModal').modal('show');
                    },
                    error: function(error) {
                        console.log(error);
                        alert('Error al cargar los datos del residuo');
                    }
                });
            });

            // Eliminar residuo
            $('.deleteResiduoBtn').on('click', function() {

                let id = $(this).data('id');
                Swal.fire({
                    title: "Esta seguro",
                    text: "¿Desea eliminar la empresa?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Eliminar",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `{{ env('APP_URL') }}/residuos/${id}`,
                            type: 'DELETE',
                            data: {
                                _token: token
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado!",
                                    text: "Registro eliminado correctamente.",
                                    icon: "success"
                                });
                                location.reload();
                            },
                            error: function(error) {
                                console.log(error);
                                alert('Error al eliminar el residuo');
                            }
                        });
                    }
                });

            });

            // Limpiar el modal al abrirlo para crear un nuevo residuo
            $('#residuoModal').on('hidden.bs.modal', function() {
                $('#residuoForm')[0].reset();
                $('#residuoId').val('');
                $('#residuoModalLabel').text('Añadir Residuo');
            });
        });
    </script>
@endsection
