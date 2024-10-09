@extends('layout')

@section('content')
    <style>
        /* Lista principal - Organización */
        #organizacion {
            list-style-type: none;
            padding-left: 20px;
        }

        #organizacion li {
            margin: 10px 0;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }

        #organizacion li:hover {
            background-color: #f0f0f0;
        }

        /* Clase que indica que un elemento se puede desglosar */
        .desglosable {
            cursor: pointer;
            font-weight: bold;
            color: #2980b9;
        }

        .desglosable:hover {
            color: #1c6ea4;
        }

        /* Niveles de la organización */
        .empresa {
            font-weight: bold;
            color: #27ae60;
        }

        .planta {
            font-weight: bold;
            color: #e74c3c;
        }

        .area {
            font-weight: bold;
            color: #8e44ad;
        }

        /* Listas ocultas inicialmente */
        #organizacion .sub-lista {
            display: none;
        }

        /* Fondos más suaves para los niveles */
        .list-item-empresa {
            background-color: #e6f4ea !important;
        }

        .list-item-planta {
            background-color: #fbe2e2 !important;
        }

        .list-item-area {
            background-color: #f3e5f5 !important;
        }
    </style>
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <div class="container">
        <div class="page-inner">
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                <div>
                    <h3 class="fw-bold mb-3">ESTRUCTURA ORGANIZACIONAL</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-head-row">
                                <div class="card-title">Estructura organizacional</div>
                                <div class="card-tools">

                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul id="organizacion">
                                @foreach ($organizaciones as $organizacion)
                                    <!-- Organización / Empresa -->
                                    <li class="list-item-empresa desglosable">
                                        <i class="fa fa-building"></i> {{ $organizacion->razon_social }}
                                        @if ($organizacion->empresas->count())
                                            <ul class="sub-lista">
                                                @foreach ($organizacion->empresas as $empresa)
                                                    <!-- Empresa -->
                                                    <li class="list-item-planta desglosable">
                                                        <i class="fa fa-industry"></i> {{ $empresa->razon_social }}
                                                        @if ($empresa->plantas->count())
                                                            <ul class="sub-lista">
                                                                @foreach ($empresa->plantas as $planta)
                                                                    <!-- Planta -->
                                                                    <li class="list-item-planta desglosable">
                                                                        <i class="fa fa-sitemap"></i> {{ $planta->denominacion_planta }}
                                                                        @if ($planta->areas->count())
                                                                            <ul class="sub-lista">
                                                                                @foreach ($planta->areas as $area)
                                                                                    <!-- Área -->
                                                                                    <li class="list-item-area">
                                                                                        <i class="fa fa-sitemap"></i>
                                                                                        {{ $area->denominacion_area }}
                                                                                    </li>
                                                                                @endforeach
                                                                            </ul>
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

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
        $(document).ready(function() {
            // Inicialmente ocultar todas las sublistas
            $("#organizacion .sub-lista").hide();

            // Al hacer clic en un elemento desglosable, se muestra/oculta su sub-lista
            $(".desglosable").on("click", function(event) {
                $(this).children(".sub-lista").slideToggle(); // Mostrar u ocultar la sublista
                event.stopPropagation(); // Evitar que el evento se propague a otros niveles
            });
        });
    </script>
@endsection
