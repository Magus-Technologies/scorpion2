<div class="modal fade" id="createEmpleadoModal" tabindex="-1" aria-labelledby="createEmpleadoModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createEmpleadoModalLabel">Modal title</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('empleados.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Formulario con los campos organizados en columnas -->
                    <div class="row">
                        <div class="mb-3 form-group col-md-4">
                            <label for="dni" class="form-label">DNI</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="dni" name="dni" required>
                                <button class="btn btn-primary mt-2y" type="button" id="search-btn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="nombre_completo">Nombre Completo</label>
                            <input type="text" class="form-control" id="nombre_completo" name="nombre_completo"
                                required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="operacion">Operación</label>
                            <input type="text" class="form-control" id="operacion" name="operacion" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                                required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="edad">Edad (Años)</label>
                            <input type="number" class="form-control" id="edad" name="edad" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="sexo">Sexo</label>
                            <select class="form-control" id="sexo" name="sexo" required>
                                <option value="masculino">Masculino</option>
                                <option value="femenino">Femenino</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="grupo_sanguineo">Grupo Sanguíneo</label>
                            <select class="form-control" id="grupo_sanguineo" name="grupo_sanguineo" required>
                                @foreach ($tiposSangre as $tipoSangre)
                                    <option value="{{ $tipoSangre->nombre }}">{{ $tipoSangre->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="estado_civil">Estado Civil</label>
                            <select class="form-control" id="estado_civil" name="estado_civil" required>
                                <option value="soltero">Soltero</option>
                                <option value="casado">Casado</option>
                                <option value="divorciado">Divorciado</option>
                                <option value="viudo">Viudo</option>
                                <option value="conviviente">Conviviente</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="numero_dependientes">Número de Dependientes</label>
                            <input type="number" class="form-control" id="numero_dependientes"
                                name="numero_dependientes" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="documento_estado_civil">Documento que Sustenta el Estado Civil</label>
                            <input type="text" class="form-control" id="documento_estado_civil"
                                name="documento_estado_civil">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="cargo">Cargo</label>
                            <input type="text" class="form-control" id="cargo" name="cargo" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="jornada">Jornada</label>
                            <input type="text" class="form-control" id="jornada" name="jornada" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="asignacion_familiar">Asignación Familiar</label>
                            <select class="form-control" id="asignacion_familiar" name="asignacion_familiar">
                                <option value="Si">Si</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="tipo_contrato">Tipo de Contrato</label>
                            <select class="form-control" id="tipo_contrato" name="tipo_contrato" required>
                                <option value="indefinido">Indefinido</option>
                                <option value="temporal">Temporal</option>
                                <option value="por obra">Por Obra</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="fecha_ingreso">Fecha de Ingreso</label>
                            <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso"
                                required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="fecha_fin_contrato">Fecha de Fin de Contrato</label>
                            <input type="date" class="form-control" id="fecha_fin_contrato"
                                name="fecha_fin_contrato">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="anios_servicio">Años de Servicio</label>
                            <input type="number" class="form-control" id="anios_servicio" name="anios_servicio">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="pensiones">Pensiones</label>
                            <select class="form-control" id="pensiones" name="pensiones" required>
                                <option value="ONP">ONP</option>
                                <option value="AFP">AFP</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="personal_confianza">Personal de Confianza</label>
                            <input type="text" class="form-control" id="personal_confianza"
                                name="personal_confianza">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="sanciones">Sanciones</label>
                            <input type="text" class="form-control" id="sanciones" name="sanciones">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="motivo_cese">Motivo de Cese</label>
                            <input type="text" class="form-control" id="motivo_cese" name="motivo_cese">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="observaciones_cese">Observaciones del Cese</label>
                            <input type="text" class="form-control" id="observaciones_cese"
                                name="observaciones_cese">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="grado_instruccion">Grado de Instrucción</label>
                            <select class="form-control" name="grado_instruccion" id="grado_instruccion">
                                @foreach ($grados as $grado)
                                    <option value="{{ $grado->id }}">{{ $grado->nivel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="institucion">Institución</label>
                            <input type="text" class="form-control" id="institucion" name="institucion">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="colegiatura_registro">Colegiatura / Registro</label>
                            <input type="text" class="form-control" id="colegiatura_registro"
                                name="colegiatura_registro">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="profesion">Profesión</label>
                            <input type="text" class="form-control" id="profesion" name="profesion">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="situacion_salud_dx">Situación de Salud - DX</label>
                            <input type="text" class="form-control" id="situacion_salud_dx"
                                name="situacion_salud_dx">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="enfermedades_trabajador">Enfermedades Trabajador</label>
                            <input type="text" class="form-control" id="enfermedades_trabajador"
                                name="enfermedades_trabajador">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="atencion_salud">Atención de Salud</label>
                            <input type="text" class="form-control" id="atencion_salud" name="atencion_salud">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="centro_salud_adscrito">Centro de Salud Adscrito</label>
                            <input type="text" class="form-control" id="centro_salud_adscrito"
                                name="centro_salud_adscrito">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="condicion_vivienda">Condición de Vivienda</label>
                            <input type="text" class="form-control" id="condicion_vivienda"
                                name="condicion_vivienda">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="material_vivienda">Material de la Vivienda</label>
                            <input type="text" class="form-control" id="material_vivienda"
                                name="material_vivienda">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="habitaciones_vivienda">Habitaciones de la Vivienda</label>
                            <input type="number" class="form-control" id="habitaciones_vivienda"
                                name="habitaciones_vivienda">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="dormitorios">Dormitorios</label>
                            <input type="number" class="form-control" id="dormitorios" name="dormitorios">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ambientes">Ambientes</label>
                            <input type="text" class="form-control" id="ambientes" name="ambientes">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="servicios">Servicios</label>
                            <input type="text" class="form-control" id="servicios" name="servicios">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="overol">Overol</label>
                            <input type="text" class="form-control" id="overol" name="overol">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="polo_casaca">Polo / Casaca</label>
                            <select class="form-control" name="polo_casaca" id="polo_casaca">
                                @foreach ($tallasRopa as $tallaRopa)
                                    <option value="{{ $tallaRopa->talla }}">{{ $tallaRopa->talla }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="zapato">Zapato</label>
                            <select class="form-control" name="zapato" id="zapato">
                                @foreach ($tallasZapato as $tallaZapato)
                                    <option value="{{ $tallaZapato->talla }}">{{ $tallaZapato->talla }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="lugar_nacimiento">Lugar de Nacimiento</label>
                            <input type="text" class="form-control" id="lugar_nacimiento"
                                name="lugar_nacimiento">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="direccion_actual">Dirección Actual</label>
                            <input type="text" class="form-control" id="direccion_actual"
                                name="direccion_actual">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="departamento">Departamento</label>
                            <select class="form-control" name="departamento" id="departamento">
                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->dep_cod }}">{{ $departamento->dep_nombre }}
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
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="referencia">Referencia</label>
                            <input type="text" class="form-control" id="referencia" name="referencia">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="ubicacion_google_maps">Ubicación Google Maps</label>
                            <input type="text" class="form-control" id="ubicacion_google_maps"
                                name="ubicacion_google_maps">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="correo">Correo</label>
                            <input type="email" class="form-control" id="correo" name="correo">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="contacto_emergencia">Contacto Caso de Emergencia</label>
                            <input type="text" class="form-control" id="contacto_emergencia"
                                name="contacto_emergencia">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="contacto_parentesco">Contacto</label>
                            <input type="text" class="form-control" id="contacto_parentesco"
                                name="contacto_parentesco">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="parentesco">Parentesco</label>
                            <input type="text" class="form-control" id="parentesco" name="parentesco">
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
