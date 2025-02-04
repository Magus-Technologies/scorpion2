@extends('layout')

@section('content')
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">VENTA</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Generar Venta</div>
                                <div class="card-tools">
                                    <a class="btn btn-primary" href="{{ route('dashboard') }}">
                                        Retornar
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Venta de Productos -->
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="mt-4">Detalle Venta</h5>
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Producto</th>
                                                        <th>Cantidad</th>
                                                        <th>P. Unit.</th>
                                                        <th>Parcial</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @foreach ($servicios as $k => $servicio)
                                                        <tr>
                                                            <td>{{ $k + 1 }}</td>
                                                            <td>{{ $servicio['nombre'] }}</td>
                                                            <td>1</td>
                                                            <td>{{ $servicio['costo'] ?? 0.0 }}</td>
                                                            <td>{{ $servicio['costo'] ?? 0.0 }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Información Adicional -->
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label">Aplicar IGV Venta</label>
                                                <select class="form-select">
                                                    <option value="si">Sí</option>
                                                    <option value="no">No</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Documento</label>
                                                <select class="form-select" name="documento" id="documento">
                                                    <option @selected($propuesta->tipo_doc == 'Boleta') value="Boleta de Venta">BOLETA DE
                                                        VENTA</option>
                                                    <option @selected($propuesta->tipo_doc == 'Factura') value="FACTURA">FACTURA</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipo de Pago</label>
                                                <select class="form-select">
                                                    <option @selected($propuesta->tipo_doc == 'Al contado') value="Al contado">Al contado
                                                    </option>
                                                    <option @selected($propuesta->tipo_doc == 'Crédito a 15 días') value="Crédito a 15 días">Crédito a
                                                        15 días</option>
                                                    <option @selected($propuesta->tipo_doc == 'Crédito a 30 días') value="Crédito a 30 días">Crédito a
                                                        30 días</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Método de Pago</label>
                                                <select class="form-select" name="metodo_pago" id="metodoPago">
                                                    <option value="1">TRANSFERENCIA BANCO BCP</option>
                                                    <option value="2">TRANSFERENCIA BANCO NACION</option>
                                                    <option value="3">TRANSFERENCIA BANCO INTERBANK</option>
                                                    <option value="4">TRANSFERENCIA BANCO BBVA</option>
                                                    <option value="5">YAPE</option>
                                                    <option value="6">PLIN</option>
                                                    <option value="10">POS </option>
                                                    <option value="11">TRANSFERENCIA BANCO SCOTIABANK</option>
                                                    <option value="12">EFECTIVO</option>
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="form-label">Serie</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $documento->serie }}" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Número</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $documento->numero }}" readonly>
                                                </div>
                                            </div>
                                            <div class="mb-3 mt-3">
                                                <label class="form-label">Moneda</label>
                                                <select class="form-select">
                                                    <option value="soles">SOLES</option>
                                                    <option value="dolares">DÓLARES</option>
                                                </select>
                                            </div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Fecha emisión</label>
                                                    <input type="date" name="fecha_emision" class="form-control"
                                                        value="{{ date('Y-m-d') }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Fecha vencimiento</label>
                                                    <input type="date" name="fecha_vencimiento" class="form-control"
                                                        value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <h5>Cliente</h5>
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="Ingrese Documento"
                                                    value="{{ $empresa->ruc }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="Nombre del Cliente"
                                                    value="{{ $empresa->razon_social }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="Dirección 1"
                                                    value="{{ $empresa->direccion }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="Dirección 2">
                                            </div>
                                            <a href="{{ route('ventas.pdfVenta', ['id' => $id]) }}" id="guardar-venta"
                                                target="_blank" class="btn btn-primary w-100">Guardar</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        window.addEventListener("pageshow", function(event) {
            if (event.persisted) {
                location.reload(); // Recarga la página si el usuario regresa
            }
        });

        let token = "{{ csrf_token() }}";

        $('#guardar-venta').click(function(e) {
            e.preventDefault();

            $.ajax({
                type: "POST",
                url: "{{ route('ventas.saveVenta') }}",
                data: {
                    _token: token,
                    fecha_emision: $('input[name="fecha_emision"]').val(),
                    fecha_vencimiento: $('input[name="fecha_vencimiento"]').val(),
                    metodoPago: $('select[name="metodo_pago"]').val(),
                    id: '{{ $id }}',
                },
                success: function(response) {
                    Swal.fire({
                        title: "Venta Guardada",
                        text: "La venta se ha guardado correctamente.",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Redirigir a la nueva ruta en la misma pestaña
                        window.location.href = "{{ route('ventas.pdfVenta', ['id' => $id]) }}";
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: "Error",
                        text: "Hubo un problema al guardar la venta.",
                        icon: "error"
                    });
                }
            });
        });
    </script>
@endsection
