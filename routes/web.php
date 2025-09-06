<?php

use App\Http\Controllers\ActividadServicioController;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\ApiDocumentosController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\AreaEmpresaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\AsistenciaDetalleController;
use App\Http\Controllers\AusentismoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuxiliaresController;
use App\Http\Controllers\AuxiliaresEstructuraController;
use App\Http\Controllers\BeneficiosController;
use App\Http\Controllers\BoletaController;
use App\Http\Controllers\CargosController;
use App\Http\Controllers\CodigoBasileaController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ControlesController;
use App\Http\Controllers\CotizacionesController;
use App\Http\Controllers\cotizacionServicioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetalleResiduoController;
use App\Http\Controllers\DetalleSubController;
use App\Http\Controllers\DistritoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\EstructuraController;
use App\Http\Controllers\GenerateQr;
use App\Http\Controllers\LugaresController;
use App\Http\Controllers\MisAsistenciasController;
use App\Http\Controllers\MisAusentismosController;
use App\Http\Controllers\OrdenTrabajoOpController;
use App\Http\Controllers\OrdenTrabajoSupController;
use App\Http\Controllers\OrganizacionController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\PeligroController;
use App\Http\Controllers\PlantaController;
use App\Http\Controllers\ProcesoController;
use App\Http\Controllers\PropuestaController;
use App\Http\Controllers\ProvinciaController;
use App\Http\Controllers\PuntoAcopioController;
use App\Http\Controllers\RecoleccionController;
use App\Http\Controllers\ResiduoController;
use App\Http\Controllers\RiesgoController;
use App\Http\Controllers\ServiciosController;
use App\Http\Controllers\ServiciosEmpresaController;
use App\Http\Controllers\SubProcesoController;
use App\Http\Controllers\SunatController;
use App\Http\Controllers\TareoController;
use App\Http\Controllers\TipoResiduoController;
use App\Http\Controllers\UbicacionGreograficaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\VentasController;
use App\Http\Controllers\PlanillaController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('inicio', [AuthController::class, 'login'])->name('inicio');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('reset-password', [AuthController::class, 'resetPass'])->name('resetPass');
Route::post('change-pass', [AuthController::class, 'validarUsuario'])->name('validarUsuario');
Route::post('savePass', [AuthController::class, 'savePass'])->name('savePass');
Route::middleware(['auth.custom'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // INDEX
    Route::get('empleados', [EmpleadoController::class, 'index'])->name('empleados.index')->middleware('check.module.access:12');
    Route::get('empleados/create', [EmpleadoController::class, 'create'])->name('empleado.create');
    Route::post('empleados', [EmpleadoController::class, 'store'])->name('empleados.store');
    Route::get('empleados/show', [EmpleadoController::class, 'show'])->name('empleados.show');
    Route::get('empleados/{empleado}/edit', [EmpleadoController::class, 'edit'])->name('empleado.edit');
    Route::post('empleados/update', [EmpleadoController::class, 'update'])->name('empleados.update');
    Route::post('/empleados/delete', [EmpleadoController::class, 'delete'])->name('empleado.delete');
    Route::get('/buscar-empleado', [EmpleadoController::class, 'buscarEmpleado']);
    Route::get('/fotocheck/{id}', [EmpleadoController::class, 'mostrarFotocheck'])->name('empleado.fotocheck');
    Route::get('/empleados/comision-afp', [EmpleadoController::class, 'getComisionAfp'])->name('empleado.comision-afp');
    Route::get('/empleados/asignacion-familiar', [EmpleadoController::class, 'getAsignacionFamiliar'])->name('empleado.asignacion-familiar');

    Route::post('/api/documento/dni', [ApiDocumentosController::class, 'getDni'])->name('apidocumento.dni');
    Route::post('/api/documento/ruc', [ApiDocumentosController::class, 'getRuc'])->name('apidocumento.ruc');

    Route::get('residuos', [ResiduoController::class, 'index'])->name('residuos.index')->middleware('check.module.access:3');
    Route::post('residuos', [ResiduoController::class, 'store'])->name('residuos.store');
    Route::put('residuos/{id}', [ResiduoController::class, 'update'])->name('residuos.update');
    Route::get('residuos/{id}', [ResiduoController::class, 'show'])->name('residuos.show');
    Route::delete('residuos/{id}', [ResiduoController::class, 'destroy'])->name('residuos.destroy');
    Route::get('residuos/pdf/{id}', [ResiduoController::class, 'verPdf'])->name('residuos.verPdf');

    Route::post('/get/provincia', [ProvinciaController::class, 'getProvincia'])->name('provincia.get');
    Route::post('/get/distrito', [DistritoController::class, 'getdistrito'])->name('distrito.get');

    Route::get('/boleta-pago', [BoletaController::class, 'generatePDF'])->name('boleta.generate');

    Route::get('/recoleccion', [RecoleccionController::class, 'index'])->name('recoleccion.index');
    Route::get('/recoleccion/programa', [RecoleccionController::class, 'getPrograma'])->name('recoleccion.getPrograma');
    Route::get('generate-pdf', [RecoleccionController::class, 'generatePdf'])->name('generatePdf');
    Route::get('recoleccion/acopio/getall', [RecoleccionController::class, 'getAllAcopio'])->name('recoleccion.getAllAcopio');
    Route::get('recoleccion/orden', [RecoleccionController::class, 'getOrden'])->name('recoleccion.orden');
    Route::get('recoleccion/create/{id?}', [RecoleccionController::class, 'create'])->name('recoleccion.create');
    Route::get('recoleccion/getLugarRecoleccion', [RecoleccionController::class, 'getLugarRecoleccion'])->name('recoleccion.getLugarRecoleccion');
    Route::post('recoleccion/updateLugarRecoleccion', [RecoleccionController::class, 'updateLugarRecoleccion'])->name('recoleccion.updateLugarRecoleccion');
    Route::post('recoleccion/store', [RecoleccionController::class, 'store'])->name('recoleccion.store');
    Route::get('recoleccion/getAll', [RecoleccionController::class, 'getAll'])->name('recoleccion.getAll');
    Route::get('recoleccion/dashboard', [RecoleccionController::class, 'dashboard'])->name('recoleccion.dashboard');
    Route::get('recoleccion/grafica', [RecoleccionController::class, 'grafica'])->name('recoleccion.grafica');
    Route::post('/recoleccion/data', [RecoleccionController::class, 'data'])->name('recoleccion.data');
    Route::get('/recoleccion/reporte', [RecoleccionController::class, 'reporte'])->name('recoleccion.reporte');

    Route::get('areas', [AreaController::class, 'index'])->name('areas.index')->middleware('check.module.access:15');
    Route::post('areas', [AreaController::class, 'store'])->name('areas.store');
    Route::get('areas/get/all', [AreaController::class, 'showAll'])->name('areas.showAll');
    Route::post('areas/delete', [AreaController::class, 'delete'])->name('areas.delete');
    Route::post('areas/getOne', [AreaController::class, 'getOne'])->name('areas.getOne');
    Route::post('areas/updateOne', [AreaController::class, 'updateOne'])->name('areas.updateOne');

    Route::get('puntos-acopio', [PuntoAcopioController::class, 'index'])->name('puntos-acopio.index')->middleware('check.module.access:2');
    Route::post('/puntos-acopio', [PuntoAcopioController::class, 'store']);
    Route::get('/puntos-acopio/{id}', [PuntoAcopioController::class, 'show']);
    Route::post('/puntos-acopio/{id}', [PuntoAcopioController::class, 'update']);
    Route::get('/puntos-acopio/lugar/{id}', [PuntoAcopioController::class, 'getLugar'])->name('lugares.getLugar');
    Route::get('acopio/getall', [PuntoAcopioController::class, 'getAllAcopio'])->name('pruebaacopio.getAllAcopio');
    Route::get('render/puntos/map', [PuntoAcopioController::class, 'renderMap'])->name('puntos.renderMap');
    Route::get('render/puntos/coordenadas', [PuntoAcopioController::class, 'renderCoordenadas'])->name('puntos.renderCoordenadas');
    Route::get('punto/acopio/dia', [PuntoAcopioController::class, 'obtenerPuntosAcopioHoy'])->name('acopio.getDiaAcopio');

    Route::get('/controles', [ControlesController::class, 'index'])->name('controles.index')->middleware('check.module.access:10');
    Route::get('/controles/getAll', [ControlesController::class, 'getAll'])->name('controles.getAll');
    Route::post('/controles/store', [ControlesController::class, 'store'])->name('controles.store');
    Route::post('/controles/getOne', [ControlesController::class, 'getOne'])->name('controles.getOne');
    Route::post('/controles/update', [ControlesController::class, 'update'])->name('controles.update');
    Route::post('/controles/delete', [ControlesController::class, 'destroy'])->name('controles.delete');

    Route::get('/auxiliares', [AuxiliaresController::class, 'index'])->name('auxiliares.index');
    Route::get('/auxiliares/getAll', [AuxiliaresController::class, 'getAll'])->name('auxiliares.getAll');
    Route::post('/auxiliares/getOne', [AuxiliaresController::class, 'getOne'])->name('auxiliares.getOne');
    Route::post('/auxiliares/update', [AuxiliaresController::class, 'update'])->name('auxiliares.update');
    Route::post('/auxiliares/delete', [AuxiliaresController::class, 'destroy'])->name('auxiliares.delete');
    Route::post('/auxiliares/store', [AuxiliaresController::class, 'store'])->name('auxiliares.store');

    Route::get('vehiculos', [VehiculoController::class, 'index'])->name('vehiculos.index')->middleware('check.module.access:18');
    Route::get('vehiculos/store', [VehiculoController::class, 'store'])->name('vehiculos.store');
    Route::get('vehiculos/get/one', [VehiculoController::class, 'getOne'])->name('vehiculos.getOne');
    Route::get('vehiculos/get/all', [VehiculoController::class, 'showAll'])->name('vehiculos.showAll');
    Route::get('vehiculos/documents/{id}', [VehiculoController::class, 'documents'])->name('vehiculos.documents');
    Route::delete('vehiculos/delete/{id}', [VehiculoController::class, 'delete'])->name('vehiculos.delete');
    Route::post('vehiculos/update', [VehiculoController::class, 'update'])->name('vehiculos.update');

    Route::get('/riesgos', [RiesgoController::class, 'index'])->name('riesgos.index');
    Route::get('/riesgos/getAll', [RiesgoController::class, 'getAll'])->name('riesgos.getAll');
    Route::post('/riesgos/store', [RiesgoController::class, 'store'])->name('riesgos.store');
    Route::post('/riesgos/getOne', [RiesgoController::class, 'getOne'])->name('riesgos.getOne');
    Route::post('/riesgos/update', [RiesgoController::class, 'update'])->name('riesgos.update');
    Route::post('/riesgos/delete', [RiesgoController::class, 'destroy'])->name('riesgos.delete');

    Route::get('/peligros', [PeligroController::class, 'index'])->name('peligros.index');
    Route::get('/peligros/getAll', [PeligroController::class, 'getAll'])->name('peligros.getAll');
    Route::post('/peligros/store', [PeligroController::class, 'store'])->name('peligros.store');
    Route::post('/peligros/getOne', [PeligroController::class, 'getOne'])->name('peligros.getOne');
    Route::post('/peligros/update', [PeligroController::class, 'update'])->name('peligros.update');
    Route::post('/peligros/delete', [PeligroController::class, 'destroy'])->name('peligros.delete');
    Route::post('/peligros/get/one/riesgo', [PeligroController::class, 'getOneRiesgo'])->name('peligros.getOneRiesgo');
    Route::put('/peligros/control/{id}', [PeligroController::class, 'updateControl']);
    Route::post('/peligros/control', [PeligroController::class, 'storeControl']);
    Route::get('/detalle-control-peligro/{id}', [PeligroController::class, 'detalleControl']);
    Route::delete('/detalle-control-peligro/{id}', [PeligroController::class, 'deleteControl']);

    Route::get('/generate-qr/{id}', [GenerateQr::class, 'generateQr']);
    Route::get('/empleado/qr/{id}', [GenerateQr::class, 'generarQrEmpleado'])->name('empleado.qr');

    Route::get('cargos', [CargosController::class, 'index'])->name('cargos.index')->middleware('check.module.access:16');
    Route::post('cargos', [CargosController::class, 'store'])->name('cargos.store');
    Route::get('cargos/get/all', [CargosController::class, 'showAll'])->name('cargos.showAll');
    Route::post('cargos/delete', [CargosController::class, 'delete'])->name('cargos.delete');
    Route::post('cargos/getOne', [CargosController::class, 'getOne'])->name('cargos.getOne');
    Route::post('cargos/updateOne', [CargosController::class, 'updateOne'])->name('cargos.updateOne');

    Route::get('beneficios/boleta/empleado', [BeneficiosController::class, 'generateBoleta'])->name('beneficios.generateBoleta');
    Route::get('beneficios/all', [BeneficiosController::class, 'index'])->name('beneficios.index');
    Route::get('beneficios/empleados', [BeneficiosController::class, 'getEmpleados'])->name('beneficios.getEmpleados');
    Route::get('beneficios/reporte/zip', [BeneficiosController::class, 'generateZip'])->name('beneficios.generateZip');
    Route::get('beneficios/archivo/txt', [BeneficiosController::class, 'generateTxt'])->name('beneficios.generateTxt');
    Route::get('beneficios/archivo/excel', [BeneficiosController::class, 'generateExcel'])->name('beneficios.generateExcel');
    Route::get('beneficios/obreros', [BeneficiosController::class, 'getObreros'])->name('beneficios.getObreros');
    Route::get('beneficios/obreros/pdf', [BeneficiosController::class, 'getPdfObrero'])->name('beneficios.getPdfObrero');
    Route::get('beneficios/obreros/txt', [BeneficiosController::class, 'getTxtObrero'])->name('beneficios.getTxtObrero');
    Route::get('beneficios/reporte/obrero/zip', [BeneficiosController::class, 'generateZipObrero'])->name('beneficios.generateZipObrero');

    Route::get('/cotizaciones', [CotizacionesController::class, 'index'])->name('cotizaciones.index')->middleware('check.module.access:21');
    Route::post('/cotizaciones', [CotizacionesController::class, 'store'])->name('cotizaciones.create');
    Route::get('/cotizaciones/get/all', [CotizacionesController::class, 'getAll'])->name('cotizaciones.getAll');
    Route::get('/cotizaciones/get/codigo/cotizacion', [CotizacionesController::class, 'getCodigoCotizacion'])->name('cotizaciones.getCodigoCotizacion');
    Route::put('/cotizaciones/update/estado', [CotizacionesController::class, 'updateEstado'])->name('cotizaciones.updateEstado');
    Route::get('/cotizaciones/get/planta', [CotizacionesController::class, 'getPlanta'])->name('cotizacion.getPlanta');

    Route::get('organizacion/{id}', [OrganizacionController::class, 'show'])->name('organizacion.show');
    Route::post('organizacion', [OrganizacionController::class, 'store'])->name('organizacion.organizacion');
    Route::get('organizacion/get/all', [OrganizacionController::class, 'getAll'])->name('organizacion.getAll');
    Route::post('organizacion/{id}', [OrganizacionController::class, 'update'])->name('organizacion.update');
    Route::delete('organizacion/{id}', [OrganizacionController::class, 'destroy'])->name('organizacion.destroy');

    Route::get('/codigos-basilea', [CodigoBasileaController::class, 'index'])->name('codigos-basilea.index');
    Route::post('/codigos-basilea', [CodigoBasileaController::class, 'store'])->name('codigos-basilea.store');
    Route::get('/codigos-basilea/{id}', [CodigoBasileaController::class, 'show'])->name('codigos-basilea.show');
    Route::put('/codigos-basilea/{id}', [CodigoBasileaController::class, 'update'])->name('codigos-basilea.update');
    Route::get('/buscar-codigo-basilea', [CodigoBasileaController::class, 'buscarCodigo'])->name('codigo_basilea.buscar');
    Route::get('/codigos-basilea/{id}/subcodigos', [CodigoBasileaController::class, 'obtenerSubcodigos'])->name('codigos_basilea.subcodigos');
    Route::get('/codigos-basilea/get/all', [CodigoBasileaController::class, 'getAll'])->name('codigos_basilea.getAll');
    Route::post('/codigos-basilea/get/descripcion', [CodigoBasileaController::class, 'obtenerDescripcion'])->name('codigos_basilea.obtenerDescripcion');

    Route::get('area/empresa/{id}/{idPlanta?}', [AreaEmpresaController::class, 'index'])->name('areaEmpresa.index');
    Route::post('/area/empresa', [AreaEmpresaController::class, 'store']);
    Route::post('/area/empresa/show', [AreaEmpresaController::class, 'show'])->name('areaEmpresa.show');
    Route::post('/area/empresa/get/all', [AreaEmpresaController::class, 'getAll'])->name('areaEmpresa.getAll');
    Route::post('/area/empresa/{id}', [AreaEmpresaController::class, 'update']);
    Route::delete('/area/empresa/{id}', [AreaEmpresaController::class, 'destroy']);

    Route::get('/asistencia', [AsistenciaController::class, 'index'])->name('asistencia.index');
    Route::get('/asistencia/get', [AsistenciaController::class, 'getAsistencias'])->name('asistencia.getAsistencias');
    Route::post('/asistencia/save', [AsistenciaController::class, 'save'])->name('asistencia.save');
    Route::post('/asistencia/asignar/masivamente', [AsistenciaController::class, 'asignarMasivamente'])->name('asistencia.asignarMasivamente');

    Route::get('/tareo/get', [TareoController::class, 'getAll'])->name('tareo.getAll');
    Route::get('/asistencia/getOne', [AsistenciaController::class, 'getOneAsistencia'])->name('asistencia.getOneAsistencia');
    Route::post('/tareo/save', [TareoController::class, 'save'])->name('tareo.save');
    Route::get('/tareo/generate/excel', [TareoController::class, 'expotarTareo'])->name('tareo.expotarTareo');

    Route::get('/asistencia/detalle/{id}', [AsistenciaDetalleController::class, 'index']);
    Route::get('/detalle/asistencia', [AsistenciaDetalleController::class, 'getOneAsistencia'])->name('asistenciaDetalle.getOneAsistencia');

    Route::get('/ausentismo', [AusentismoController::class, 'index'])->name('ausentismo.index');
    Route::post('/ausentismos', [AusentismoController::class, 'store']);
    Route::put('/ausentismos/{id}', [AusentismoController::class, 'update']);
    Route::get('/ausentismos/getAll', [AusentismoController::class, 'getAll'])->name('ausentismo.getAll');
    Route::get('/ausentismo/{id}', [AusentismoController::class, 'get'])->name('ausentismo.get');
    Route::delete('/ausentismo/{id}', [AusentismoController::class, 'delete'])->name('ausentismo.delete');
    Route::get('/ausentismo/get/empleado', [AusentismoController::class, 'getDatosEmpleado'])->name('ausentismo.getDatosEmpleado');
    Route::get('/ausentismo/generar/pdf/{id}', [AusentismoController::class, 'generarPDF'])->name('ausentismo.imprimir');
    Route::post('/ausentismo/aprobar/{id}', [AusentismoController::class, 'aprobar'])->name('ausentismo.aprobar');

    Route::get('/mis/asistencias', [MisAsistenciasController::class, 'index'])->name('misasistencias.index');
    Route::get('/mis/ausentismos', [MisAusentismosController::class, 'index'])->name('misausentismos.index');

    Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
    Route::get('configuracion/get/asistencia', [ConfiguracionController::class, 'getTipoAsistencia'])->name('configuracion.getTipoAsistencia');
    Route::get('configuracion/get/general/ingresos', [ConfiguracionController::class, 'getGeneralIngreso'])->name('configuracion.getGeneralIngreso');
    Route::post('configuracion/store', [ConfiguracionController::class, 'storeAsistencia'])->name('configuracion.storeAsistencia');
    Route::get('configuracion/delete/{id}', [ConfiguracionController::class, 'deleteAsistencia'])->name('configuracion.deleteAsistencia');
    Route::get('configuracion/edit/{id}', [ConfiguracionController::class, 'editAsistencia'])->name('configuracion.editAsistencia');
    Route::post('configuracion/update/{id}', [ConfiguracionController::class, 'updateAsistencia'])->name('configuracion.updateAsistencia');

    Route::get('/lugares', [LugaresController::class, 'index'])->name('lugares.index')->middleware('check.module.access:31');
    Route::get('/lugares/getAll', [LugaresController::class, 'getAll'])->name('lugares.getAll');
    Route::post('/lugares/store', [LugaresController::class, 'store'])->name('lugares.store');
    Route::post('/lugares/getOne', [LugaresController::class, 'getOne'])->name('lugares.getOne');
    Route::post('/lugares/update', [LugaresController::class, 'update'])->name('lugares.update');
    Route::post('/lugares/delete', [LugaresController::class, 'destroy'])->name('lugares.delete');
    Route::post('/lugares/getAreas', [LugaresController::class, 'getAreas'])->name('lugares.getAreas');
    Route::get('render/lugares/map', [LugaresController::class, 'renderMap'])->name('lugares.renderMap');
    Route::get('render/lugares/coordenadas', [LugaresController::class, 'renderCoordenadas'])->name('lugares.renderCoordenadas');
    Route::get('/getEmpresaTipo', [LugaresController::class, 'getEmpresaTipo'])->name('getEmpresaTipo');

    Route::get('/procesos', [ProcesoController::class, 'index'])->name('procesos.index')->middleware('check.module.access:32');
    Route::get('/procesos/getAll', [ProcesoController::class, 'showAll'])->name('procesos.getAll');
    Route::post('/procesos/store', [ProcesoController::class, 'store'])->name('procesos.store');
    Route::post('/procesos/getOne', [ProcesoController::class, 'getOne'])->name('procesos.getOne');
    Route::post('/procesos/update', [ProcesoController::class, 'updateOne'])->name('procesos.update');
    Route::post('/procesos/delete', [ProcesoController::class, 'delete'])->name('procesos.delete');
    Route::post('/procesos/getAreas', [ProcesoController::class, 'getAreas'])->name('procesos.getAreas');

    Route::get('/subprocesos/{id}', [SubProcesoController::class, 'index'])->name('subprocesos.index')->middleware('check.module.access:33');
    Route::post('/subprocesos/showAll', [SubProcesoController::class, 'getAll'])->name('subprocesos.getAll');
    Route::post('/subprocesos/store', [SubProcesoController::class, 'store'])->name('subprocesos.store');
    Route::post('/subprocesos/getOne', [SubProcesoController::class, 'getOne'])->name('subprocesos.getOne');
    Route::post('/subprocesos/update', [SubProcesoController::class, 'updateOne'])->name('subprocesos.update');
    Route::post('/subprocesos/delete', [SubProcesoController::class, 'destroy'])->name('subprocesos.delete');
    Route::post('/subprocesos/getAreas', [SubProcesoController::class, 'getAreas'])->name('subprocesos.getAreas');

    Route::get('/servicio/actividad', [ActividadServicioController::class, 'index'])->name('servicioactividad.index')->middleware('check.module.access:34');
    Route::get('/servicio/actividad/showAll', [ActividadServicioController::class, 'getAll'])->name('servicioactividad.getAll');
    Route::post('/servicio/actividad/store', [ActividadServicioController::class, 'store'])->name('servicioactividad.store');
    Route::post('/servicio/actividad/getOne', [ActividadServicioController::class, 'getOne'])->name('servicioactividad.getOne');
    Route::post('/servicio/actividad/update', [ActividadServicioController::class, 'updateOne'])->name('servicioactividad.update');
    Route::post('/servicio/actividad/delete', [ActividadServicioController::class, 'destroy'])->name('servicioactividad.delete');
    Route::post('/servicio/actividad/getAreas', [ActividadServicioController::class, 'getAreas'])->name('servicioactividad.getAreas');
    Route::post('/servicio/actividad/getSubprocesos', [ActividadServicioController::class, 'getSubprocesos'])->name('servicioactividad.getSubprocesos');

    Route::get('/ventas/listado', [VentasController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/generar/{id}/{edit?}', [VentasController::class, 'cargarVenta'])->name('ventas.cargarVenta');
    Route::get('/ventas/pdf/{id}', [VentasController::class, 'pdfVenta'])->name('ventas.pdfVenta');
    Route::get('/ventas/facturadas', [VentasController::class, 'list'])->name('ventas.list');
    Route::post('/ventas/save', [VentasController::class, 'saveVenta'])->name('ventas.saveVenta');
    Route::get('/ventas/get/all', [VentasController::class, 'getAll'])->name('ventas.getAll');
    Route::get('/ventas/get/detalle/{id}', [VentasController::class, 'getDetalle'])->name('ventas.detalle');
    Route::post('/ventas/enviar-email', [VentasController::class, 'enviarEmail'])->name('ventas.enviarEmail');
    Route::get('/verificar-empresa/{id}', [VentasController::class, 'verificarEmpresa']);
    Route::get('generar/venta', [VentasController::class, 'sendDocumentoSunat']);
    Route::post('guardar/certificado/{ruc}', [SunatController::class, 'guardarCertificado']);

    Route::get('/servicios', [ServiciosController::class, 'index'])->name('servicios.index')->middleware('check.module.access:23');
    Route::post('/servicios', [ServiciosController::class, 'store'])->name('servicios.store');
    Route::get('/servicios/get/all', [ServiciosController::class, 'getAll'])->name('servicios.getAll');
    Route::get('/servicios/show/cotizacion/{id}/{idServicio}', [ServiciosController::class, 'showCotizacion']);
    Route::get('/servicios/{id}/{idServicio}', [ServiciosController::class, 'show']);
    Route::get('servicio/change/estado/{id}', [ServiciosController::class, 'change'])->name('servicios.change');
    Route::get('servicio/get/empleado/planta', [ServiciosController::class, 'getEmpleadosPlanta'])->name('servicios.getEmpleadosPlanta');

    Route::get('/propuesta', [PropuestaController::class, 'index'])->name('propuesta.index')->middleware('check.module.access:22');
    Route::get('/propuesta/get/cotizacion/{id}', [PropuestaController::class, 'getCotizacion'])->name('propuesta.getCotizacion');
    Route::get('/propuesta/get/all', [PropuestaController::class, 'getAll'])->name('propuesta.getAll');
    Route::post('/propuesta/{id}', [PropuestaController::class, 'update'])->name('propuesta.show');
    Route::post('/send-propuesta', [PropuestaController::class, 'sendPropuesta'])->name('sendPropuesta');
    Route::post('/propuesta', [PropuestaController::class, 'store'])->name('store');

    Route::get('/ubicacion/geografica', [UbicacionGreograficaController::class, 'index'])->name('ubicacion-geografica.index');
    Route::get('/ubicacion/geografica/showAll', [UbicacionGreograficaController::class, 'showAll'])->name('ubicacion-geografica.showAll');

    Route::get('planta/{id}', [PlantaController::class, 'index'])->name('planta.index');
    Route::post('/planta', [PlantaController::class, 'store']);
    Route::get('/planta/show/{id}', [PlantaController::class, 'show']);
    Route::get('/planta/get/all', [PlantaController::class, 'getAll'])->name('planta.getAll');
    Route::post('/planta/{id}', [PlantaController::class, 'update']);
    Route::delete('/planta/{id}', [PlantaController::class, 'destroy']);
    Route::get('/planta/get/ubigeoCod', [PlantaController::class, 'ubigeoCod'])->name('planta.ubigeoCod');
    Route::post('/cambiar-planta', [PlantaController::class, 'cambiarPlanta'])->name('cambiar.planta');

    Route::get('/cotizacion/servicio/{id}', [cotizacionServicioController::class, 'get']);
    Route::post('cotizacion/servicio/estado', [cotizacionServicioController::class, 'actualizarEstado'])->name('cotizacion_servicio.actualizarEstado');
    Route::post('cotizacion/servicio/costo', [cotizacionServicioController::class, 'actualizarCosto'])->name('cotizacion_servicio.actualizarCosto');

    Route::get('/orden-trabajo/pdf/{id}', [PDFController::class, 'generarOrdenTrabajo']);

    Route::get('/orden-op', [OrdenTrabajoOpController::class, 'index'])->name('orden-op.index')->middleware('check.module.access:25');
    Route::post('/orden-op/obtenerFirma', [OrdenTrabajoOpController::class, 'obtenerFirma'])->name('orden-op.obtenerFirma');
    Route::get('orden-op/get/all', [OrdenTrabajoOpController::class, 'getAll'])->name('orden-op.getAll');
    Route::post('orden-op/change/estado', [OrdenTrabajoOpController::class, 'changeEstadoOrden'])->name('orden-op.changeEstadoOrden');
    Route::post('orden-op/save/firma', [OrdenTrabajoOpController::class, 'saveFirma'])->name('orden-op.saveFirma');
    Route::get('orden-op/obtener/eventos', [OrdenTrabajoOpController::class, 'obtenerEventos'])->name('orden-op.obtenerEventos');

    Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index')->middleware('check.module.access:11');
    Route::get('usuarios/get/all', [UsuarioController::class, 'getAll'])->name('usuarios.getAll');
    Route::post('/usuarios/{id}', [UsuarioController::class, 'update']);
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
    Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);
    Route::post('/usuarios', [UsuarioController::class, 'store']);

    Route::get('/orden-sup', [OrdenTrabajoSupController::class, 'index'])->name('orden-sup.index')->middleware('check.module.access:24');
    Route::post('/orden-sup', [OrdenTrabajoSupController::class, 'store'])->name('orden-sup.store');
    Route::put('/orden-sup/{id}', [OrdenTrabajoSupController::class, 'update'])->name('orden-sup.update');
    Route::get('/orden-sup/{id}', [OrdenTrabajoSupController::class, 'show'])->name('orden-sup.show');
    Route::delete('/orden-sup/{id}', [OrdenTrabajoSupController::class, 'destroy'])->name('orden-sup.destroy');
    Route::get('/orden/get/detalle', [OrdenTrabajoSupController::class, 'getDetalleOrden'])->name('orden-sup.getDetalleOrden');
    Route::get('/orden/get/all', [OrdenTrabajoSupController::class, 'getAll'])->name('orden-sup.getAll');
    Route::get('/orden/acopio/{nombre}/{planta}', [OrdenTrabajoSupController::class, 'getLugaresAcopio'])->name('orden-sup.getLugaresAcopio');
    Route::get('/orden/codigo', [OrdenTrabajoSupController::class, 'getCodigoOrden'])->name('orden-sup.getCodigoOrden');
    Route::get('/orden/empresa/planta', [OrdenTrabajoSupController::class, 'getEmpresaPlanta'])->name('orden-sup.getEmpresaPlanta');
    Route::get('/getEmpleadosyVehiculos', [OrdenTrabajoSupController::class, 'getEmpleadosyVehiculos'])->name('getEmpleadosyVehiculos');

    Route::resource('detalle-residuo', DetalleResiduoController::class);
    Route::get('/detalle/residuo', [DetalleResiduoController::class, 'get'])->name('detalleResiduo.get');
    Route::post('/detalle/getAll', [DetalleResiduoController::class, 'getAll'])->name('detalleResiduo.getAll');
    Route::post('/detalle/getCondicion', [DetalleResiduoController::class, 'getCondicion'])->name('detalleResiduo.getCondicion');
    Route::post('/detalle/updateCondicion', [DetalleResiduoController::class, 'updateCondicion'])->name('detalleResiduo.updateCondicion');

    Route::resource('detalle-sub', DetalleSubController::class);
    Route::post('/detalleSub/getAll', [DetalleSubController::class, 'getAll'])->name('detalleSub.getAll');
    Route::post('/detalleSub/getCondicion', [DetalleSubController::class, 'getCondicion'])->name('detalleSub.getCondicion');
    Route::post('/detalleSub/updateCondicion', [DetalleSubController::class, 'updateCondicion'])->name('detalleSub.updateCondicion');

    Route::resource('empresa', EmpresaController::class)->middleware('check.module.access:4');
    Route::post('/empresa/getAll', [EmpresaController::class, 'getAll'])->name('empresa.getAll');
    Route::post('/empresa/{id}', [EmpresaController::class, 'update']);

    Route::resource('estructura-auxiliares', AuxiliaresEstructuraController::class)->middleware('check.module.access:19');
    Route::resource('servicios-empresa', ServiciosEmpresaController::class)->middleware('check.module.access:20');
    Route::get('servicios-empresa/get/all', [ServiciosEmpresaController::class, 'getAll'])->name('servicios-empresa.getAll');
    Route::post('/servicios-empresa/{id}', [ServiciosEmpresaController::class, 'update']);

    Route::get('estructura/organizacional', [EstructuraController::class, 'index'])->name('estructura.index');

    Route::get('/unauthorized', function () {
        return view('errors.unauthorized');
    })->name('unauthorized');

    Route::prefix('tipos-residuos')->group(function () {
        Route::get('/', [TipoResiduoController::class, 'index'])->name('tipos_residuos.index');
        Route::get('/getAll', [TipoResiduoController::class, 'getAll'])->name('tipos_residuos.getAll');
        Route::post('/store', [TipoResiduoController::class, 'store'])->name('tipos_residuos.store');
        Route::post('/getOne', [TipoResiduoController::class, 'getOne'])->name('tipos_residuos.getOne');
        Route::post('/update', [TipoResiduoController::class, 'update'])->name('tipos_residuos.update');
        Route::post('/delete', [TipoResiduoController::class, 'delete'])->name('tipos_residuos.delete');
    });

    Route::prefix('almacen')->group(function () {
        Route::get('/', [AlmacenController::class, 'index'])->name('almacen.index');
        Route::get('/getAll', [AlmacenController::class, 'getAll'])->name('almacen.getAll');
        Route::post('/store', [AlmacenController::class, 'store'])->name('almacen.store');
        Route::get('/getOne/{id}', [AlmacenController::class, 'getOne'])->name('almacen.getOne');
        Route::put('/update/{id}', [AlmacenController::class, 'update'])->name('almacen.update');
        Route::delete('/delete/{id}', [AlmacenController::class, 'delete'])->name('almacen.delete');
        Route::post('/voucherPdf', [AlmacenController::class, 'voucherPdf'])->name('almacen.voucherPdf');
        Route::get('/reportePdf', [AlmacenController::class, 'reportePdf'])->name('almacen.reportePdf');
        Route::get('/getGenerador', [AlmacenController::class, 'getGenerador'])->name('almacen.getGenerador');
        Route::get('/getArea', [AlmacenController::class, 'getArea'])->name('almacen.getArea');
        Route::get('/getPersonal', [AlmacenController::class, 'getPersonal'])->name('almacen.getPersonal');
        Route::get('/getAlmacenDestino', [AlmacenController::class, 'getAlmacenDestino'])->name('almacen.getAlmacenDestino');
    });
    // Rutas para el módulo Planilla
    Route::prefix('planilla')->group(function () {
 
    // Boletas
    Route::get('/comisiones', [PlanillaController::class, 'comisiones'])->name('planilla.comisiones.index');
    // Al final del bloque Route::prefix('planilla')->group(function () {
    // Rutas para Aportaciones Comisiones
    Route::get('/aportaciones-comisiones', [PlanillaController::class, 'aportacionesComisiones'])->name('planilla.aportaciones-comisiones.index');
    
    // APIs para Aportes Trabajador
    Route::get('/api/employee-contributions/templates', [PlanillaController::class, 'getEmployeeContributionsTemplates']);
    Route::post('/api/employee-contributions/templates', [PlanillaController::class, 'storeEmployeeContributionTemplate']);
    
    // AGREGA ESTA LÍNEA AQUÍ (nueva ruta GET para un registro específico):
    Route::get('/api/employee-contributions/templates/{id}', [PlanillaController::class, 'showEmployeeContributionTemplate']);
    
    Route::put('/api/employee-contributions/templates/{id}', [PlanillaController::class, 'updateEmployeeContributionTemplate']);
    Route::delete('/api/employee-contributions/templates/{id}', [PlanillaController::class, 'deleteEmployeeContributionTemplate']);
    Route::post('/api/employee-contributions/apply/{template_id}', [PlanillaController::class, 'applyEmployeeContributions']);
    
    // APIs para Aportes Empleador
    Route::get('/api/employer-contributions/templates', [PlanillaController::class, 'getEmployerContributionsTemplates']);
    Route::post('/api/employer-contributions/templates', [PlanillaController::class, 'storeEmployerContributionTemplate']);
    
    // AGREGA ESTA LÍNEA AQUÍ (nueva ruta GET para un registro específico):
    Route::get('/api/employer-contributions/templates/{id}', [PlanillaController::class, 'showEmployerContributionTemplate']);

    Route::put('/api/employer-contributions/templates/{id}', [PlanillaController::class, 'updateEmployerContributionTemplate']);
    Route::delete('/api/employer-contributions/templates/{id}', [PlanillaController::class, 'deleteEmployerContributionTemplate']);
    Route::post('/api/employer-contributions/apply/{template_id}', [PlanillaController::class, 'applyEmployerContributions']);
    
    // APIs para catálogos
    Route::get('/api/pensiones', [PlanillaController::class, 'getPensiones']);
    Route::get('/api/tipos-aportes-empleador', [PlanillaController::class, 'getTiposAportesEmpleador']);
       
        Route::get('/empleados', [PlanillaController::class, 'empleados'])->name('planilla.empleados.index');
        Route::post('/empleados/data', [PlanillaController::class, 'getEmpleadosData'])->name('planilla.empleados.data');
        Route::post('/empleados/exportar', [PlanillaController::class, 'exportarEmpleados'])->name('planilla.empleados.exportar');
        
        // Boletas
        Route::get('/boletas', [PlanillaController::class, 'boletas'])->name('planilla.boletas.index');
    });

});
