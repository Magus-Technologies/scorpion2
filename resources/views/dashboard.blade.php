@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <!-- Card -->
            <h3 class="fw-bold mb-3">Módulos</h3>
            <div class="row">
                <div class="col-sm-6 col-md-3">
                    <a class="card card-stats card-primary card-round" href="{{ route('empleados.index') }}">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="bi bi-building"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Crear Empleados</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
