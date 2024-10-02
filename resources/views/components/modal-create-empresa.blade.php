<div class="modal fade" id="createEmpleadoModal" tabindex="-1" aria-labelledby="createEmpleadoModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createEmpleadoModalLabel">Crear Empresa</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('empresa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <!-- Formulario con los campos organizados en columnas -->
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                    role="tab" aria-controls="pills-home"
                                    aria-selected="true">Grupo/Organización</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                    role="tab" aria-controls="pills-profile" aria-selected="false"
                                    tabindex="-1">Empresa/Compañía</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-contact-tab" data-bs-toggle="pill" href="#line-contact"
                                    role="tab" aria-controls="pills-contact" aria-selected="false"
                                    tabindex="-1">Planta/instalación</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-vivienda-tab" data-bs-toggle="pill" href="#line-vivienda"
                                    role="tab" aria-controls="pills-vivienda" aria-selected="false"
                                    tabindex="-1">Áreas</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3 mb-3" id="line-tabContent">
                            <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                aria-labelledby="line-home-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="nombre_completo">Razón Social</label>
                                        <input type="text" class="form-control" id="razon_social_grupo"
                                            name="razon_social_grupo" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="lugar_nacimiento">Dirección</label>
                                        <input type="text" class="form-control" id="direccion_grupo"
                                            name="direccion_grupo">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                aria-labelledby="line-profile-tab">
                                <div class="row">
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Ruc</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control documento" id="ruc_empresa"
                                                name="ruc_empresa" required>
                                            <button class="btn btn-primary mt-2y search-btn" type="button"
                                                data-tipo="ruc" data-razon="razon_social_empresa"
                                                data-dirreccion="direccion_empresa">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_fin_contrato">Razón Social</label>
                                        <input type="text" class="form-control" id="razon_social_empresa"
                                            name="razon_social_empresa" readonly>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_fin_contrato">Dirección</label>
                                        <input type="text" class="form-control" id="direccion_empresa"
                                            name="direccion_empresa">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_fin_contrato">Correo</label>
                                        <input type="email" class="form-control" id="correo_empresa"
                                            name="correo_empresa">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_fin_contrato">Condición</label>
                                        <select name="condicion_empresa" id="condicion_empresa" class="form-control">
                                            <option value="titular">Titualar</option>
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
                                                name="dni_empresa" required>
                                            <button class="btn btn-primary mt-2y search-btn" type="button"
                                                id="search-btn" data-tipo="dni" data-razon="nombres_empresa"
                                                data-dirreccion="">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Nombres y Apellidos</label>
                                        <input type="text" class="form-control" id="nombres_empresa"
                                            name="nombres_empresa" required readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-contact" role="tabpanel"
                                aria-labelledby="line-contact-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="profesion">Denominación de la planta</label>
                                        <input type="text" class="form-control" id="denominacion_planta"
                                            name="denominacion_planta">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="colegiatura_registro">Tipo de planta</label>
                                        <input type="text" class="form-control" id="tipo_planta"
                                            name="tipo_planta">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_experencia">Dirección de planta</label>
                                        <input type="text" class="form-control" id="direccion_planta"
                                            name="direccion_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Distrito</label>
                                        <input type="text" class="form-control" id="distrito_planta"
                                            name="distrito_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Provincia</label>
                                        <input type="text" class="form-control" id="provincia_planta"
                                            name="provincia_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Departamento</label>
                                        <input type="text" class="form-control" id="departamento_planta"
                                            name="departamento_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Ubigeo</label>
                                        <input type="text" class="form-control" id="ubigeo_planta"
                                            name="ubigeo_planta">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_cargo">Coordenadas UTM WGS84</label>
                                        <div class="d-flex">
                                            <input type="text" class="form-control mr-2" id="norte_planta"
                                                name="norte_planta" placeholder="Norte">
                                            <input type="text" class="form-control" id="sur_planta"
                                                name="sur_planta" placeholder="Sur">
                                        </div>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Zona</label>
                                        <input type="text" class="form-control" id="zona_planta"
                                            name="zona_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Actividad económica CIIU</label>
                                        <input type="text" class="form-control" id="actividad_planta"
                                            name="actividad_planta">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="anios_cargo">Sector / Subsector</label>
                                        <input type="text" class="form-control" id="sector_planta"
                                            name="sector_planta">
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h5>Rersponsable de la Gestión de los RS</h5>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">DNI / C.E.</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control documento" id="dni_planta"
                                                name="dni_planta" required>
                                            <button class="btn btn-primary mt-2y search-btn" type="button"
                                                id="search-btn" data-tipo="dni" data-razon="nombres_planta"
                                                data-dirreccion="">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Datos del Responsable</label>
                                        <input type="text" class="form-control" id="nombres_planta"
                                            name="nombres_planta" required readonly>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Cargo</label>
                                        <input type="text" class="form-control" id="cargo_planta"
                                            name="cargo_planta" required>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Correo electrónico</label>
                                        <input type="text" class="form-control" id="correo_planta"
                                            name="correo_planta" required>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Teléfono</label>
                                        <input type="text" class="form-control" id="telefono_planta"
                                            name="telefono_planta" required>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h5>Datos del Instrumento de Gestión</h5>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Cuenta con IGA aprobado</label>
                                        <select class="form-control" name="iga_planta" id="iga_planta">
                                            <option value="si">Sí</option>
                                            <option value="no">No</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Institución que aprueba</label>
                                        <input type="text" class="form-control" id="intitucion_planta"
                                            name="intitucion_planta" required>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Fecha de aprobación</label>
                                        <input type="date" class="form-control" id="fecha_aprobacion_planta"
                                            name="fecha_aprobacion_planta" required>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Número de resolución</label>
                                        <input type="text" class="form-control" id="resolucion_planta"
                                            name="resolucion_planta" required>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-vivienda" role="tabpanel"
                                aria-labelledby="line-vivienda-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="profesion">Denominación del área</label>
                                        <input type="text" class="form-control" id="denominacion_area"
                                            name="denominacion_area">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="colegiatura_registro">Tipo de área</label>
                                        <input type="text" class="form-control" id="tipo_area" name="tipo_area">
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <h5>Rersponsable del Área
                                        </h5>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">DNI / C.E.</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control documento" id="dni_area"
                                                name="dni_area" required>
                                            <button class="btn btn-primary mt-2y search-btn" type="button"
                                                id="search-btn" data-tipo="dni" data-razon="responsable_area"
                                                data-dirreccion="">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_cargo">Datos del Responsable</label>
                                        <input type="text" class="form-control" id="responsable_area"
                                            name="responsable_area">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_cargo">Cargo</label>
                                        <input type="number" class="form-control" id="cargo_area"
                                            name="cargo_area">
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Correo electrónico</label>
                                        <input type="text" class="form-control" id="correo_area"
                                            name="correo_area" required>
                                    </div>
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">Teléfono</label>
                                        <input type="text" class="form-control" id="telefono_area"
                                            name="telefono_area" required>
                                    </div>
                                </div>
                            </div>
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
