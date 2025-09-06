<div class="modal fade" id="createEmpleadoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createEmpleadoModalLabel">Crear Empleado</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('empleados.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <!-- Formulario con los campos organizados en columnas -->
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                    role="tab" aria-controls="pills-home" aria-selected="true">INF. GENERAL</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                    role="tab" aria-controls="pills-profile" aria-selected="false"
                                    tabindex="-1">INF. LABORAL</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-contact-tab" data-bs-toggle="pill" href="#line-contact"
                                    role="tab" aria-controls="pills-contact" aria-selected="false"
                                    tabindex="-1">INF. EDUCATIVA</a>
                            </li>
                            <!-- <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-vivienda-tab" data-bs-toggle="pill" href="#line-vivienda"
                                    role="tab" aria-controls="pills-vivienda" aria-selected="false"
                                    tabindex="-1">INF. DE VIVIENDA</a>
                            </li> -->
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-contacto-tab" data-bs-toggle="pill" href="#line-contacto"
                                    role="tab" aria-controls="pills-contacto" aria-selected="false"
                                    tabindex="-1">INF. DE CONTACTO</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-epp-tab" data-bs-toggle="pill" href="#line-epp"
                                    role="tab" aria-controls="pills-epp" aria-selected="false" tabindex="-1">INF.
                                    DE EPPs</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-costo-tab" data-bs-toggle="pill" href="#line-costo"
                                    role="tab" aria-controls="pills-costo" aria-selected="false" tabindex="-1">COSTO LABORAL</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3 mb-3" id="line-tabContent">
                            <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                aria-labelledby="line-home-tab">
                                <div class="row">
                                    <div class="mb-3 form-group col-md-4">
                                        <label for="dni" class="form-label">DNI</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="dni" name="dni"
                                                required>
                                            <button class="btn btn-primary mt-2y" type="button" id="search-btn">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="nombre_completo">Nombre Completo</label>
                                        <input type="text" class="form-control" id="nombre_completo"
                                            name="nombre_completo" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="status">Status</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="ACTIVO">ACTIVO</option>
                                            <option value="INACTIVO">INACTIVO</option>
                                            <option value="OTROS">OTROS</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="lugar_nacimiento">Lugar de Nacimiento</label>
                                        <input type="text" class="form-control" id="lugar_nacimiento"
                                            name="lugar_nacimiento">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                        <input type="date" class="form-control" id="fecha_nacimiento"
                                            name="fecha_nacimiento" required max="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="edad">Edad (Años)</label>
                                        <input type="number" class="form-control" id="edad" name="edad"
                                            required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="sexo">Género</label>
                                        <select class="form-control" id="sexo" name="sexo" required>
                                            <option value="MASCULINO">MASCULINO</option>
                                            <option value="FEMENINO">FEMENINO</option>
                                            <option value="OTRO">OTRO</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="grupo_sanguineo">Grupo Sanguíneo</label>
                                        <select class="form-control" id="grupo_sanguineo" name="grupo_sanguineo"
                                            required>
                                            @foreach ($tiposSangre as $tipoSangre)
                                                <option value="{{ strtoupper($tipoSangre->nombre) }}">
                                                    {{ strtoupper($tipoSangre->nombre) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="estado_civil">Estado Civil</label>
                                        <select class="form-control" id="estado_civil" name="estado_civil" required>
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
                                            id="numero_dependientes" required>
                                            <option value="0">0</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="Mas de 3">Mas de 3</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="asignacion_familiar">Asignación Familiar</label>
                                        <select class="form-control" id="asignacion_familiar"
                                            name="asignacion_familiar">
                                            <option value="SI">SI</option>
                                            <option value="NO">NO</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="celular">Celular</label>
                                        <input type="text" class="form-control" id="celular" name="celular">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="correo">Correo</label>
                                        <input type="email" class="form-control" id="correo" name="correo">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pdf_document">File de Personal</label>
                                        <input type="file" class="form-control" id="pdf_document"
                                            name="pdf_document" accept="application/pdf">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="image">Fotografía del Personal</label>
                                        <input type="file" class="form-control" id="image" name="image"
                                            accept="image/*" onchange="previewImage(event)">
                                        <img id="image_preview" src="#" alt="Vista previa de imagen"
                                            style="display:none; margin-top:10px; max-width:200px;">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                aria-labelledby="line-profile-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="empresa">Grupo / Organización</label>
                                        <select class="form-control" id="organizacion" name="organizacion" required>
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
                                            <select class="form-control" id="empresa" name="empresa" required>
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
                                        <select class="form-control" id="sede" name="sede">
                                            <option value="">Seleccionar sede...</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="empleador">Empleador</label>
                                        <select class="form-control" id="empleador" name="empleador" required>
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
                                            <select class="form-control" id="cargo" name="cargo" required>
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
                                        <select class="form-control" name="categoria" id="categoria" required>
                                            <option value="EMPLEADO">EMPLEADO</option>
                                            <option value="OBRERO">OBRERO</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="tipo_contrato">Tipo de Contrato</label>
                                        <select class="form-control" id="tipo_contrato" name="tipo_contrato"
                                            required>
                                            <option value="INDETERMINADO">INDETERMINADO</option>
                                            <option value="NECESIDAD DE MERCADO">NECESIDAD DE MERCADO</option>
                                            <option value="DE OBRA O SERVICIO">DE OBRA O SERVICIO</option>
                                            <option value="OTROS">OTROS</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="personal_confianza">Personal de Confianza</label>
                                        <select class="form-control" id="personal_confianza"
                                            name="personal_confianza" required>
                                            <option value="SI">SI</option>
                                            <option value="NO">NO</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="jornada">Jornada</label>
                                        <select class="form-control" id="jornada" name="jornada">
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
                                        <input type="date" class="form-control" id="fecha_ingreso"
                                            name="fecha_ingreso" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="fecha_fin_contrato">Fecha de Cese</label>
                                        <input type="date" class="form-control" id="fecha_fin_contrato"
                                            name="fecha_fin_contrato">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="motivo_cese">Motivo de Cese</label>
                                        <select class="form-control" id="motivo_cese" name="motivo_cese">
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
                                        <input type="text" class="form-control" id="observaciones_cese"
                                            name="observaciones_cese">
                                    </div> --}}
                                    <div class="form-group col-md-4" hidden>
                                        <label for="anios_servicio">Años de Servicio</label>
                                        <input type="number" class="form-control" id="anios_servicio"
                                            name="anios_servicio">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pensiones">Pensiones</label>
                                        <select class="form-control" id="pensiones" name="pensiones" required>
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
                                        <input type="text" class="form-control" name="cuspp" id="cuspp">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="pensiones">Horario</label>
                                        <input type="time" class="form-control" name="horario" id="horario">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-contact" role="tabpanel"
                                aria-labelledby="line-contact-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="grado_instruccion">Grado de Instrucción</label>
                                        <select class="form-control" name="grado_instruccion" id="grado_instruccion">
                                            @foreach ($grados as $grado)
                                                <option value="{{ $grado->id }}">{{ strtoupper($grado->nivel) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="institucion">Institución</label>
                                        <input type="text" class="form-control" id="institucion"
                                            name="institucion">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="profesion">Profesión</label>
                                        <input type="text" class="form-control" id="profesion" name="profesion">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="colegiatura_registro">Colegiatura / Registro</label>
                                        <input type="text" class="form-control" id="colegiatura_registro"
                                            name="colegiatura_registro">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_experencia">Años de Experencia</label>
                                        <input type="number" class="form-control" id="anios_experencia"
                                            name="anios_experencia">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="anios_cargo">Años en el Cargo</label>
                                        <input type="number" class="form-control" id="anios_cargo"
                                            name="anios_cargo">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-vivienda" role="tabpanel"
                                aria-labelledby="line-vivienda-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="condicion_vivienda">Condición de Vivienda</label>
                                        <select class="form-control" name="condicion_vivienda"
                                            id="condicion_vivienda">
                                            @foreach ($condicionesVivienda as $condicionVivienda)
                                                <option value="{{ strtoupper($condicionVivienda->nombre) }}">
                                                    {{ strtoupper($condicionVivienda->nombre) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="material_vivienda">Material de la Vivienda</label>
                                        <select class="form-control" id="material_vivienda" name="material_vivienda"
                                            required>
                                            <option value="LADRILLO">LADRILLO</option>
                                            <option value="ADOBE">ADOBE</option>
                                            <option value="CONCRETO">CONCRETO</option>
                                            <option value="OTROS">OTROS</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="habitaciones_vivienda">Habitaciones de la Vivienda</label>
                                        <input type="number" class="form-control" id="habitaciones_vivienda"
                                            name="habitaciones_vivienda">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="dormitorios">Dormitorios</label>
                                        <input type="number" class="form-control" id="dormitorios"
                                            name="dormitorios">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="servicios">Servicios Básicos</label>
                                        <select class="form-control" name="servicios" id="servicios">
                                            @foreach ($serviciosBasico as $serviciosBasico)
                                                <option value="{{ strtoupper($serviciosBasico->nombre) }}">
                                                    {{ strtoupper($serviciosBasico->nombre) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-contacto" role="tabpanel"
                                aria-labelledby="line-contacto-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="direccion_actual">Dirección Actual</label>
                                        <input type="text" class="form-control" id="direccion_actual"
                                            name="direccion_actual">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="departamento">Departamento</label>
                                        <select class="form-control" name="departamento" id="departamento">
                                            @foreach ($departamentos as $departamento)
                                                <option value="{{ $departamento->dep_cod }}">
                                                    {{ strtoupper($departamento->dep_nombre) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="provincia">Provincia</label>
                                        <select class="form-control" name="provincia" id="provincia">
                                            <option value="">Seleccionar provincia...</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="distrito">Distrito</label>
                                        <select class="form-control" name="distrito" id="distrito">
                                            <option value="">Seleccionar distrito...</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="referencia">Referencia</label>
                                        <input type="text" class="form-control" id="referencia"
                                            name="referencia">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="ubicacion_google_maps">Ubicación Google Maps</label>
                                        <input type="text" class="form-control" id="ubicacion_google_maps"
                                            name="ubicacion_google_maps">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="contacto_emergencia">Contacto Caso de Emergencia</label>
                                        <input type="text" class="form-control" id="contacto_emergencia"
                                            name="contacto_emergencia">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="contacto_parentesco">Número del Contacto</label>
                                        <input type="text" class="form-control" id="contacto_parentesco"
                                            name="contacto_parentesco">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="parentesco">Parentesco</label>
                                        <select class="form-control" name="parentesco" id="parentesco">
                                            @foreach ($parentescos as $parentesco)
                                                <option value="{{ strtoupper($parentesco->nombre) }}">
                                                    {{ strtoupper($parentesco->nombre) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="atencion_salud">Atención de Salud</label>
                                        <select class="form-control" id="atencion_salud" name="atencion_salud"
                                            required>
                                            <option value="ESSALUD">ESSALUD</option>
                                            <option value="MINSA">MINSA</option>
                                            <option value="CONSULTORIO PARTICULAR">CONSULTORIO PARTICULAR</option>
                                            <option value="EPS">EPS</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-epp" role="tabpanel"
                                aria-labelledby="line-contacto-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="overol">Overol</label>
                                        <select class="form-control" name="overol" id="overol">
                                            @foreach ($tallasRopa as $tallaRopa)
                                                <option value="{{ $tallaRopa->talla }}">{{ $tallaRopa->talla }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="polo_casaca">Polo / Casaca</label>
                                        <select class="form-control" name="polo_casaca" id="polo_casaca">
                                            @foreach ($tallasRopa as $tallaRopa)
                                                <option value="{{ $tallaRopa->talla }}">{{ $tallaRopa->talla }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="zapato">Zapato / Botas</label>
                                        <select class="form-control" name="zapato" id="zapato">
                                            @foreach ($tallasZapato as $tallaZapato)
                                                <option value="{{ $tallaZapato->talla }}">{{ $tallaZapato->talla }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-costo" role="tabpanel"
                                aria-labelledby="line-costo-tab">
                                <div class="row">
                                    <div class="col-12">
                                        <h5>Costo Laborales</h5>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="sueldo_basico">Sueldo Básico (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="sueldo_basico" name="sueldo_basico" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="asignacion_familiar">Asignación Familiar (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="asignacion_familiar_monto" name="asignacion_familiar_monto" placeholder="Ingrese el monto" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="banco_sueldo">Banco Sueldo (*)</label>
                                        <input type="text" class="form-control" id="banco_sueldo" name="banco_sueldo" value="BCP">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="cta_sueldo">Cta Sueldo (*)</label>
                                        <input type="text" class="form-control" id="cta_sueldo" name="cta_sueldo" placeholder="Ingrese la cuenta">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label for="banco_cts">Banco CTS (*)</label>
                                        <input type="text" class="form-control" id="banco_cts" name="banco_cts" value="BCP">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="cuenta_cts">Cuenta CTS (*)</label>
                                        <input type="text" class="form-control" id="cuenta_cts" name="cuenta_cts" placeholder="Ingrese la cuenta">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="total_sueldos">Total Sueldos (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="total_sueldos" name="total_sueldos" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="total_movilidad">Total Movilidad (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="total_movilidad" name="total_movilidad" value="0">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label for="inicio_contrato">Inicio de Contrato (*)</label>
                                        <input type="date" class="form-control" id="inicio_contrato" name="inicio_contrato">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="fin_contrato">Fin de Contrato (*)</label>
                                        <input type="date" class="form-control" id="fin_contrato" name="fin_contrato">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="tiempo_contrato">Tiempo de Contrato (*)</label>
                                        <input type="text" class="form-control" id="tiempo_contrato" name="tiempo_contrato" placeholder="0 meses y 0 días">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label for="afp_comision">Afp Comisión % (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="afp_comision" name="afp_comision" placeholder="Ingrese comisión" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="meses_trabajo">Meses de trabajo (*)</label>
                                        <input type="number" class="form-control" id="meses_trabajo" name="meses_trabajo" value="0">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label for="seguro_afp">Seguro Afp % (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="seguro_afp" name="seguro_afp" placeholder="Ingrese el seguro" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="onp_porcentaje">Onp % (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="onp_porcentaje" name="onp_porcentaje" placeholder="Ingrese el onp" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="observacion">Observación (*)</label>
                                        <input type="text" class="form-control" id="observacion" name="observacion" placeholder="Ingrese la observación">
                                    </div>
                                    
                                    <div class="col-12 mt-3">
                                        <h5>Costo Laboral de un Empleado</h5>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="essalud_mensual">Essalud (Mensual) (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="essalud_mensual" name="essalud_mensual" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="sexto_gratificacion">1/6 de Grati. (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="sexto_gratificacion" name="sexto_gratificacion" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="cts_mensual">Cts Mensual (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="cts_mensual" name="cts_mensual" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="grati_julio">Grati. Julio (Mensual) (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="grati_julio" name="grati_julio" value="0">
                                    </div>
                                    
                                    <div class="form-group col-md-3">
                                        <label for="vacaciones_mensual">Vacaciones (Mensual) (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="vacaciones_mensual" name="vacaciones_mensual" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="total_movilidad_costo">Total Movilidad (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="total_movilidad_costo" name="total_movilidad_costo" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="grati_diciembre">Grati. Diciembre (Mensual) (*)</label>
                                        <input type="number" step="0.01" class="form-control" id="grati_diciembre" name="grati_diciembre" value="0">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="total_sueldo_beneficios"><strong>Total Sueldo + Mov + Beneficios al Mes: (*)</strong></label>
                                        <input type="number" step="0.01" class="form-control" id="total_sueldo_beneficios" name="total_sueldo_beneficios" value="0" readonly style="font-weight: bold; background-color: #f8f9fa;">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Función para calcular el total
    function calcularTotal() {
        const sueldoBasico = parseFloat(document.getElementById('sueldo_basico').value) || 0;
        const essalud = parseFloat(document.getElementById('essalud_mensual').value) || 0;
        const sextoGrati = parseFloat(document.getElementById('sexto_gratificacion').value) || 0;
        const ctsMensual = parseFloat(document.getElementById('cts_mensual').value) || 0;
        const gratiJulio = parseFloat(document.getElementById('grati_julio').value) || 0;
        const gratiDiciembre = parseFloat(document.getElementById('grati_diciembre').value) || 0;
        const vacacionesMensual = parseFloat(document.getElementById('vacaciones_mensual').value) || 0;
        const totalMovilidadCosto = parseFloat(document.getElementById('total_movilidad_costo').value) || 0;
        
        // Solo sumar el totalMovilidadCosto, no el totalMovilidad
        const total = sueldoBasico + essalud + sextoGrati + ctsMensual + 
                     gratiJulio + gratiDiciembre + vacacionesMensual + totalMovilidadCosto;
        
        document.getElementById('total_sueldo_beneficios').value = total.toFixed(2);
    }
    
    // Función para calcular beneficios laborales automáticamente
    function calcularBeneficios(sueldoBasico) {
        const sueldo = parseFloat(sueldoBasico) || 0;
        
        // Cálculos basados en la legislación laboral peruana
        const essalud = sueldo * 0.09; // 9% del sueldo básico
        const sextoGratificacion = sueldo / 6; // 1/6 del sueldo básico
        const ctsMensual = (sueldo + (sueldo / 6)) / 12; // (Sueldo + 1/6 Grati) / 12 meses
        const gratiJulio = sueldo / 12; // Sueldo / 12 meses
        const gratiDiciembre = sueldo / 12; // Sueldo / 12 meses  
        const vacacionesMensual = sueldo / 12; // Sueldo / 12 meses
        
        // Actualizar campos automáticamente
        document.getElementById('essalud_mensual').value = essalud.toFixed(2);
        document.getElementById('sexto_gratificacion').value = sextoGratificacion.toFixed(2);
        document.getElementById('cts_mensual').value = ctsMensual.toFixed(2);
        document.getElementById('grati_julio').value = gratiJulio.toFixed(2);
        document.getElementById('grati_diciembre').value = gratiDiciembre.toFixed(2);
        document.getElementById('vacaciones_mensual').value = vacacionesMensual.toFixed(2);
    }
    
    // Event listener para Sueldo Básico
    const sueldoBasico = document.getElementById('sueldo_basico');
    if (sueldoBasico) {
        sueldoBasico.addEventListener('input', function() {
            const valor = this.value;
            
            // Actualizar Total Sueldos automáticamente
            document.getElementById('total_sueldos').value = valor;
            
            // Calcular beneficios laborales automáticamente
            calcularBeneficios(valor);
            
            // Recalcular el total
            calcularTotal();
        });
        
        sueldoBasico.addEventListener('change', function() {
            const valor = this.value;
            
            // Actualizar Total Sueldos automáticamente
            document.getElementById('total_sueldos').value = valor;
            
            // Calcular beneficios laborales automáticamente
            calcularBeneficios(valor);
            
            // Recalcular el total
            calcularTotal();
        });
    }
    
    // Sincronizar Total Movilidad con Total Movilidad Costo
    const totalMovilidad = document.getElementById('total_movilidad');
    const totalMovilidadCosto = document.getElementById('total_movilidad_costo');
    
    if (totalMovilidad && totalMovilidadCosto) {
        totalMovilidad.addEventListener('input', function() {
            totalMovilidadCosto.value = this.value;
            calcularTotal(); // Recalcular el total después de sincronizar
        });
        
        totalMovilidad.addEventListener('change', function() {
            totalMovilidadCosto.value = this.value;
            calcularTotal(); // Recalcular el total después de sincronizar
        });
    }
    
    // Agregar event listeners a todos los campos que afectan el cálculo
    const camposCalculo = [
        'sueldo_basico', 'essalud_mensual', 'sexto_gratificacion',
        'cts_mensual', 'grati_julio', 'grati_diciembre', 'vacaciones_mensual', 'total_movilidad_costo'
    ];
    
    camposCalculo.forEach(function(campo) {
        const elemento = document.getElementById(campo);
        if (elemento) {
            elemento.addEventListener('input', calcularTotal);
            elemento.addEventListener('change', calcularTotal);
        }
    });
    
    // Función para calcular tiempo de contrato
    function calcularTiempoContrato() {
        const inicioContrato = document.getElementById('inicio_contrato').value;
        const finContrato = document.getElementById('fin_contrato').value;
        
        if (inicioContrato && finContrato) {
            const fechaInicio = new Date(inicioContrato);
            const fechaFin = new Date(finContrato);
            
            if (fechaFin >= fechaInicio) {
                // Calcular diferencia en meses y días
                let meses = (fechaFin.getFullYear() - fechaInicio.getFullYear()) * 12;
                meses -= fechaInicio.getMonth();
                meses += fechaFin.getMonth();
                
                // Ajustar si el día final es menor al día inicial
                let dias = fechaFin.getDate() - fechaInicio.getDate();
                if (dias < 0) {
                    meses--;
                    // Obtener días del mes anterior
                    const ultimoDiaMesAnterior = new Date(fechaFin.getFullYear(), fechaFin.getMonth(), 0).getDate();
                    dias += ultimoDiaMesAnterior;
                }
                
                // Formatear resultado
                let resultado = '';
                if (meses > 0 && dias > 0) {
                    resultado = `${meses} meses y ${dias} días`;
                } else if (meses > 0) {
                    resultado = `${meses} meses`;
                } else if (dias > 0) {
                    resultado = `${dias} días`;
                } else {
                    resultado = '0 días';
                }
                
                document.getElementById('tiempo_contrato').value = resultado;
            } else {
                document.getElementById('tiempo_contrato').value = 'Fechas inválidas';
            }
        } else {
            document.getElementById('tiempo_contrato').value = '';
        }
    }
    
    // Event listeners para fechas de contrato
    const inicioContrato = document.getElementById('inicio_contrato');
    const finContrato = document.getElementById('fin_contrato');
    
    if (inicioContrato) {
        inicioContrato.addEventListener('change', calcularTiempoContrato);
    }
    
    if (finContrato) {
        finContrato.addEventListener('change', calcularTiempoContrato);
    }
    
    // Validación para fecha_nacimiento
    const fechaNacimiento = document.getElementById('fecha_nacimiento');
    if (fechaNacimiento) {
        fechaNacimiento.addEventListener('change', function() {
            if (this.value) {
                const fechaNac = new Date(this.value);
                const hoy = new Date();
                const edad = Math.floor((hoy - fechaNac) / (365.25 * 24 * 60 * 60 * 1000));
                
                const campoEdad = document.getElementById('edad');
                if (campoEdad) {
                    campoEdad.value = edad;
                }
            }
        });
    }
    
    // Función para obtener comisión AFP automáticamente
    function actualizarComisionAfp() {
        const pensionSelect = document.getElementById('pensiones');
        const comisionInput = document.getElementById('afp_comision');
        
        if (pensionSelect && comisionInput) {
            const pensionSeleccionada = pensionSelect.value;
            
            if (!pensionSeleccionada) {
                comisionInput.value = '0';
                return;
            }
            
            // Mostrar loading
            comisionInput.value = 'Cargando...';
            comisionInput.disabled = true;
            
            // Realizar petición AJAX - usar 2024/09 que es donde están los datos
            fetch('{{ route("empleado.comision-afp") }}?' + new URLSearchParams({
                pension: pensionSeleccionada,
                ano: 2024,  // Año donde están configuradas las plantillas
                mes: 9      // Mes donde están configuradas las plantillas
            }), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                comisionInput.disabled = false;
                
                if (data.success) {
                    comisionInput.value = data.comision.toFixed(2);
                    
                    // Mostrar detalles opcionales en consola
                    if (data.detalles) {
                        console.log('Detalles comisión AFP:', data.detalles);
                    }
                } else {
                    comisionInput.value = '0.00';
                    console.warn('Advertencia:', data.message);
                }
            })
            .catch(error => {
                comisionInput.disabled = false;
                comisionInput.value = '0.00';
                console.error('Error al obtener comisión AFP:', error);
            });
        }
    }
    
    // Event listener para el select de pensiones
    const pensionesSelect = document.getElementById('pensiones');
    if (pensionesSelect) {
        pensionesSelect.addEventListener('change', actualizarComisionAfp);
        
        // También ejecutar al cargar la página si ya hay un valor seleccionado
        if (pensionesSelect.value) {
            setTimeout(actualizarComisionAfp, 500); // Delay para asegurar que la página esté cargada
        }
    }
    
    // Función para cargar automáticamente la Asignación Familiar
    function cargarAsignacionFamiliar() {
        const asignacionInput = document.getElementById('asignacion_familiar_monto');
        
        if (asignacionInput) {
            // Mostrar loading
            asignacionInput.value = 'Cargando...';
            asignacionInput.disabled = true;
            
            // Realizar petición AJAX - usar 2024/09 donde están los datos base
            fetch('{{ route("empleado.asignacion-familiar") }}?' + new URLSearchParams({
                ano: 2024,
                mes: 9
            }), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                asignacionInput.disabled = false;
                
                if (data.success) {
                    asignacionInput.value = data.monto.toFixed(2);
                    console.log('Asignación Familiar cargada:', data.message);
                    
                    if (data.detalles) {
                        console.log('Detalles Asignación Familiar:', data.detalles);
                    }
                } else {
                    asignacionInput.value = '102.50'; // Valor por defecto basado en tabla.sql
                    console.warn('Usando valor por defecto:', data.message);
                }
            })
            .catch(error => {
                asignacionInput.disabled = false;
                asignacionInput.value = '102.50'; // Valor por defecto
                console.error('Error al obtener Asignación Familiar, usando valor por defecto:', error);
            });
        }
    }
    
    // Cargar Asignación Familiar al inicializar
    setTimeout(cargarAsignacionFamiliar, 1000); // Delay para asegurar que todo esté cargado
    
    // Calcular inicial
    calcularTotal();
});

// Función para preview de imagen
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('image_preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
