
  -- Insertar módulos de Planilla
  INSERT INTO `modulos` (`nombre`, `ruta`, `icon`, `img`, `fondo`, `title`, `tipo`, `sub_tipo`, `estado`) VALUES
  -- Módulo directo sin submódulos
  ('Gestión de Empleados', 'planilla.empleados.index', 'bi bi-people-fill', 'img/icons/icon2.svg', 'img/bg/bg10.jpeg', 'Planilla', 'Planilla', NULL, 1),
  ('Generar Boletas', 'planilla.boletas.index', 'bi bi-receipt', 'img/icons/icon2.svg', 'img/bg/bg10.jpeg', 'Planilla', 'Planilla', NULL, 1);
  ('Comisiones', 'planilla.comisiones.index', 'bi bi-receipt', 'img/icons/icon2.svg', 'img/bg/bg10.jpeg', 'Planilla', 'Planilla', NULL, 1);

  
  -- Tabla para costos laborales básicos
  CREATE TABLE `hr_costo_laboral` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `empleado_id` int(11) NOT NULL,
    `sueldo_basico` decimal(10,2) DEFAULT 0,
    `asignacion_familiar_monto` decimal(10,2) DEFAULT 0,
    `banco_sueldo` varchar(100) DEFAULT 'BCP',
    `cta_sueldo` varchar(50) DEFAULT NULL,
    `banco_cts` varchar(100) DEFAULT 'BCP',
    `cuenta_cts` varchar(50) DEFAULT NULL,
    `total_sueldos` decimal(10,2) DEFAULT 0,
    `total_movilidad` decimal(10,2) DEFAULT 0,
    `inicio_contrato` date DEFAULT NULL,
    `fin_contrato` date DEFAULT NULL,
    `tiempo_contrato` varchar(100) DEFAULT NULL,
    `afp_comision` decimal(5,2) DEFAULT 0,
    `meses_trabajo` int(11) DEFAULT 0,
    `vacaciones` varchar(100) DEFAULT NULL,
    `seguro_afp` decimal(5,2) DEFAULT 0,
    `onp_porcentaje` decimal(5,2) DEFAULT 0,
    `observacion` text DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    FOREIGN KEY (`empleado_id`) REFERENCES `empleados`(`id`) ON DELETE CASCADE
  );

  -- Tabla para costos laborales mensuales del empleado
  CREATE TABLE `hr_empleado_laboral` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `empleado_id` int(11) NOT NULL,
    `essalud_mensual` decimal(10,2) DEFAULT 0,
    `sexto_gratificacion` decimal(10,2) DEFAULT 0,
    `cts_mensual` decimal(10,2) DEFAULT 0,
    `grati_julio` decimal(10,2) DEFAULT 0,
    `total_movilidad_costo` decimal(10,2) DEFAULT 0,
    `grati_diciembre` decimal(10,2) DEFAULT 0,
    `total_sueldo_beneficios` decimal(10,2) DEFAULT 0,
    `created_at` timestamp NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    FOREIGN KEY (`empleado_id`) REFERENCES `empleados`(`id`) ON DELETE CASCADE
  );

   ALTER TABLE `hr_costo_laboral` DROP COLUMN `vacaciones`;
   ALTER TABLE `hr_costo_laboral` DROP COLUMN `cuspp_empleado`;
   ALTER TABLE `hr_costo_laboral` DROP COLUMN `afp_onp`;
   ALTER TABLE `hr_empleado_laboral` DROP COLUMN `vacaciones_mensual`;


   -- Tabla para plantillas de aportes trabajador (AFP)
CREATE TABLE plantillas_aportes_trabajador (
  id int(11) NOT NULL AUTO_INCREMENT,
  anio int(4) NOT NULL,
  mes int(2) NOT NULL,
  afp_id int(11) NOT NULL,
  comision_flujo decimal(5,2) NOT NULL DEFAULT '0.00',
  comision_mixta decimal(5,2) NOT NULL DEFAULT '0.00',
  seguro_vida decimal(5,2) NOT NULL DEFAULT '0.00',
  tipo_fondo int(1) NOT NULL DEFAULT '2',
  maximo_asegurado decimal(10,2) NOT NULL DEFAULT '0.00',
  activo tinyint(1) NOT NULL DEFAULT '1',
  created_at timestamp NULL DEFAULT current_timestamp(),
  updated_at timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_employee_templates_period (anio, mes, activo),
  UNIQUE KEY uk_employee_period_afp (anio, mes, afp_id, activo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para tipos de aportes empleador
CREATE TABLE tipos_aportes_empleador (
  id int(11) NOT NULL AUTO_INCREMENT,
  codigo varchar(20) NOT NULL,
  nombre varchar(100) NOT NULL,
  descripcion text,
  es_porcentaje tinyint(1) NOT NULL DEFAULT '1',
  tasa_porcentaje decimal(5,2) DEFAULT '0.00',
  monto_fijo decimal(10,2) DEFAULT '0.00',
  activo tinyint(1) NOT NULL DEFAULT '1',
  created_at timestamp NULL DEFAULT current_timestamp(),
  updated_at timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar datos iniciales para tipos de aportes empleador
INSERT INTO tipos_aportes_empleador (codigo, nombre, descripcion, es_porcentaje, tasa_porcentaje, monto_fijo) VALUES
('ESSALUD', 'ESSALUD', 'Seguro Social de Salud', 1, 9.00, 0.00),
('SCTR_SALUD', 'SCTR SALUD', 'Seguro Complementario de Trabajo de Riesgo - Salud', 1, 2.50, 0.00),
('SCTR_PENSION', 'SCTR PENSIÓN', 'Seguro Complementario de Trabajo de Riesgo - Pensión', 1, 1.23, 0.00),
('ASIG_FAM', 'ASIGNACIÓN FAMILIAR', 'Asignación Familiar', 0, 0.00, 102.50);

-- Tabla para plantillas de aportes empleador
CREATE TABLE plantillas_aportes_empleador (
  id int(11) NOT NULL AUTO_INCREMENT,
  anio int(4) NOT NULL,
  mes int(2) NOT NULL,
  tipo_aporte_id int(11) NOT NULL,
  tasa_porcentaje decimal(5,2) DEFAULT '0.00',
  monto_fijo decimal(10,2) DEFAULT '0.00',
  activo tinyint(1) NOT NULL DEFAULT '1',
  created_at timestamp NULL DEFAULT current_timestamp(),
  updated_at timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_employer_templates_period (anio, mes, activo),
  KEY fk_plantilla_tipo_aporte (tipo_aporte_id),
  UNIQUE KEY uk_employer_period_code (anio, mes, tipo_aporte_id, activo),
  FOREIGN KEY (tipo_aporte_id) REFERENCES tipos_aportes_empleador(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla para aportes aplicados a empleados
CREATE TABLE aportes_aplicados_empleados (
  id int(11) NOT NULL AUTO_INCREMENT,
  empleado_id int(11) NOT NULL,
  plantilla_trabajador_id int(11) DEFAULT NULL,
  plantilla_empleador_id int(11) DEFAULT NULL,
  tipo_plantilla enum('TRABAJADOR','EMPLEADOR') NOT NULL,
  anio int(4) NOT NULL,
  mes int(2) NOT NULL,
  monto_calculado decimal(10,2) DEFAULT '0.00',
  created_at timestamp NULL DEFAULT current_timestamp(),
  updated_at timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_applied_contributions (empleado_id, tipo_plantilla, anio, mes),
  KEY fk_empleado (empleado_id),
  KEY fk_plantilla_trabajador (plantilla_trabajador_id),
  KEY fk_plantilla_empleador (plantilla_empleador_id),
  FOREIGN KEY (empleado_id) REFERENCES empleados(id),
  FOREIGN KEY (plantilla_trabajador_id) REFERENCES plantillas_aportes_trabajador(id),
  FOREIGN KEY (plantilla_empleador_id) REFERENCES plantillas_aportes_empleador(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tipos_aportes_empleador (codigo, nombre, descripcion, es_porcentaje, tasa_porcentaje, monto_fijo, activo) VALUES
('SIS', 'SIS', 'Sistema Integral de Salud', 1, 4.00, 0.00, 1),
('EPS', 'EPS', 'Entidad Prestadora de Salud', 1, 2.25, 0.00, 1),
('EPS_ESSALUD', 'EPS / Essalud I RMV', 'EPS con Essalud I RMV', 1, 6.75, 0.00, 1),
('SCTR_ESSALUD', 'SCTR Essalud', 'SCTR con Essalud', 1, 1.80, 0.00, 1),
('SCTR_ONP', 'SCTR Onp', 'SCTR con ONP', 1, 1.23, 0.00, 1),
('SCTR_EPS', 'SCTR Eps Essalud', 'SCTR EPS Essalud', 1, 2.00, 0.00, 1),
('SCTR_CIA', 'SCTR - Compañia', 'SCTR Compañía Privada', 1, 1.50, 0.00, 1),
('ESSALUD_VIDA', 'ESSALUD + VIDA', 'Essalud más Seguro de Vida', 1, 10.00, 0.00, 1);