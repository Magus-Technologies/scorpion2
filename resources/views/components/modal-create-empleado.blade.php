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
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-vivienda-tab" data-bs-toggle="pill" href="#line-vivienda"
                                    role="tab" aria-controls="pills-vivienda" aria-selected="false"
                                    tabindex="-1">INF. DE VIVIENDA</a>
                            </li>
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
                                            name="fecha_nacimiento" required>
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
                                        <select class="form-control" id="sede" name="sede" required>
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

                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="distrito">Distrito</label>
                                        <select class="form-control" name="distrito" id="distrito">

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
