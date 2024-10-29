@extends('layout')

@section('content')
    <div class="container">
        <div class="page-inner">
            <h3 class="fw-bold mb-4 text-start">Módulos</h3>
            <div class="container-fluid">
                @foreach ($modulosAgrupados as $title => $modulo)
                    <div class="card card-round">
                        <div class="card-body">
                            <h3 class="fw-bold fs-4 mb-3 text-start">{{ $title }}</h3>
                            <div class="modules">
                                @foreach ($modulo as $mod)
                                    <div class="box" style="background-image: url('{{ asset($mod->fondo) }}');">
                                        <div class="circle"></div>
                                        <div class="contenido">
                                            <img src="{{ asset($mod->img) }}">
                                            <h2>{{ $mod->nombre }}</h2>
                                        </div>
                                        <a href="{{ $mod->ruta ? route($mod->ruta) : '#' }}" class="enlace"></a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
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
