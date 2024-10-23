@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <h3 class="fw-bold mb-4 text-start">Módulos</h3>
            <div class="container-fluid">
                <div class="card card-round">
                    <div class="card-body">
                        <h3 class="fw-bold fs-4 mb-3 text-start">Empresa</h3>
                        <div class="modules">
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Crear Empresa</h2>
                                </div>
                                <a href="{{ route('empresa.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Crear Empleados</h2>
                                </div>
                                <a href="{{ route('empleados.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Listado Vehiculos</h2>
                                </div>
                                <a href="{{ route('vehiculos.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Asistencia</h2>
                                </div>
                                <a href="{{ route('asistencia.index') }}" class="enlace"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-round">
                    <div class="card-body">
                        <h3 class="fw-bold fs-4 mb-3 text-start">Ventas</h3>
                        <div class="modules">
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Cotizaciones</h2>
                                </div>
                                <a href="{{ route('cotizaciones.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Propuesta Técnica y Económica</h2>
                                </div>
                                <a href="{{ route('propuesta.index') }}" class="enlace"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-round">
                    <div class="card-body">
                        <h3 class="fw-bold fs-4 mb-3 text-start">Recolección de Residuos</h3>
                        <div class="modules">
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Recolección</h2>
                                </div>
                                <a href="{{ route('recoleccion.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Puntos de Acopio</h2>
                                </div>
                                <a href="{{ route('puntos-acopio.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Residuos</h2>
                                </div>
                                <a href="{{ route('residuos.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Código de Basilea</h2>
                                </div>
                                <a href="{{ route('codigos-basilea.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Auxiliares</h2>
                                </div>
                                <a href="{{ route('auxiliares.index') }}" class="enlace"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-round">
                    <div class="card-body">
                        <h3 class="fw-bold fs-4 mb-3 text-start">Orden de Trabajo</h3>
                        <div class="modules">
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Mis Ordenes de Trabajo</h2>
                                </div>
                                <a href="#" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Adm. Ordenes de Trabajo</h2>
                                </div>
                                <a href="#" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Peligros</h2>
                                </div>
                                <a href="{{ route('peligros.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ route('riesgos.index') }}">
                                    <h2>Riesgos</h2>
                                </div>
                                <a href="{{ route('codigos-basilea.index') }}" class="enlace"></a>
                            </div>
                            <div class="box" style="background-image: url('{{ asset('img/bg/bg1.png') }}');">
                                <div class="circle"></div>
                                <div class="contenido">
                                    <img src="{{ asset('img/icons/icon1.svg') }}">
                                    <h2>Controles</h2>
                                </div>
                                <a href="{{ route('controles.index') }}" class="enlace"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const boxes = document.querySelectorAll('.modules .box');

            boxes.forEach(box => {
                box.addEventListener('mouseenter', () => {
                    boxes.forEach(b => {
                        if (b !== box) {
                            b.classList.add('dimmed');
                        }
                    });
                    box.classList.add('hovered');
                });

                box.addEventListener('mouseleave', () => {
                    boxes.forEach(b => {
                        b.classList.remove('dimmed');
                    });
                    box.classList.remove('hovered');
                });
            });
        });
    </script>
@endsection
