-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-09-2025 a las 22:31:34
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `scorpion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pension`
--

CREATE TABLE `pension` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `estado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pension`
--

INSERT INTO `pension` (`id`, `nombre`, `estado`) VALUES
(1, 'AFP', '1'),
(2, 'ONP', '1');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantillas_aportes_empleador`
--

CREATE TABLE `plantillas_aportes_empleador` (
  `id` int(11) NOT NULL,
  `anio` int(4) NOT NULL,
  `mes` int(2) NOT NULL,
  `tipo_aporte_id` int(11) NOT NULL,
  `tasa_porcentaje` decimal(5,2) DEFAULT 0.00,
  `monto_fijo` decimal(10,2) DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plantillas_aportes_empleador`
--

INSERT INTO `plantillas_aportes_empleador` (`id`, `anio`, `mes`, `tipo_aporte_id`, `tasa_porcentaje`, `monto_fijo`, `activo`, `created_at`, `updated_at`) VALUES
(1, 2024, 9, 11, '1.50', '0.00', 1, '2025-09-05 20:13:54', '2025-09-05 20:13:54'),
(2, 2024, 9, 4, '0.00', '102.50', 1, '2025-09-05 20:19:39', '2025-09-05 20:19:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plantillas_aportes_trabajador`
--

CREATE TABLE `plantillas_aportes_trabajador` (
  `id` int(11) NOT NULL,
  `anio` int(4) NOT NULL,
  `mes` int(2) NOT NULL,
  `afp_id` int(11) NOT NULL,
  `comision_flujo` decimal(5,2) NOT NULL DEFAULT 0.00,
  `comision_mixta` decimal(5,2) NOT NULL DEFAULT 0.00,
  `seguro_vida` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tipo_fondo` int(1) NOT NULL DEFAULT 2,
  `maximo_asegurado` decimal(10,2) NOT NULL DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plantillas_aportes_trabajador`
--

INSERT INTO `plantillas_aportes_trabajador` (`id`, `anio`, `mes`, `afp_id`, `comision_flujo`, `comision_mixta`, `seguro_vida`, `tipo_fondo`, `maximo_asegurado`, `activo`, `created_at`, `updated_at`) VALUES
(1, 2024, 9, 1, '3.00', '3.00', '3.00', 2, '2000.00', 1, '2025-09-05 19:48:31', '2025-09-05 19:48:31'),
(2, 2024, 9, 2, '3.00', '4.00', '5.00', 1, '2000.00', 1, '2025-09-05 20:26:36', '2025-09-05 20:26:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_aportes_empleador`
--

CREATE TABLE `tipos_aportes_empleador` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `es_porcentaje` tinyint(1) NOT NULL DEFAULT 1,
  `tasa_porcentaje` decimal(5,2) DEFAULT 0.00,
  `monto_fijo` decimal(10,2) DEFAULT 0.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipos_aportes_empleador`
--

INSERT INTO `tipos_aportes_empleador` (`id`, `codigo`, `nombre`, `descripcion`, `es_porcentaje`, `tasa_porcentaje`, `monto_fijo`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'ESSALUD', 'ESSALUD', 'Seguro Social de Salud', 1, '9.00', '0.00', 1, '2025-09-05 19:40:16', '2025-09-05 19:40:16'),
(2, 'SCTR_SALUD', 'SCTR SALUD', 'Seguro Complementario de Trabajo de Riesgo - Salud', 1, '2.50', '0.00', 1, '2025-09-05 19:40:16', '2025-09-05 19:40:16'),
(3, 'SCTR_PENSION', 'SCTR PENSIÓN', 'Seguro Complementario de Trabajo de Riesgo - Pensión', 1, '1.23', '0.00', 1, '2025-09-05 19:40:16', '2025-09-05 19:40:16'),
(4, 'ASIG_FAM', 'ASIGNACIÓN FAMILIAR', 'Asignación Familiar', 0, '0.00', '102.50', 1, '2025-09-05 19:40:16', '2025-09-05 19:40:16'),
(5, 'SIS', 'SIS', 'Sistema Integral de Salud', 1, '4.00', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(6, 'EPS', 'EPS', 'Entidad Prestadora de Salud', 1, '2.25', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(7, 'EPS_ESSALUD', 'EPS / Essalud I RMV', 'EPS con Essalud I RMV', 1, '6.75', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(8, 'SCTR_ESSALUD', 'SCTR Essalud', 'SCTR con Essalud', 1, '1.80', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(9, 'SCTR_ONP', 'SCTR Onp', 'SCTR con ONP', 1, '1.23', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(10, 'SCTR_EPS', 'SCTR Eps Essalud', 'SCTR EPS Essalud', 1, '2.00', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(11, 'SCTR_CIA', 'SCTR - Compañia', 'SCTR Compañía Privada', 1, '1.50', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32'),
(12, 'ESSALUD_VIDA', 'ESSALUD + VIDA', 'Essalud más Seguro de Vida', 1, '10.00', '0.00', 1, '2025-09-05 19:40:32', '2025-09-05 19:40:32');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `pension`
--
ALTER TABLE `pension`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indices de la tabla `plantillas_aportes_empleador`
--
ALTER TABLE `plantillas_aportes_empleador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_employer_period_code` (`anio`,`mes`,`tipo_aporte_id`,`activo`),
  ADD KEY `idx_employer_templates_period` (`anio`,`mes`,`activo`),
  ADD KEY `fk_plantilla_tipo_aporte` (`tipo_aporte_id`);

--
-- Indices de la tabla `plantillas_aportes_trabajador`
--
ALTER TABLE `plantillas_aportes_trabajador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_employee_period_afp` (`anio`,`mes`,`afp_id`,`activo`),
  ADD KEY `idx_employee_templates_period` (`anio`,`mes`,`activo`);

--
-- Indices de la tabla `tipos_aportes_empleador`
--
ALTER TABLE `tipos_aportes_empleador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `pension`
--
ALTER TABLE `pension`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `plantillas_aportes_empleador`
--
ALTER TABLE `plantillas_aportes_empleador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `plantillas_aportes_trabajador`
--
ALTER TABLE `plantillas_aportes_trabajador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tipos_aportes_empleador`
--
ALTER TABLE `tipos_aportes_empleador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `plantillas_aportes_empleador`
--
ALTER TABLE `plantillas_aportes_empleador`
  ADD CONSTRAINT `plantillas_aportes_empleador_ibfk_1` FOREIGN KEY (`tipo_aporte_id`) REFERENCES `tipos_aportes_empleador` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
