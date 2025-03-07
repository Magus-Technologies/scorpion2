@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-3 mb-5 bg-body rounded" style="width: 22rem;">
        <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0">Fotocheck del Empleado</h4>
        </div>
        <div class="card-body text-center">
            <img src="https://magus-qa.com/scorpion/public/storage/images/nFMv0kW4fB0kVo448RFbFO7ZTLcPew0TLsyMqXqz.jpg" 
                class="card-img-top rounded-circle border border-3 mb-3" 
                style="width: 150px; height: 150px; object-fit: cover;" 
                alt="Foto del empleado">

            <h5 class="card-title fw-bold">{{ $empleado->nombre }}</h5>
            
            <p class="card-text">
                <i class="bi bi-credit-card-2-front"></i> <strong>DNI:</strong> {{ $empleado->dni }}
            </p>
            <p class="card-text">
                <i class="bi bi-person-badge"></i> <strong>Cargo:</strong> {{ $empleado->cargo }}
            </p>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-primary"><i class="bi bi-printer"></i> Imprimir</button>
        </div>
    </div>
</div>
@endsection
