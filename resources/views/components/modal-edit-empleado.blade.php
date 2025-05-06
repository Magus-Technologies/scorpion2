<div class="modal fade" id="editEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="editEmpleadoModalLabel">Editar Empleado</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('empleados.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <!-- Formulario con los campos organizados en columnas -->
                    <input type="text" id="edt-id" name="id" value="" hidden>
                    <div class="modal-body">
                        <!-- Formulario con los campos organizados en columnas -->
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link active" id="line-home-edt-tab" data-bs-toggle="pill"
                                        href="#line-home-edt" role="tab" aria-controls="pills-home-edt"
                                        aria-selected="true">INF. GENERAL</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-profile-edt-tab" data-bs-toggle="pill"
                                        href="#line-profile-edt" role="tab" aria-controls="pills-profile-edt"
                                        aria-selected="false" tabindex="-1">INF. LABORAL</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-contact-edt-tab" data-bs-toggle="pill"
                                        href="#line-contact-edt" role="tab" aria-controls="pills-contact-edt"
                                        aria-selected="false" tabindex="-1">INF. EDUCATIVA</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-vivienda-edt-tab" data-bs-toggle="pill"
                                        href="#line-vivienda-edt" role="tab" aria-controls="pills-vivienda-edt"
                                        aria-selected="false" tabindex="-1">INF. DE VIVIENDA</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-contacto-edt-tab" data-bs-toggle="pill"
                                        href="#line-contacto-edt" role="tab" aria-controls="pills-contacto-edt"
                                        aria-selected="false" tabindex="-1">INF. DE CONTACTO</a>
                                </li>
                                <li class="nav-item submenu" role="presentation">
                                    <a class="nav-link" id="line-epp-edt-tab" data-bs-toggle="pill" href="#line-epp-edt"
                                        role="tab" aria-controls="pills-epp-edt" aria-selected="false"
                                        tabindex="-1">INF. DE EPPs</a>
                                </li>
                            </ul>
                            <div class="tab-content mt-3 mb-3" id="line-tabContent">
                                <div class="tab-pane fade active show" id="line-home-edt" role="tabpanel"
                                    aria-labelledby="line-home-edt-tab">
                                    <div class="row">
                                        <div class="mb-3 form-group col-md-4">
                                            <label for="dni" class="form-label">DNI</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="edt-dni"
                                                    name="dni">
                                                <button class="btn btn-primary mt-2y" type="button" id="search-btn">
                                                    <i class="bi bi-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="nombre_completo">Nombre Completo</label>
                                            <input type="text" class="form-control" id="edt-nombre_completo"
                                                name="nombre_completo">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="status">Status</label>
                                            <select class="form-control" id="edt-status" name="status">
                                                <option value="ACTIVO">ACTIVO</option>
                                                <option value="INACTIVO">INACTIVO</option>
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="lugar_nacimiento">Lugar de Nacimiento</label>
                                            <input type="text" class="form-control" id="edt-lugar_nacimiento"
                                                name="lugar_nacimiento">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                            <input type="date" class="form-control" id="edt-fecha_nacimiento"
                                                name="fecha_nacimiento">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="edad">Edad (Años)</label>
                                            <input type="number" class="form-control" id="edt-edad"
                                                name="edad">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="sexo">Género</label>
                                            <select class="form-control" id="edt-sexo" name="sexo">
                                                <option value="MASCULINO">MASCULINO</option>
                                                <option value="FEMENINO">FEMENINO</option>
                                                <option value="OTRO">OTRO</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="grupo_sanguineo">Grupo Sanguíneo</label>
                                            <select class="form-control" id="edt-grupo_sanguineo"
                                                name="grupo_sanguineo">
                                                @foreach ($tiposSangre as $tipoSangre)
                                                    <option value="{{ strtoupper($tipoSangre->nombre) }}">
                                                        {{ strtoupper($tipoSangre->nombre) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="estado_civil">Estado Civil</label>
                                            <select class="form-control" id="edt-estado_civil" name="estado_civil">
                                                @foreach ($estadosCivil as $estadoCivil)
                                                    <option value="{{ strtoupper($estadoCivil->nombre) }}">
                                                        {{ strtoupper($estadoCivil->nombre) }}
                                                    </option>
                                                @endforeach
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="numero_dependientes">Número de Dependientes</label>
                                            <select class="form-control" name="numero_dependientes"
                                                id="edt-numero_dependientes">
                                                <option value="0">0</option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="Mas de 3">Mas de 3</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="asignacion_familiar">Asignación Familiar</label>
                                            <select class="form-control" id="edt-asignacion_familiar"
                                                name="asignacion_familiar">
                                                <option value="SI">SI</option>
                                                <option value="NO">NO</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="celular">Celular</label>
                                            <input type="text" class="form-control" id="edt-celular"
                                                name="celular">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="correo">Correo</label>
                                            <input type="email" class="form-control" id="edt-correo"
                                                name="correo">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="image">Fotografía del Personal</label>
                                            <input type="file" class="form-control" id="edt-image" name="image"
                                                accept="image/*" onchange="edtpreviewImage(event)">
                                            <img id="edt-image_preview" src="#"
                                                alt="Vista previa de la imagen"
                                                style="max-width:200px; display:none;">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="pdf">File de Personal</label>
                                            <input type="file" class="form-control" id="edt-pdf" name="pdf"
                                                accept="application/pdf">
                                            <div id="pdf_document_view"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-profile-edt" role="tabpanel"
                                    aria-labelledby="line-profile-edt-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="empresa">Grupo / Organización</label>
                                            <select class="form-control" id="edt-organizacion" name="organizacion" required>
                                                <option value="">--Elegir--</option>
                                                @foreach ($ogarnizaciones as $organizacion)
                                                    <option data-id="{{ $organizacion->id }}"
                                                        value="{{ $organizacion->razon_social }}">
                                                        {{ $organizacion->razon_social }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="empresa">Empresa / Compañía</label>
                                            <div class="input-group">
                                                <select class="form-control" id="edt-empresa" name="empresa">
                                                    <option value="">--Elegir--</option>
                                                    @foreach ($empresas as $empresa)
                                                        <option data-id="{{ $empresa->id }}"
                                                            value="{{ $empresa->razon_social }}">
                                                            {{ $empresa->razon_social }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="btn btn-secondary addTipoRegistro"
                                                    data-id="Empresa" data-tipo='empresa'>
                                                    +
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="sede">Sede / Planta</label>
                                            <select class="form-control" id="edt-sede" name="sede">
                                                
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="empleador">Empleador</label>
                                            <select class="form-control" id="edt-empleador" name="empleador">
                                                @foreach ($empleadores as $empleador)
                                                    <option value="{{ strtoupper($empleador->nombre) }}">
                                                        {{ strtoupper($empleador->nombre) }}
                                                    </option>
                                                @endforeach
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="cargo">Cargo</label>
                                            <div class="input-group">
                                                <select class="form-control" id="edt-cargo" name="cargo">
                                                    @foreach ($cargos as $cargo)
                                                        <option value="{{ strtoupper($cargo->nombre) }}">
                                                            {{ strtoupper($cargo->nombre) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <a type="button" class="btn btn-secondary"
                                                    href="{{ route('cargos.index') }}">
                                                    +
                                                </a>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="categoria">categoria</label>
                                            <select class="form-control" name="categoria" id="edt-categoria">
                                                <option value="EMPLEADO">EMPLEADO</option>
                                                <option value="OBRERO">OBRERO</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="tipo_contrato">Tipo de Contrato</label>
                                            <select class="form-control" id="edt-tipo_contrato" name="tipo_contrato">
                                                <option value="INDETERMINADO">INDETERMINADO</option>
                                                <option value="NECESIDAD DE MERCADO">NECESIDAD DE MERCADO</option>
                                                <option value="DE OBRA O SERVICIO">DE OBRA O SERVICIO</option>
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="personal_confianza">Personal de Confianza</label>
                                            <select class="form-control" id="edt-personal_confianza"
                                                name="personal_confianza">
                                                <option value="SI">SI</option>
                                                <option value="NO">NO</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="jornada">Jornada</label>
                                            <select class="form-control" id="edt-jornada" name="jornada">
                                                @foreach ($jornadas as $jornada)
                                                    <option value="{{ strtoupper($jornada->nombre) }}">
                                                        {{ strtoupper($jornada->nombre) }}
                                                    </option>
                                                @endforeach
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="fecha_ingreso">Fecha de Ingreso</label>
                                            <input type="date" class="form-control" id="edt-fecha_ingreso"
                                                name="fecha_ingreso">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="fecha_fin_contrato">Fecha de Cese</label>
                                            <input type="date" class="form-control" id="edt-fecha_fin_contrato"
                                                name="fecha_fin_contrato">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="motivo_cese">Motivo de Cese</label>
                                            <select class="form-control" id="edt-motivo_cese" name="motivo_cese">
                                                @foreach ($motivosCese as $motivosCese)
                                                    <option value="{{ strtoupper($motivosCese->nombre) }}">
                                                        {{ strtoupper($motivosCese->nombre) }}
                                                    </option>
                                                @endforeach
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        {{-- <div class="form-group col-md-4">
                                            <label for="observaciones_cese">Observaciones del Cese</label>
                                            <input type="text" class="form-control" id="edt-observaciones_cese"
                                                name="observaciones_cese">
                                        </div> --}}
                                        <div class="form-group col-md-4" hidden>
                                            <label for="anios_servicio">Años de Servicio</label>
                                            <input type="number" class="form-control" id="edt-anios_servicio"
                                                name="anios_servicio">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pensiones">Pensiones</label>
                                            <select class="form-control" id="edt-pensiones" name="pensiones">
                                                @foreach ($pensiones as $pension)
                                                    <option value="{{ strtoupper($pension->nombre) }}">
                                                        {{ strtoupper($pension->nombre) }}
                                                    </option>
                                                @endforeach
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pensiones">N° CUSPP</label>
                                            <input type="text" class="form-control" name="cuspp" id="edt-cuspp">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="pensiones">Horario</label>
                                            <input type="time" class="form-control" name="horario" id="edt-horario">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-contact-edt" role="tabpanel"
                                    aria-labelledby="line-contact-edt-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="grado_instruccion">Grado de Instrucción</label>
                                            <select class="form-control" name="grado_instruccion"
                                                id="edt-grado_instruccion">
                                                @foreach ($grados as $grado)
                                                    <option value="{{ $grado->id }}">
                                                        {{ strtoupper($grado->nivel) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="institucion">Institución</label>
                                            <input type="text" class="form-control" id="edt-institucion"
                                                name="institucion">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="profesion">Profesión</label>
                                            <input type="text" class="form-control" id="edt-profesion"
                                                name="profesion">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="colegiatura_registro">Colegiatura / Registro</label>
                                            <input type="text" class="form-control" id="edt-colegiatura_registro"
                                                name="colegiatura_registro">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="anios_experencia">Años de Experencia</label>
                                            <input type="number" class="form-control" id="edt-anios_experencia"
                                                name="anios_experencia">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="anios_cargo">Años en el Cargo</label>
                                            <input type="number" class="form-control" id="edt-anios_cargo"
                                                name="anios_cargo">
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-vivienda-edt" role="tabpanel"
                                    aria-labelledby="line-vivienda-edt-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="condicion_vivienda">Condición de Vivienda</label>
                                            <select class="form-control" name="edt-condicion_vivienda"
                                                id="condicion_vivienda">
                                                @foreach ($condicionesVivienda as $condicionVivienda)
                                                    <option value="{{ strtoupper($condicionVivienda->nombre) }}">
                                                        {{ strtoupper($condicionVivienda->nombre) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="material_vivienda">Material de la Vivienda</label>
                                            <select class="form-control" id="edt-material_vivienda"
                                                name="material_vivienda">
                                                <option value="LADRILLO">LADRILLO</option>
                                                <option value="ADOBE">ADOBE</option>
                                                <option value="CONCRETO">CONCRETO</option>
                                                <option value="OTROS">OTROS</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="habitaciones_vivienda">Habitaciones de la Vivienda</label>
                                            <input type="number" class="form-control" id="edt-habitaciones_vivienda"
                                                name="habitaciones_vivienda">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="dormitorios">Dormitorios</label>
                                            <input type="number" class="form-control" id="edt-dormitorios"
                                                name="dormitorios">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="servicios">Servicios Básicos</label>
                                            <select class="form-control" name="servicios" id="edt-servicios">
                                                @foreach ($serviciosBasico as $serviciosBasico)
                                                    <option value="{{ strtoupper($serviciosBasico->nombre) }}">
                                                        {{ strtoupper($serviciosBasico->nombre) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-contacto-edt" role="tabpanel"
                                    aria-labelledby="line-contacto-edt-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="direccion_actual">Dirección Actual</label>
                                            <input type="text" class="form-control" id="edt-direccion_actual"
                                                name="direccion_actual">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="departamento">Departamento</label>
                                            <select class="form-control" name="departamento" id="edt-departamento">
                                                @foreach ($departamentos as $departamento)
                                                    <option value="{{ $departamento->dep_cod }}">
                                                        {{ strtoupper($departamento->dep_nombre) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="provincia">Provincia</label>
                                            <select class="form-control" name="provincia" id="edt-provincia">

                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="distrito">Distrito</label>
                                            <select class="form-control" name="distrito" id="edt-distrito">

                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="referencia">Referencia</label>
                                            <input type="text" class="form-control" id="edt-referencia"
                                                name="referencia">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="ubicacion_google_maps">Ubicación Google Maps</label>
                                            <input type="text" class="form-control" id="edt-ubicacion_google_maps"
                                                name="ubicacion_google_maps">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="contacto_emergencia">Contacto Caso de Emergencia</label>
                                            <input type="text" class="form-control" id="edt-contacto_emergencia"
                                                name="contacto_emergencia">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="contacto_parentesco">Número del Contacto</label>
                                            <input type="text" class="form-control" id="edt-contacto_parentesco"
                                                name="contacto_parentesco">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="parentesco">Parentesco</label>
                                            <select class="form-control" name="parentesco" id="edt-parentesco">
                                                @foreach ($parentescos as $parentesco)
                                                    <option value="{{ strtoupper($parentesco->nombre) }}">
                                                        {{ strtoupper($parentesco->nombre) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="atencion_salud">Atención de Salud</label>
                                            <select class="form-control" id="edt-atencion_salud"
                                                name="atencion_salud">
                                                <option value="ESSALUD">ESSALUD</option>
                                                <option value="MINSA">MINSA</option>
                                                <option value="CONSULTORIO PARTICULAR">CONSULTORIO PARTICULAR
                                                </option>
                                                <option value="EPS">EPS</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="line-epp-edt" role="tabpanel"
                                    aria-labelledby="line-epp-edt-tab">
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="overol">Overol</label>
                                            <select class="form-control" name="overol" id="edt-overol">
                                                @foreach ($tallasRopa as $tallaRopa)
                                                    <option value="{{ $tallaRopa->talla }}">
                                                        {{ $tallaRopa->talla }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="polo_casaca">Polo / Casaca</label>
                                            <select class="form-control" name="polo_casaca" id="edt-polo_casaca">
                                                @foreach ($tallasRopa as $tallaRopa)
                                                    <option value="{{ $tallaRopa->talla }}">
                                                        {{ $tallaRopa->talla }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="zapato">Zapato / Botas</label>
                                            <select class="form-control" name="zapato" id="edt-zapato">
                                                @foreach ($tallasZapato as $tallaZapato)
                                                    <option value="{{ $tallaZapato->talla }}">
                                                        {{ $tallaZapato->talla }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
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
