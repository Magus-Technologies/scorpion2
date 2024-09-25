<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Vehiculo</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-line nav-color-secondary" id="line-tab" role="tablist">
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link active" id="line-home-tab" data-bs-toggle="pill" href="#line-home"
                                    role="tab" aria-controls="pills-home"
                                    aria-selected="true">Datos Vehículo</a>
                            </li>
                            <li class="nav-item submenu" role="presentation">
                                <a class="nav-link" id="line-profile-tab" data-bs-toggle="pill" href="#line-profile"
                                    role="tab" aria-controls="pills-profile" aria-selected="false"
                                    tabindex="-1">Documentos Vehículo</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3 mb-3" id="line-tabContent">
                            <div class="tab-pane fade active show" id="line-home" role="tabpanel"
                                aria-labelledby="line-home-tab">
                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label for="direccion_actual">Placa Vehicular</label>
                                        <input type="text" name="placa" class="form-control" id="placa"
                                            required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="foto_placa">Foto</label>
                                        <input type="file" name="foto_placa" class="form-control"
                                            accept="application/pdf">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="marca">Marca:</label>
                                        <div class="input-group">
                                            <select name="marca" id="marca" class="form-control" required>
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
                                    <div class="form-group col-md-2">
                                        <label for="categoria">Categoría:</label>
                                        <div class="input-group">
                                            <select name="categoria" id="categoria" class="form-control" required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($categorias as $categoria)
                                                    <option value="{{ $categoria->nombre }}">{{ $categoria->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-secondary addTipoRegistro"
                                                data-id="Categoria" data-tipo='categoria'>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="form-group col-md-2">
                                        <label for="color">Color:</label>
                                        <input type="text" name="color" class="form-control" id="color"
                                            required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="ano">Año:</label>
                                        <input type="number" name="ano" class="form-control" id="ano"
                                            required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="carroceria">Carrocería:</label>
                                        <div class="input-group">
                                            <select name="carroceria" id="carroceria" class="form-control" required>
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
                                    <div class="form-group col-md-2">
                                        <label for="ejes">Ejes:</label>
                                        <input type="number" name="ejes" class="form-control" id="ejes"
                                            required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="carga_util_m3">Carga Útil m3:</label>
                                        <input type="number" step="0.01" name="carga_util_m3"
                                            class="form-control" id="carga_util_m3" required>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="carga_util_ton">Carga Útil Ton:</label>
                                        <input type="number" step="0.01" name="carga_util_ton"
                                            class="form-control" id="carga_util_ton" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-md-2">
                                        <label for="combustible">Combustible:</label>
                                        <div class="input-group">
                                            <select name="combustible" id="combustible" class="form-control"
                                                required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($combustibles as $combustible)
                                                    <option value="{{ $combustible->nombre }}">
                                                        {{ $combustible->nombre }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-secondary addTipoRegistro"
                                                data-id="Combustible" data-tipo='combustible'>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="condicion">Condición:</label>
                                        <div class="input-group">
                                            <select name="condicion" id="condicion" class="form-control" required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($condiciones as $condicione)
                                                    <option value="{{ $condicione->nombre }}">{{ $condicione->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn btn-secondary addTipoRegistro"
                                                data-id="Condicion" data-tipo='condicion'>
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="ubicacion">Ubicación:</label>
                                        <select name="ubicacion" id="ubicacion" class="form-control" required>
                                            <option value="prueba">prueba</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="line-profile" role="tabpanel"
                                aria-labelledby="line-profile-tab">
                                <div class="row">
                                    <!-- Inspecciones y otros documentos -->
                                    @foreach (['Inspeccion Tecnica', 'SOAT', 'Seguro Vehicular', 'GPS', 'TUC', 'Certificado Habilitacion', 'Resolucion Habilitacion', 'Poliza Responsabilidad Civil'] as $doc)
                                        <div class="row">
                                            <label>{{ $doc }}:</label>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Inicio:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_inicio"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="vence">Vence:</label>
                                                <input type="date"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_vencimiento"
                                                    class="form-control">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="inicio">Archivo:</label>
                                                <input type="file"
                                                    name="{{ strtolower(str_replace(' ', '_', $doc)) }}_archivo"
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
