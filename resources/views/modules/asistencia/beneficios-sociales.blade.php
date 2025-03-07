@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header bg-primary">
                            <div class="card-head-row d-flex justify-content-between align-items-center">
                                <div class="card-title text-white">Beneficios Sociales</div>
                                <div class="d-flex gap-3 align-items-center justify-content-center">
                                    <div class="button-seller">
                                        <input type="month" name="be-periodo" id="be-periodo"
                                            class="form-control bg-light text-dark border border-primary">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex flex-wrap justify-content-start">
                                @foreach ($bancos as $banco)
                                    <div class="col-md-2 col-sm-4 col-6 mb-2">
                                        <div class="card border-primary"
                                            style="background-color: #f0f9ff; min-height: 80px;">
                                            <div class="card-body d-flex justify-content-between align-items-center p-2">
                                                <div class="text-white p-1 d-flex flex-column justify-content-center"
                                                    style="border-radius: 5px; min-width: 50%;">
                                                    <h6 class="card-title mb-0" style="font-size: 1.1rem;">
                                                        {{ $banco->empleados }}</h6>
                                                    <h6 class="card-title mb-0" style="font-size: 1.1rem;">
                                                        {{ $banco->banco_sueldo }}</h6>
                                                    <small class="text-black" style="font-size: 0.90rem;">Total
                                                        Sueldo</small>
                                                </div>
                                                <div class="text-right p-1">
                                                    <h5 class="text-black mb-0" style="font-size: 1.2rem;">S/
                                                        {{ number_format($banco->total, 2, '.', ',') }}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                        <div class="card-body">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a class="nav-link active" id="link-empleados" data-bs-toggle="pill"
                                        href="#admin">Administrativo</a>
                                </li>
                            </ul>

                            <div class="tab-content mt-3">
                                <div id="admin" class="tab-pane fade show active">
                                    <div class="button-seller d-flex justify-content-between align-items-center gap-3">
                                        <div class="d-flex flex-grow-1 justify-content-between">
                                            <div class="flex-grow-1 me-3">
                                                <label for="tipo_pago">Tipo de Pago:(*)</label>
                                                <select id="tipo_pago_data" required name="tipo_pago"
                                                    class="form-control w-100">
                                                    <option value="mensual">MENSUAL</option>
                                                    <option value="quincenal">QUINCENAL</option>
                                                    <option value="semanal">SEMANAL</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-primary" id="generarBoleta">
                                                <i class="bi bi-bar-chart-line" style="color: #fff;"></i>
                                                Generar Boletas
                                            </button>
                                            <button type="button" class="btn btn-success" id="generarReporte">
                                                <i class="bi bi-file-earmark-spreadsheet" style="color: #fff;"></i>
                                                Generar Reporte
                                            </button>
                                            <button type="button" class="btn btn-dark" id="generarTxt">
                                                <i class="bi bi-file-earmark-text" style="color: #fff;"></i>
                                                Generar TXT
                                            </button>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="mt-4">
                                        <div class="table-responsive">
                                            <table class="table" id="table-beneficios">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center"><i class="bi bi-arrow-down-circle"></i></th>
                                                        <th class="text-center">Documento</th>
                                                        <th class="text-center">Apellidos y nombres</th>
                                                        <th class="text-center">Cuspp</th>
                                                        <th class="text-center">Inicio Contrato</th>
                                                        <th class="text-center">Fin Contrato</th>
                                                        <th class="text-center">Del</th>
                                                        <th class="text-center">Al</th>
                                                        <th class="text-center">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Los datos se cargarán dinámicamente -->
                                                </tbody>
                                            </table>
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


    <script>
        $(document).ready(function() {
            const today = new Date();
            const year = today.getFullYear();
            const month = (today.getMonth() + 1).toString().padStart(2, '0');
            const formattedDate = `${year}-${month}`;
            $('#be-periodo').val(formattedDate);

            var table = $('#table-beneficios').DataTable({
                responsive: true,
                "ajax": {
                    "url": "{{ route('beneficios.getEmpleados') }}",
                    "data": function(d) {
                        d.periodo = $('#be-periodo').val();
                        d.tipo_pago = $('#tipo_pago_data').val();
                    },
                    "dataSrc": ""
                },
                "order": [
                    [0, "desc"]
                ],
                "columns": [{
                        "data": "id"
                    },
                    {
                        "data": "dni"
                    },
                    {
                        "data": "nombre"
                    },
                    {
                        "data": "cuspp"
                    },
                    {
                        "data": "inicio_contrato"
                    },
                    {
                        "data": "fin_contrato"
                    },
                    {
                        "data": "del"
                    },
                    {
                        "data": "al"
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            return ` 
                                <a type="button" target='_blank' onclick="boletaEmpleado(${data.id})" title="Info. Beneficios" class="btn btn-dark mb-2" id="btn-info-declaracion">
                                   <i class="bi bi-file-earmark-text" style="color: white;"></i>
                                </a>
                            `;
                        }
                    }
                ]
            });

            $('#be-periodo').on('change', function() {
                table.ajax.reload();
            });
            $('#tipo_pago_data').on('change', function() {
                table.ajax.reload();
            });

        });


        var tobreros = $('#table-obreros').DataTable({
            responsive: true,
            "ajax": {
                "url": "{{ route('beneficios.getObreros') }}",
                "data": function(d) {
                    d.tipo_pago = $('#tipo_pago_ob').val();
                },
                "dataSrc": ""
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "dni"
                },
                {
                    "data": "nombre"
                },
                {
                    "data": "categoria"
                },
                {
                    "data": "num_hijos"
                },
                {
                    "data": "fecha_nacimiento"
                },
                {
                    "data": "pension"
                },
                {
                    "data": "cussp"
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return ` 
                                <a type="button" onclick="pdfObrero(${data.id})"  title="Info. Obreros" class="btn btn-dark mb-2" id="btn-info-declaracion">
                                   <i class="bi bi-file-earmark-text" style="color: white;"></i>
                                </a>
                            `;
                    }
                }
            ]
        })

        $('#tipo_pago_ob').on('change', function() {
            tobreros.ajax.reload();
        });

        function pdfObrero(id) {
            let ruta = "{{ route('beneficios.getPdfObrero') }}";
            let periodo = $('#be-periodo').val().split('-');
            let mes = periodo[1];
            let anio = periodo[0];
            let url = `${ruta}?id=${id}&mes=${mes}&anio=${anio}`;
            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    id,
                    mes,
                    anio
                },
                success: function(data, textStatus, jqXHR) {
                    window.location.href = url;
                },
            });

        }

        $('#obrerosTxt').on('click', function() {

            let ruta = "{{ route('beneficios.getTxtObrero') }}"
            let periodo = $('#be-periodo').val().split('-');
            let mes = parseInt(periodo[1]);
            let anio = parseInt(periodo[0]);
            let tipo_pago = $('#tipo_pago_ob').val();

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    mes: mes,
                    anio: anio,
                    tipo_pago: tipo_pago
                },
                success: function(response) {
                    let blob = new Blob([response.data], {
                        type: 'text/plain'
                    });
                    let url = URL.createObjectURL(blob);
                    let a = document.createElement('a');

                    a.href = url;
                    a.download = response.fileName;
                    document.body.appendChild(a);
                    a.click();

                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }
            });
        })


        function boletaEmpleado(id) {
            let ruta = "{{ route('beneficios.generateBoleta') }}";
            let periodo = $('#be-periodo').val().split('-');
            let mes = parseInt(periodo[1]);
            let anio = parseInt(periodo[0]);
            let url = `${ruta}?id=${id}&mes=${mes}&anio=${anio}`;

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    id,
                    mes,
                    anio
                },
                success: function(data, textStatus, jqXHR) {
                    window.open(url, '_blank'); // Abre la URL en una nueva pestaña
                },
            });
        }


        $('#generarBoleta').click(function() {
            let ruta = "{{ route('beneficios.generateZip') }}"
            let periodo = $('#be-periodo').val().split('-');
            let tipo_pago = $('#tipo_pago_data').val();
            let mes = parseInt(periodo[1]);
            let anio = parseInt(periodo[0]);

            Swal.fire({
                title: 'Cargando...',
                text: 'Por favor, espera mientras se obtienen los datos.',
                allowOutsideClick: false,
                showConfirmButton: false,
                onBeforeOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    mes: mes,
                    anio: anio,
                    tipo_pago: tipo_pago
                },
                success: function(response) {
                    window.location.href = ruta + '?mes=' + mes + '&anio=' + anio + '&tipo_pago=' +
                        tipo_pago;
                    Swal.close();
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al obtener los datos. Intenta nuevamente.'
                    });
                    Swal.close();
                }
            });

        })
        $('#generarTxt').click(function() {
            let ruta = "{{ route('beneficios.generateTxt') }}"
            let periodo = $('#be-periodo').val().split('-');
            let mes = parseInt(periodo[1]);
            let anio = parseInt(periodo[0]);
            let tipo_pago = $('#tipo_pago_data').val();

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    mes: mes,
                    anio: anio,
                    tipo_pago: tipo_pago
                },
                success: function(response) {

                    let blob = new Blob([response.data], {
                        type: 'text/plain'
                    });
                    let url = URL.createObjectURL(blob);
                    let a = document.createElement('a');

                    a.href = url;
                    a.download = response.fileName;
                    document.body.appendChild(a);
                    a.click();

                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }
            });

        })

        $('#generarReporte').click(function() {
            let ruta = "{{ route('beneficios.generateExcel') }}"
            let periodo = $('#be-periodo').val().split('-');
            let mes = periodo[1];
            let anio = periodo[0];
            let tipo_pago = $('#tipo_pago_data').val();

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    mes: mes,
                    anio: anio,
                    tipo_pago: tipo_pago
                },
                success: function(response) {
                    window.location.href = ruta + '?mes=' + mes + '&anio=' + anio
                }
            });

        })

        $('#generarBoletaObrero').on('click', function() {
            let ruta = "{{ route('beneficios.generateZipObrero') }}"
            let periodo = $('#be-periodo').val().split('-');
            let tipo_pago = $('#tipo_pago_ob').val();
            let mes = parseInt(periodo[1]);
            let anio = parseInt(periodo[0]);

            Swal.fire({
                title: 'Cargando...',
                text: 'Por favor, espera mientras se obtienen los datos.',
                allowOutsideClick: false,
                showConfirmButton: false,
                onBeforeOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: ruta,
                type: "GET",
                data: {
                    mes: mes,
                    anio: anio,
                    tipo_pago: tipo_pago
                },
                success: function(response) {
                    window.location.href = ruta + '?mes=' + mes + '&anio=' + anio + '&tipo_pago=' +
                        tipo_pago;
                    Swal.close();
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al obtener los datos. Intenta nuevamente.'
                    });
                    Swal.close();
                }
            });
        })
    </script>
@endsection
