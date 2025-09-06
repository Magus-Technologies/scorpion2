@extends('layout')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Aportaciones Comisiones</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('dashboard') }}">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Planilla</a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Aportaciones Comisiones</a>
                </li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Gestión de Aportaciones y Comisiones</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Tabs Navigation -->
                        <ul class="nav nav-tabs" id="aportacionesTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="aportes-trabajador-tab" data-bs-toggle="tab" 
                                        data-bs-target="#aportes-trabajador" type="button" role="tab">
                                    <i class="fas fa-user-tie me-2"></i>Aportes Trabajador
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="aportes-empleador-tab" data-bs-toggle="tab" 
                                        data-bs-target="#aportes-empleador" type="button" role="tab">
                                    <i class="fas fa-building me-2"></i>Aportes Empleador
                                </button>
                            </li>
                        </ul>

                        <!-- Tabs Content -->
                        <div class="tab-content" id="aportacionesTabContent">
                            <!-- TAB APORTES TRABAJADOR -->
                            <div class="tab-pane fade show active" id="aportes-trabajador" role="tabpanel">
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <!-- Filtros Trabajador -->
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label class="form-label">Año</label>
                                                        <select class="form-select" id="filtroAnoTrabajador">
                                                            <option value="2024" selected>2024</option>
                                                            <option value="2025">2025</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Mes</label>
                                                        <select class="form-select" id="filtroMesTrabajador">
                                                            <option value="1">Enero</option>
                                                            <option value="2">Febrero</option>
                                                            <option value="3">Marzo</option>
                                                            <option value="4">Abril</option>
                                                            <option value="5">Mayo</option>
                                                            <option value="6">Junio</option>
                                                            <option value="7">Julio</option>
                                                            <option value="8">Agosto</option>
                                                            <option value="9">Septiembre</option>
                                                            <option value="10">Octubre</option>
                                                            <option value="11">Noviembre</option>
                                                            <option value="12">Diciembre</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">&nbsp;</label>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-primary" onclick="filtrarAportesTrabajador()">
                                                                <i class="fas fa-search"></i> Buscar
                                                            </button>
                                                            <button type="button" class="btn" style="background-color: #1572e8; color: white;" 
                                                                    onclick="abrirModalTrabajador()">
                                                                <i class="fas fa-plus"></i> Nuevo
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tabla Aportes Trabajador -->
                                        <div class="card mt-3">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table id="tablaTrabajador" class="table table-striped table-hover">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>AFP</th>
                                                                <th>Com. Flujo (%)</th>
                                                                <th>Com. Mixta (%)</th>
                                                                <th>Seguro Vida (%)</th>
                                                                <th>Total (%)</th>
                                                                <th>Tipo Fondo</th>
                                                                <th>Máx. Asegurado</th>
                                                                <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="bodyTablaTrabajador">
                                                            <tr>
                                                                <td colspan="8" class="text-center">No hay datos disponibles</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB APORTES EMPLEADOR -->
                            <div class="tab-pane fade" id="aportes-empleador" role="tabpanel">
                                <div class="row mt-4">
                                    <div class="col-md-12">
                                        <!-- Filtros Empleador -->
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label class="form-label">Año</label>
                                                        <select class="form-select" id="filtroAnoEmpleador">
                                                            <option value="2024" selected>2024</option>
                                                            <option value="2025">2025</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label">Mes</label>
                                                        <select class="form-select" id="filtroMesEmpleador">
                                                            <option value="1">Enero</option>
                                                            <option value="2">Febrero</option>
                                                            <option value="3">Marzo</option>
                                                            <option value="4">Abril</option>
                                                            <option value="5">Mayo</option>
                                                            <option value="6">Junio</option>
                                                            <option value="7">Julio</option>
                                                            <option value="8">Agosto</option>
                                                            <option value="9">Septiembre</option>
                                                            <option value="10">Octubre</option>
                                                            <option value="11">Noviembre</option>
                                                            <option value="12">Diciembre</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">&nbsp;</label>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn btn-primary" onclick="filtrarAportesEmpleador()">
                                                                <i class="fas fa-search"></i> Buscar
                                                            </button>
                                                            <button type="button" class="btn" style="background-color: #1572e8; color: white;" 
                                                                    onclick="abrirModalEmpleador()">
                                                                <i class="fas fa-plus"></i> Nuevo
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tabla Aportes Empleador -->
                                        <div class="card mt-3">
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table id="tablaEmpleador" class="table table-striped table-hover">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th>Código</th>
                                                                <th>Nombre</th>
                                                                <th>Tipo</th>
                                                                <th>Tasa (%)</th>
                                                                <th>Monto Fijo</th>
                                                                <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="bodyTablaEmpleador">
                                                            <tr>
                                                                <td colspan="6" class="text-center">No hay datos disponibles</td>
                                                            </tr>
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
        </div>
    </div>
</div>

<!-- MODAL APORTES TRABAJADOR -->
<div class="modal fade" id="modalTrabajador" tabindex="-1" aria-labelledby="modalTrabajadorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTrabajadorLabel">Gestión de Aportes Trabajador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTrabajador">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Año *</label>
                                <select class="form-select" id="trabajadorAno" required>
                                    <option value="2024" selected>2024</option>
                                    <option value="2025">2025</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Mes *</label>
                                <select class="form-select" id="trabajadorMes" required>
                                    <option value="1">Enero</option>
                                    <option value="2">Febrero</option>
                                    <option value="3">Marzo</option>
                                    <option value="4">Abril</option>
                                    <option value="5">Mayo</option>
                                    <option value="6">Junio</option>
                                    <option value="7">Julio</option>
                                    <option value="8">Agosto</option>
                                    <option value="9">Septiembre</option>
                                    <option value="10">Octubre</option>
                                    <option value="11">Noviembre</option>
                                    <option value="12">Diciembre</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">AFP *</label>
                                <select class="form-select" id="trabajadorAfp" required>
                                    <option value="">Seleccione una AFP</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Comisión Flujo (%) *</label>
                                <input type="number" class="form-control" id="trabajadorComisionFlujo" 
                                       step="0.01" min="0" max="10" required>
                                <small class="text-muted">Entre 0% y 10%</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Comisión Mixta (%) *</label>
                                <input type="number" class="form-control" id="trabajadorComisionMixta" 
                                       step="0.01" min="0" max="10" required>
                                <small class="text-muted">Entre 0% y 10%</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Seguro Vida (%) *</label>
                                <input type="number" class="form-control" id="trabajadorSeguroVida" 
                                       step="0.01" min="0" max="10" required>
                                <small class="text-muted">Entre 0% y 10%</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipo de Fondo *</label>
                                <select class="form-select" id="trabajadorTipoFondo" required>
                                    <option value="1">Fondo 1 (Conservador)</option>
                                    <option value="2" selected>Fondo 2 (Mixto)</option>
                                    <option value="3">Fondo 3 (Crecimiento)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Máximo Asegurado (S/) *</label>
                                <input type="number" class="form-control" id="trabajadorMaximoAsegurado" 
                                       step="0.01" min="1000" required>
                                <small class="text-muted">Mínimo S/ 1,000</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>Total Descuento:</strong> <span id="totalDescuentoTrabajador">0.00%</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #969696; color: white;" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn" style="background-color: #1572e8; color: white;" onclick="guardarTrabajador()">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL APORTES EMPLEADOR -->
<div class="modal fade" id="modalEmpleador" tabindex="-1" aria-labelledby="modalEmpleadorLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEmpleadorLabel">Gestión de Aportes Empleador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEmpleador">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Año *</label>
                                <select class="form-select" id="empleadorAno" required>
                                    <option value="2024" selected>2024</option>
                                    <option value="2025">2025</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Mes *</label>
                                <select class="form-select" id="empleadorMes" required>
                                    <option value="1">Enero</option>
                                    <option value="2">Febrero</option>
                                    <option value="3">Marzo</option>
                                    <option value="4">Abril</option>
                                    <option value="5">Mayo</option>
                                    <option value="6">Junio</option>
                                    <option value="7">Julio</option>
                                    <option value="8">Agosto</option>
                                    <option value="9">Septiembre</option>
                                    <option value="10">Octubre</option>
                                    <option value="11">Noviembre</option>
                                    <option value="12">Diciembre</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Tipo de Aporte *</label>
                                <select class="form-select" id="empleadorTipoAporte" required>
                                    <option value="">Seleccione un tipo de aporte</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="camposEmpleador">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tasa Porcentaje (%)</label>
                                <input type="number" class="form-control" id="empleadorTasaPorcentaje" 
                                       step="0.01" min="0" max="15">
                                <small class="text-muted">Entre 0% y 15%</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Monto Fijo (S/)</label>
                                <input type="number" class="form-control" id="empleadorMontoFijo" 
                                       step="0.01" min="0">
                                <small class="text-muted">Monto fijo en soles</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-warning" id="alertaTipoAporte" style="display: none;">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span id="mensajeTipoAporte"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #969696; color: white;" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn" style="background-color: #1572e8; color: white;" onclick="guardarEmpleador()">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL APLICAR A EMPLEADOS -->
<div class="modal fade" id="modalAplicarEmpleados" tabindex="-1" aria-labelledby="modalAplicarEmpleadosLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAplicarEmpleadosLabel">Aplicar Aportes a Empleados</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Seleccione los empleados a los que desea aplicar esta plantilla de aportes.
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table id="tablaEmpleadosAplicar" class="table table-striped table-sm">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAllEmpleados" onchange="toggleAllEmpleados()">
                                        </th>
                                        <th>DNI</th>
                                        <th>Nombre Completo</th>
                                        <th>Cargo</th>
                                        <th>Pensión</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTablaEmpleadosAplicar">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #969696; color: white;" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn" style="background-color: #1572e8; color: white;" onclick="confirmarAplicacion()">
                    <i class="fas fa-check"></i> Aplicar a Seleccionados
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    inicializarVista();
    configurarEventos();
    configurarValidaciones();
});

// Variables globales
let currentTemplateId = null;
let currentTemplateType = null;
let pensionesData = [];
let tiposAportesData = [];
let empleadosData = [];

function inicializarVista() {
    cargarCatalogos();
    establecerFechaActual();
    filtrarAportesTrabajador();
}

function configurarEventos() {
    // Eventos para cálculos en tiempo real
    document.getElementById('trabajadorComisionFlujo').addEventListener('input', calcularTotalDescuento);
    document.getElementById('trabajadorComisionMixta').addEventListener('input', calcularTotalDescuento);
    document.getElementById('trabajadorSeguroVida').addEventListener('input', calcularTotalDescuento);
    
    // Evento para cambio de tipo de aporte empleador
    document.getElementById('empleadorTipoAporte').addEventListener('change', manejarCambioTipoAporte);
}

function configurarValidaciones() {
    // Validaciones específicas por tab
    const formTrabajador = document.getElementById('formTrabajador');
    const formEmpleador = document.getElementById('formEmpleador');
    
    if (formTrabajador) {
        formTrabajador.addEventListener('submit', validarFormularioTrabajador);
    }
    
    if (formEmpleador) {
        formEmpleador.addEventListener('submit', validarFormularioEmpleador);
    }
}

function establecerFechaActual() {
    const fechaActual = new Date();
    const mesActual = fechaActual.getMonth() + 1;
    const anoActual = fechaActual.getFullYear();
    
    // Establecer mes actual en filtros
    document.getElementById('filtroMesTrabajador').value = mesActual;
    document.getElementById('filtroMesEmpleador').value = mesActual;
    document.getElementById('trabajadorMes').value = mesActual;
    document.getElementById('empleadorMes').value = mesActual;
}

function cargarCatalogos() {
    cargarPensiones();
    cargarTiposAportes();
    cargarEmpleados();
}

function cargarPensiones() {
    fetch('/planilla/api/pensiones')
        .then(response => response.json())
        .then(data => {
            pensionesData = data;
            llenarSelectPensiones();
        })
        .catch(error => {
            console.error('Error al cargar AFPs:', error);
            mostrarError('Error al cargar las AFPs');
        });
}

function llenarSelectPensiones() {
    const select = document.getElementById('trabajadorAfp');
    select.innerHTML = '<option value="">Seleccione una AFP</option>';
    
    pensionesData.forEach(pension => {
        const option = document.createElement('option');
        option.value = pension.id;
        option.textContent = pension.nombre;
        select.appendChild(option);
    });
}

function cargarTiposAportes() {
    fetch('/planilla/api/tipos-aportes-empleador')
        .then(response => response.json())
        .then(data => {
            tiposAportesData = data;
            llenarSelectTiposAportes();
        })
        .catch(error => {
            console.error('Error al cargar tipos de aportes:', error);
            mostrarError('Error al cargar los tipos de aportes');
        });
}

function llenarSelectTiposAportes() {
    const select = document.getElementById('empleadorTipoAporte');
    select.innerHTML = '<option value="">Seleccione un tipo de aporte</option>';
    
    tiposAportesData.forEach(tipo => {
        const option = document.createElement('option');
        option.value = tipo.id;
        option.textContent = `${tipo.codigo} - ${tipo.nombre}`;
        option.dataset.esPorcentaje = tipo.es_porcentaje;
        option.dataset.tasaPorcentaje = tipo.tasa_porcentaje;
        option.dataset.montoFijo = tipo.monto_fijo;
        select.appendChild(option);
    });
}

function cargarEmpleados() {
    // Simulación de carga de empleados activos
    fetch('{{ env('APP_URL') }}/buscar-empleado')
        .then(response => response.json())
        .then(data => {
            empleadosData = data;
        })
        .catch(error => {
            console.error('Error al cargar empleados:', error);
        });
}

function calcularTotalDescuento() {
    const flujo = parseFloat(document.getElementById('trabajadorComisionFlujo').value) || 0;
    const mixta = parseFloat(document.getElementById('trabajadorComisionMixta').value) || 0;
    const seguro = parseFloat(document.getElementById('trabajadorSeguroVida').value) || 0;
    
    const total = flujo + mixta + seguro;
    document.getElementById('totalDescuentoTrabajador').textContent = total.toFixed(2) + '%';
}

function manejarCambioTipoAporte() {
    const select = document.getElementById('empleadorTipoAporte');
    const selectedOption = select.options[select.selectedIndex];
    
    if (!selectedOption.value) return;
    
    const esPorcentaje = selectedOption.dataset.esPorcentaje === '1';
    const tasaPorcentaje = parseFloat(selectedOption.dataset.tasaPorcentaje) || 0;
    const montoFijo = parseFloat(selectedOption.dataset.montoFijo) || 0;
    
    // Prellenar campos según el tipo
    if (esPorcentaje) {
        document.getElementById('empleadorTasaPorcentaje').value = tasaPorcentaje;
        document.getElementById('empleadorMontoFijo').value = 0;
        document.getElementById('empleadorMontoFijo').disabled = true;
        document.getElementById('empleadorTasaPorcentaje').disabled = false;
    } else {
        document.getElementById('empleadorMontoFijo').value = montoFijo;
        document.getElementById('empleadorTasaPorcentaje').value = 0;
        document.getElementById('empleadorTasaPorcentaje').disabled = true;
        document.getElementById('empleadorMontoFijo').disabled = false;
    }
    
    // Mostrar alerta informativa
    mostrarAlertaTipoAporte(selectedOption.textContent, esPorcentaje);
}

function mostrarAlertaTipoAporte(nombreTipo, esPorcentaje) {
    const alerta = document.getElementById('alertaTipoAporte');
    const mensaje = document.getElementById('mensajeTipoAporte');
    
    const tipoTexto = esPorcentaje ? 'porcentual' : 'monto fijo';
    mensaje.textContent = `${nombreTipo} es de tipo ${tipoTexto}`;
    
    alerta.style.display = 'block';
}

function filtrarAportesTrabajador() {
    const ano = document.getElementById('filtroAnoTrabajador').value;
    const mes = document.getElementById('filtroMesTrabajador').value;
    
    fetch(`/planilla/api/employee-contributions/templates?año=${ano}&mes=${mes}`)
        .then(response => response.json())
        .then(data => {
            llenarTablaTrabajador(data);
        })
        .catch(error => {
            console.error('Error al filtrar aportes trabajador:', error);
            mostrarError('Error al cargar los aportes del trabajador');
        });
}

function filtrarAportesEmpleador() {
    const ano = document.getElementById('filtroAnoEmpleador').value;
    const mes = document.getElementById('filtroMesEmpleador').value;
    
    fetch(`/planilla/api/employer-contributions/templates?año=${ano}&mes=${mes}`)
        .then(response => response.json())
        .then(data => {
            llenarTablaEmpleador(data);
        })
        .catch(error => {
            console.error('Error al filtrar aportes empleador:', error);
            mostrarError('Error al cargar los aportes del empleador');
        });
}

function llenarTablaTrabajador(data) {
    const tbody = document.getElementById('bodyTablaTrabajador');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay plantillas registradas para el período seleccionado</td></tr>';
        return;
    }
    
    let html = '';
    data.forEach(item => {
        html += `
            <tr>
                <td><strong>${item.afp_nombre}</strong></td>
                <td class="text-center">${parseFloat(item.comision_flujo).toFixed(2)}%</td>
                <td class="text-center">${parseFloat(item.comision_mixta).toFixed(2)}%</td>
                <td class="text-center">${parseFloat(item.seguro_vida).toFixed(2)}%</td>
                <td class="text-center"><strong>${parseFloat(item.total_comision).toFixed(2)}%</strong></td>
                <td class="text-center">Fondo ${item.tipo_fondo}</td>
                <td class="text-end">S/ ${parseFloat(item.maximo_asegurado).toLocaleString('es-PE', {minimumFractionDigits: 2})}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="aplicarAEmpleados(${item.id}, 'TRABAJADOR')" title="Aplicar a empleados">
                        <i class="fas fa-users"></i>
                    </button>
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="editarTrabajador(${item.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="eliminarTrabajador(${item.id})" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function llenarTablaEmpleador(data) {
    const tbody = document.getElementById('bodyTablaEmpleador');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No hay plantillas registradas para el período seleccionado</td></tr>';
        return;
    }
    
    let html = '';
    data.forEach(item => {
        const tipoTexto = item.es_porcentaje == 1 ? 'Porcentual' : 'Monto Fijo';
        
        html += `
            <tr>
                <td><strong>${item.codigo}</strong></td>
                <td>${item.nombre}</td>
                <td class="text-center">${tipoTexto}</td>
                <td class="text-center">${item.es_porcentaje == 1 ? parseFloat(item.tasa_porcentaje).toFixed(2) + '%' : '-'}</td>
                <td class="text-end">${item.es_porcentaje == 0 ? 'S/ ' + parseFloat(item.monto_fijo).toLocaleString('es-PE', {minimumFractionDigits: 2}) : '-'}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="aplicarAEmpleados(${item.id}, 'EMPLEADOR')" title="Aplicar a empleados">
                        <i class="fas fa-users"></i>
                    </button>
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="editarEmpleador(${item.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm" 
                            style="background-color: #6c757d; color: white; border: none; padding: 4px 8px; margin: 0 1px; border-radius: 3px;" 
                            onclick="eliminarEmpleador(${item.id})" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function abrirModalTrabajador() {
    limpiarFormularioTrabajador();
    currentTemplateId = null;
    document.getElementById('modalTrabajadorLabel').textContent = 'Nuevo Aporte Trabajador';
    const modal = new bootstrap.Modal(document.getElementById('modalTrabajador'));
    modal.show();
}

function abrirModalEmpleador() {
    limpiarFormularioEmpleador();
    currentTemplateId = null;
    document.getElementById('modalEmpleadorLabel').textContent = 'Nuevo Aporte Empleador';
    const modal = new bootstrap.Modal(document.getElementById('modalEmpleador'));
    modal.show();
}

function limpiarFormularioTrabajador() {
    document.getElementById('formTrabajador').reset();
    document.getElementById('totalDescuentoTrabajador').textContent = '0.00%';
    establecerFechaActual();
}

function limpiarFormularioEmpleador() {
    document.getElementById('formEmpleador').reset();
    document.getElementById('alertaTipoAporte').style.display = 'none';
    document.getElementById('empleadorTasaPorcentaje').disabled = false;
    document.getElementById('empleadorMontoFijo').disabled = false;
    establecerFechaActual();
}

function validarFormularioTrabajador(e) {
    if (e) e.preventDefault();
    
    const comisionFlujo = parseFloat(document.getElementById('trabajadorComisionFlujo').value) || 0;
    const comisionMixta = parseFloat(document.getElementById('trabajadorComisionMixta').value) || 0;
    const seguroVida = parseFloat(document.getElementById('trabajadorSeguroVida').value) || 0;
    const maximoAsegurado = parseFloat(document.getElementById('trabajadorMaximoAsegurado').value) || 0;
    const afpId = document.getElementById('trabajadorAfp').value;
    
    // Validaciones específicas
    if (comisionFlujo < 0 || comisionFlujo > 10) {
        mostrarError('La comisión flujo debe estar entre 0% y 10%');
        return false;
    }
    
    if (maximoAsegurado < 1000) {
        mostrarError('El máximo asegurado no puede ser menor a S/ 1,000');
        return false;
    }
    
    if (!afpId) {
        mostrarError('Debe seleccionar una AFP');
        return false;
    }
    
    return true;
}

function validarFormularioEmpleador(e) {
    if (e) e.preventDefault();
    
    const tipoAporteId = document.getElementById('empleadorTipoAporte').value;
    const tasaPorcentaje = parseFloat(document.getElementById('empleadorTasaPorcentaje').value) || 0;
    const montoFijo = parseFloat(document.getElementById('empleadorMontoFijo').value) || 0;
    
    if (!tipoAporteId) {
        mostrarError('Debe seleccionar un tipo de aporte');
        return false;
    }
    
    const tipoSelected = tiposAportesData.find(t => t.id == tipoAporteId);
    
    if (tipoSelected.es_porcentaje && (tasaPorcentaje < 0 || tasaPorcentaje > 15)) {
        mostrarError('La tasa debe estar entre 0% y 15%');
        return false;
    }
    
    if (!tipoSelected.es_porcentaje && montoFijo <= 0) {
        mostrarError('El monto fijo debe ser mayor a 0');
        return false;
    }
    
    if (tipoSelected.codigo === 'ESSALUD' && tasaPorcentaje !== 9.0) {
        mostrarError('ESSALUD debe ser exactamente 9%');
        return false;
    }
    
    return true;
}

function guardarTrabajador() {
    if (!validarFormularioTrabajador()) {
        return;
    }
    
    const data = {
        anio: document.getElementById('trabajadorAno').value,
        mes: document.getElementById('trabajadorMes').value,
        afp_id: document.getElementById('trabajadorAfp').value,
        comision_flujo: document.getElementById('trabajadorComisionFlujo').value,
        comision_mixta: document.getElementById('trabajadorComisionMixta').value,
        seguro_vida: document.getElementById('trabajadorSeguroVida').value,
        tipo_fondo: document.getElementById('trabajadorTipoFondo').value,
        maximo_asegurado: document.getElementById('trabajadorMaximoAsegurado').value
    };
    
    const url = currentTemplateId ? 
        `/planilla/api/employee-contributions/templates/${currentTemplateId}` : 
        '/planilla/api/employee-contributions/templates';
    const method = currentTemplateId ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarExito(result.message);
            cerrarModal('modalTrabajador');
            filtrarAportesTrabajador();
        } else {
            mostrarError(result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarError('Error al guardar la plantilla');
    });
}

function guardarEmpleador() {
    if (!validarFormularioEmpleador()) {
        return;
    }
    
    const data = {
        anio: document.getElementById('empleadorAno').value,
        mes: document.getElementById('empleadorMes').value,
        tipo_aporte_id: document.getElementById('empleadorTipoAporte').value,
        tasa_porcentaje: document.getElementById('empleadorTasaPorcentaje').value || null,
        monto_fijo: document.getElementById('empleadorMontoFijo').value || null
    };
    
    const url = currentTemplateId ? 
        `/planilla/api/employer-contributions/templates/${currentTemplateId}` : 
        '/planilla/api/employer-contributions/templates';
    const method = currentTemplateId ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarExito(result.message);
            cerrarModal('modalEmpleador');
            filtrarAportesEmpleador();
        } else {
            mostrarError(result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarError('Error al guardar la plantilla');
    });
}

// REEMPLAZAR función editarTrabajador
function editarTrabajador(id) {
    currentTemplateId = id;
    document.getElementById('modalTrabajadorLabel').textContent = 'Editar Aporte Trabajador';
    
    fetch(`/planilla/api/employee-contributions/templates/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.data;
                document.getElementById('trabajadorAno').value = item.anio;
                document.getElementById('trabajadorMes').value = item.mes;
                document.getElementById('trabajadorAfp').value = item.afp_id;
                document.getElementById('trabajadorComisionFlujo').value = item.comision_flujo;
                document.getElementById('trabajadorComisionMixta').value = item.comision_mixta;
                document.getElementById('trabajadorSeguroVida').value = item.seguro_vida;
                document.getElementById('trabajadorTipoFondo').value = item.tipo_fondo;
                document.getElementById('trabajadorMaximoAsegurado').value = item.maximo_asegurado;
                
                calcularTotalDescuento();
                
                const modal = new bootstrap.Modal(document.getElementById('modalTrabajador'));
                modal.show();
            } else {
                mostrarError('Error al cargar los datos para editar');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            mostrarError('Error al cargar los datos para editar');
        });
}

function editarEmpleador(id) {
    console.log('=== DEBUG editarEmpleador ===');
    console.log('ID recibido:', id);
    
    currentTemplateId = id;
    document.getElementById('modalEmpleadorLabel').textContent = 'Editar Aporte Empleador';
    
    const url = `/planilla/api/employer-contributions/templates/${id}`;
    console.log('URL fetch:', url);
    
    fetch(url)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Data recibida:', data);
            
            if (data.success) {
                const item = data.data;
                console.log('Item data:', item);
                
                document.getElementById('empleadorAno').value = item.anio;
                document.getElementById('empleadorMes').value = item.mes;
                document.getElementById('empleadorTipoAporte').value = item.tipo_aporte_id;
                document.getElementById('empleadorTasaPorcentaje').value = item.tasa_porcentaje || '';
                document.getElementById('empleadorMontoFijo').value = item.monto_fijo || '';
                
                // REMOVER o comentar esta línea:
                // manejarCambioTipoAporte();
                
                console.log('Valores asignados correctamente');
                
                const modal = new bootstrap.Modal(document.getElementById('modalEmpleador'));
                modal.show();
            } else {
                mostrarError('Error al cargar los datos para editar');
            }
        })
        .catch(error => {
            console.error('Error en fetch:', error);
            mostrarError('Error al cargar los datos para editar');
        });
}

function eliminarTrabajador(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea eliminar esta plantilla de aportes trabajador?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/planilla/api/employee-contributions/templates/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    mostrarExito(result.message);
                    filtrarAportesTrabajador();
                } else {
                    mostrarError(result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarError('Error al eliminar la plantilla');
            });
        }
    });
}

function eliminarEmpleador(id) {
    Swal.fire({
        title: '¿Está seguro?',
        text: '¿Desea eliminar esta plantilla de aportes empleador?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/planilla/api/employer-contributions/templates/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    mostrarExito(result.message);
                    filtrarAportesEmpleador();
                } else {
                    mostrarError(result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                mostrarError('Error al eliminar la plantilla');
            });
        }
    });
}

function aplicarAEmpleados(templateId, tipoTemplate) {
    currentTemplateId = templateId;
    currentTemplateType = tipoTemplate;
    
    cargarEmpleadosEnModal();
    const modal = new bootstrap.Modal(document.getElementById('modalAplicarEmpleados'));
    modal.show();
}

function cargarEmpleadosEnModal() {
    const tbody = document.getElementById('bodyTablaEmpleadosAplicar');
    
    // Datos de ejemplo - aquí cargarías los empleados reales
    const empleadosEjemplo = [
        {id: 1, dni: '12345678', nombre: 'Juan Pérez García', cargo: 'Operario', pension: 'Prima'},
        {id: 2, dni: '87654321', nombre: 'María López Silva', cargo: 'Supervisora', pension: 'Integra'},
        {id: 3, dni: '11223344', nombre: 'Carlos Ruiz Torres', cargo: 'Técnico', pension: 'Profuturo'}
    ];
    
    let html = '';
    empleadosEjemplo.forEach(emp => {
        html += `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input empleado-checkbox" 
                           value="${emp.id}" id="emp_${emp.id}">
                </td>
                <td>${emp.dni}</td>
                <td>${emp.nombre}</td>
                <td>${emp.cargo}</td>
                <td>${emp.pension}</td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function toggleAllEmpleados() {
    const selectAll = document.getElementById('selectAllEmpleados');
    const checkboxes = document.querySelectorAll('.empleado-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function confirmarAplicacion() {
    const selectedEmployees = Array.from(document.querySelectorAll('.empleado-checkbox:checked'))
        .map(checkbox => parseInt(checkbox.value));
    
    if (selectedEmployees.length === 0) {
        mostrarError('Debe seleccionar al menos un empleado');
        return;
    }
    
    const endpoint = currentTemplateType === 'TRABAJADOR' ? 
        `/planilla/api/employee-contributions/apply/${currentTemplateId}` :
        `/planilla/api/employer-contributions/apply/${currentTemplateId}`;
    
    fetch(endpoint, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            empleados: selectedEmployees
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            mostrarExito(result.message);
            cerrarModal('modalAplicarEmpleados');
        } else {
            mostrarError(result.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarError('Error al aplicar los aportes');
    });
}

function cerrarModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

// DESPUÉS (nuevas funciones con SweetAlert2):
function mostrarExito(mensaje) {
    Swal.fire({
        icon: 'success',
        title: 'Éxito',
        text: mensaje,
        confirmButtonColor: '#1572e8'
    });
}

function mostrarError(mensaje) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: mensaje,
        confirmButtonColor: '#1572e8'
    });
}

// Eventos adicionales para los tabs
document.addEventListener('shown.bs.tab', function(e) {
    const targetTab = e.target.getAttribute('data-bs-target');
    
    if (targetTab === '#aportes-empleador') {
        filtrarAportesEmpleador();
    } else if (targetTab === '#aportes-trabajador') {
        filtrarAportesTrabajador();
    }
});
</script>

@endsection