<div class="modal fade" id="updateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Vehiculo</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateForm" enctype="multipart/form-data">
                <input type="text" id="edt-id" name="id" hidden>
                <div class="modal-body">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill"
                                    href="#line-edt-home" role="tab" aria-controls="pills-home"
                                    aria-selected="true">Datos del
                                    Vehículo</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-edt-profile"
                                    role="tab" aria-controls="pills-profile" aria-selected="false"
                                    tabindex="-1">Documentos</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-edt-seguros"
                                    role="tab" aria-controls="pills-seguros" aria-selected="false"
                                    tabindex="-1">Seguros</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3 mb-3" id="line-tabContent">
                            <div class="tab-pane fade active show" id="line-edt-home" role="tabpanel"
                                aria-labelledby="line-edt-home-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="direccion_actual">Placa Vehicular</label>
                                        <input type="text" name="placa" class="form-control" id="edt-placa"
                                            required>
                                    </div>
                                    <div class="form-group col-md-8">
                                        <label for="foto_placa">Foto</label>
                                        <input type="file" name="foto_placa" class="form-control"
                                            accept="application/pdf">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="marca">Marca:</label>
                                        <div class="input-group">
                                            <select name="marca" id="edt-marca" class="form-control" required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($marcasCarro as $marcaCarro)
                                                    <option value="{{ $marcaCarro->nombre }}">{{ $marcaCarro->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-secondary addTipoRegistro"
                                                data-id="MarcasCarro" data-tipo='marca'>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="categoria">Categoría:</label>
                                        <select name="categoria" id="edt-categoria" class="form-control" required>
                                            <option value="">Seleccione...</option>
                                            @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria->nombre }}">{{ $categoria->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="ano">Año:</label>
                                        <input type="number" name="ano" class="form-control" id="edt-ano"
                                            required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="color">Color:</label>
                                        <input type="text" name="color" class="form-control" id="edt-color"
                                            required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="carroceria">Carrocería:</label>
                                        <div class="input-group">
                                            <select name="carroceria" id="edt-carroceria" class="form-control"
                                                required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($carrocerias as $carroceria)
                                                    <option value="{{ $carroceria->nombre }}">{{ $carroceria->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-secondary addTipoRegistro"
                                                data-id="Carroceria" data-tipo='carroceria'>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="ejes">Ejes:</label>
                                        <input type="number" name="ejes" class="form-control" id="edt-ejes"
                                            required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="combustible">Combustible:</label>
                                        <select name="combustible" id="edt-combustible" class="form-control"
                                            required>
                                            <option value="">Seleccione...</option>
                                            @foreach ($combustibles as $combustible)
                                                <option value="{{ $combustible->nombre }}">
                                                    {{ $combustible->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="carga_util_m3">Carga Útil m3:</label>
                                        <input type="number" step="0.01" name="carga_util_m3"
                                            class="form-control" id="edt-carga_util_m3" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="carga_util_ton">Carga Útil Ton:</label>
                                        <input type="number" step="0.01" name="carga_util_ton"
                                            class="form-control" id="edt-carga_util_ton" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="condicion">Condición:</label>
                                        <select name="condicion" id="edt-condicion" class="form-control" required>
                                            <option value="">Seleccione...</option>
                                            @foreach ($condiciones as $condicione)
                                                <option value="{{ $condicione->nombre }}">{{ $condicione->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="direccion_actual">Placa de remolque</label>
                                        <input type="text" name="placa_remolque" class="form-control"
                                            id="edt-placa_remolque" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="ubicacion">Ubicación:</label>
                                        <select name="ubicacion" id="edt-ubicacion" class="form-control" required>
                                            @foreach ($plantas as $planta)
                                                <option value="{{ $planta->denominacion_planta }}">
                                                    {{ $planta->denominacion_planta }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-edt-profile" role="tabpanel"
                                aria-labelledby="line-profile-tab">
                                <div class="row">
                                    <!-- Inspecciones y otros documentos -->
                                    @foreach (['Tarjeta Propiedad', 'Inspeccion Tecnica', 'GPS', 'TUC', 'Certificado Habilitacion', 'Resolucion Habilitacion'] as $doc)
                                        <div class="row">
                                            <label>{{ $doc }}: <a href="" target="_blank"
                                                    id="{{ strtolower(str_replace(' ', '_', $doc)) }}-link"
                                                    style="display: none;">ver pdf</a></label>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Inicio:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="vence">Vence:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Archivo:</label>
                                                <input type="file"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
                                                    class="form-control" accept="application/pdf">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-edt-seguros" role="tabpanel"
                                aria-labelledby="line-seguros-tab">
                                <div class="row">
                                    <!-- Inspecciones y otros documentos -->
                                    @foreach (['SOAT', 'Seguro Vehicular', 'Poliza Responsabilidad Civil'] as $doc)
                                        <div class="row">
                                            <label>{{ $doc }}: <a href="" target="_blank"
                                                    id="{{ strtolower(str_replace(' ', '_', $doc)) }}-link"
                                                    style="display: none;">ver pdf</a></label>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Inicio:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="vence">Vence:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Archivo:</label>
                                                <input type="file"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
                                                    id="edt-{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
                                                    class="form-control" accept="application/pdf">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
