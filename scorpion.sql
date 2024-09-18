/*
 Navicat Premium Data Transfer

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 50733
 Source Host           : localhost:3306
 Source Schema         : scorpion

 Target Server Type    : MySQL
 Target Server Version : 50733
 File Encoding         : 65001

 Date: 18/09/2024 12:11:24
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for areas
-- ----------------------------
DROP TABLE IF EXISTS `areas`;
CREATE TABLE `areas`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `smallint` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of areas
-- ----------------------------
INSERT INTO `areas` VALUES (1, 'Administración', 1);
INSERT INTO `areas` VALUES (2, 'Mantenimiento', 1);
INSERT INTO `areas` VALUES (3, 'Mina', 1);
INSERT INTO `areas` VALUES (4, 'Seguridad Patrimonial', 1);
INSERT INTO `areas` VALUES (5, 'Campamentos', 1);
INSERT INTO `areas` VALUES (6, 'Medio Ambiente', 1);
INSERT INTO `areas` VALUES (7, 'Seguridad y Salud Ocupacional', 1);
INSERT INTO `areas` VALUES (8, 'SSOMA', 1);
INSERT INTO `areas` VALUES (9, 'Planta', 1);
INSERT INTO `areas` VALUES (10, 'Geología', 1);
INSERT INTO `areas` VALUES (11, 'Operaciones', 1);
INSERT INTO `areas` VALUES (12, 'Comercial', 1);
INSERT INTO `areas` VALUES (13, 'Proyectos', 1);
INSERT INTO `areas` VALUES (14, 'Laboratorio', 1);
INSERT INTO `areas` VALUES (15, 'prueba', 1);

-- ----------------------------
-- Table structure for cargos
-- ----------------------------
DROP TABLE IF EXISTS `cargos`;
CREATE TABLE `cargos`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cargos
-- ----------------------------
INSERT INTO `cargos` VALUES (1, 'ADMINISTRADOR', 1);
INSERT INTO `cargos` VALUES (2, 'ANALISTA SGI', 1);
INSERT INTO `cargos` VALUES (3, 'AUXILIAR DE MEDIO AMBIENTE', 1);
INSERT INTO `cargos` VALUES (4, 'CONDUCTOR', 1);
INSERT INTO `cargos` VALUES (5, 'CONDUCTOR DE CAMION', 1);
INSERT INTO `cargos` VALUES (6, 'ELECTROMECANICO', 1);
INSERT INTO `cargos` VALUES (7, 'GERENTE  DE SSOMA', 1);
INSERT INTO `cargos` VALUES (8, 'INGENIERO AMBIENTAL', 1);
INSERT INTO `cargos` VALUES (9, 'JEFE DE OPERACIONES', 1);
INSERT INTO `cargos` VALUES (10, 'OPERARIO AMBIENTAL', 1);
INSERT INTO `cargos` VALUES (11, 'OPERARIO DE CAMPAMENTO', 1);
INSERT INTO `cargos` VALUES (12, 'OPERARIO DE RESIDUOS', 1);

-- ----------------------------
-- Table structure for codigo_basilea
-- ----------------------------
DROP TABLE IF EXISTS `codigo_basilea`;
CREATE TABLE `codigo_basilea`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of codigo_basilea
-- ----------------------------
INSERT INTO `codigo_basilea` VALUES (1, 'A.1. RESIDUOS METÁLICOS O QUE CONTENGAN METALES', '-', 1);
INSERT INTO `codigo_basilea` VALUES (2, 'A.2. RESIDUOS QUE CONTENGAN PRINCIPALMENTE CONSTITUYENTES INORGÁNICOS, QUE PUEDEN CONTENER METALES O MATERIA ORGÁNICA', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (3, 'A.3. RESIDUOS QUE CONTENGAN PRINCIPALMENTE CONSTITUYENTES ORGÁNICOS, QUE PUEDEN CONTENER METALES O MATERIA INORGÁNICA', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (4, 'A.4. RESIDUOS QUE PUEDEN CONTENER CONSTITUYENTES INORGÁNICOS U ORGÁNICOS', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (5, 'B.1. RESIDUOS DE METALES Y RESIDUOS QUE CONTENGAN METALES', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (6, 'B.2. RESIDUOS QUE CONTENGAN PRINCIPALMENTE CONSTITUYENTES INORGÁNICOS, QUE A SU VEZ PUEDAN CONTENER METALES Y MATERIALES ORGÁNICOS', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (7, 'B.3. RESIDUOS QUE CONTENGAN PRINCIPALMENTE CONSTITUYENTES ORGÁNICOS, QUE PUEDEN CONTENER METALES Y MATERIALES INORGÁNICOS', NULL, 1);
INSERT INTO `codigo_basilea` VALUES (8, 'B.4. RESIDUOS QUE PUEDAN CONTENER COMPONENTES INORGÁNICOS U ORGÁNICOS', NULL, 1);

-- ----------------------------
-- Table structure for codigo_basilea_sub
-- ----------------------------
DROP TABLE IF EXISTS `codigo_basilea_sub`;
CREATE TABLE `codigo_basilea_sub`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_codigo_basilea` int(11) NULL DEFAULT NULL,
  `id_detalle_sub` int(11) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of codigo_basilea_sub
-- ----------------------------
INSERT INTO `codigo_basilea_sub` VALUES (1, 1, 7, '2024-09-17 11:34:17');
INSERT INTO `codigo_basilea_sub` VALUES (2, 1, 8, '2024-09-17 12:05:20');
INSERT INTO `codigo_basilea_sub` VALUES (3, 1, 10, '2024-09-17 12:12:30');
INSERT INTO `codigo_basilea_sub` VALUES (4, 1, 11, '2024-09-17 12:13:30');
INSERT INTO `codigo_basilea_sub` VALUES (5, 1, 12, '2024-09-17 12:13:38');

-- ----------------------------
-- Table structure for condicion_contenedor
-- ----------------------------
DROP TABLE IF EXISTS `condicion_contenedor`;
CREATE TABLE `condicion_contenedor`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of condicion_contenedor
-- ----------------------------
INSERT INTO `condicion_contenedor` VALUES (1, 'BUEN ESTADO', NULL, 1);
INSERT INTO `condicion_contenedor` VALUES (2, 'MAL ESTADO', NULL, 1);
INSERT INTO `condicion_contenedor` VALUES (3, 'NO TIENE', NULL, 1);
INSERT INTO `condicion_contenedor` VALUES (4, 'NO APLICA', NULL, 1);

-- ----------------------------
-- Table structure for condicion_uso
-- ----------------------------
DROP TABLE IF EXISTS `condicion_uso`;
CREATE TABLE `condicion_uso`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of condicion_uso
-- ----------------------------
INSERT INTO `condicion_uso` VALUES (1, 'REAPROVECHABLES', NULL, 1);
INSERT INTO `condicion_uso` VALUES (2, 'NO REAPROVECHABLES', NULL, 1);
INSERT INTO `condicion_uso` VALUES (3, 'RESIDUOS DE APARATOS ELÉCTRICOS Y ELECTRÓNICOS - RAEE', NULL, 1);
INSERT INTO `condicion_uso` VALUES (4, 'NEUMATICOS FUERA DE USO - NFU', NULL, 1);

-- ----------------------------
-- Table structure for condiciones_vivienda
-- ----------------------------
DROP TABLE IF EXISTS `condiciones_vivienda`;
CREATE TABLE `condiciones_vivienda`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of condiciones_vivienda
-- ----------------------------
INSERT INTO `condiciones_vivienda` VALUES (1, 'PROPIA ', 1);
INSERT INTO `condiciones_vivienda` VALUES (2, 'ALQUILADA ', 1);
INSERT INTO `condiciones_vivienda` VALUES (3, 'HIPOTECA', 1);
INSERT INTO `condiciones_vivienda` VALUES (4, 'DE FAMILIARES ', 1);
INSERT INTO `condiciones_vivienda` VALUES (5, 'POSESIONARIO ', 1);

-- ----------------------------
-- Table structure for contenedor
-- ----------------------------
DROP TABLE IF EXISTS `contenedor`;
CREATE TABLE `contenedor`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of contenedor
-- ----------------------------
INSERT INTO `contenedor` VALUES (1, 'CONTAINER MARITIMO', 1, '33 M3');
INSERT INTO `contenedor` VALUES (2, 'CILINDRO', 1, '1 M3');
INSERT INTO `contenedor` VALUES (3, 'TOLVA', 1, '13 M3');
INSERT INTO `contenedor` VALUES (4, 'CUBO METÁLICO', 1, '3 M3');
INSERT INTO `contenedor` VALUES (5, 'CONTENEDORES CON RUEDAS', 1, '1 M3');
INSERT INTO `contenedor` VALUES (6, 'TACHOS CON RUEDAS DE 240LT', 1, '0.25 M3');

-- ----------------------------
-- Table structure for detalle_residuo
-- ----------------------------
DROP TABLE IF EXISTS `detalle_residuo`;
CREATE TABLE `detalle_residuo`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tipo_residuo` int(11) NULL DEFAULT NULL,
  `id_contendor` int(11) NULL DEFAULT NULL,
  `id_material` int(11) NULL DEFAULT NULL,
  `cantidad` int(11) NULL DEFAULT NULL,
  `capacidad` int(11) NULL DEFAULT NULL,
  `id_medida` int(11) NULL DEFAULT NULL,
  `tapa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `contenedores` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `rotulacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of detalle_residuo
-- ----------------------------
INSERT INTO `detalle_residuo` VALUES (4, 1, 1, 2, 50, 12, 1, 'Mal estado', 'Mal estado', 'Mal estado', '2024-09-04 12:40:45');
INSERT INTO `detalle_residuo` VALUES (5, 1, 1, 1, 1, 12, 1, NULL, NULL, NULL, '2024-09-17 13:46:50');

-- ----------------------------
-- Table structure for detalle_sub
-- ----------------------------
DROP TABLE IF EXISTS `detalle_sub`;
CREATE TABLE `detalle_sub`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sub_codigo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of detalle_sub
-- ----------------------------
INSERT INTO `detalle_sub` VALUES (8, 'A10', 'Prueba');
INSERT INTO `detalle_sub` VALUES (9, 'A13', 'Prueba2');
INSERT INTO `detalle_sub` VALUES (10, 'A13', 'Yuri');
INSERT INTO `detalle_sub` VALUES (11, 'A13', 'Milagro');
INSERT INTO `detalle_sub` VALUES (12, 'A10', 'Yuri Marroquin Mejia');

-- ----------------------------
-- Table structure for dir_departamento
-- ----------------------------
DROP TABLE IF EXISTS `dir_departamento`;
CREATE TABLE `dir_departamento`  (
  `dep_id` int(11) NOT NULL AUTO_INCREMENT,
  `dep_nombre` varchar(300) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `dep_cod` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`dep_id`) USING BTREE,
  INDEX `dep_cod`(`dep_cod`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 26 CHARACTER SET = latin1 COLLATE = latin1_spanish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of dir_departamento
-- ----------------------------
INSERT INTO `dir_departamento` VALUES (1, 'AMAZONAS', '01');
INSERT INTO `dir_departamento` VALUES (2, 'ANCASH', '02');
INSERT INTO `dir_departamento` VALUES (3, 'APURIMAC', '03');
INSERT INTO `dir_departamento` VALUES (4, 'AREQUIPA', '04');
INSERT INTO `dir_departamento` VALUES (5, 'AYACUCHO', '05');
INSERT INTO `dir_departamento` VALUES (6, 'CAJAMARCA', '06');
INSERT INTO `dir_departamento` VALUES (7, 'CALLAO', '07');
INSERT INTO `dir_departamento` VALUES (8, 'CUSCO', '08');
INSERT INTO `dir_departamento` VALUES (9, 'HUANCAVELICA', '09');
INSERT INTO `dir_departamento` VALUES (10, 'HUANUCO', '10');
INSERT INTO `dir_departamento` VALUES (11, 'ICA', '11');
INSERT INTO `dir_departamento` VALUES (12, 'JUNIN', '12');
INSERT INTO `dir_departamento` VALUES (13, 'LA LIBERTAD', '13');
INSERT INTO `dir_departamento` VALUES (14, 'LAMBAYEQUE', '14');
INSERT INTO `dir_departamento` VALUES (15, 'LIMA', '15');
INSERT INTO `dir_departamento` VALUES (16, 'LORETO', '16');
INSERT INTO `dir_departamento` VALUES (17, 'MADRE DE DIOS', '17');
INSERT INTO `dir_departamento` VALUES (18, 'MOQUEGUA', '18');
INSERT INTO `dir_departamento` VALUES (19, 'PASCO', '19');
INSERT INTO `dir_departamento` VALUES (20, 'PIURA', '20');
INSERT INTO `dir_departamento` VALUES (21, 'PUNO', '21');
INSERT INTO `dir_departamento` VALUES (22, 'SAN MARTIN', '22');
INSERT INTO `dir_departamento` VALUES (23, 'TACNA', '23');
INSERT INTO `dir_departamento` VALUES (24, 'TUMBES', '24');
INSERT INTO `dir_departamento` VALUES (25, 'UCAYALI', '25');

-- ----------------------------
-- Table structure for dir_distrito
-- ----------------------------
DROP TABLE IF EXISTS `dir_distrito`;
CREATE TABLE `dir_distrito`  (
  `dis_id` int(11) NOT NULL AUTO_INCREMENT,
  `dis_nombre` varchar(150) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `dis_codigo` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `pro_codigo` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `dep_codigo` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`dis_id`) USING BTREE,
  INDEX `dep_codigo`(`dep_codigo`) USING BTREE,
  INDEX `pro_codigo`(`pro_codigo`) USING BTREE,
  CONSTRAINT `dir_distrito_ibfk_1` FOREIGN KEY (`pro_codigo`) REFERENCES `dir_provincia` (`pro_cod`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1875 CHARACTER SET = latin1 COLLATE = latin1_spanish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of dir_distrito
-- ----------------------------
INSERT INTO `dir_distrito` VALUES (1, 'CHACHAPOYAS', '01', '01', '01');
INSERT INTO `dir_distrito` VALUES (2, 'ASUNCION', '02', '01', '01');
INSERT INTO `dir_distrito` VALUES (3, 'BALSAS', '03', '01', '01');
INSERT INTO `dir_distrito` VALUES (4, 'CHETO', '04', '01', '01');
INSERT INTO `dir_distrito` VALUES (5, 'CHILIQUIN', '05', '01', '01');
INSERT INTO `dir_distrito` VALUES (6, 'CHUQUIBAMBA', '06', '01', '01');
INSERT INTO `dir_distrito` VALUES (7, 'GRANADA', '07', '01', '01');
INSERT INTO `dir_distrito` VALUES (8, 'HUANCAS', '08', '01', '01');
INSERT INTO `dir_distrito` VALUES (9, 'LA JALCA', '09', '01', '01');
INSERT INTO `dir_distrito` VALUES (10, 'LEIMEBAMBA', '10', '01', '01');
INSERT INTO `dir_distrito` VALUES (11, 'LEVANTO', '11', '01', '01');
INSERT INTO `dir_distrito` VALUES (12, 'MAGDALENA', '12', '01', '01');
INSERT INTO `dir_distrito` VALUES (13, 'MARISCAL CASTILLA', '13', '01', '01');
INSERT INTO `dir_distrito` VALUES (14, 'MOLINOPAMPA', '14', '01', '01');
INSERT INTO `dir_distrito` VALUES (15, 'MONTEVIDEO', '15', '01', '01');
INSERT INTO `dir_distrito` VALUES (16, 'OLLEROS', '16', '01', '01');
INSERT INTO `dir_distrito` VALUES (17, 'QUINJALCA', '17', '01', '01');
INSERT INTO `dir_distrito` VALUES (18, 'SAN FRANCISCO DE DAGUAS', '18', '01', '01');
INSERT INTO `dir_distrito` VALUES (19, 'SAN ISIDRO DE MAINO', '19', '01', '01');
INSERT INTO `dir_distrito` VALUES (20, 'SOLOCO', '20', '01', '01');
INSERT INTO `dir_distrito` VALUES (21, 'SONCHE', '21', '01', '01');
INSERT INTO `dir_distrito` VALUES (22, 'BAGUA', '01', '02', '01');
INSERT INTO `dir_distrito` VALUES (23, 'ARAMANGO', '02', '02', '01');
INSERT INTO `dir_distrito` VALUES (24, 'COPALLIN', '03', '02', '01');
INSERT INTO `dir_distrito` VALUES (25, 'EL PARCO', '04', '02', '01');
INSERT INTO `dir_distrito` VALUES (26, 'IMAZA', '05', '02', '01');
INSERT INTO `dir_distrito` VALUES (27, 'LA PECA', '06', '02', '01');
INSERT INTO `dir_distrito` VALUES (28, 'JUMBILLA', '01', '03', '01');
INSERT INTO `dir_distrito` VALUES (29, 'CHISQUILLA', '02', '03', '01');
INSERT INTO `dir_distrito` VALUES (30, 'CHURUJA', '03', '03', '01');
INSERT INTO `dir_distrito` VALUES (31, 'COROSHA', '04', '03', '01');
INSERT INTO `dir_distrito` VALUES (32, 'CUISPES', '05', '03', '01');
INSERT INTO `dir_distrito` VALUES (33, 'FLORIDA', '06', '03', '01');
INSERT INTO `dir_distrito` VALUES (34, 'JAZAN', '07', '03', '01');
INSERT INTO `dir_distrito` VALUES (35, 'RECTA', '08', '03', '01');
INSERT INTO `dir_distrito` VALUES (36, 'SAN CARLOS', '09', '03', '01');
INSERT INTO `dir_distrito` VALUES (37, 'SHIPASBAMBA', '10', '03', '01');
INSERT INTO `dir_distrito` VALUES (38, 'VALERA', '11', '03', '01');
INSERT INTO `dir_distrito` VALUES (39, 'YAMBRASBAMBA', '12', '03', '01');
INSERT INTO `dir_distrito` VALUES (40, 'NIEVA', '01', '04', '01');
INSERT INTO `dir_distrito` VALUES (41, 'EL CENEPA', '02', '04', '01');
INSERT INTO `dir_distrito` VALUES (42, 'RIO SANTIAGO', '03', '04', '01');
INSERT INTO `dir_distrito` VALUES (43, 'LAMUD', '01', '05', '01');
INSERT INTO `dir_distrito` VALUES (44, 'CAMPORREDONDO', '02', '05', '01');
INSERT INTO `dir_distrito` VALUES (45, 'COCABAMBA', '03', '05', '01');
INSERT INTO `dir_distrito` VALUES (46, 'COLCAMAR', '04', '05', '01');
INSERT INTO `dir_distrito` VALUES (47, 'CONILA', '05', '05', '01');
INSERT INTO `dir_distrito` VALUES (48, 'INGUILPATA', '06', '05', '01');
INSERT INTO `dir_distrito` VALUES (49, 'LONGUITA', '07', '05', '01');
INSERT INTO `dir_distrito` VALUES (50, 'LONYA CHICO', '08', '05', '01');
INSERT INTO `dir_distrito` VALUES (51, 'LUYA', '09', '05', '01');
INSERT INTO `dir_distrito` VALUES (52, 'LUYA VIEJO', '10', '05', '01');
INSERT INTO `dir_distrito` VALUES (53, 'MARIA', '11', '05', '01');
INSERT INTO `dir_distrito` VALUES (54, 'OCALLI', '12', '05', '01');
INSERT INTO `dir_distrito` VALUES (55, 'OCUMAL', '13', '05', '01');
INSERT INTO `dir_distrito` VALUES (56, 'PISUQUIA', '14', '05', '01');
INSERT INTO `dir_distrito` VALUES (57, 'PROVIDENCIA', '15', '05', '01');
INSERT INTO `dir_distrito` VALUES (58, 'SAN CRISTOBAL', '16', '05', '01');
INSERT INTO `dir_distrito` VALUES (59, 'SAN FRANCISCO DEL YESO', '17', '05', '01');
INSERT INTO `dir_distrito` VALUES (60, 'SAN JERONIMO', '18', '05', '01');
INSERT INTO `dir_distrito` VALUES (61, 'SAN JUAN DE LOPECANCHA', '19', '05', '01');
INSERT INTO `dir_distrito` VALUES (62, 'SANTA CATALINA', '20', '05', '01');
INSERT INTO `dir_distrito` VALUES (63, 'SANTO TOMAS', '21', '05', '01');
INSERT INTO `dir_distrito` VALUES (64, 'TINGO', '22', '05', '01');
INSERT INTO `dir_distrito` VALUES (65, 'TRITA', '23', '05', '01');
INSERT INTO `dir_distrito` VALUES (66, 'SAN NICOLAS', '01', '06', '01');
INSERT INTO `dir_distrito` VALUES (67, 'CHIRIMOTO', '02', '06', '01');
INSERT INTO `dir_distrito` VALUES (68, 'COCHAMAL', '03', '06', '01');
INSERT INTO `dir_distrito` VALUES (69, 'HUAMBO', '04', '06', '01');
INSERT INTO `dir_distrito` VALUES (70, 'LIMABAMBA', '05', '06', '01');
INSERT INTO `dir_distrito` VALUES (71, 'LONGAR', '06', '06', '01');
INSERT INTO `dir_distrito` VALUES (72, 'MARISCAL BENAVIDES', '07', '06', '01');
INSERT INTO `dir_distrito` VALUES (73, 'MILPUC', '08', '06', '01');
INSERT INTO `dir_distrito` VALUES (74, 'OMIA', '09', '06', '01');
INSERT INTO `dir_distrito` VALUES (75, 'SANTA ROSA', '10', '06', '01');
INSERT INTO `dir_distrito` VALUES (76, 'TOTORA', '11', '06', '01');
INSERT INTO `dir_distrito` VALUES (77, 'VISTA ALEGRE', '12', '06', '01');
INSERT INTO `dir_distrito` VALUES (78, 'BAGUA GRANDE', '01', '07', '01');
INSERT INTO `dir_distrito` VALUES (79, 'CAJARURO', '02', '07', '01');
INSERT INTO `dir_distrito` VALUES (80, 'CUMBA', '03', '07', '01');
INSERT INTO `dir_distrito` VALUES (81, 'EL MILAGRO', '04', '07', '01');
INSERT INTO `dir_distrito` VALUES (82, 'JAMALCA', '05', '07', '01');
INSERT INTO `dir_distrito` VALUES (83, 'LONYA GRANDE', '06', '07', '01');
INSERT INTO `dir_distrito` VALUES (84, 'YAMON', '07', '07', '01');
INSERT INTO `dir_distrito` VALUES (85, 'HUARAZ', '01', '01', '02');
INSERT INTO `dir_distrito` VALUES (86, 'COCHABAMBA', '02', '01', '02');
INSERT INTO `dir_distrito` VALUES (87, 'COLCABAMBA', '03', '01', '02');
INSERT INTO `dir_distrito` VALUES (88, 'HUANCHAY', '04', '01', '02');
INSERT INTO `dir_distrito` VALUES (89, 'INDEPENDENCIA', '05', '01', '02');
INSERT INTO `dir_distrito` VALUES (90, 'JANGAS', '06', '01', '02');
INSERT INTO `dir_distrito` VALUES (91, 'LA LIBERTAD', '07', '01', '02');
INSERT INTO `dir_distrito` VALUES (92, 'OLLEROS', '08', '01', '02');
INSERT INTO `dir_distrito` VALUES (93, 'PAMPAS', '09', '01', '02');
INSERT INTO `dir_distrito` VALUES (94, 'PARIACOTO', '10', '01', '02');
INSERT INTO `dir_distrito` VALUES (95, 'PIRA', '11', '01', '02');
INSERT INTO `dir_distrito` VALUES (96, 'TARICA', '12', '01', '02');
INSERT INTO `dir_distrito` VALUES (97, 'AIJA', '01', '02', '02');
INSERT INTO `dir_distrito` VALUES (98, 'CORIS', '02', '02', '02');
INSERT INTO `dir_distrito` VALUES (99, 'HUACLLAN', '03', '02', '02');
INSERT INTO `dir_distrito` VALUES (100, 'LA MERCED', '04', '02', '02');
INSERT INTO `dir_distrito` VALUES (101, 'SUCCHA', '05', '02', '02');
INSERT INTO `dir_distrito` VALUES (102, 'LLAMELLIN', '01', '03', '02');
INSERT INTO `dir_distrito` VALUES (103, 'ACZO', '02', '03', '02');
INSERT INTO `dir_distrito` VALUES (104, 'CHACCHO', '03', '03', '02');
INSERT INTO `dir_distrito` VALUES (105, 'CHINGAS', '04', '03', '02');
INSERT INTO `dir_distrito` VALUES (106, 'MIRGAS', '05', '03', '02');
INSERT INTO `dir_distrito` VALUES (107, 'SAN JUAN DE RONTOY', '06', '03', '02');
INSERT INTO `dir_distrito` VALUES (108, 'CHACAS', '01', '04', '02');
INSERT INTO `dir_distrito` VALUES (109, 'ACOCHACA', '02', '04', '02');
INSERT INTO `dir_distrito` VALUES (110, 'CHIQUIAN', '01', '05', '02');
INSERT INTO `dir_distrito` VALUES (111, 'ABELARDO PARDO LEZAMETA', '02', '05', '02');
INSERT INTO `dir_distrito` VALUES (112, 'ANTONIO RAYMONDI', '03', '05', '02');
INSERT INTO `dir_distrito` VALUES (113, 'AQUIA', '04', '05', '02');
INSERT INTO `dir_distrito` VALUES (114, 'CAJACAY', '05', '05', '02');
INSERT INTO `dir_distrito` VALUES (115, 'CANIS', '06', '05', '02');
INSERT INTO `dir_distrito` VALUES (116, 'COLQUIOC', '07', '05', '02');
INSERT INTO `dir_distrito` VALUES (117, 'HUALLANCA', '08', '05', '02');
INSERT INTO `dir_distrito` VALUES (118, 'HUASTA', '09', '05', '02');
INSERT INTO `dir_distrito` VALUES (119, 'HUAYLLACAYAN', '10', '05', '02');
INSERT INTO `dir_distrito` VALUES (120, 'LA PRIMAVERA', '11', '05', '02');
INSERT INTO `dir_distrito` VALUES (121, 'MANGAS', '12', '05', '02');
INSERT INTO `dir_distrito` VALUES (122, 'PACLLON', '13', '05', '02');
INSERT INTO `dir_distrito` VALUES (123, 'SAN MIGUEL DE CORPANQUI', '14', '05', '02');
INSERT INTO `dir_distrito` VALUES (124, 'TICLLOS', '15', '05', '02');
INSERT INTO `dir_distrito` VALUES (125, 'CARHUAZ', '01', '06', '02');
INSERT INTO `dir_distrito` VALUES (126, 'ACOPAMPA', '02', '06', '02');
INSERT INTO `dir_distrito` VALUES (127, 'AMASHCA', '03', '06', '02');
INSERT INTO `dir_distrito` VALUES (128, 'ANTA', '04', '06', '02');
INSERT INTO `dir_distrito` VALUES (129, 'ATAQUERO', '05', '06', '02');
INSERT INTO `dir_distrito` VALUES (130, 'MARCARA', '06', '06', '02');
INSERT INTO `dir_distrito` VALUES (131, 'PARIAHUANCA', '07', '06', '02');
INSERT INTO `dir_distrito` VALUES (132, 'SAN MIGUEL DE ACO', '08', '06', '02');
INSERT INTO `dir_distrito` VALUES (133, 'SHILLA', '09', '06', '02');
INSERT INTO `dir_distrito` VALUES (134, 'TINCO', '10', '06', '02');
INSERT INTO `dir_distrito` VALUES (135, 'YUNGAR', '11', '06', '02');
INSERT INTO `dir_distrito` VALUES (136, 'SAN LUIS', '01', '07', '02');
INSERT INTO `dir_distrito` VALUES (137, 'SAN NICOLAS', '02', '07', '02');
INSERT INTO `dir_distrito` VALUES (138, 'YAUYA', '03', '07', '02');
INSERT INTO `dir_distrito` VALUES (139, 'CASMA', '01', '08', '02');
INSERT INTO `dir_distrito` VALUES (140, 'BUENA VISTA ALTA', '02', '08', '02');
INSERT INTO `dir_distrito` VALUES (141, 'COMANDANTE NOEL', '03', '08', '02');
INSERT INTO `dir_distrito` VALUES (142, 'YAUTAN', '04', '08', '02');
INSERT INTO `dir_distrito` VALUES (143, 'CORONGO', '01', '09', '02');
INSERT INTO `dir_distrito` VALUES (144, 'ACO', '02', '09', '02');
INSERT INTO `dir_distrito` VALUES (145, 'BAMBAS', '03', '09', '02');
INSERT INTO `dir_distrito` VALUES (146, 'CUSCA', '04', '09', '02');
INSERT INTO `dir_distrito` VALUES (147, 'LA PAMPA', '05', '09', '02');
INSERT INTO `dir_distrito` VALUES (148, 'YANAC', '06', '09', '02');
INSERT INTO `dir_distrito` VALUES (149, 'YUPAN', '07', '09', '02');
INSERT INTO `dir_distrito` VALUES (150, 'HUARI', '01', '10', '02');
INSERT INTO `dir_distrito` VALUES (151, 'ANRA', '02', '10', '02');
INSERT INTO `dir_distrito` VALUES (152, 'CAJAY', '03', '10', '02');
INSERT INTO `dir_distrito` VALUES (153, 'CHAVIN DE HUANTAR', '04', '10', '02');
INSERT INTO `dir_distrito` VALUES (154, 'HUACACHI', '05', '10', '02');
INSERT INTO `dir_distrito` VALUES (155, 'HUACCHIS', '06', '10', '02');
INSERT INTO `dir_distrito` VALUES (156, 'HUACHIS', '07', '10', '02');
INSERT INTO `dir_distrito` VALUES (157, 'HUANTAR', '08', '10', '02');
INSERT INTO `dir_distrito` VALUES (158, 'MASIN', '09', '10', '02');
INSERT INTO `dir_distrito` VALUES (159, 'PAUCAS', '10', '10', '02');
INSERT INTO `dir_distrito` VALUES (160, 'PONTO', '11', '10', '02');
INSERT INTO `dir_distrito` VALUES (161, 'RAHUAPAMPA', '12', '10', '02');
INSERT INTO `dir_distrito` VALUES (162, 'RAPAYAN', '13', '10', '02');
INSERT INTO `dir_distrito` VALUES (163, 'SAN MARCOS', '14', '10', '02');
INSERT INTO `dir_distrito` VALUES (164, 'SAN PEDRO DE CHANA', '15', '10', '02');
INSERT INTO `dir_distrito` VALUES (165, 'UCO', '16', '10', '02');
INSERT INTO `dir_distrito` VALUES (166, 'HUARMEY', '01', '11', '02');
INSERT INTO `dir_distrito` VALUES (167, 'COCHAPETI', '02', '11', '02');
INSERT INTO `dir_distrito` VALUES (168, 'CULEBRAS', '03', '11', '02');
INSERT INTO `dir_distrito` VALUES (169, 'HUAYAN', '04', '11', '02');
INSERT INTO `dir_distrito` VALUES (170, 'MALVAS', '05', '11', '02');
INSERT INTO `dir_distrito` VALUES (171, 'CARAZ', '01', '12', '02');
INSERT INTO `dir_distrito` VALUES (172, 'HUALLANCA', '02', '12', '02');
INSERT INTO `dir_distrito` VALUES (173, 'HUATA', '03', '12', '02');
INSERT INTO `dir_distrito` VALUES (174, 'HUAYLAS', '04', '12', '02');
INSERT INTO `dir_distrito` VALUES (175, 'MATO', '05', '12', '02');
INSERT INTO `dir_distrito` VALUES (176, 'PAMPAROMAS', '06', '12', '02');
INSERT INTO `dir_distrito` VALUES (177, 'PUEBLO LIBRE', '07', '12', '02');
INSERT INTO `dir_distrito` VALUES (178, 'SANTA CRUZ', '08', '12', '02');
INSERT INTO `dir_distrito` VALUES (179, 'SANTO TORIBIO', '09', '12', '02');
INSERT INTO `dir_distrito` VALUES (180, 'YURACMARCA', '10', '12', '02');
INSERT INTO `dir_distrito` VALUES (181, 'PISCOBAMBA', '01', '13', '02');
INSERT INTO `dir_distrito` VALUES (182, 'CASCA', '02', '13', '02');
INSERT INTO `dir_distrito` VALUES (183, 'ELEAZAR GUZMAN BARRON', '03', '13', '02');
INSERT INTO `dir_distrito` VALUES (184, 'FIDEL OLIVAS ESCUDERO', '04', '13', '02');
INSERT INTO `dir_distrito` VALUES (185, 'LLAMA', '05', '13', '02');
INSERT INTO `dir_distrito` VALUES (186, 'LLUMPA', '06', '13', '02');
INSERT INTO `dir_distrito` VALUES (187, 'LUCMA', '07', '13', '02');
INSERT INTO `dir_distrito` VALUES (188, 'MUSGA', '08', '13', '02');
INSERT INTO `dir_distrito` VALUES (189, 'OCROS', '01', '14', '02');
INSERT INTO `dir_distrito` VALUES (190, 'ACAS', '02', '14', '02');
INSERT INTO `dir_distrito` VALUES (191, 'CAJAMARQUILLA', '03', '14', '02');
INSERT INTO `dir_distrito` VALUES (192, 'CARHUAPAMPA', '04', '14', '02');
INSERT INTO `dir_distrito` VALUES (193, 'COCHAS', '05', '14', '02');
INSERT INTO `dir_distrito` VALUES (194, 'CONGAS', '06', '14', '02');
INSERT INTO `dir_distrito` VALUES (195, 'LLIPA', '07', '14', '02');
INSERT INTO `dir_distrito` VALUES (196, 'SAN CRISTOBAL DE RAJAN', '08', '14', '02');
INSERT INTO `dir_distrito` VALUES (197, 'SAN PEDRO', '09', '14', '02');
INSERT INTO `dir_distrito` VALUES (198, 'SANTIAGO DE CHILCAS', '10', '14', '02');
INSERT INTO `dir_distrito` VALUES (199, 'CABANA', '01', '15', '02');
INSERT INTO `dir_distrito` VALUES (200, 'BOLOGNESI', '02', '15', '02');
INSERT INTO `dir_distrito` VALUES (201, 'CONCHUCOS', '03', '15', '02');
INSERT INTO `dir_distrito` VALUES (202, 'HUACASCHUQUE', '04', '15', '02');
INSERT INTO `dir_distrito` VALUES (203, 'HUANDOVAL', '05', '15', '02');
INSERT INTO `dir_distrito` VALUES (204, 'LACABAMBA', '06', '15', '02');
INSERT INTO `dir_distrito` VALUES (205, 'LLAPO', '07', '15', '02');
INSERT INTO `dir_distrito` VALUES (206, 'PALLASCA', '08', '15', '02');
INSERT INTO `dir_distrito` VALUES (207, 'PAMPAS', '09', '15', '02');
INSERT INTO `dir_distrito` VALUES (208, 'SANTA ROSA', '10', '15', '02');
INSERT INTO `dir_distrito` VALUES (209, 'TAUCA', '11', '15', '02');
INSERT INTO `dir_distrito` VALUES (210, 'POMABAMBA', '01', '16', '02');
INSERT INTO `dir_distrito` VALUES (211, 'HUAYLLAN', '02', '16', '02');
INSERT INTO `dir_distrito` VALUES (212, 'PAROBAMBA', '03', '16', '02');
INSERT INTO `dir_distrito` VALUES (213, 'QUINUABAMBA', '04', '16', '02');
INSERT INTO `dir_distrito` VALUES (214, 'RECUAY', '01', '17', '02');
INSERT INTO `dir_distrito` VALUES (215, 'CATAC', '02', '17', '02');
INSERT INTO `dir_distrito` VALUES (216, 'COTAPARACO', '03', '17', '02');
INSERT INTO `dir_distrito` VALUES (217, 'HUAYLLAPAMPA', '04', '17', '02');
INSERT INTO `dir_distrito` VALUES (218, 'LLACLLIN', '05', '17', '02');
INSERT INTO `dir_distrito` VALUES (219, 'MARCA', '06', '17', '02');
INSERT INTO `dir_distrito` VALUES (220, 'PAMPAS CHICO', '07', '17', '02');
INSERT INTO `dir_distrito` VALUES (221, 'PARARIN', '08', '17', '02');
INSERT INTO `dir_distrito` VALUES (222, 'TAPACOCHA', '09', '17', '02');
INSERT INTO `dir_distrito` VALUES (223, 'TICAPAMPA', '10', '17', '02');
INSERT INTO `dir_distrito` VALUES (224, 'CHIMBOTE', '01', '18', '02');
INSERT INTO `dir_distrito` VALUES (225, 'CACERES DEL PERU', '02', '18', '02');
INSERT INTO `dir_distrito` VALUES (226, 'COISHCO', '03', '18', '02');
INSERT INTO `dir_distrito` VALUES (227, 'MACATE', '04', '18', '02');
INSERT INTO `dir_distrito` VALUES (228, 'MORO', '05', '18', '02');
INSERT INTO `dir_distrito` VALUES (229, 'NEPEÑA', '06', '18', '02');
INSERT INTO `dir_distrito` VALUES (230, 'SAMANCO', '07', '18', '02');
INSERT INTO `dir_distrito` VALUES (231, 'SANTA', '08', '18', '02');
INSERT INTO `dir_distrito` VALUES (232, 'NUEVO CHIMBOTE', '09', '18', '02');
INSERT INTO `dir_distrito` VALUES (233, 'SIHUAS', '01', '19', '02');
INSERT INTO `dir_distrito` VALUES (234, 'ACOBAMBA', '02', '19', '02');
INSERT INTO `dir_distrito` VALUES (235, 'ALFONSO UGARTE', '03', '19', '02');
INSERT INTO `dir_distrito` VALUES (236, 'CASHAPAMPA', '04', '19', '02');
INSERT INTO `dir_distrito` VALUES (237, 'CHINGALPO', '05', '19', '02');
INSERT INTO `dir_distrito` VALUES (238, 'HUAYLLABAMBA', '06', '19', '02');
INSERT INTO `dir_distrito` VALUES (239, 'QUICHES', '07', '19', '02');
INSERT INTO `dir_distrito` VALUES (240, 'RAGASH', '08', '19', '02');
INSERT INTO `dir_distrito` VALUES (241, 'SAN JUAN', '09', '19', '02');
INSERT INTO `dir_distrito` VALUES (242, 'SICSIBAMBA', '10', '19', '02');
INSERT INTO `dir_distrito` VALUES (243, 'YUNGAY', '01', '20', '02');
INSERT INTO `dir_distrito` VALUES (244, 'CASCAPARA', '02', '20', '02');
INSERT INTO `dir_distrito` VALUES (245, 'MANCOS', '03', '20', '02');
INSERT INTO `dir_distrito` VALUES (246, 'MATACOTO', '04', '20', '02');
INSERT INTO `dir_distrito` VALUES (247, 'QUILLO', '05', '20', '02');
INSERT INTO `dir_distrito` VALUES (248, 'RANRAHIRCA', '06', '20', '02');
INSERT INTO `dir_distrito` VALUES (249, 'SHUPLUY', '07', '20', '02');
INSERT INTO `dir_distrito` VALUES (250, 'YANAMA', '08', '20', '02');
INSERT INTO `dir_distrito` VALUES (251, 'ABANCAY', '01', '01', '03');
INSERT INTO `dir_distrito` VALUES (252, 'CHACOCHE', '02', '01', '03');
INSERT INTO `dir_distrito` VALUES (253, 'CIRCA', '03', '01', '03');
INSERT INTO `dir_distrito` VALUES (254, 'CURAHUASI', '04', '01', '03');
INSERT INTO `dir_distrito` VALUES (255, 'HUANIPACA', '05', '01', '03');
INSERT INTO `dir_distrito` VALUES (256, 'LAMBRAMA', '06', '01', '03');
INSERT INTO `dir_distrito` VALUES (257, 'PICHIRHUA', '07', '01', '03');
INSERT INTO `dir_distrito` VALUES (258, 'SAN PEDRO DE CACHORA', '08', '01', '03');
INSERT INTO `dir_distrito` VALUES (259, 'TAMBURCO', '09', '01', '03');
INSERT INTO `dir_distrito` VALUES (260, 'ANDAHUAYLAS', '01', '02', '03');
INSERT INTO `dir_distrito` VALUES (261, 'ANDARAPA', '02', '02', '03');
INSERT INTO `dir_distrito` VALUES (262, 'CHIARA', '03', '02', '03');
INSERT INTO `dir_distrito` VALUES (263, 'HUANCARAMA', '04', '02', '03');
INSERT INTO `dir_distrito` VALUES (264, 'HUANCARAY', '05', '02', '03');
INSERT INTO `dir_distrito` VALUES (265, 'HUAYANA', '06', '02', '03');
INSERT INTO `dir_distrito` VALUES (266, 'KISHUARA', '07', '02', '03');
INSERT INTO `dir_distrito` VALUES (267, 'PACOBAMBA', '08', '02', '03');
INSERT INTO `dir_distrito` VALUES (268, 'PACUCHA', '09', '02', '03');
INSERT INTO `dir_distrito` VALUES (269, 'PAMPACHIRI', '10', '02', '03');
INSERT INTO `dir_distrito` VALUES (270, 'POMACOCHA', '11', '02', '03');
INSERT INTO `dir_distrito` VALUES (271, 'SAN ANTONIO DE CACHI', '12', '02', '03');
INSERT INTO `dir_distrito` VALUES (272, 'SAN JERONIMO', '13', '02', '03');
INSERT INTO `dir_distrito` VALUES (273, 'SAN MIGUEL DE CHACCRAMPA', '14', '02', '03');
INSERT INTO `dir_distrito` VALUES (274, 'SANTA MARIA DE CHICMO', '15', '02', '03');
INSERT INTO `dir_distrito` VALUES (275, 'TALAVERA', '16', '02', '03');
INSERT INTO `dir_distrito` VALUES (276, 'TUMAY HUARACA', '17', '02', '03');
INSERT INTO `dir_distrito` VALUES (277, 'TURPO', '18', '02', '03');
INSERT INTO `dir_distrito` VALUES (278, 'KAQUIABAMBA', '19', '02', '03');
INSERT INTO `dir_distrito` VALUES (279, 'JOSÉ MARÍA ARGUEDAS', '20', '02', '03');
INSERT INTO `dir_distrito` VALUES (280, 'ANTABAMBA', '01', '03', '03');
INSERT INTO `dir_distrito` VALUES (281, 'EL ORO', '02', '03', '03');
INSERT INTO `dir_distrito` VALUES (282, 'HUAQUIRCA', '03', '03', '03');
INSERT INTO `dir_distrito` VALUES (283, 'JUAN ESPINOZA MEDRANO', '04', '03', '03');
INSERT INTO `dir_distrito` VALUES (284, 'OROPESA', '05', '03', '03');
INSERT INTO `dir_distrito` VALUES (285, 'PACHACONAS', '06', '03', '03');
INSERT INTO `dir_distrito` VALUES (286, 'SABAINO', '07', '03', '03');
INSERT INTO `dir_distrito` VALUES (287, 'CHALHUANCA', '01', '04', '03');
INSERT INTO `dir_distrito` VALUES (288, 'CAPAYA', '02', '04', '03');
INSERT INTO `dir_distrito` VALUES (289, 'CARAYBAMBA', '03', '04', '03');
INSERT INTO `dir_distrito` VALUES (290, 'CHAPIMARCA', '04', '04', '03');
INSERT INTO `dir_distrito` VALUES (291, 'COLCABAMBA', '05', '04', '03');
INSERT INTO `dir_distrito` VALUES (292, 'COTARUSE', '06', '04', '03');
INSERT INTO `dir_distrito` VALUES (293, 'HUAYLLO', '07', '04', '03');
INSERT INTO `dir_distrito` VALUES (294, 'JUSTO APU SAHUARAURA', '08', '04', '03');
INSERT INTO `dir_distrito` VALUES (295, 'LUCRE', '09', '04', '03');
INSERT INTO `dir_distrito` VALUES (296, 'POCOHUANCA', '10', '04', '03');
INSERT INTO `dir_distrito` VALUES (297, 'SAN JUAN DE CHACÑA', '11', '04', '03');
INSERT INTO `dir_distrito` VALUES (298, 'SAÑAYCA', '12', '04', '03');
INSERT INTO `dir_distrito` VALUES (299, 'SORAYA', '13', '04', '03');
INSERT INTO `dir_distrito` VALUES (300, 'TAPAIRIHUA', '14', '04', '03');
INSERT INTO `dir_distrito` VALUES (301, 'TINTAY', '15', '04', '03');
INSERT INTO `dir_distrito` VALUES (302, 'TORAYA', '16', '04', '03');
INSERT INTO `dir_distrito` VALUES (303, 'YANACA', '17', '04', '03');
INSERT INTO `dir_distrito` VALUES (304, 'TAMBOBAMBA', '01', '05', '03');
INSERT INTO `dir_distrito` VALUES (305, 'COTABAMBAS', '02', '05', '03');
INSERT INTO `dir_distrito` VALUES (306, 'COYLLURQUI', '03', '05', '03');
INSERT INTO `dir_distrito` VALUES (307, 'HAQUIRA', '04', '05', '03');
INSERT INTO `dir_distrito` VALUES (308, 'MARA', '05', '05', '03');
INSERT INTO `dir_distrito` VALUES (309, 'CHALLHUAHUACHO', '06', '05', '03');
INSERT INTO `dir_distrito` VALUES (310, 'CHINCHEROS', '01', '06', '03');
INSERT INTO `dir_distrito` VALUES (311, 'ANCO_HUALLO', '02', '06', '03');
INSERT INTO `dir_distrito` VALUES (312, 'COCHARCAS', '03', '06', '03');
INSERT INTO `dir_distrito` VALUES (313, 'HUACCANA', '04', '06', '03');
INSERT INTO `dir_distrito` VALUES (314, 'OCOBAMBA', '05', '06', '03');
INSERT INTO `dir_distrito` VALUES (315, 'ONGOY', '06', '06', '03');
INSERT INTO `dir_distrito` VALUES (316, 'URANMARCA', '07', '06', '03');
INSERT INTO `dir_distrito` VALUES (317, 'RANRACANCHA', '08', '06', '03');
INSERT INTO `dir_distrito` VALUES (318, 'ROCCHACC', '09', '06', '03');
INSERT INTO `dir_distrito` VALUES (319, 'EL PORVENIR', '10', '06', '03');
INSERT INTO `dir_distrito` VALUES (320, 'LOS CHANKAS', '11', '06', '03');
INSERT INTO `dir_distrito` VALUES (321, 'CHUQUIBAMBILLA', '01', '07', '03');
INSERT INTO `dir_distrito` VALUES (322, 'CURPAHUASI', '02', '07', '03');
INSERT INTO `dir_distrito` VALUES (323, 'GAMARRA', '03', '07', '03');
INSERT INTO `dir_distrito` VALUES (324, 'HUAYLLATI', '04', '07', '03');
INSERT INTO `dir_distrito` VALUES (325, 'MAMARA', '05', '07', '03');
INSERT INTO `dir_distrito` VALUES (326, 'MICAELA BASTIDAS', '06', '07', '03');
INSERT INTO `dir_distrito` VALUES (327, 'PATAYPAMPA', '07', '07', '03');
INSERT INTO `dir_distrito` VALUES (328, 'PROGRESO', '08', '07', '03');
INSERT INTO `dir_distrito` VALUES (329, 'SAN ANTONIO', '09', '07', '03');
INSERT INTO `dir_distrito` VALUES (330, 'SANTA ROSA', '10', '07', '03');
INSERT INTO `dir_distrito` VALUES (331, 'TURPAY', '11', '07', '03');
INSERT INTO `dir_distrito` VALUES (332, 'VILCABAMBA', '12', '07', '03');
INSERT INTO `dir_distrito` VALUES (333, 'VIRUNDO', '13', '07', '03');
INSERT INTO `dir_distrito` VALUES (334, 'CURASCO', '14', '07', '03');
INSERT INTO `dir_distrito` VALUES (335, 'AREQUIPA', '01', '01', '04');
INSERT INTO `dir_distrito` VALUES (336, 'ALTO SELVA ALEGRE', '02', '01', '04');
INSERT INTO `dir_distrito` VALUES (337, 'CAYMA', '03', '01', '04');
INSERT INTO `dir_distrito` VALUES (338, 'CERRO COLORADO', '04', '01', '04');
INSERT INTO `dir_distrito` VALUES (339, 'CHARACATO', '05', '01', '04');
INSERT INTO `dir_distrito` VALUES (340, 'CHIGUATA', '06', '01', '04');
INSERT INTO `dir_distrito` VALUES (341, 'JACOBO HUNTER', '07', '01', '04');
INSERT INTO `dir_distrito` VALUES (342, 'LA JOYA', '08', '01', '04');
INSERT INTO `dir_distrito` VALUES (343, 'MARIANO MELGAR', '09', '01', '04');
INSERT INTO `dir_distrito` VALUES (344, 'MIRAFLORES', '10', '01', '04');
INSERT INTO `dir_distrito` VALUES (345, 'MOLLEBAYA', '11', '01', '04');
INSERT INTO `dir_distrito` VALUES (346, 'PAUCARPATA', '12', '01', '04');
INSERT INTO `dir_distrito` VALUES (347, 'POCSI', '13', '01', '04');
INSERT INTO `dir_distrito` VALUES (348, 'POLOBAYA', '14', '01', '04');
INSERT INTO `dir_distrito` VALUES (349, 'QUEQUEÑA', '15', '01', '04');
INSERT INTO `dir_distrito` VALUES (350, 'SABANDIA', '16', '01', '04');
INSERT INTO `dir_distrito` VALUES (351, 'SACHACA', '17', '01', '04');
INSERT INTO `dir_distrito` VALUES (352, 'SAN JUAN DE SIGUAS', '18', '01', '04');
INSERT INTO `dir_distrito` VALUES (353, 'SAN JUAN DE TARUCANI', '19', '01', '04');
INSERT INTO `dir_distrito` VALUES (354, 'SANTA ISABEL DE SIGUAS', '20', '01', '04');
INSERT INTO `dir_distrito` VALUES (355, 'SANTA RITA DE SIGUAS', '21', '01', '04');
INSERT INTO `dir_distrito` VALUES (356, 'SOCABAYA', '22', '01', '04');
INSERT INTO `dir_distrito` VALUES (357, 'TIABAYA', '23', '01', '04');
INSERT INTO `dir_distrito` VALUES (358, 'UCHUMAYO', '24', '01', '04');
INSERT INTO `dir_distrito` VALUES (359, 'VITOR', '25', '01', '04');
INSERT INTO `dir_distrito` VALUES (360, 'YANAHUARA', '26', '01', '04');
INSERT INTO `dir_distrito` VALUES (361, 'YARABAMBA', '27', '01', '04');
INSERT INTO `dir_distrito` VALUES (362, 'YURA', '28', '01', '04');
INSERT INTO `dir_distrito` VALUES (363, 'JOSE LUIS BUSTAMANTE Y RIVERO', '29', '01', '04');
INSERT INTO `dir_distrito` VALUES (364, 'CAMANA', '01', '02', '04');
INSERT INTO `dir_distrito` VALUES (365, 'JOSE MARIA QUIMPER', '02', '02', '04');
INSERT INTO `dir_distrito` VALUES (366, 'MARIANO NICOLAS VALCARCEL', '03', '02', '04');
INSERT INTO `dir_distrito` VALUES (367, 'MARISCAL CACERES', '04', '02', '04');
INSERT INTO `dir_distrito` VALUES (368, 'NICOLAS DE PIEROLA', '05', '02', '04');
INSERT INTO `dir_distrito` VALUES (369, 'OCOÑA', '06', '02', '04');
INSERT INTO `dir_distrito` VALUES (370, 'QUILCA', '07', '02', '04');
INSERT INTO `dir_distrito` VALUES (371, 'SAMUEL PASTOR', '08', '02', '04');
INSERT INTO `dir_distrito` VALUES (372, 'CARAVELI', '01', '03', '04');
INSERT INTO `dir_distrito` VALUES (373, 'ACARI', '02', '03', '04');
INSERT INTO `dir_distrito` VALUES (374, 'ATICO', '03', '03', '04');
INSERT INTO `dir_distrito` VALUES (375, 'ATIQUIPA', '04', '03', '04');
INSERT INTO `dir_distrito` VALUES (376, 'BELLA UNION', '05', '03', '04');
INSERT INTO `dir_distrito` VALUES (377, 'CAHUACHO', '06', '03', '04');
INSERT INTO `dir_distrito` VALUES (378, 'CHALA', '07', '03', '04');
INSERT INTO `dir_distrito` VALUES (379, 'CHAPARRA', '08', '03', '04');
INSERT INTO `dir_distrito` VALUES (380, 'HUANUHUANU', '09', '03', '04');
INSERT INTO `dir_distrito` VALUES (381, 'JAQUI', '10', '03', '04');
INSERT INTO `dir_distrito` VALUES (382, 'LOMAS', '11', '03', '04');
INSERT INTO `dir_distrito` VALUES (383, 'QUICACHA', '12', '03', '04');
INSERT INTO `dir_distrito` VALUES (384, 'YAUCA', '13', '03', '04');
INSERT INTO `dir_distrito` VALUES (385, 'APLAO', '01', '04', '04');
INSERT INTO `dir_distrito` VALUES (386, 'ANDAGUA', '02', '04', '04');
INSERT INTO `dir_distrito` VALUES (387, 'AYO', '03', '04', '04');
INSERT INTO `dir_distrito` VALUES (388, 'CHACHAS', '04', '04', '04');
INSERT INTO `dir_distrito` VALUES (389, 'CHILCAYMARCA', '05', '04', '04');
INSERT INTO `dir_distrito` VALUES (390, 'CHOCO', '06', '04', '04');
INSERT INTO `dir_distrito` VALUES (391, 'HUANCARQUI', '07', '04', '04');
INSERT INTO `dir_distrito` VALUES (392, 'MACHAGUAY', '08', '04', '04');
INSERT INTO `dir_distrito` VALUES (393, 'ORCOPAMPA', '09', '04', '04');
INSERT INTO `dir_distrito` VALUES (394, 'PAMPACOLCA', '10', '04', '04');
INSERT INTO `dir_distrito` VALUES (395, 'TIPAN', '11', '04', '04');
INSERT INTO `dir_distrito` VALUES (396, 'UÑON', '12', '04', '04');
INSERT INTO `dir_distrito` VALUES (397, 'URACA', '13', '04', '04');
INSERT INTO `dir_distrito` VALUES (398, 'VIRACO', '14', '04', '04');
INSERT INTO `dir_distrito` VALUES (399, 'CHIVAY', '01', '05', '04');
INSERT INTO `dir_distrito` VALUES (400, 'ACHOMA', '02', '05', '04');
INSERT INTO `dir_distrito` VALUES (401, 'CABANACONDE', '03', '05', '04');
INSERT INTO `dir_distrito` VALUES (402, 'CALLALLI', '04', '05', '04');
INSERT INTO `dir_distrito` VALUES (403, 'CAYLLOMA', '05', '05', '04');
INSERT INTO `dir_distrito` VALUES (404, 'COPORAQUE', '06', '05', '04');
INSERT INTO `dir_distrito` VALUES (405, 'HUAMBO', '07', '05', '04');
INSERT INTO `dir_distrito` VALUES (406, 'HUANCA', '08', '05', '04');
INSERT INTO `dir_distrito` VALUES (407, 'ICHUPAMPA', '09', '05', '04');
INSERT INTO `dir_distrito` VALUES (408, 'LARI', '10', '05', '04');
INSERT INTO `dir_distrito` VALUES (409, 'LLUTA', '11', '05', '04');
INSERT INTO `dir_distrito` VALUES (410, 'MACA', '12', '05', '04');
INSERT INTO `dir_distrito` VALUES (411, 'MADRIGAL', '13', '05', '04');
INSERT INTO `dir_distrito` VALUES (412, 'SAN ANTONIO DE CHUCA', '14', '05', '04');
INSERT INTO `dir_distrito` VALUES (413, 'SIBAYO', '15', '05', '04');
INSERT INTO `dir_distrito` VALUES (414, 'TAPAY', '16', '05', '04');
INSERT INTO `dir_distrito` VALUES (415, 'TISCO', '17', '05', '04');
INSERT INTO `dir_distrito` VALUES (416, 'TUTI', '18', '05', '04');
INSERT INTO `dir_distrito` VALUES (417, 'YANQUE', '19', '05', '04');
INSERT INTO `dir_distrito` VALUES (418, 'MAJES', '20', '05', '04');
INSERT INTO `dir_distrito` VALUES (419, 'CHUQUIBAMBA', '01', '06', '04');
INSERT INTO `dir_distrito` VALUES (420, 'ANDARAY', '02', '06', '04');
INSERT INTO `dir_distrito` VALUES (421, 'CAYARANI', '03', '06', '04');
INSERT INTO `dir_distrito` VALUES (422, 'CHICHAS', '04', '06', '04');
INSERT INTO `dir_distrito` VALUES (423, 'IRAY', '05', '06', '04');
INSERT INTO `dir_distrito` VALUES (424, 'RIO GRANDE', '06', '06', '04');
INSERT INTO `dir_distrito` VALUES (425, 'SALAMANCA', '07', '06', '04');
INSERT INTO `dir_distrito` VALUES (426, 'YANAQUIHUA', '08', '06', '04');
INSERT INTO `dir_distrito` VALUES (427, 'MOLLENDO', '01', '07', '04');
INSERT INTO `dir_distrito` VALUES (428, 'COCACHACRA', '02', '07', '04');
INSERT INTO `dir_distrito` VALUES (429, 'DEAN VALDIVIA', '03', '07', '04');
INSERT INTO `dir_distrito` VALUES (430, 'ISLAY', '04', '07', '04');
INSERT INTO `dir_distrito` VALUES (431, 'MEJIA', '05', '07', '04');
INSERT INTO `dir_distrito` VALUES (432, 'PUNTA DE BOMBON', '06', '07', '04');
INSERT INTO `dir_distrito` VALUES (433, 'COTAHUASI', '01', '08', '04');
INSERT INTO `dir_distrito` VALUES (434, 'ALCA', '02', '08', '04');
INSERT INTO `dir_distrito` VALUES (435, 'CHARCANA', '03', '08', '04');
INSERT INTO `dir_distrito` VALUES (436, 'HUAYNACOTAS', '04', '08', '04');
INSERT INTO `dir_distrito` VALUES (437, 'PAMPAMARCA', '05', '08', '04');
INSERT INTO `dir_distrito` VALUES (438, 'PUYCA', '06', '08', '04');
INSERT INTO `dir_distrito` VALUES (439, 'QUECHUALLA', '07', '08', '04');
INSERT INTO `dir_distrito` VALUES (440, 'SAYLA', '08', '08', '04');
INSERT INTO `dir_distrito` VALUES (441, 'TAURIA', '09', '08', '04');
INSERT INTO `dir_distrito` VALUES (442, 'TOMEPAMPA', '10', '08', '04');
INSERT INTO `dir_distrito` VALUES (443, 'TORO', '11', '08', '04');
INSERT INTO `dir_distrito` VALUES (444, 'AYACUCHO', '01', '01', '05');
INSERT INTO `dir_distrito` VALUES (445, 'ACOCRO', '02', '01', '05');
INSERT INTO `dir_distrito` VALUES (446, 'ACOS VINCHOS', '03', '01', '05');
INSERT INTO `dir_distrito` VALUES (447, 'CARMEN ALTO', '04', '01', '05');
INSERT INTO `dir_distrito` VALUES (448, 'CHIARA', '05', '01', '05');
INSERT INTO `dir_distrito` VALUES (449, 'OCROS', '06', '01', '05');
INSERT INTO `dir_distrito` VALUES (450, 'PACAYCASA', '07', '01', '05');
INSERT INTO `dir_distrito` VALUES (451, 'QUINUA', '08', '01', '05');
INSERT INTO `dir_distrito` VALUES (452, 'SAN JOSE DE TICLLAS', '09', '01', '05');
INSERT INTO `dir_distrito` VALUES (453, 'SAN JUAN BAUTISTA', '10', '01', '05');
INSERT INTO `dir_distrito` VALUES (454, 'SANTIAGO DE PISCHA', '11', '01', '05');
INSERT INTO `dir_distrito` VALUES (455, 'SOCOS', '12', '01', '05');
INSERT INTO `dir_distrito` VALUES (456, 'TAMBILLO', '13', '01', '05');
INSERT INTO `dir_distrito` VALUES (457, 'VINCHOS', '14', '01', '05');
INSERT INTO `dir_distrito` VALUES (458, 'JESUS NAZARENO', '15', '01', '05');
INSERT INTO `dir_distrito` VALUES (459, 'ANDRÉS AVELINO CÁCERES DORREGARAY', '16', '01', '05');
INSERT INTO `dir_distrito` VALUES (460, 'CANGALLO', '01', '02', '05');
INSERT INTO `dir_distrito` VALUES (461, 'CHUSCHI', '02', '02', '05');
INSERT INTO `dir_distrito` VALUES (462, 'LOS MOROCHUCOS', '03', '02', '05');
INSERT INTO `dir_distrito` VALUES (463, 'MARIA PARADO DE BELLIDO', '04', '02', '05');
INSERT INTO `dir_distrito` VALUES (464, 'PARAS', '05', '02', '05');
INSERT INTO `dir_distrito` VALUES (465, 'TOTOS', '06', '02', '05');
INSERT INTO `dir_distrito` VALUES (466, 'SANCOS', '01', '03', '05');
INSERT INTO `dir_distrito` VALUES (467, 'CARAPO', '02', '03', '05');
INSERT INTO `dir_distrito` VALUES (468, 'SACSAMARCA', '03', '03', '05');
INSERT INTO `dir_distrito` VALUES (469, 'SANTIAGO DE LUCANAMARCA', '04', '03', '05');
INSERT INTO `dir_distrito` VALUES (470, 'HUANTA', '01', '04', '05');
INSERT INTO `dir_distrito` VALUES (471, 'AYAHUANCO', '02', '04', '05');
INSERT INTO `dir_distrito` VALUES (472, 'HUAMANGUILLA', '03', '04', '05');
INSERT INTO `dir_distrito` VALUES (473, 'IGUAIN', '04', '04', '05');
INSERT INTO `dir_distrito` VALUES (474, 'LURICOCHA', '05', '04', '05');
INSERT INTO `dir_distrito` VALUES (475, 'SANTILLANA', '06', '04', '05');
INSERT INTO `dir_distrito` VALUES (476, 'SIVIA', '07', '04', '05');
INSERT INTO `dir_distrito` VALUES (477, 'LLOCHEGUA', '08', '04', '05');
INSERT INTO `dir_distrito` VALUES (478, 'CANAYRE', '09', '04', '05');
INSERT INTO `dir_distrito` VALUES (479, 'UCHURACCAY', '10', '04', '05');
INSERT INTO `dir_distrito` VALUES (480, 'PUCACOLPA', '11', '04', '05');
INSERT INTO `dir_distrito` VALUES (481, 'CHACA', '12', '04', '05');
INSERT INTO `dir_distrito` VALUES (482, 'SAN MIGUEL', '01', '05', '05');
INSERT INTO `dir_distrito` VALUES (483, 'ANCO', '02', '05', '05');
INSERT INTO `dir_distrito` VALUES (484, 'AYNA', '03', '05', '05');
INSERT INTO `dir_distrito` VALUES (485, 'CHILCAS', '04', '05', '05');
INSERT INTO `dir_distrito` VALUES (486, 'CHUNGUI', '05', '05', '05');
INSERT INTO `dir_distrito` VALUES (487, 'LUIS CARRANZA', '06', '05', '05');
INSERT INTO `dir_distrito` VALUES (488, 'SANTA ROSA', '07', '05', '05');
INSERT INTO `dir_distrito` VALUES (489, 'TAMBO', '08', '05', '05');
INSERT INTO `dir_distrito` VALUES (490, 'SAMUGARI', '09', '05', '05');
INSERT INTO `dir_distrito` VALUES (491, 'ANCHIHUAY', '10', '05', '05');
INSERT INTO `dir_distrito` VALUES (492, 'ORONCCOY', '11', '05', '05');
INSERT INTO `dir_distrito` VALUES (493, 'PUQUIO', '01', '06', '05');
INSERT INTO `dir_distrito` VALUES (494, 'AUCARA', '02', '06', '05');
INSERT INTO `dir_distrito` VALUES (495, 'CABANA', '03', '06', '05');
INSERT INTO `dir_distrito` VALUES (496, 'CARMEN SALCEDO', '04', '06', '05');
INSERT INTO `dir_distrito` VALUES (497, 'CHAVIÑA', '05', '06', '05');
INSERT INTO `dir_distrito` VALUES (498, 'CHIPAO', '06', '06', '05');
INSERT INTO `dir_distrito` VALUES (499, 'HUAC-HUAS', '07', '06', '05');
INSERT INTO `dir_distrito` VALUES (500, 'LARAMATE', '08', '06', '05');
INSERT INTO `dir_distrito` VALUES (501, 'LEONCIO PRADO', '09', '06', '05');
INSERT INTO `dir_distrito` VALUES (502, 'LLAUTA', '10', '06', '05');
INSERT INTO `dir_distrito` VALUES (503, 'LUCANAS', '11', '06', '05');
INSERT INTO `dir_distrito` VALUES (504, 'OCAÑA', '12', '06', '05');
INSERT INTO `dir_distrito` VALUES (505, 'OTOCA', '13', '06', '05');
INSERT INTO `dir_distrito` VALUES (506, 'SAISA', '14', '06', '05');
INSERT INTO `dir_distrito` VALUES (507, 'SAN CRISTOBAL', '15', '06', '05');
INSERT INTO `dir_distrito` VALUES (508, 'SAN JUAN', '16', '06', '05');
INSERT INTO `dir_distrito` VALUES (509, 'SAN PEDRO', '17', '06', '05');
INSERT INTO `dir_distrito` VALUES (510, 'SAN PEDRO DE PALCO', '18', '06', '05');
INSERT INTO `dir_distrito` VALUES (511, 'SANCOS', '19', '06', '05');
INSERT INTO `dir_distrito` VALUES (512, 'SANTA ANA DE HUAYCAHUACHO', '20', '06', '05');
INSERT INTO `dir_distrito` VALUES (513, 'SANTA LUCIA', '21', '06', '05');
INSERT INTO `dir_distrito` VALUES (514, 'CORACORA', '01', '07', '05');
INSERT INTO `dir_distrito` VALUES (515, 'CHUMPI', '02', '07', '05');
INSERT INTO `dir_distrito` VALUES (516, 'CORONEL CASTAÑEDA', '03', '07', '05');
INSERT INTO `dir_distrito` VALUES (517, 'PACAPAUSA', '04', '07', '05');
INSERT INTO `dir_distrito` VALUES (518, 'PULLO', '05', '07', '05');
INSERT INTO `dir_distrito` VALUES (519, 'PUYUSCA', '06', '07', '05');
INSERT INTO `dir_distrito` VALUES (520, 'SAN FRANCISCO DE RAVACAYCO', '07', '07', '05');
INSERT INTO `dir_distrito` VALUES (521, 'UPAHUACHO', '08', '07', '05');
INSERT INTO `dir_distrito` VALUES (522, 'PAUSA', '01', '08', '05');
INSERT INTO `dir_distrito` VALUES (523, 'COLTA', '02', '08', '05');
INSERT INTO `dir_distrito` VALUES (524, 'CORCULLA', '03', '08', '05');
INSERT INTO `dir_distrito` VALUES (525, 'LAMPA', '04', '08', '05');
INSERT INTO `dir_distrito` VALUES (526, 'MARCABAMBA', '05', '08', '05');
INSERT INTO `dir_distrito` VALUES (527, 'OYOLO', '06', '08', '05');
INSERT INTO `dir_distrito` VALUES (528, 'PARARCA', '07', '08', '05');
INSERT INTO `dir_distrito` VALUES (529, 'SAN JAVIER DE ALPABAMBA', '08', '08', '05');
INSERT INTO `dir_distrito` VALUES (530, 'SAN JOSE DE USHUA', '09', '08', '05');
INSERT INTO `dir_distrito` VALUES (531, 'SARA SARA', '10', '08', '05');
INSERT INTO `dir_distrito` VALUES (532, 'QUEROBAMBA', '01', '09', '05');
INSERT INTO `dir_distrito` VALUES (533, 'BELEN', '02', '09', '05');
INSERT INTO `dir_distrito` VALUES (534, 'CHALCOS', '03', '09', '05');
INSERT INTO `dir_distrito` VALUES (535, 'CHILCAYOC', '04', '09', '05');
INSERT INTO `dir_distrito` VALUES (536, 'HUACAÑA', '05', '09', '05');
INSERT INTO `dir_distrito` VALUES (537, 'MORCOLLA', '06', '09', '05');
INSERT INTO `dir_distrito` VALUES (538, 'PAICO', '07', '09', '05');
INSERT INTO `dir_distrito` VALUES (539, 'SAN PEDRO DE LARCAY', '08', '09', '05');
INSERT INTO `dir_distrito` VALUES (540, 'SAN SALVADOR DE QUIJE', '09', '09', '05');
INSERT INTO `dir_distrito` VALUES (541, 'SANTIAGO DE PAUCARAY', '10', '09', '05');
INSERT INTO `dir_distrito` VALUES (542, 'SORAS', '11', '09', '05');
INSERT INTO `dir_distrito` VALUES (543, 'HUANCAPI', '01', '10', '05');
INSERT INTO `dir_distrito` VALUES (544, 'ALCAMENCA', '02', '10', '05');
INSERT INTO `dir_distrito` VALUES (545, 'APONGO', '03', '10', '05');
INSERT INTO `dir_distrito` VALUES (546, 'ASQUIPATA', '04', '10', '05');
INSERT INTO `dir_distrito` VALUES (547, 'CANARIA', '05', '10', '05');
INSERT INTO `dir_distrito` VALUES (548, 'CAYARA', '06', '10', '05');
INSERT INTO `dir_distrito` VALUES (549, 'COLCA', '07', '10', '05');
INSERT INTO `dir_distrito` VALUES (550, 'HUAMANQUIQUIA', '08', '10', '05');
INSERT INTO `dir_distrito` VALUES (551, 'HUANCARAYLLA', '09', '10', '05');
INSERT INTO `dir_distrito` VALUES (552, 'HUAYA', '10', '10', '05');
INSERT INTO `dir_distrito` VALUES (553, 'SARHUA', '11', '10', '05');
INSERT INTO `dir_distrito` VALUES (554, 'VILCANCHOS', '12', '10', '05');
INSERT INTO `dir_distrito` VALUES (555, 'VILCAS HUAMAN', '01', '11', '05');
INSERT INTO `dir_distrito` VALUES (556, 'ACCOMARCA', '02', '11', '05');
INSERT INTO `dir_distrito` VALUES (557, 'CARHUANCA', '03', '11', '05');
INSERT INTO `dir_distrito` VALUES (558, 'CONCEPCION', '04', '11', '05');
INSERT INTO `dir_distrito` VALUES (559, 'HUAMBALPA', '05', '11', '05');
INSERT INTO `dir_distrito` VALUES (560, 'INDEPENDENCIA', '06', '11', '05');
INSERT INTO `dir_distrito` VALUES (561, 'SAURAMA', '07', '11', '05');
INSERT INTO `dir_distrito` VALUES (562, 'VISCHONGO', '08', '11', '05');
INSERT INTO `dir_distrito` VALUES (563, 'CAJAMARCA', '01', '01', '06');
INSERT INTO `dir_distrito` VALUES (564, 'ASUNCION', '02', '01', '06');
INSERT INTO `dir_distrito` VALUES (565, 'CHETILLA', '03', '01', '06');
INSERT INTO `dir_distrito` VALUES (566, 'COSPAN', '04', '01', '06');
INSERT INTO `dir_distrito` VALUES (567, 'ENCAÑADA', '05', '01', '06');
INSERT INTO `dir_distrito` VALUES (568, 'JESUS', '06', '01', '06');
INSERT INTO `dir_distrito` VALUES (569, 'LLACANORA', '07', '01', '06');
INSERT INTO `dir_distrito` VALUES (570, 'LOS BAÑOS DEL INCA', '08', '01', '06');
INSERT INTO `dir_distrito` VALUES (571, 'MAGDALENA', '09', '01', '06');
INSERT INTO `dir_distrito` VALUES (572, 'MATARA', '10', '01', '06');
INSERT INTO `dir_distrito` VALUES (573, 'NAMORA', '11', '01', '06');
INSERT INTO `dir_distrito` VALUES (574, 'SAN JUAN', '12', '01', '06');
INSERT INTO `dir_distrito` VALUES (575, 'CAJABAMBA', '01', '02', '06');
INSERT INTO `dir_distrito` VALUES (576, 'CACHACHI', '02', '02', '06');
INSERT INTO `dir_distrito` VALUES (577, 'CONDEBAMBA', '03', '02', '06');
INSERT INTO `dir_distrito` VALUES (578, 'SITACOCHA', '04', '02', '06');
INSERT INTO `dir_distrito` VALUES (579, 'CELENDIN', '01', '03', '06');
INSERT INTO `dir_distrito` VALUES (580, 'CHUMUCH', '02', '03', '06');
INSERT INTO `dir_distrito` VALUES (581, 'CORTEGANA', '03', '03', '06');
INSERT INTO `dir_distrito` VALUES (582, 'HUASMIN', '04', '03', '06');
INSERT INTO `dir_distrito` VALUES (583, 'JORGE CHAVEZ', '05', '03', '06');
INSERT INTO `dir_distrito` VALUES (584, 'JOSE GALVEZ', '06', '03', '06');
INSERT INTO `dir_distrito` VALUES (585, 'MIGUEL IGLESIAS', '07', '03', '06');
INSERT INTO `dir_distrito` VALUES (586, 'OXAMARCA', '08', '03', '06');
INSERT INTO `dir_distrito` VALUES (587, 'SOROCHUCO', '09', '03', '06');
INSERT INTO `dir_distrito` VALUES (588, 'SUCRE', '10', '03', '06');
INSERT INTO `dir_distrito` VALUES (589, 'UTCO', '11', '03', '06');
INSERT INTO `dir_distrito` VALUES (590, 'LA LIBERTAD DE PALLAN', '12', '03', '06');
INSERT INTO `dir_distrito` VALUES (591, 'CHOTA', '01', '04', '06');
INSERT INTO `dir_distrito` VALUES (592, 'ANGUIA', '02', '04', '06');
INSERT INTO `dir_distrito` VALUES (593, 'CHADIN', '03', '04', '06');
INSERT INTO `dir_distrito` VALUES (594, 'CHIGUIRIP', '04', '04', '06');
INSERT INTO `dir_distrito` VALUES (595, 'CHIMBAN', '05', '04', '06');
INSERT INTO `dir_distrito` VALUES (596, 'CHOROPAMPA', '06', '04', '06');
INSERT INTO `dir_distrito` VALUES (597, 'COCHABAMBA', '07', '04', '06');
INSERT INTO `dir_distrito` VALUES (598, 'CONCHAN', '08', '04', '06');
INSERT INTO `dir_distrito` VALUES (599, 'HUAMBOS', '09', '04', '06');
INSERT INTO `dir_distrito` VALUES (600, 'LAJAS', '10', '04', '06');
INSERT INTO `dir_distrito` VALUES (601, 'LLAMA', '11', '04', '06');
INSERT INTO `dir_distrito` VALUES (602, 'MIRACOSTA', '12', '04', '06');
INSERT INTO `dir_distrito` VALUES (603, 'PACCHA', '13', '04', '06');
INSERT INTO `dir_distrito` VALUES (604, 'PION', '14', '04', '06');
INSERT INTO `dir_distrito` VALUES (605, 'QUEROCOTO', '15', '04', '06');
INSERT INTO `dir_distrito` VALUES (606, 'SAN JUAN DE LICUPIS', '16', '04', '06');
INSERT INTO `dir_distrito` VALUES (607, 'TACABAMBA', '17', '04', '06');
INSERT INTO `dir_distrito` VALUES (608, 'TOCMOCHE', '18', '04', '06');
INSERT INTO `dir_distrito` VALUES (609, 'CHALAMARCA', '19', '04', '06');
INSERT INTO `dir_distrito` VALUES (610, 'CONTUMAZA', '01', '05', '06');
INSERT INTO `dir_distrito` VALUES (611, 'CHILETE', '02', '05', '06');
INSERT INTO `dir_distrito` VALUES (612, 'CUPISNIQUE', '03', '05', '06');
INSERT INTO `dir_distrito` VALUES (613, 'GUZMANGO', '04', '05', '06');
INSERT INTO `dir_distrito` VALUES (614, 'SAN BENITO', '05', '05', '06');
INSERT INTO `dir_distrito` VALUES (615, 'SANTA CRUZ DE TOLED', '06', '05', '06');
INSERT INTO `dir_distrito` VALUES (616, 'TANTARICA', '07', '05', '06');
INSERT INTO `dir_distrito` VALUES (617, 'YONAN', '08', '05', '06');
INSERT INTO `dir_distrito` VALUES (618, 'CUTERVO', '01', '06', '06');
INSERT INTO `dir_distrito` VALUES (619, 'CALLAYUC', '02', '06', '06');
INSERT INTO `dir_distrito` VALUES (620, 'CHOROS', '03', '06', '06');
INSERT INTO `dir_distrito` VALUES (621, 'CUJILLO', '04', '06', '06');
INSERT INTO `dir_distrito` VALUES (622, 'LA RAMADA', '05', '06', '06');
INSERT INTO `dir_distrito` VALUES (623, 'PIMPINGOS', '06', '06', '06');
INSERT INTO `dir_distrito` VALUES (624, 'QUEROCOTILLO', '07', '06', '06');
INSERT INTO `dir_distrito` VALUES (625, 'SAN ANDRES DE CUTERVO', '08', '06', '06');
INSERT INTO `dir_distrito` VALUES (626, 'SAN JUAN DE CUTERVO', '09', '06', '06');
INSERT INTO `dir_distrito` VALUES (627, 'SAN LUIS DE LUCMA', '10', '06', '06');
INSERT INTO `dir_distrito` VALUES (628, 'SANTA CRUZ', '11', '06', '06');
INSERT INTO `dir_distrito` VALUES (629, 'SANTO DOMINGO DE LA CAPILLA', '12', '06', '06');
INSERT INTO `dir_distrito` VALUES (630, 'SANTO TOMAS', '13', '06', '06');
INSERT INTO `dir_distrito` VALUES (631, 'SOCOTA', '14', '06', '06');
INSERT INTO `dir_distrito` VALUES (632, 'TORIBIO CASANOVA', '15', '06', '06');
INSERT INTO `dir_distrito` VALUES (633, 'BAMBAMARCA', '01', '07', '06');
INSERT INTO `dir_distrito` VALUES (634, 'CHUGUR', '02', '07', '06');
INSERT INTO `dir_distrito` VALUES (635, 'HUALGAYOC', '03', '07', '06');
INSERT INTO `dir_distrito` VALUES (636, 'JAEN', '01', '08', '06');
INSERT INTO `dir_distrito` VALUES (637, 'BELLAVISTA', '02', '08', '06');
INSERT INTO `dir_distrito` VALUES (638, 'CHONTALI', '03', '08', '06');
INSERT INTO `dir_distrito` VALUES (639, 'COLASAY', '04', '08', '06');
INSERT INTO `dir_distrito` VALUES (640, 'HUABAL', '05', '08', '06');
INSERT INTO `dir_distrito` VALUES (641, 'LAS PIRIAS', '06', '08', '06');
INSERT INTO `dir_distrito` VALUES (642, 'POMAHUACA', '07', '08', '06');
INSERT INTO `dir_distrito` VALUES (643, 'PUCARA', '08', '08', '06');
INSERT INTO `dir_distrito` VALUES (644, 'SALLIQUE', '09', '08', '06');
INSERT INTO `dir_distrito` VALUES (645, 'SAN FELIPE', '10', '08', '06');
INSERT INTO `dir_distrito` VALUES (646, 'SAN JOSE DEL ALTO', '11', '08', '06');
INSERT INTO `dir_distrito` VALUES (647, 'SANTA ROSA', '12', '08', '06');
INSERT INTO `dir_distrito` VALUES (648, 'SAN IGNACIO', '01', '09', '06');
INSERT INTO `dir_distrito` VALUES (649, 'CHIRINOS', '02', '09', '06');
INSERT INTO `dir_distrito` VALUES (650, 'HUARANGO', '03', '09', '06');
INSERT INTO `dir_distrito` VALUES (651, 'LA COIPA', '04', '09', '06');
INSERT INTO `dir_distrito` VALUES (652, 'NAMBALLE', '05', '09', '06');
INSERT INTO `dir_distrito` VALUES (653, 'SAN JOSE DE LOURDES', '06', '09', '06');
INSERT INTO `dir_distrito` VALUES (654, 'TABACONAS', '07', '09', '06');
INSERT INTO `dir_distrito` VALUES (655, 'PEDRO GALVEZ', '01', '10', '06');
INSERT INTO `dir_distrito` VALUES (656, 'CHANCAY', '02', '10', '06');
INSERT INTO `dir_distrito` VALUES (657, 'EDUARDO VILLANUEVA', '03', '10', '06');
INSERT INTO `dir_distrito` VALUES (658, 'GREGORIO PITA', '04', '10', '06');
INSERT INTO `dir_distrito` VALUES (659, 'ICHOCAN', '05', '10', '06');
INSERT INTO `dir_distrito` VALUES (660, 'JOSE MANUEL QUIROZ', '06', '10', '06');
INSERT INTO `dir_distrito` VALUES (661, 'JOSE SABOGAL', '07', '10', '06');
INSERT INTO `dir_distrito` VALUES (662, 'SAN MIGUEL', '01', '11', '06');
INSERT INTO `dir_distrito` VALUES (663, 'BOLIVAR', '02', '11', '06');
INSERT INTO `dir_distrito` VALUES (664, 'CALQUIS', '03', '11', '06');
INSERT INTO `dir_distrito` VALUES (665, 'CATILLUC', '04', '11', '06');
INSERT INTO `dir_distrito` VALUES (666, 'EL PRADO', '05', '11', '06');
INSERT INTO `dir_distrito` VALUES (667, 'LA FLORIDA', '06', '11', '06');
INSERT INTO `dir_distrito` VALUES (668, 'LLAPA', '07', '11', '06');
INSERT INTO `dir_distrito` VALUES (669, 'NANCHOC', '08', '11', '06');
INSERT INTO `dir_distrito` VALUES (670, 'NIEPOS', '09', '11', '06');
INSERT INTO `dir_distrito` VALUES (671, 'SAN GREGORIO', '10', '11', '06');
INSERT INTO `dir_distrito` VALUES (672, 'SAN SILVESTRE DE COCHAN', '11', '11', '06');
INSERT INTO `dir_distrito` VALUES (673, 'TONGOD', '12', '11', '06');
INSERT INTO `dir_distrito` VALUES (674, 'UNION AGUA BLANCA', '13', '11', '06');
INSERT INTO `dir_distrito` VALUES (675, 'SAN PABLO', '01', '12', '06');
INSERT INTO `dir_distrito` VALUES (676, 'SAN BERNARDINO', '02', '12', '06');
INSERT INTO `dir_distrito` VALUES (677, 'SAN LUIS', '03', '12', '06');
INSERT INTO `dir_distrito` VALUES (678, 'TUMBADEN', '04', '12', '06');
INSERT INTO `dir_distrito` VALUES (679, 'SANTA CRUZ', '01', '13', '06');
INSERT INTO `dir_distrito` VALUES (680, 'ANDABAMBA', '02', '13', '06');
INSERT INTO `dir_distrito` VALUES (681, 'CATACHE', '03', '13', '06');
INSERT INTO `dir_distrito` VALUES (682, 'CHANCAYBAÑOS', '04', '13', '06');
INSERT INTO `dir_distrito` VALUES (683, 'LA ESPERANZA', '05', '13', '06');
INSERT INTO `dir_distrito` VALUES (684, 'NINABAMBA', '06', '13', '06');
INSERT INTO `dir_distrito` VALUES (685, 'PULAN', '07', '13', '06');
INSERT INTO `dir_distrito` VALUES (686, 'SAUCEPAMPA', '08', '13', '06');
INSERT INTO `dir_distrito` VALUES (687, 'SEXI', '09', '13', '06');
INSERT INTO `dir_distrito` VALUES (688, 'UTICYACU', '10', '13', '06');
INSERT INTO `dir_distrito` VALUES (689, 'YAUYUCAN', '11', '13', '06');
INSERT INTO `dir_distrito` VALUES (690, 'CALLAO', '01', '01', '07');
INSERT INTO `dir_distrito` VALUES (691, 'BELLAVISTA', '02', '01', '07');
INSERT INTO `dir_distrito` VALUES (692, 'CARMEN DE LA LEGUA', '03', '01', '07');
INSERT INTO `dir_distrito` VALUES (693, 'LA PERLA', '04', '01', '07');
INSERT INTO `dir_distrito` VALUES (694, 'LA PUNTA', '05', '01', '07');
INSERT INTO `dir_distrito` VALUES (695, 'VENTANILLA', '06', '01', '07');
INSERT INTO `dir_distrito` VALUES (696, 'MI PERU', '07', '01', '07');
INSERT INTO `dir_distrito` VALUES (697, 'CUSCO', '01', '01', '08');
INSERT INTO `dir_distrito` VALUES (698, 'CCORCA', '02', '01', '08');
INSERT INTO `dir_distrito` VALUES (699, 'POROY', '03', '01', '08');
INSERT INTO `dir_distrito` VALUES (700, 'SAN JERONIMO', '04', '01', '08');
INSERT INTO `dir_distrito` VALUES (701, 'SAN SEBASTIAN', '05', '01', '08');
INSERT INTO `dir_distrito` VALUES (702, 'SANTIAGO', '06', '01', '08');
INSERT INTO `dir_distrito` VALUES (703, 'SAYLLA', '07', '01', '08');
INSERT INTO `dir_distrito` VALUES (704, 'WANCHAQ', '08', '01', '08');
INSERT INTO `dir_distrito` VALUES (705, 'ACOMAYO', '01', '02', '08');
INSERT INTO `dir_distrito` VALUES (706, 'ACOPIA', '02', '02', '08');
INSERT INTO `dir_distrito` VALUES (707, 'ACOS', '03', '02', '08');
INSERT INTO `dir_distrito` VALUES (708, 'MOSOC LLACTA', '04', '02', '08');
INSERT INTO `dir_distrito` VALUES (709, 'POMACANCHI', '05', '02', '08');
INSERT INTO `dir_distrito` VALUES (710, 'RONDOCAN', '06', '02', '08');
INSERT INTO `dir_distrito` VALUES (711, 'SANGARARA', '07', '02', '08');
INSERT INTO `dir_distrito` VALUES (712, 'ANTA', '01', '03', '08');
INSERT INTO `dir_distrito` VALUES (713, 'ANCAHUASI', '02', '03', '08');
INSERT INTO `dir_distrito` VALUES (714, 'CACHIMAYO', '03', '03', '08');
INSERT INTO `dir_distrito` VALUES (715, 'CHINCHAYPUJIO', '04', '03', '08');
INSERT INTO `dir_distrito` VALUES (716, 'HUAROCONDO', '05', '03', '08');
INSERT INTO `dir_distrito` VALUES (717, 'LIMATAMBO', '06', '03', '08');
INSERT INTO `dir_distrito` VALUES (718, 'MOLLEPATA', '07', '03', '08');
INSERT INTO `dir_distrito` VALUES (719, 'PUCYURA', '08', '03', '08');
INSERT INTO `dir_distrito` VALUES (720, 'ZURITE', '09', '03', '08');
INSERT INTO `dir_distrito` VALUES (721, 'CALCA', '01', '04', '08');
INSERT INTO `dir_distrito` VALUES (722, 'COYA', '02', '04', '08');
INSERT INTO `dir_distrito` VALUES (723, 'LAMAY', '03', '04', '08');
INSERT INTO `dir_distrito` VALUES (724, 'LARES', '04', '04', '08');
INSERT INTO `dir_distrito` VALUES (725, 'PISAC', '05', '04', '08');
INSERT INTO `dir_distrito` VALUES (726, 'SAN SALVADOR', '06', '04', '08');
INSERT INTO `dir_distrito` VALUES (727, 'TARAY', '07', '04', '08');
INSERT INTO `dir_distrito` VALUES (728, 'YANATILE', '08', '04', '08');
INSERT INTO `dir_distrito` VALUES (729, 'YANAOCA', '01', '05', '08');
INSERT INTO `dir_distrito` VALUES (730, 'CHECCA', '02', '05', '08');
INSERT INTO `dir_distrito` VALUES (731, 'KUNTURKANKI', '03', '05', '08');
INSERT INTO `dir_distrito` VALUES (732, 'LANGUI', '04', '05', '08');
INSERT INTO `dir_distrito` VALUES (733, 'LAYO', '05', '05', '08');
INSERT INTO `dir_distrito` VALUES (734, 'PAMPAMARCA', '06', '05', '08');
INSERT INTO `dir_distrito` VALUES (735, 'QUEHUE', '07', '05', '08');
INSERT INTO `dir_distrito` VALUES (736, 'TUPAC AMARU', '08', '05', '08');
INSERT INTO `dir_distrito` VALUES (737, 'SICUANI', '01', '06', '08');
INSERT INTO `dir_distrito` VALUES (738, 'CHECACUPE', '02', '06', '08');
INSERT INTO `dir_distrito` VALUES (739, 'COMBAPATA', '03', '06', '08');
INSERT INTO `dir_distrito` VALUES (740, 'MARANGANI', '04', '06', '08');
INSERT INTO `dir_distrito` VALUES (741, 'PITUMARCA', '05', '06', '08');
INSERT INTO `dir_distrito` VALUES (742, 'SAN PABLO', '06', '06', '08');
INSERT INTO `dir_distrito` VALUES (743, 'SAN PEDRO', '07', '06', '08');
INSERT INTO `dir_distrito` VALUES (744, 'TINTA', '08', '06', '08');
INSERT INTO `dir_distrito` VALUES (745, 'SANTO TOMAS', '01', '07', '08');
INSERT INTO `dir_distrito` VALUES (746, 'CAPACMARCA', '02', '07', '08');
INSERT INTO `dir_distrito` VALUES (747, 'CHAMACA', '03', '07', '08');
INSERT INTO `dir_distrito` VALUES (748, 'COLQUEMARCA', '04', '07', '08');
INSERT INTO `dir_distrito` VALUES (749, 'LIVITACA', '05', '07', '08');
INSERT INTO `dir_distrito` VALUES (750, 'LLUSCO', '06', '07', '08');
INSERT INTO `dir_distrito` VALUES (751, 'QUIÑOTA', '07', '07', '08');
INSERT INTO `dir_distrito` VALUES (752, 'VELILLE', '08', '07', '08');
INSERT INTO `dir_distrito` VALUES (753, 'ESPINAR', '01', '08', '08');
INSERT INTO `dir_distrito` VALUES (754, 'CONDOROMA', '02', '08', '08');
INSERT INTO `dir_distrito` VALUES (755, 'COPORAQUE', '03', '08', '08');
INSERT INTO `dir_distrito` VALUES (756, 'OCORURO', '04', '08', '08');
INSERT INTO `dir_distrito` VALUES (757, 'PALLPATA', '05', '08', '08');
INSERT INTO `dir_distrito` VALUES (758, 'PICHIGUA', '06', '08', '08');
INSERT INTO `dir_distrito` VALUES (759, 'SUYCKUTAMBO', '07', '08', '08');
INSERT INTO `dir_distrito` VALUES (760, 'ALTO PICHIGUA', '08', '08', '08');
INSERT INTO `dir_distrito` VALUES (761, 'SANTA ANA', '01', '09', '08');
INSERT INTO `dir_distrito` VALUES (762, 'ECHARATE', '02', '09', '08');
INSERT INTO `dir_distrito` VALUES (763, 'HUAYOPATA', '03', '09', '08');
INSERT INTO `dir_distrito` VALUES (764, 'MARANURA', '04', '09', '08');
INSERT INTO `dir_distrito` VALUES (765, 'OCOBAMBA', '05', '09', '08');
INSERT INTO `dir_distrito` VALUES (766, 'QUELLOUNO', '06', '09', '08');
INSERT INTO `dir_distrito` VALUES (767, 'KIMBIRI', '07', '09', '08');
INSERT INTO `dir_distrito` VALUES (768, 'SANTA TERESA', '08', '09', '08');
INSERT INTO `dir_distrito` VALUES (769, 'VILCABAMBA', '09', '09', '08');
INSERT INTO `dir_distrito` VALUES (770, 'PICHARI', '10', '09', '08');
INSERT INTO `dir_distrito` VALUES (771, 'INKAWASI', '11', '09', '08');
INSERT INTO `dir_distrito` VALUES (772, 'VILLA VIRGEN', '12', '09', '08');
INSERT INTO `dir_distrito` VALUES (773, 'VILLA KINTIARINA', '13', '09', '08');
INSERT INTO `dir_distrito` VALUES (774, 'MEGANTONI', '14', '09', '08');
INSERT INTO `dir_distrito` VALUES (775, 'PARURO', '01', '10', '08');
INSERT INTO `dir_distrito` VALUES (776, 'ACCHA', '02', '10', '08');
INSERT INTO `dir_distrito` VALUES (777, 'CCAPI', '03', '10', '08');
INSERT INTO `dir_distrito` VALUES (778, 'COLCHA', '04', '10', '08');
INSERT INTO `dir_distrito` VALUES (779, 'HUANOQUITE', '05', '10', '08');
INSERT INTO `dir_distrito` VALUES (780, 'OMACHA', '06', '10', '08');
INSERT INTO `dir_distrito` VALUES (781, 'PACCARITAMBO', '07', '10', '08');
INSERT INTO `dir_distrito` VALUES (782, 'PILLPINTO', '08', '10', '08');
INSERT INTO `dir_distrito` VALUES (783, 'YAURISQUE', '09', '10', '08');
INSERT INTO `dir_distrito` VALUES (784, 'PAUCARTAMBO', '01', '11', '08');
INSERT INTO `dir_distrito` VALUES (785, 'CAICAY', '02', '11', '08');
INSERT INTO `dir_distrito` VALUES (786, 'CHALLABAMBA', '03', '11', '08');
INSERT INTO `dir_distrito` VALUES (787, 'COLQUEPATA', '04', '11', '08');
INSERT INTO `dir_distrito` VALUES (788, 'HUANCARANI', '05', '11', '08');
INSERT INTO `dir_distrito` VALUES (789, 'KOSÑIPATA', '06', '11', '08');
INSERT INTO `dir_distrito` VALUES (790, 'URCOS', '01', '12', '08');
INSERT INTO `dir_distrito` VALUES (791, 'ANDAHUAYLILLAS', '02', '12', '08');
INSERT INTO `dir_distrito` VALUES (792, 'CAMANTI', '03', '12', '08');
INSERT INTO `dir_distrito` VALUES (793, 'CCARHUAYO', '04', '12', '08');
INSERT INTO `dir_distrito` VALUES (794, 'CCATCA', '05', '12', '08');
INSERT INTO `dir_distrito` VALUES (795, 'CUSIPATA', '06', '12', '08');
INSERT INTO `dir_distrito` VALUES (796, 'HUARO', '07', '12', '08');
INSERT INTO `dir_distrito` VALUES (797, 'LUCRE', '08', '12', '08');
INSERT INTO `dir_distrito` VALUES (798, 'MARCAPATA', '09', '12', '08');
INSERT INTO `dir_distrito` VALUES (799, 'OCONGATE', '10', '12', '08');
INSERT INTO `dir_distrito` VALUES (800, 'OROPESA', '11', '12', '08');
INSERT INTO `dir_distrito` VALUES (801, 'QUIQUIJANA', '12', '12', '08');
INSERT INTO `dir_distrito` VALUES (802, 'URUBAMBA', '01', '13', '08');
INSERT INTO `dir_distrito` VALUES (803, 'CHINCHERO', '02', '13', '08');
INSERT INTO `dir_distrito` VALUES (804, 'HUAYLLABAMBA', '03', '13', '08');
INSERT INTO `dir_distrito` VALUES (805, 'MACHUPICCHU', '04', '13', '08');
INSERT INTO `dir_distrito` VALUES (806, 'MARAS', '05', '13', '08');
INSERT INTO `dir_distrito` VALUES (807, 'OLLANTAYTAMBO', '06', '13', '08');
INSERT INTO `dir_distrito` VALUES (808, 'YUCAY', '07', '13', '08');
INSERT INTO `dir_distrito` VALUES (809, 'HUANCAVELICA', '01', '01', '09');
INSERT INTO `dir_distrito` VALUES (810, 'ACOBAMBILLA', '02', '01', '09');
INSERT INTO `dir_distrito` VALUES (811, 'ACORIA', '03', '01', '09');
INSERT INTO `dir_distrito` VALUES (812, 'CONAYCA', '04', '01', '09');
INSERT INTO `dir_distrito` VALUES (813, 'CUENCA', '05', '01', '09');
INSERT INTO `dir_distrito` VALUES (814, 'HUACHOCOLPA', '06', '01', '09');
INSERT INTO `dir_distrito` VALUES (815, 'HUAYLLAHUARA', '07', '01', '09');
INSERT INTO `dir_distrito` VALUES (816, 'IZCUCHACA', '08', '01', '09');
INSERT INTO `dir_distrito` VALUES (817, 'LARIA', '09', '01', '09');
INSERT INTO `dir_distrito` VALUES (818, 'MANTA', '10', '01', '09');
INSERT INTO `dir_distrito` VALUES (819, 'MARISCAL CACERES', '11', '01', '09');
INSERT INTO `dir_distrito` VALUES (820, 'MOYA', '12', '01', '09');
INSERT INTO `dir_distrito` VALUES (821, 'NUEVO OCCORO', '13', '01', '09');
INSERT INTO `dir_distrito` VALUES (822, 'PALCA', '14', '01', '09');
INSERT INTO `dir_distrito` VALUES (823, 'PILCHACA', '15', '01', '09');
INSERT INTO `dir_distrito` VALUES (824, 'VILCA', '16', '01', '09');
INSERT INTO `dir_distrito` VALUES (825, 'YAULI', '17', '01', '09');
INSERT INTO `dir_distrito` VALUES (826, 'ASCENSION', '18', '01', '09');
INSERT INTO `dir_distrito` VALUES (827, 'HUANDO', '19', '01', '09');
INSERT INTO `dir_distrito` VALUES (828, 'ACOBAMBA', '01', '02', '09');
INSERT INTO `dir_distrito` VALUES (829, 'ANDABAMBA', '02', '02', '09');
INSERT INTO `dir_distrito` VALUES (830, 'ANTA', '03', '02', '09');
INSERT INTO `dir_distrito` VALUES (831, 'CAJA', '04', '02', '09');
INSERT INTO `dir_distrito` VALUES (832, 'MARCAS', '05', '02', '09');
INSERT INTO `dir_distrito` VALUES (833, 'PAUCARA', '06', '02', '09');
INSERT INTO `dir_distrito` VALUES (834, 'POMACOCHA', '07', '02', '09');
INSERT INTO `dir_distrito` VALUES (835, 'ROSARIO', '08', '02', '09');
INSERT INTO `dir_distrito` VALUES (836, 'LIRCAY', '01', '03', '09');
INSERT INTO `dir_distrito` VALUES (837, 'ANCHONGA', '02', '03', '09');
INSERT INTO `dir_distrito` VALUES (838, 'CALLANMARCA', '03', '03', '09');
INSERT INTO `dir_distrito` VALUES (839, 'CCOCHACCASA', '04', '03', '09');
INSERT INTO `dir_distrito` VALUES (840, 'CHINCHO', '05', '03', '09');
INSERT INTO `dir_distrito` VALUES (841, 'CONGALLA', '06', '03', '09');
INSERT INTO `dir_distrito` VALUES (842, 'HUANCA-HUANCA', '07', '03', '09');
INSERT INTO `dir_distrito` VALUES (843, 'HUAYLLAY GRANDE', '08', '03', '09');
INSERT INTO `dir_distrito` VALUES (844, 'JULCAMARCA', '09', '03', '09');
INSERT INTO `dir_distrito` VALUES (845, 'SAN ANTONIO DE ANTAPARCO', '10', '03', '09');
INSERT INTO `dir_distrito` VALUES (846, 'SANTO TOMAS DE PATA', '11', '03', '09');
INSERT INTO `dir_distrito` VALUES (847, 'SECCLLA', '12', '03', '09');
INSERT INTO `dir_distrito` VALUES (848, 'CASTROVIRREYNA', '01', '04', '09');
INSERT INTO `dir_distrito` VALUES (849, 'ARMA', '02', '04', '09');
INSERT INTO `dir_distrito` VALUES (850, 'AURAHUA', '03', '04', '09');
INSERT INTO `dir_distrito` VALUES (851, 'CAPILLAS', '04', '04', '09');
INSERT INTO `dir_distrito` VALUES (852, 'CHUPAMARCA', '05', '04', '09');
INSERT INTO `dir_distrito` VALUES (853, 'COCAS', '06', '04', '09');
INSERT INTO `dir_distrito` VALUES (854, 'HUACHOS', '07', '04', '09');
INSERT INTO `dir_distrito` VALUES (855, 'HUAMATAMBO', '08', '04', '09');
INSERT INTO `dir_distrito` VALUES (856, 'MOLLEPAMPA', '09', '04', '09');
INSERT INTO `dir_distrito` VALUES (857, 'SAN JUAN', '10', '04', '09');
INSERT INTO `dir_distrito` VALUES (858, 'SANTA ANA', '11', '04', '09');
INSERT INTO `dir_distrito` VALUES (859, 'TANTARA', '12', '04', '09');
INSERT INTO `dir_distrito` VALUES (860, 'TICRAPO', '13', '04', '09');
INSERT INTO `dir_distrito` VALUES (861, 'CHURCAMPA', '01', '05', '09');
INSERT INTO `dir_distrito` VALUES (862, 'ANCO', '02', '05', '09');
INSERT INTO `dir_distrito` VALUES (863, 'CHINCHIHUASI', '03', '05', '09');
INSERT INTO `dir_distrito` VALUES (864, 'EL CARMEN', '04', '05', '09');
INSERT INTO `dir_distrito` VALUES (865, 'LA MERCED', '05', '05', '09');
INSERT INTO `dir_distrito` VALUES (866, 'LOCROJA', '06', '05', '09');
INSERT INTO `dir_distrito` VALUES (867, 'PAUCARBAMBA', '07', '05', '09');
INSERT INTO `dir_distrito` VALUES (868, 'SAN MIGUEL DE MAYOCC', '08', '05', '09');
INSERT INTO `dir_distrito` VALUES (869, 'SAN PEDRO DE CORIS', '09', '05', '09');
INSERT INTO `dir_distrito` VALUES (870, 'PACHAMARCA', '10', '05', '09');
INSERT INTO `dir_distrito` VALUES (871, 'COSME', '11', '05', '09');
INSERT INTO `dir_distrito` VALUES (872, 'HUAYTARA', '01', '06', '09');
INSERT INTO `dir_distrito` VALUES (873, 'AYAVI', '02', '06', '09');
INSERT INTO `dir_distrito` VALUES (874, 'CORDOVA', '03', '06', '09');
INSERT INTO `dir_distrito` VALUES (875, 'HUAYACUNDO ARMA', '04', '06', '09');
INSERT INTO `dir_distrito` VALUES (876, 'LARAMARCA', '05', '06', '09');
INSERT INTO `dir_distrito` VALUES (877, 'OCOYO', '06', '06', '09');
INSERT INTO `dir_distrito` VALUES (878, 'PILPICHACA', '07', '06', '09');
INSERT INTO `dir_distrito` VALUES (879, 'QUERCO', '08', '06', '09');
INSERT INTO `dir_distrito` VALUES (880, 'QUITO-ARMA', '09', '06', '09');
INSERT INTO `dir_distrito` VALUES (881, 'SAN ANTONIO DE CUSICANCHA', '10', '06', '09');
INSERT INTO `dir_distrito` VALUES (882, 'SAN FRANCISCO DE SANGAYAICO', '11', '06', '09');
INSERT INTO `dir_distrito` VALUES (883, 'SAN ISIDRO', '12', '06', '09');
INSERT INTO `dir_distrito` VALUES (884, 'SANTIAGO DE CHOCORVOS', '13', '06', '09');
INSERT INTO `dir_distrito` VALUES (885, 'SANTIAGO DE QUIRAHUARA', '14', '06', '09');
INSERT INTO `dir_distrito` VALUES (886, 'SANTO DOMINGO DE CAPILLAS', '15', '06', '09');
INSERT INTO `dir_distrito` VALUES (887, 'TAMBO', '16', '06', '09');
INSERT INTO `dir_distrito` VALUES (888, 'PAMPAS', '01', '07', '09');
INSERT INTO `dir_distrito` VALUES (889, 'ACOSTAMBO', '02', '07', '09');
INSERT INTO `dir_distrito` VALUES (890, 'ACRAQUIA', '03', '07', '09');
INSERT INTO `dir_distrito` VALUES (891, 'AHUAYCHA', '04', '07', '09');
INSERT INTO `dir_distrito` VALUES (892, 'COLCABAMBA', '05', '07', '09');
INSERT INTO `dir_distrito` VALUES (893, 'DANIEL HERNANDEZ', '06', '07', '09');
INSERT INTO `dir_distrito` VALUES (894, 'HUACHOCOLPA', '07', '07', '09');
INSERT INTO `dir_distrito` VALUES (895, 'HUARIBAMBA', '09', '07', '09');
INSERT INTO `dir_distrito` VALUES (896, 'ÑAHUIMPUQUIO', '10', '07', '09');
INSERT INTO `dir_distrito` VALUES (897, 'PAZOS', '11', '07', '09');
INSERT INTO `dir_distrito` VALUES (898, 'QUISHUAR', '13', '07', '09');
INSERT INTO `dir_distrito` VALUES (899, 'SALCABAMBA', '14', '07', '09');
INSERT INTO `dir_distrito` VALUES (900, 'SALCAHUASI', '15', '07', '09');
INSERT INTO `dir_distrito` VALUES (901, 'SAN MARCOS DE ROCCHAC', '16', '07', '09');
INSERT INTO `dir_distrito` VALUES (902, 'SURCUBAMBA', '17', '07', '09');
INSERT INTO `dir_distrito` VALUES (903, 'TINTAY PUNCU', '18', '07', '09');
INSERT INTO `dir_distrito` VALUES (904, 'QUICHUAS', '19', '07', '09');
INSERT INTO `dir_distrito` VALUES (905, 'ANDAYMARCA', '20', '07', '09');
INSERT INTO `dir_distrito` VALUES (906, 'ROBLE', '21', '07', '09');
INSERT INTO `dir_distrito` VALUES (907, 'PICHOS', '22', '07', '09');
INSERT INTO `dir_distrito` VALUES (908, 'SANTIAGO DE TÚCUMA', '23', '07', '09');
INSERT INTO `dir_distrito` VALUES (909, 'HUANUCO', '01', '01', '10');
INSERT INTO `dir_distrito` VALUES (910, 'AMARILIS', '02', '01', '10');
INSERT INTO `dir_distrito` VALUES (911, 'CHINCHAO', '03', '01', '10');
INSERT INTO `dir_distrito` VALUES (912, 'CHURUBAMBA', '04', '01', '10');
INSERT INTO `dir_distrito` VALUES (913, 'MARGOS', '05', '01', '10');
INSERT INTO `dir_distrito` VALUES (914, 'QUISQUI', '06', '01', '10');
INSERT INTO `dir_distrito` VALUES (915, 'SAN FRANCISCO DE CAYRAN', '07', '01', '10');
INSERT INTO `dir_distrito` VALUES (916, 'SAN PEDRO DE CHAULAN', '08', '01', '10');
INSERT INTO `dir_distrito` VALUES (917, 'SANTA MARIA DEL VALLE', '09', '01', '10');
INSERT INTO `dir_distrito` VALUES (918, 'YARUMAYO', '10', '01', '10');
INSERT INTO `dir_distrito` VALUES (919, 'PILLCO MARCA', '11', '01', '10');
INSERT INTO `dir_distrito` VALUES (920, 'YACUS', '12', '01', '10');
INSERT INTO `dir_distrito` VALUES (921, 'SAN PABLO DE PILLAO', '13', '01', '10');
INSERT INTO `dir_distrito` VALUES (922, 'AMBO', '01', '02', '10');
INSERT INTO `dir_distrito` VALUES (923, 'CAYNA', '02', '02', '10');
INSERT INTO `dir_distrito` VALUES (924, 'COLPAS', '03', '02', '10');
INSERT INTO `dir_distrito` VALUES (925, 'CONCHAMARCA', '04', '02', '10');
INSERT INTO `dir_distrito` VALUES (926, 'HUACAR', '05', '02', '10');
INSERT INTO `dir_distrito` VALUES (927, 'SAN FRANCISCO', '06', '02', '10');
INSERT INTO `dir_distrito` VALUES (928, 'SAN RAFAEL', '07', '02', '10');
INSERT INTO `dir_distrito` VALUES (929, 'TOMAY KICHWA', '08', '02', '10');
INSERT INTO `dir_distrito` VALUES (930, 'LA UNION', '01', '03', '10');
INSERT INTO `dir_distrito` VALUES (931, 'CHUQUIS', '07', '03', '10');
INSERT INTO `dir_distrito` VALUES (932, 'MARIAS', '11', '03', '10');
INSERT INTO `dir_distrito` VALUES (933, 'PACHAS', '13', '03', '10');
INSERT INTO `dir_distrito` VALUES (934, 'QUIVILLA', '16', '03', '10');
INSERT INTO `dir_distrito` VALUES (935, 'RIPAN', '17', '03', '10');
INSERT INTO `dir_distrito` VALUES (936, 'SHUNQUI', '21', '03', '10');
INSERT INTO `dir_distrito` VALUES (937, 'SILLAPATA', '22', '03', '10');
INSERT INTO `dir_distrito` VALUES (938, 'YANAS', '23', '03', '10');
INSERT INTO `dir_distrito` VALUES (939, 'HUACAYBAMBA', '01', '04', '10');
INSERT INTO `dir_distrito` VALUES (940, 'CANCHABAMBA', '02', '04', '10');
INSERT INTO `dir_distrito` VALUES (941, 'COCHABAMBA', '03', '04', '10');
INSERT INTO `dir_distrito` VALUES (942, 'PINRA', '04', '04', '10');
INSERT INTO `dir_distrito` VALUES (943, 'LLATA', '01', '05', '10');
INSERT INTO `dir_distrito` VALUES (944, 'ARANCAY', '02', '05', '10');
INSERT INTO `dir_distrito` VALUES (945, 'CHAVIN DE PARIARCA', '03', '05', '10');
INSERT INTO `dir_distrito` VALUES (946, 'JACAS GRANDE', '04', '05', '10');
INSERT INTO `dir_distrito` VALUES (947, 'JIRCAN', '05', '05', '10');
INSERT INTO `dir_distrito` VALUES (948, 'MIRAFLORES', '06', '05', '10');
INSERT INTO `dir_distrito` VALUES (949, 'MONZON', '07', '05', '10');
INSERT INTO `dir_distrito` VALUES (950, 'PUNCHAO', '08', '05', '10');
INSERT INTO `dir_distrito` VALUES (951, 'PUÑOS', '09', '05', '10');
INSERT INTO `dir_distrito` VALUES (952, 'SINGA', '10', '05', '10');
INSERT INTO `dir_distrito` VALUES (953, 'TANTAMAYO', '11', '05', '10');
INSERT INTO `dir_distrito` VALUES (954, 'RUPA-RUPA', '01', '06', '10');
INSERT INTO `dir_distrito` VALUES (955, 'DANIEL ALOMIAS ROBLES', '02', '06', '10');
INSERT INTO `dir_distrito` VALUES (956, 'HERMILIO VALDIZAN', '03', '06', '10');
INSERT INTO `dir_distrito` VALUES (957, 'JOSE CRESPO Y CASTILLO', '04', '06', '10');
INSERT INTO `dir_distrito` VALUES (958, 'LUYANDO', '05', '06', '10');
INSERT INTO `dir_distrito` VALUES (959, 'MARIANO DAMASO BERAUN', '06', '06', '10');
INSERT INTO `dir_distrito` VALUES (960, 'PUCAYACU', '07', '06', '10');
INSERT INTO `dir_distrito` VALUES (961, 'CASTILLO GRANDE', '08', '06', '10');
INSERT INTO `dir_distrito` VALUES (962, 'PUEBLO NUEVO', '09', '06', '10');
INSERT INTO `dir_distrito` VALUES (963, 'SANTO DOMINGO DE ANDA', '10', '06', '10');
INSERT INTO `dir_distrito` VALUES (964, 'HUACRACHUCO', '01', '07', '10');
INSERT INTO `dir_distrito` VALUES (965, 'CHOLON', '02', '07', '10');
INSERT INTO `dir_distrito` VALUES (966, 'SAN BUENAVENTURA', '03', '07', '10');
INSERT INTO `dir_distrito` VALUES (967, 'LA MORADA', '04', '07', '10');
INSERT INTO `dir_distrito` VALUES (968, 'SANTA ROSA DE ALTO YANAJANCA', '05', '07', '10');
INSERT INTO `dir_distrito` VALUES (969, 'PANAO', '01', '08', '10');
INSERT INTO `dir_distrito` VALUES (970, 'CHAGLLA', '02', '08', '10');
INSERT INTO `dir_distrito` VALUES (971, 'MOLINO', '03', '08', '10');
INSERT INTO `dir_distrito` VALUES (972, 'UMARI', '04', '08', '10');
INSERT INTO `dir_distrito` VALUES (973, 'PUERTO INCA', '01', '09', '10');
INSERT INTO `dir_distrito` VALUES (974, 'CODO DEL POZUZO', '02', '09', '10');
INSERT INTO `dir_distrito` VALUES (975, 'HONORIA', '03', '09', '10');
INSERT INTO `dir_distrito` VALUES (976, 'TOURNAVISTA', '04', '09', '10');
INSERT INTO `dir_distrito` VALUES (977, 'YUYAPICHIS', '05', '09', '10');
INSERT INTO `dir_distrito` VALUES (978, 'JESUS', '01', '10', '10');
INSERT INTO `dir_distrito` VALUES (979, 'BAÑOS', '02', '10', '10');
INSERT INTO `dir_distrito` VALUES (980, 'JIVIA', '03', '10', '10');
INSERT INTO `dir_distrito` VALUES (981, 'QUEROPALCA', '04', '10', '10');
INSERT INTO `dir_distrito` VALUES (982, 'RONDOS', '05', '10', '10');
INSERT INTO `dir_distrito` VALUES (983, 'SAN FRANCISCO DE ASIS', '06', '10', '10');
INSERT INTO `dir_distrito` VALUES (984, 'SAN MIGUEL DE CAURI', '07', '10', '10');
INSERT INTO `dir_distrito` VALUES (985, 'CHAVINILLO', '01', '11', '10');
INSERT INTO `dir_distrito` VALUES (986, 'CAHUAC', '02', '11', '10');
INSERT INTO `dir_distrito` VALUES (987, 'CHACABAMBA', '03', '11', '10');
INSERT INTO `dir_distrito` VALUES (988, 'APARICIO POMARES', '04', '11', '10');
INSERT INTO `dir_distrito` VALUES (989, 'JACAS CHICO', '05', '11', '10');
INSERT INTO `dir_distrito` VALUES (990, 'OBAS', '06', '11', '10');
INSERT INTO `dir_distrito` VALUES (991, 'PAMPAMARCA', '07', '11', '10');
INSERT INTO `dir_distrito` VALUES (992, 'CHORAS', '08', '11', '10');
INSERT INTO `dir_distrito` VALUES (993, 'ICA', '01', '01', '11');
INSERT INTO `dir_distrito` VALUES (994, 'LA TINGUIÑA', '02', '01', '11');
INSERT INTO `dir_distrito` VALUES (995, 'LOS AQUIJES', '03', '01', '11');
INSERT INTO `dir_distrito` VALUES (996, 'OCUCAJE', '04', '01', '11');
INSERT INTO `dir_distrito` VALUES (997, 'PACHACUTEC', '05', '01', '11');
INSERT INTO `dir_distrito` VALUES (998, 'PARCONA', '06', '01', '11');
INSERT INTO `dir_distrito` VALUES (999, 'PUEBLO NUEVO', '07', '01', '11');
INSERT INTO `dir_distrito` VALUES (1000, 'SALAS', '08', '01', '11');
INSERT INTO `dir_distrito` VALUES (1001, 'SAN JOSE DE LOS MOLINOS', '09', '01', '11');
INSERT INTO `dir_distrito` VALUES (1002, 'SAN JUAN BAUTISTA', '10', '01', '11');
INSERT INTO `dir_distrito` VALUES (1003, 'SANTIAGO', '11', '01', '11');
INSERT INTO `dir_distrito` VALUES (1004, 'SUBTANJALLA', '12', '01', '11');
INSERT INTO `dir_distrito` VALUES (1005, 'TATE', '13', '01', '11');
INSERT INTO `dir_distrito` VALUES (1006, 'YAUCA DEL ROSARIO', '14', '01', '11');
INSERT INTO `dir_distrito` VALUES (1007, 'CHINCHA ALTA', '01', '02', '11');
INSERT INTO `dir_distrito` VALUES (1008, 'ALTO LARAN', '02', '02', '11');
INSERT INTO `dir_distrito` VALUES (1009, 'CHAVIN', '03', '02', '11');
INSERT INTO `dir_distrito` VALUES (1010, 'CHINCHA BAJA', '04', '02', '11');
INSERT INTO `dir_distrito` VALUES (1011, 'EL CARMEN', '05', '02', '11');
INSERT INTO `dir_distrito` VALUES (1012, 'GROCIO PRADO', '06', '02', '11');
INSERT INTO `dir_distrito` VALUES (1013, 'PUEBLO NUEVO', '07', '02', '11');
INSERT INTO `dir_distrito` VALUES (1014, 'SAN JUAN DE YANAC', '08', '02', '11');
INSERT INTO `dir_distrito` VALUES (1015, 'SAN PEDRO DE HUACARPANA', '09', '02', '11');
INSERT INTO `dir_distrito` VALUES (1016, 'SUNAMPE', '10', '02', '11');
INSERT INTO `dir_distrito` VALUES (1017, 'TAMBO DE MORA', '11', '02', '11');
INSERT INTO `dir_distrito` VALUES (1018, 'NAZCA', '01', '03', '11');
INSERT INTO `dir_distrito` VALUES (1019, 'CHANGUILLO', '02', '03', '11');
INSERT INTO `dir_distrito` VALUES (1020, 'EL INGENIO', '03', '03', '11');
INSERT INTO `dir_distrito` VALUES (1021, 'MARCONA', '04', '03', '11');
INSERT INTO `dir_distrito` VALUES (1022, 'VISTA ALEGRE', '05', '03', '11');
INSERT INTO `dir_distrito` VALUES (1023, 'PALPA', '01', '04', '11');
INSERT INTO `dir_distrito` VALUES (1024, 'LLIPATA', '02', '04', '11');
INSERT INTO `dir_distrito` VALUES (1025, 'RIO GRANDE', '03', '04', '11');
INSERT INTO `dir_distrito` VALUES (1026, 'SANTA CRUZ', '04', '04', '11');
INSERT INTO `dir_distrito` VALUES (1027, 'TIBILLO', '05', '04', '11');
INSERT INTO `dir_distrito` VALUES (1028, 'PISCO', '01', '05', '11');
INSERT INTO `dir_distrito` VALUES (1029, 'HUANCANO', '02', '05', '11');
INSERT INTO `dir_distrito` VALUES (1030, 'HUMAY', '03', '05', '11');
INSERT INTO `dir_distrito` VALUES (1031, 'INDEPENDENCIA', '04', '05', '11');
INSERT INTO `dir_distrito` VALUES (1032, 'PARACAS', '05', '05', '11');
INSERT INTO `dir_distrito` VALUES (1033, 'SAN ANDRES', '06', '05', '11');
INSERT INTO `dir_distrito` VALUES (1034, 'SAN CLEMENTE', '07', '05', '11');
INSERT INTO `dir_distrito` VALUES (1035, 'TUPAC AMARU INCA', '08', '05', '11');
INSERT INTO `dir_distrito` VALUES (1036, 'HUANCAYO', '01', '01', '12');
INSERT INTO `dir_distrito` VALUES (1037, 'CARHUACALLANGA', '04', '01', '12');
INSERT INTO `dir_distrito` VALUES (1038, 'CHACAPAMPA', '05', '01', '12');
INSERT INTO `dir_distrito` VALUES (1039, 'CHICCHE', '06', '01', '12');
INSERT INTO `dir_distrito` VALUES (1040, 'CHILCA', '07', '01', '12');
INSERT INTO `dir_distrito` VALUES (1041, 'CHONGOS ALTO', '08', '01', '12');
INSERT INTO `dir_distrito` VALUES (1042, 'CHUPURO', '11', '01', '12');
INSERT INTO `dir_distrito` VALUES (1043, 'COLCA', '12', '01', '12');
INSERT INTO `dir_distrito` VALUES (1044, 'CULLHUAS', '13', '01', '12');
INSERT INTO `dir_distrito` VALUES (1045, 'EL TAMBO', '14', '01', '12');
INSERT INTO `dir_distrito` VALUES (1046, 'HUACRAPUQUIO', '16', '01', '12');
INSERT INTO `dir_distrito` VALUES (1047, 'HUALHUAS', '17', '01', '12');
INSERT INTO `dir_distrito` VALUES (1048, 'HUANCAN', '19', '01', '12');
INSERT INTO `dir_distrito` VALUES (1049, 'HUASICANCHA', '20', '01', '12');
INSERT INTO `dir_distrito` VALUES (1050, 'HUAYUCACHI', '21', '01', '12');
INSERT INTO `dir_distrito` VALUES (1051, 'INGENIO', '22', '01', '12');
INSERT INTO `dir_distrito` VALUES (1052, 'PARIAHUANCA', '24', '01', '12');
INSERT INTO `dir_distrito` VALUES (1053, 'PILCOMAYO', '25', '01', '12');
INSERT INTO `dir_distrito` VALUES (1054, 'PUCARA', '26', '01', '12');
INSERT INTO `dir_distrito` VALUES (1055, 'QUICHUAY', '27', '01', '12');
INSERT INTO `dir_distrito` VALUES (1056, 'QUILCAS', '28', '01', '12');
INSERT INTO `dir_distrito` VALUES (1057, 'SAN AGUSTIN', '29', '01', '12');
INSERT INTO `dir_distrito` VALUES (1058, 'SAN JERONIMO DE TUNAN', '30', '01', '12');
INSERT INTO `dir_distrito` VALUES (1059, 'SAÑO', '32', '01', '12');
INSERT INTO `dir_distrito` VALUES (1060, 'SAPALLANGA', '33', '01', '12');
INSERT INTO `dir_distrito` VALUES (1061, 'SICAYA', '34', '01', '12');
INSERT INTO `dir_distrito` VALUES (1062, 'SANTO DOMINGO DE ACOBAMBA', '35', '01', '12');
INSERT INTO `dir_distrito` VALUES (1063, 'VIQUES', '36', '01', '12');
INSERT INTO `dir_distrito` VALUES (1064, 'CONCEPCION', '01', '02', '12');
INSERT INTO `dir_distrito` VALUES (1065, 'ACO', '02', '02', '12');
INSERT INTO `dir_distrito` VALUES (1066, 'ANDAMARCA', '03', '02', '12');
INSERT INTO `dir_distrito` VALUES (1067, 'CHAMBARA', '04', '02', '12');
INSERT INTO `dir_distrito` VALUES (1068, 'COCHAS', '05', '02', '12');
INSERT INTO `dir_distrito` VALUES (1069, 'COMAS', '06', '02', '12');
INSERT INTO `dir_distrito` VALUES (1070, 'HEROINAS TOLEDO', '07', '02', '12');
INSERT INTO `dir_distrito` VALUES (1071, 'MANZANARES', '08', '02', '12');
INSERT INTO `dir_distrito` VALUES (1072, 'MARISCAL CASTILLA', '09', '02', '12');
INSERT INTO `dir_distrito` VALUES (1073, 'MATAHUASI', '10', '02', '12');
INSERT INTO `dir_distrito` VALUES (1074, 'MITO', '11', '02', '12');
INSERT INTO `dir_distrito` VALUES (1075, 'NUEVE DE JULIO', '12', '02', '12');
INSERT INTO `dir_distrito` VALUES (1076, 'ORCOTUNA', '13', '02', '12');
INSERT INTO `dir_distrito` VALUES (1077, 'SAN JOSE DE QUERO', '14', '02', '12');
INSERT INTO `dir_distrito` VALUES (1078, 'SANTA ROSA DE OCOPA', '15', '02', '12');
INSERT INTO `dir_distrito` VALUES (1079, 'CHANCHAMAYO', '01', '03', '12');
INSERT INTO `dir_distrito` VALUES (1080, 'PERENE', '02', '03', '12');
INSERT INTO `dir_distrito` VALUES (1081, 'PICHANAQUI', '03', '03', '12');
INSERT INTO `dir_distrito` VALUES (1082, 'SAN LUIS DE SHUARO', '04', '03', '12');
INSERT INTO `dir_distrito` VALUES (1083, 'SAN RAMON', '05', '03', '12');
INSERT INTO `dir_distrito` VALUES (1084, 'VITOC', '06', '03', '12');
INSERT INTO `dir_distrito` VALUES (1085, 'JAUJA', '01', '04', '12');
INSERT INTO `dir_distrito` VALUES (1086, 'ACOLLA', '02', '04', '12');
INSERT INTO `dir_distrito` VALUES (1087, 'APATA', '03', '04', '12');
INSERT INTO `dir_distrito` VALUES (1088, 'ATAURA', '04', '04', '12');
INSERT INTO `dir_distrito` VALUES (1089, 'CANCHAYLLO', '05', '04', '12');
INSERT INTO `dir_distrito` VALUES (1090, 'CURICACA', '06', '04', '12');
INSERT INTO `dir_distrito` VALUES (1091, 'EL MANTARO', '07', '04', '12');
INSERT INTO `dir_distrito` VALUES (1092, 'HUAMALI', '08', '04', '12');
INSERT INTO `dir_distrito` VALUES (1093, 'HUARIPAMPA', '09', '04', '12');
INSERT INTO `dir_distrito` VALUES (1094, 'HUERTAS', '10', '04', '12');
INSERT INTO `dir_distrito` VALUES (1095, 'JANJAILLO', '11', '04', '12');
INSERT INTO `dir_distrito` VALUES (1096, 'JULCAN', '12', '04', '12');
INSERT INTO `dir_distrito` VALUES (1097, 'LEONOR ORDOÑEZ', '13', '04', '12');
INSERT INTO `dir_distrito` VALUES (1098, 'LLOCLLAPAMPA', '14', '04', '12');
INSERT INTO `dir_distrito` VALUES (1099, 'MARCO', '15', '04', '12');
INSERT INTO `dir_distrito` VALUES (1100, 'MASMA', '16', '04', '12');
INSERT INTO `dir_distrito` VALUES (1101, 'MASMA CHICCHE', '17', '04', '12');
INSERT INTO `dir_distrito` VALUES (1102, 'MOLINOS', '18', '04', '12');
INSERT INTO `dir_distrito` VALUES (1103, 'MONOBAMBA', '19', '04', '12');
INSERT INTO `dir_distrito` VALUES (1104, 'MUQUI', '20', '04', '12');
INSERT INTO `dir_distrito` VALUES (1105, 'MUQUIYAUYO', '21', '04', '12');
INSERT INTO `dir_distrito` VALUES (1106, 'PACA', '22', '04', '12');
INSERT INTO `dir_distrito` VALUES (1107, 'PACCHA', '23', '04', '12');
INSERT INTO `dir_distrito` VALUES (1108, 'PANCAN', '24', '04', '12');
INSERT INTO `dir_distrito` VALUES (1109, 'PARCO', '25', '04', '12');
INSERT INTO `dir_distrito` VALUES (1110, 'POMACANCHA', '26', '04', '12');
INSERT INTO `dir_distrito` VALUES (1111, 'RICRAN', '27', '04', '12');
INSERT INTO `dir_distrito` VALUES (1112, 'SAN LORENZO', '28', '04', '12');
INSERT INTO `dir_distrito` VALUES (1113, 'SAN PEDRO DE CHUNAN', '29', '04', '12');
INSERT INTO `dir_distrito` VALUES (1114, 'SAUSA', '30', '04', '12');
INSERT INTO `dir_distrito` VALUES (1115, 'SINCOS', '31', '04', '12');
INSERT INTO `dir_distrito` VALUES (1116, 'TUNAN MARCA', '32', '04', '12');
INSERT INTO `dir_distrito` VALUES (1117, 'YAULI', '33', '04', '12');
INSERT INTO `dir_distrito` VALUES (1118, 'YAUYOS', '34', '04', '12');
INSERT INTO `dir_distrito` VALUES (1119, 'JUNIN', '01', '05', '12');
INSERT INTO `dir_distrito` VALUES (1120, 'CARHUAMAYO', '02', '05', '12');
INSERT INTO `dir_distrito` VALUES (1121, 'ONDORES', '03', '05', '12');
INSERT INTO `dir_distrito` VALUES (1122, 'ULCUMAYO', '04', '05', '12');
INSERT INTO `dir_distrito` VALUES (1123, 'SATIPO', '01', '06', '12');
INSERT INTO `dir_distrito` VALUES (1124, 'COVIRIALI', '02', '06', '12');
INSERT INTO `dir_distrito` VALUES (1125, 'LLAYLLA', '03', '06', '12');
INSERT INTO `dir_distrito` VALUES (1126, 'MAZAMARI', '04', '06', '12');
INSERT INTO `dir_distrito` VALUES (1127, 'PAMPA HERMOSA', '05', '06', '12');
INSERT INTO `dir_distrito` VALUES (1128, 'PANGOA', '06', '06', '12');
INSERT INTO `dir_distrito` VALUES (1129, 'RIO NEGRO', '07', '06', '12');
INSERT INTO `dir_distrito` VALUES (1130, 'RIO TAMBO', '08', '06', '12');
INSERT INTO `dir_distrito` VALUES (1131, 'VIZCATÁN DEL ENE', '09', '06', '12');
INSERT INTO `dir_distrito` VALUES (1132, 'TARMA', '01', '07', '12');
INSERT INTO `dir_distrito` VALUES (1133, 'ACOBAMBA', '02', '07', '12');
INSERT INTO `dir_distrito` VALUES (1134, 'HUARICOLCA', '03', '07', '12');
INSERT INTO `dir_distrito` VALUES (1135, 'HUASAHUASI', '04', '07', '12');
INSERT INTO `dir_distrito` VALUES (1136, 'LA UNION', '05', '07', '12');
INSERT INTO `dir_distrito` VALUES (1137, 'PALCA', '06', '07', '12');
INSERT INTO `dir_distrito` VALUES (1138, 'PALCAMAYO', '07', '07', '12');
INSERT INTO `dir_distrito` VALUES (1139, 'SAN PEDRO DE CAJAS', '08', '07', '12');
INSERT INTO `dir_distrito` VALUES (1140, 'TAPO', '09', '07', '12');
INSERT INTO `dir_distrito` VALUES (1141, 'LA OROYA', '01', '08', '12');
INSERT INTO `dir_distrito` VALUES (1142, 'CHACAPALPA', '02', '08', '12');
INSERT INTO `dir_distrito` VALUES (1143, 'HUAY-HUAY', '03', '08', '12');
INSERT INTO `dir_distrito` VALUES (1144, 'MARCAPOMACOCHA', '04', '08', '12');
INSERT INTO `dir_distrito` VALUES (1145, 'MOROCOCHA', '05', '08', '12');
INSERT INTO `dir_distrito` VALUES (1146, 'PACCHA', '06', '08', '12');
INSERT INTO `dir_distrito` VALUES (1147, 'SANTA BARBARA DE CARHUACAYAN', '07', '08', '12');
INSERT INTO `dir_distrito` VALUES (1148, 'SANTA ROSA DE SACCO', '08', '08', '12');
INSERT INTO `dir_distrito` VALUES (1149, 'SUITUCANCHA', '09', '08', '12');
INSERT INTO `dir_distrito` VALUES (1150, 'YAULI', '10', '08', '12');
INSERT INTO `dir_distrito` VALUES (1151, 'CHUPACA', '01', '09', '12');
INSERT INTO `dir_distrito` VALUES (1152, 'AHUAC', '02', '09', '12');
INSERT INTO `dir_distrito` VALUES (1153, 'CHONGOS BAJO', '03', '09', '12');
INSERT INTO `dir_distrito` VALUES (1154, 'HUACHAC', '04', '09', '12');
INSERT INTO `dir_distrito` VALUES (1155, 'HUAMANCACA CHICO', '05', '09', '12');
INSERT INTO `dir_distrito` VALUES (1156, 'SAN JUAN DE YSCOS', '06', '09', '12');
INSERT INTO `dir_distrito` VALUES (1157, 'SAN JUAN DE JARPA', '07', '09', '12');
INSERT INTO `dir_distrito` VALUES (1158, 'TRES DE DICIEMBRE', '08', '09', '12');
INSERT INTO `dir_distrito` VALUES (1159, 'YANACANCHA', '09', '09', '12');
INSERT INTO `dir_distrito` VALUES (1160, 'TRUJILLO', '01', '01', '13');
INSERT INTO `dir_distrito` VALUES (1161, 'EL PORVENIR', '02', '01', '13');
INSERT INTO `dir_distrito` VALUES (1162, 'FLORENCIA DE MORA', '03', '01', '13');
INSERT INTO `dir_distrito` VALUES (1163, 'HUANCHACO', '04', '01', '13');
INSERT INTO `dir_distrito` VALUES (1164, 'LA ESPERANZA', '05', '01', '13');
INSERT INTO `dir_distrito` VALUES (1165, 'LAREDO', '06', '01', '13');
INSERT INTO `dir_distrito` VALUES (1166, 'MOCHE', '07', '01', '13');
INSERT INTO `dir_distrito` VALUES (1167, 'POROTO', '08', '01', '13');
INSERT INTO `dir_distrito` VALUES (1168, 'SALAVERRY', '09', '01', '13');
INSERT INTO `dir_distrito` VALUES (1169, 'SIMBAL', '10', '01', '13');
INSERT INTO `dir_distrito` VALUES (1170, 'VICTOR LARCO HERRERA', '11', '01', '13');
INSERT INTO `dir_distrito` VALUES (1171, 'ASCOPE', '01', '02', '13');
INSERT INTO `dir_distrito` VALUES (1172, 'CHICAMA', '02', '02', '13');
INSERT INTO `dir_distrito` VALUES (1173, 'CHOCOPE', '03', '02', '13');
INSERT INTO `dir_distrito` VALUES (1174, 'MAGDALENA DE CAO', '04', '02', '13');
INSERT INTO `dir_distrito` VALUES (1175, 'PAIJAN', '05', '02', '13');
INSERT INTO `dir_distrito` VALUES (1176, 'RAZURI', '06', '02', '13');
INSERT INTO `dir_distrito` VALUES (1177, 'SANTIAGO DE CAO', '07', '02', '13');
INSERT INTO `dir_distrito` VALUES (1178, 'CASA GRANDE', '08', '02', '13');
INSERT INTO `dir_distrito` VALUES (1179, 'BOLIVAR', '01', '03', '13');
INSERT INTO `dir_distrito` VALUES (1180, 'BAMBAMARCA', '02', '03', '13');
INSERT INTO `dir_distrito` VALUES (1181, 'CONDORMARCA', '03', '03', '13');
INSERT INTO `dir_distrito` VALUES (1182, 'LONGOTEA', '04', '03', '13');
INSERT INTO `dir_distrito` VALUES (1183, 'UCHUMARCA', '05', '03', '13');
INSERT INTO `dir_distrito` VALUES (1184, 'UCUNCHA', '06', '03', '13');
INSERT INTO `dir_distrito` VALUES (1185, 'CHEPEN', '01', '04', '13');
INSERT INTO `dir_distrito` VALUES (1186, 'PACANGA', '02', '04', '13');
INSERT INTO `dir_distrito` VALUES (1187, 'PUEBLO NUEVO', '03', '04', '13');
INSERT INTO `dir_distrito` VALUES (1188, 'JULCAN', '01', '05', '13');
INSERT INTO `dir_distrito` VALUES (1189, 'CALAMARCA', '02', '05', '13');
INSERT INTO `dir_distrito` VALUES (1190, 'CARABAMBA', '03', '05', '13');
INSERT INTO `dir_distrito` VALUES (1191, 'HUASO', '04', '05', '13');
INSERT INTO `dir_distrito` VALUES (1192, 'OTUZCO', '01', '06', '13');
INSERT INTO `dir_distrito` VALUES (1193, 'AGALLPAMPA', '02', '06', '13');
INSERT INTO `dir_distrito` VALUES (1194, 'CHARAT', '04', '06', '13');
INSERT INTO `dir_distrito` VALUES (1195, 'HUARANCHAL', '05', '06', '13');
INSERT INTO `dir_distrito` VALUES (1196, 'LA CUESTA', '06', '06', '13');
INSERT INTO `dir_distrito` VALUES (1197, 'MACHE', '08', '06', '13');
INSERT INTO `dir_distrito` VALUES (1198, 'PARANDAY', '10', '06', '13');
INSERT INTO `dir_distrito` VALUES (1199, 'SALPO', '11', '06', '13');
INSERT INTO `dir_distrito` VALUES (1200, 'SINSICAP', '13', '06', '13');
INSERT INTO `dir_distrito` VALUES (1201, 'USQUIL', '14', '06', '13');
INSERT INTO `dir_distrito` VALUES (1202, 'SAN PEDRO DE LLOC', '01', '07', '13');
INSERT INTO `dir_distrito` VALUES (1203, 'GUADALUPE', '02', '07', '13');
INSERT INTO `dir_distrito` VALUES (1204, 'JEQUETEPEQUE', '03', '07', '13');
INSERT INTO `dir_distrito` VALUES (1205, 'PACASMAYO', '04', '07', '13');
INSERT INTO `dir_distrito` VALUES (1206, 'SAN JOSE', '05', '07', '13');
INSERT INTO `dir_distrito` VALUES (1207, 'TAYABAMBA', '01', '08', '13');
INSERT INTO `dir_distrito` VALUES (1208, 'BULDIBUYO', '02', '08', '13');
INSERT INTO `dir_distrito` VALUES (1209, 'CHILLIA', '03', '08', '13');
INSERT INTO `dir_distrito` VALUES (1210, 'HUANCASPATA', '04', '08', '13');
INSERT INTO `dir_distrito` VALUES (1211, 'HUAYLILLAS', '05', '08', '13');
INSERT INTO `dir_distrito` VALUES (1212, 'HUAYO', '06', '08', '13');
INSERT INTO `dir_distrito` VALUES (1213, 'ONGON', '07', '08', '13');
INSERT INTO `dir_distrito` VALUES (1214, 'PARCOY', '08', '08', '13');
INSERT INTO `dir_distrito` VALUES (1215, 'PATAZ', '09', '08', '13');
INSERT INTO `dir_distrito` VALUES (1216, 'PIAS', '10', '08', '13');
INSERT INTO `dir_distrito` VALUES (1217, 'SANTIAGO DE CHALLAS', '11', '08', '13');
INSERT INTO `dir_distrito` VALUES (1218, 'TAURIJA', '12', '08', '13');
INSERT INTO `dir_distrito` VALUES (1219, 'URPAY', '13', '08', '13');
INSERT INTO `dir_distrito` VALUES (1220, 'HUAMACHUCO', '01', '09', '13');
INSERT INTO `dir_distrito` VALUES (1221, 'CHUGAY', '02', '09', '13');
INSERT INTO `dir_distrito` VALUES (1222, 'COCHORCO', '03', '09', '13');
INSERT INTO `dir_distrito` VALUES (1223, 'CURGOS', '04', '09', '13');
INSERT INTO `dir_distrito` VALUES (1224, 'MARCABAL', '05', '09', '13');
INSERT INTO `dir_distrito` VALUES (1225, 'SANAGORAN', '06', '09', '13');
INSERT INTO `dir_distrito` VALUES (1226, 'SARIN', '07', '09', '13');
INSERT INTO `dir_distrito` VALUES (1227, 'SARTIMBAMBA', '08', '09', '13');
INSERT INTO `dir_distrito` VALUES (1228, 'SANTIAGO DE CHUCO', '01', '10', '13');
INSERT INTO `dir_distrito` VALUES (1229, 'ANGASMARCA', '02', '10', '13');
INSERT INTO `dir_distrito` VALUES (1230, 'CACHICADAN', '03', '10', '13');
INSERT INTO `dir_distrito` VALUES (1231, 'MOLLEBAMBA', '04', '10', '13');
INSERT INTO `dir_distrito` VALUES (1232, 'MOLLEPATA', '05', '10', '13');
INSERT INTO `dir_distrito` VALUES (1233, 'QUIRUVILCA', '06', '10', '13');
INSERT INTO `dir_distrito` VALUES (1234, 'SANTA CRUZ DE CHUCA', '07', '10', '13');
INSERT INTO `dir_distrito` VALUES (1235, 'SITABAMBA', '08', '10', '13');
INSERT INTO `dir_distrito` VALUES (1236, 'CASCAS', '01', '11', '13');
INSERT INTO `dir_distrito` VALUES (1237, 'LUCMA', '02', '11', '13');
INSERT INTO `dir_distrito` VALUES (1238, 'COMPIN', '03', '11', '13');
INSERT INTO `dir_distrito` VALUES (1239, 'SAYAPULLO', '04', '11', '13');
INSERT INTO `dir_distrito` VALUES (1240, 'VIRU', '01', '12', '13');
INSERT INTO `dir_distrito` VALUES (1241, 'CHAO', '02', '12', '13');
INSERT INTO `dir_distrito` VALUES (1242, 'GUADALUPITO', '03', '12', '13');
INSERT INTO `dir_distrito` VALUES (1243, 'CHICLAYO', '01', '01', '14');
INSERT INTO `dir_distrito` VALUES (1244, 'CHONGOYAPE', '02', '01', '14');
INSERT INTO `dir_distrito` VALUES (1245, 'ETEN', '03', '01', '14');
INSERT INTO `dir_distrito` VALUES (1246, 'ETEN PUERTO', '04', '01', '14');
INSERT INTO `dir_distrito` VALUES (1247, 'JOSE LEONARDO ORTIZ', '05', '01', '14');
INSERT INTO `dir_distrito` VALUES (1248, 'LA VICTORIA', '06', '01', '14');
INSERT INTO `dir_distrito` VALUES (1249, 'LAGUNAS', '07', '01', '14');
INSERT INTO `dir_distrito` VALUES (1250, 'MONSEFU', '08', '01', '14');
INSERT INTO `dir_distrito` VALUES (1251, 'NUEVA ARICA', '09', '01', '14');
INSERT INTO `dir_distrito` VALUES (1252, 'OYOTUN', '10', '01', '14');
INSERT INTO `dir_distrito` VALUES (1253, 'PICSI', '11', '01', '14');
INSERT INTO `dir_distrito` VALUES (1254, 'PIMENTEL', '12', '01', '14');
INSERT INTO `dir_distrito` VALUES (1255, 'REQUE', '13', '01', '14');
INSERT INTO `dir_distrito` VALUES (1256, 'SANTA ROSA', '14', '01', '14');
INSERT INTO `dir_distrito` VALUES (1257, 'SAÑA', '15', '01', '14');
INSERT INTO `dir_distrito` VALUES (1258, 'CAYALTI', '16', '01', '14');
INSERT INTO `dir_distrito` VALUES (1259, 'PATAPO', '17', '01', '14');
INSERT INTO `dir_distrito` VALUES (1260, 'POMALCA', '18', '01', '14');
INSERT INTO `dir_distrito` VALUES (1261, 'PUCALA', '19', '01', '14');
INSERT INTO `dir_distrito` VALUES (1262, 'TUMAN', '20', '01', '14');
INSERT INTO `dir_distrito` VALUES (1263, 'FERREÑAFE', '01', '02', '14');
INSERT INTO `dir_distrito` VALUES (1264, 'CAÑARIS', '02', '02', '14');
INSERT INTO `dir_distrito` VALUES (1265, 'INCAHUASI', '03', '02', '14');
INSERT INTO `dir_distrito` VALUES (1266, 'MANUEL ANTONIO MESONES MURO', '04', '02', '14');
INSERT INTO `dir_distrito` VALUES (1267, 'PITIPO', '05', '02', '14');
INSERT INTO `dir_distrito` VALUES (1268, 'PUEBLO NUEVO', '06', '02', '14');
INSERT INTO `dir_distrito` VALUES (1269, 'LAMBAYEQUE', '01', '03', '14');
INSERT INTO `dir_distrito` VALUES (1270, 'CHOCHOPE', '02', '03', '14');
INSERT INTO `dir_distrito` VALUES (1271, 'ILLIMO', '03', '03', '14');
INSERT INTO `dir_distrito` VALUES (1272, 'JAYANCA', '04', '03', '14');
INSERT INTO `dir_distrito` VALUES (1273, 'MOCHUMI', '05', '03', '14');
INSERT INTO `dir_distrito` VALUES (1274, 'MORROPE', '06', '03', '14');
INSERT INTO `dir_distrito` VALUES (1275, 'MOTUPE', '07', '03', '14');
INSERT INTO `dir_distrito` VALUES (1276, 'OLMOS', '08', '03', '14');
INSERT INTO `dir_distrito` VALUES (1277, 'PACORA', '09', '03', '14');
INSERT INTO `dir_distrito` VALUES (1278, 'SALAS', '10', '03', '14');
INSERT INTO `dir_distrito` VALUES (1279, 'SAN JOSE', '11', '03', '14');
INSERT INTO `dir_distrito` VALUES (1280, 'TUCUME', '12', '03', '14');
INSERT INTO `dir_distrito` VALUES (1281, 'LIMA', '01', '01', '15');
INSERT INTO `dir_distrito` VALUES (1282, 'ANCON', '02', '01', '15');
INSERT INTO `dir_distrito` VALUES (1283, 'ATE', '03', '01', '15');
INSERT INTO `dir_distrito` VALUES (1284, 'BARRANCO', '04', '01', '15');
INSERT INTO `dir_distrito` VALUES (1285, 'BREÑA', '05', '01', '15');
INSERT INTO `dir_distrito` VALUES (1286, 'CARABAYLLO', '06', '01', '15');
INSERT INTO `dir_distrito` VALUES (1287, 'CHACLACAYO', '07', '01', '15');
INSERT INTO `dir_distrito` VALUES (1288, 'CHORRILLOS', '08', '01', '15');
INSERT INTO `dir_distrito` VALUES (1289, 'CIENEGUILLA', '09', '01', '15');
INSERT INTO `dir_distrito` VALUES (1290, 'COMAS', '10', '01', '15');
INSERT INTO `dir_distrito` VALUES (1291, 'EL AGUSTINO', '11', '01', '15');
INSERT INTO `dir_distrito` VALUES (1292, 'INDEPENDENCIA', '12', '01', '15');
INSERT INTO `dir_distrito` VALUES (1293, 'JESUS MARIA', '13', '01', '15');
INSERT INTO `dir_distrito` VALUES (1294, 'LA MOLINA', '14', '01', '15');
INSERT INTO `dir_distrito` VALUES (1295, 'LA VICTORIA', '15', '01', '15');
INSERT INTO `dir_distrito` VALUES (1296, 'LINCE', '16', '01', '15');
INSERT INTO `dir_distrito` VALUES (1297, 'LOS OLIVOS', '17', '01', '15');
INSERT INTO `dir_distrito` VALUES (1298, 'LURIGANCHO', '18', '01', '15');
INSERT INTO `dir_distrito` VALUES (1299, 'LURIN', '19', '01', '15');
INSERT INTO `dir_distrito` VALUES (1300, 'MAGDALENA DEL MAR', '20', '01', '15');
INSERT INTO `dir_distrito` VALUES (1301, 'PUEBLO LIBRE', '21', '01', '15');
INSERT INTO `dir_distrito` VALUES (1302, 'MIRAFLORES', '22', '01', '15');
INSERT INTO `dir_distrito` VALUES (1303, 'PACHACAMAC', '23', '01', '15');
INSERT INTO `dir_distrito` VALUES (1304, 'PUCUSANA', '24', '01', '15');
INSERT INTO `dir_distrito` VALUES (1305, 'PUENTE PIEDRA', '25', '01', '15');
INSERT INTO `dir_distrito` VALUES (1306, 'PUNTA HERMOSA', '26', '01', '15');
INSERT INTO `dir_distrito` VALUES (1307, 'PUNTA NEGRA', '27', '01', '15');
INSERT INTO `dir_distrito` VALUES (1308, 'RIMAC', '28', '01', '15');
INSERT INTO `dir_distrito` VALUES (1309, 'SAN BARTOLO', '29', '01', '15');
INSERT INTO `dir_distrito` VALUES (1310, 'SAN BORJA', '30', '01', '15');
INSERT INTO `dir_distrito` VALUES (1311, 'SAN ISIDRO', '31', '01', '15');
INSERT INTO `dir_distrito` VALUES (1312, 'SAN JUAN DE LURIGANCHO', '32', '01', '15');
INSERT INTO `dir_distrito` VALUES (1313, 'SAN JUAN DE MIRAFLORES', '33', '01', '15');
INSERT INTO `dir_distrito` VALUES (1314, 'SAN LUIS', '34', '01', '15');
INSERT INTO `dir_distrito` VALUES (1315, 'SAN MARTIN DE PORRES', '35', '01', '15');
INSERT INTO `dir_distrito` VALUES (1316, 'SAN MIGUEL', '36', '01', '15');
INSERT INTO `dir_distrito` VALUES (1317, 'SANTA ANITA', '37', '01', '15');
INSERT INTO `dir_distrito` VALUES (1318, 'SANTA MARIA DEL MAR', '38', '01', '15');
INSERT INTO `dir_distrito` VALUES (1319, 'SANTA ROSA', '39', '01', '15');
INSERT INTO `dir_distrito` VALUES (1320, 'SANTIAGO DE SURCO', '40', '01', '15');
INSERT INTO `dir_distrito` VALUES (1321, 'SURQUILLO', '41', '01', '15');
INSERT INTO `dir_distrito` VALUES (1322, 'VILLA EL SALVADOR', '42', '01', '15');
INSERT INTO `dir_distrito` VALUES (1323, 'VILLA MARIA DEL TRIUNFO', '43', '01', '15');
INSERT INTO `dir_distrito` VALUES (1324, 'BARRANCA', '01', '02', '15');
INSERT INTO `dir_distrito` VALUES (1325, 'PARAMONGA', '02', '02', '15');
INSERT INTO `dir_distrito` VALUES (1326, 'PATIVILCA', '03', '02', '15');
INSERT INTO `dir_distrito` VALUES (1327, 'SUPE', '04', '02', '15');
INSERT INTO `dir_distrito` VALUES (1328, 'SUPE PUERTO', '05', '02', '15');
INSERT INTO `dir_distrito` VALUES (1329, 'CAJATAMBO', '01', '03', '15');
INSERT INTO `dir_distrito` VALUES (1330, 'COPA', '02', '03', '15');
INSERT INTO `dir_distrito` VALUES (1331, 'GORGOR', '03', '03', '15');
INSERT INTO `dir_distrito` VALUES (1332, 'HUANCAPON', '04', '03', '15');
INSERT INTO `dir_distrito` VALUES (1333, 'MANAS', '05', '03', '15');
INSERT INTO `dir_distrito` VALUES (1334, 'CANTA', '01', '04', '15');
INSERT INTO `dir_distrito` VALUES (1335, 'ARAHUAY', '02', '04', '15');
INSERT INTO `dir_distrito` VALUES (1336, 'HUAMANTANGA', '03', '04', '15');
INSERT INTO `dir_distrito` VALUES (1337, 'HUAROS', '04', '04', '15');
INSERT INTO `dir_distrito` VALUES (1338, 'LACHAQUI', '05', '04', '15');
INSERT INTO `dir_distrito` VALUES (1339, 'SAN BUENAVENTURA', '06', '04', '15');
INSERT INTO `dir_distrito` VALUES (1340, 'SANTA ROSA DE QUIVES', '07', '04', '15');
INSERT INTO `dir_distrito` VALUES (1341, 'SAN VICENTE DE CAÑETE', '01', '05', '15');
INSERT INTO `dir_distrito` VALUES (1342, 'ASIA', '02', '05', '15');
INSERT INTO `dir_distrito` VALUES (1343, 'CALANGO', '03', '05', '15');
INSERT INTO `dir_distrito` VALUES (1344, 'CERRO AZUL', '04', '05', '15');
INSERT INTO `dir_distrito` VALUES (1345, 'CHILCA', '05', '05', '15');
INSERT INTO `dir_distrito` VALUES (1346, 'COAYLLO', '06', '05', '15');
INSERT INTO `dir_distrito` VALUES (1347, 'IMPERIAL', '07', '05', '15');
INSERT INTO `dir_distrito` VALUES (1348, 'LUNAHUANA', '08', '05', '15');
INSERT INTO `dir_distrito` VALUES (1349, 'MALA', '09', '05', '15');
INSERT INTO `dir_distrito` VALUES (1350, 'NUEVO IMPERIAL', '10', '05', '15');
INSERT INTO `dir_distrito` VALUES (1351, 'PACARAN', '11', '05', '15');
INSERT INTO `dir_distrito` VALUES (1352, 'QUILMANA', '12', '05', '15');
INSERT INTO `dir_distrito` VALUES (1353, 'SAN ANTONIO', '13', '05', '15');
INSERT INTO `dir_distrito` VALUES (1354, 'SAN LUIS', '14', '05', '15');
INSERT INTO `dir_distrito` VALUES (1355, 'SANTA CRUZ DE FLORES', '15', '05', '15');
INSERT INTO `dir_distrito` VALUES (1356, 'ZUÑIGA', '16', '05', '15');
INSERT INTO `dir_distrito` VALUES (1357, 'HUARAL', '01', '06', '15');
INSERT INTO `dir_distrito` VALUES (1358, 'ATAVILLOS ALTO', '02', '06', '15');
INSERT INTO `dir_distrito` VALUES (1359, 'ATAVILLOS BAJO', '03', '06', '15');
INSERT INTO `dir_distrito` VALUES (1360, 'AUCALLAMA', '04', '06', '15');
INSERT INTO `dir_distrito` VALUES (1361, 'CHANCAY', '05', '06', '15');
INSERT INTO `dir_distrito` VALUES (1362, 'IHUARI', '06', '06', '15');
INSERT INTO `dir_distrito` VALUES (1363, 'LAMPIAN', '07', '06', '15');
INSERT INTO `dir_distrito` VALUES (1364, 'PACARAOS', '08', '06', '15');
INSERT INTO `dir_distrito` VALUES (1365, 'SAN MIGUEL DE ACOS', '09', '06', '15');
INSERT INTO `dir_distrito` VALUES (1366, 'SANTA CRUZ DE ANDAMARCA', '10', '06', '15');
INSERT INTO `dir_distrito` VALUES (1367, 'SUMBILCA', '11', '06', '15');
INSERT INTO `dir_distrito` VALUES (1368, 'VEINTISIETE DE NOVIEMBRE', '12', '06', '15');
INSERT INTO `dir_distrito` VALUES (1369, 'MATUCANA', '01', '07', '15');
INSERT INTO `dir_distrito` VALUES (1370, 'ANTIOQUIA', '02', '07', '15');
INSERT INTO `dir_distrito` VALUES (1371, 'CALLAHUANCA', '03', '07', '15');
INSERT INTO `dir_distrito` VALUES (1372, 'CARAMPOMA', '04', '07', '15');
INSERT INTO `dir_distrito` VALUES (1373, 'CHICLA', '05', '07', '15');
INSERT INTO `dir_distrito` VALUES (1374, 'CUENCA', '06', '07', '15');
INSERT INTO `dir_distrito` VALUES (1375, 'HUACHUPAMPA', '07', '07', '15');
INSERT INTO `dir_distrito` VALUES (1376, 'HUANZA', '08', '07', '15');
INSERT INTO `dir_distrito` VALUES (1377, 'HUAROCHIRI', '09', '07', '15');
INSERT INTO `dir_distrito` VALUES (1378, 'LAHUAYTAMBO', '10', '07', '15');
INSERT INTO `dir_distrito` VALUES (1379, 'LANGA', '11', '07', '15');
INSERT INTO `dir_distrito` VALUES (1380, 'LARAOS', '12', '07', '15');
INSERT INTO `dir_distrito` VALUES (1381, 'MARIATANA', '13', '07', '15');
INSERT INTO `dir_distrito` VALUES (1382, 'RICARDO PALMA', '14', '07', '15');
INSERT INTO `dir_distrito` VALUES (1383, 'SAN ANDRES DE TUPICOCHA', '15', '07', '15');
INSERT INTO `dir_distrito` VALUES (1384, 'SAN ANTONIO', '16', '07', '15');
INSERT INTO `dir_distrito` VALUES (1385, 'SAN BARTOLOME', '17', '07', '15');
INSERT INTO `dir_distrito` VALUES (1386, 'SAN DAMIAN', '18', '07', '15');
INSERT INTO `dir_distrito` VALUES (1387, 'SAN JUAN DE IRIS', '19', '07', '15');
INSERT INTO `dir_distrito` VALUES (1388, 'SAN JUAN DE TANTARANCHE', '20', '07', '15');
INSERT INTO `dir_distrito` VALUES (1389, 'SAN LORENZO DE QUINTI', '21', '07', '15');
INSERT INTO `dir_distrito` VALUES (1390, 'SAN MATEO', '22', '07', '15');
INSERT INTO `dir_distrito` VALUES (1391, 'SAN MATEO DE OTAO', '23', '07', '15');
INSERT INTO `dir_distrito` VALUES (1392, 'SAN PEDRO DE CASTA', '24', '07', '15');
INSERT INTO `dir_distrito` VALUES (1393, 'SAN PEDRO DE HUANCAYRE', '25', '07', '15');
INSERT INTO `dir_distrito` VALUES (1394, 'SANGALLAYA', '26', '07', '15');
INSERT INTO `dir_distrito` VALUES (1395, 'SANTA CRUZ DE COCACHACRA', '27', '07', '15');
INSERT INTO `dir_distrito` VALUES (1396, 'SANTA EULALIA', '28', '07', '15');
INSERT INTO `dir_distrito` VALUES (1397, 'SANTIAGO DE ANCHUCAYA', '29', '07', '15');
INSERT INTO `dir_distrito` VALUES (1398, 'SANTIAGO DE TUNA', '30', '07', '15');
INSERT INTO `dir_distrito` VALUES (1399, 'SANTO DOMINGO DE LOS OLLEROS', '31', '07', '15');
INSERT INTO `dir_distrito` VALUES (1400, 'SURCO', '32', '07', '15');
INSERT INTO `dir_distrito` VALUES (1401, 'HUACHO', '01', '08', '15');
INSERT INTO `dir_distrito` VALUES (1402, 'AMBAR', '02', '08', '15');
INSERT INTO `dir_distrito` VALUES (1403, 'CALETA DE CARQUIN', '03', '08', '15');
INSERT INTO `dir_distrito` VALUES (1404, 'CHECRAS', '04', '08', '15');
INSERT INTO `dir_distrito` VALUES (1405, 'HUALMAY', '05', '08', '15');
INSERT INTO `dir_distrito` VALUES (1406, 'HUAURA', '06', '08', '15');
INSERT INTO `dir_distrito` VALUES (1407, 'LEONCIO PRADO', '07', '08', '15');
INSERT INTO `dir_distrito` VALUES (1408, 'PACCHO', '08', '08', '15');
INSERT INTO `dir_distrito` VALUES (1409, 'SANTA LEONOR', '09', '08', '15');
INSERT INTO `dir_distrito` VALUES (1410, 'SANTA MARIA', '10', '08', '15');
INSERT INTO `dir_distrito` VALUES (1411, 'SAYAN', '11', '08', '15');
INSERT INTO `dir_distrito` VALUES (1412, 'VEGUETA', '12', '08', '15');
INSERT INTO `dir_distrito` VALUES (1413, 'OYON', '01', '09', '15');
INSERT INTO `dir_distrito` VALUES (1414, 'ANDAJES', '02', '09', '15');
INSERT INTO `dir_distrito` VALUES (1415, 'CAUJUL', '03', '09', '15');
INSERT INTO `dir_distrito` VALUES (1416, 'COCHAMARCA', '04', '09', '15');
INSERT INTO `dir_distrito` VALUES (1417, 'NAVAN', '05', '09', '15');
INSERT INTO `dir_distrito` VALUES (1418, 'PACHANGARA', '06', '09', '15');
INSERT INTO `dir_distrito` VALUES (1419, 'YAUYOS', '01', '10', '15');
INSERT INTO `dir_distrito` VALUES (1420, 'ALIS', '02', '10', '15');
INSERT INTO `dir_distrito` VALUES (1421, 'AYAUCA', '03', '10', '15');
INSERT INTO `dir_distrito` VALUES (1422, 'AYAVIRI', '04', '10', '15');
INSERT INTO `dir_distrito` VALUES (1423, 'AZANGARO', '05', '10', '15');
INSERT INTO `dir_distrito` VALUES (1424, 'CACRA', '06', '10', '15');
INSERT INTO `dir_distrito` VALUES (1425, 'CARANIA', '07', '10', '15');
INSERT INTO `dir_distrito` VALUES (1426, 'CATAHUASI', '08', '10', '15');
INSERT INTO `dir_distrito` VALUES (1427, 'CHOCOS', '09', '10', '15');
INSERT INTO `dir_distrito` VALUES (1428, 'COCHAS', '10', '10', '15');
INSERT INTO `dir_distrito` VALUES (1429, 'COLONIA', '11', '10', '15');
INSERT INTO `dir_distrito` VALUES (1430, 'HONGOS', '12', '10', '15');
INSERT INTO `dir_distrito` VALUES (1431, 'HUAMPARA', '13', '10', '15');
INSERT INTO `dir_distrito` VALUES (1432, 'HUANCAYA', '14', '10', '15');
INSERT INTO `dir_distrito` VALUES (1433, 'HUANGASCAR', '15', '10', '15');
INSERT INTO `dir_distrito` VALUES (1434, 'HUANTAN', '16', '10', '15');
INSERT INTO `dir_distrito` VALUES (1435, 'HUAÑEC', '17', '10', '15');
INSERT INTO `dir_distrito` VALUES (1436, 'LARAOS', '18', '10', '15');
INSERT INTO `dir_distrito` VALUES (1437, 'LINCHA', '19', '10', '15');
INSERT INTO `dir_distrito` VALUES (1438, 'MADEAN', '20', '10', '15');
INSERT INTO `dir_distrito` VALUES (1439, 'MIRAFLORES', '21', '10', '15');
INSERT INTO `dir_distrito` VALUES (1440, 'OMAS', '22', '10', '15');
INSERT INTO `dir_distrito` VALUES (1441, 'PUTINZA', '23', '10', '15');
INSERT INTO `dir_distrito` VALUES (1442, 'QUINCHES', '24', '10', '15');
INSERT INTO `dir_distrito` VALUES (1443, 'QUINOCAY', '25', '10', '15');
INSERT INTO `dir_distrito` VALUES (1444, 'SAN JOAQUIN', '26', '10', '15');
INSERT INTO `dir_distrito` VALUES (1445, 'SAN PEDRO DE PILAS', '27', '10', '15');
INSERT INTO `dir_distrito` VALUES (1446, 'TANTA', '28', '10', '15');
INSERT INTO `dir_distrito` VALUES (1447, 'TAURIPAMPA', '29', '10', '15');
INSERT INTO `dir_distrito` VALUES (1448, 'TOMAS', '30', '10', '15');
INSERT INTO `dir_distrito` VALUES (1449, 'TUPE', '31', '10', '15');
INSERT INTO `dir_distrito` VALUES (1450, 'VIÑAC', '32', '10', '15');
INSERT INTO `dir_distrito` VALUES (1451, 'VITIS', '33', '10', '15');
INSERT INTO `dir_distrito` VALUES (1452, 'IQUITOS', '01', '01', '16');
INSERT INTO `dir_distrito` VALUES (1453, 'ALTO NANAY', '02', '01', '16');
INSERT INTO `dir_distrito` VALUES (1454, 'FERNANDO LORES', '03', '01', '16');
INSERT INTO `dir_distrito` VALUES (1455, 'INDIANA', '04', '01', '16');
INSERT INTO `dir_distrito` VALUES (1456, 'LAS AMAZONAS', '05', '01', '16');
INSERT INTO `dir_distrito` VALUES (1457, 'MAZAN', '06', '01', '16');
INSERT INTO `dir_distrito` VALUES (1458, 'NAPO', '07', '01', '16');
INSERT INTO `dir_distrito` VALUES (1459, 'PUNCHANA', '08', '01', '16');
INSERT INTO `dir_distrito` VALUES (1460, 'TORRES CAUSANA', '10', '01', '16');
INSERT INTO `dir_distrito` VALUES (1461, 'BELEN', '12', '01', '16');
INSERT INTO `dir_distrito` VALUES (1462, 'SAN JUAN BAUTISTA', '13', '01', '16');
INSERT INTO `dir_distrito` VALUES (1463, 'YURIMAGUAS', '01', '02', '16');
INSERT INTO `dir_distrito` VALUES (1464, 'BALSAPUERTO', '02', '02', '16');
INSERT INTO `dir_distrito` VALUES (1465, 'JEBEROS', '05', '02', '16');
INSERT INTO `dir_distrito` VALUES (1466, 'LAGUNAS', '06', '02', '16');
INSERT INTO `dir_distrito` VALUES (1467, 'SANTA CRUZ', '10', '02', '16');
INSERT INTO `dir_distrito` VALUES (1468, 'TENIENTE CESAR LOPEZ ROJAS', '11', '02', '16');
INSERT INTO `dir_distrito` VALUES (1469, 'NAUTA', '01', '03', '16');
INSERT INTO `dir_distrito` VALUES (1470, 'PARINARI', '02', '03', '16');
INSERT INTO `dir_distrito` VALUES (1471, 'TIGRE', '03', '03', '16');
INSERT INTO `dir_distrito` VALUES (1472, 'TROMPETEROS', '04', '03', '16');
INSERT INTO `dir_distrito` VALUES (1473, 'URARINAS', '05', '03', '16');
INSERT INTO `dir_distrito` VALUES (1474, 'RAMON CASTILLA', '01', '04', '16');
INSERT INTO `dir_distrito` VALUES (1475, 'PEBAS', '02', '04', '16');
INSERT INTO `dir_distrito` VALUES (1476, 'YAVARI', '03', '04', '16');
INSERT INTO `dir_distrito` VALUES (1477, 'SAN PABLO', '04', '04', '16');
INSERT INTO `dir_distrito` VALUES (1478, 'REQUENA', '01', '05', '16');
INSERT INTO `dir_distrito` VALUES (1479, 'ALTO TAPICHE', '02', '05', '16');
INSERT INTO `dir_distrito` VALUES (1480, 'CAPELO', '03', '05', '16');
INSERT INTO `dir_distrito` VALUES (1481, 'EMILIO SAN MARTIN', '04', '05', '16');
INSERT INTO `dir_distrito` VALUES (1482, 'MAQUIA', '05', '05', '16');
INSERT INTO `dir_distrito` VALUES (1483, 'PUINAHUA', '06', '05', '16');
INSERT INTO `dir_distrito` VALUES (1484, 'SAQUENA', '07', '05', '16');
INSERT INTO `dir_distrito` VALUES (1485, 'SOPLIN', '08', '05', '16');
INSERT INTO `dir_distrito` VALUES (1486, 'TAPICHE', '09', '05', '16');
INSERT INTO `dir_distrito` VALUES (1487, 'JENARO HERRERA', '10', '05', '16');
INSERT INTO `dir_distrito` VALUES (1488, 'YAQUERANA', '11', '05', '16');
INSERT INTO `dir_distrito` VALUES (1489, 'CONTAMANA', '01', '06', '16');
INSERT INTO `dir_distrito` VALUES (1490, 'INAHUAYA', '02', '06', '16');
INSERT INTO `dir_distrito` VALUES (1491, 'PADRE MARQUEZ', '03', '06', '16');
INSERT INTO `dir_distrito` VALUES (1492, 'PAMPA HERMOSA', '04', '06', '16');
INSERT INTO `dir_distrito` VALUES (1493, 'SARAYACU', '05', '06', '16');
INSERT INTO `dir_distrito` VALUES (1494, 'VARGAS GUERRA', '06', '06', '16');
INSERT INTO `dir_distrito` VALUES (1495, 'BARRANCA', '01', '07', '16');
INSERT INTO `dir_distrito` VALUES (1496, 'CAHUAPANAS', '02', '07', '16');
INSERT INTO `dir_distrito` VALUES (1497, 'MANSERICHE', '03', '07', '16');
INSERT INTO `dir_distrito` VALUES (1498, 'MORONA', '04', '07', '16');
INSERT INTO `dir_distrito` VALUES (1499, 'PASTAZA', '05', '07', '16');
INSERT INTO `dir_distrito` VALUES (1500, 'ANDOAS', '06', '07', '16');
INSERT INTO `dir_distrito` VALUES (1501, 'PUTUMAYO', '01', '08', '16');
INSERT INTO `dir_distrito` VALUES (1502, 'ROSA PANDURO', '02', '08', '16');
INSERT INTO `dir_distrito` VALUES (1503, 'TENIENTE MANUEL CLAVERO', '03', '08', '16');
INSERT INTO `dir_distrito` VALUES (1504, 'YAGUAS', '04', '08', '16');
INSERT INTO `dir_distrito` VALUES (1505, 'TAMBOPATA', '01', '01', '17');
INSERT INTO `dir_distrito` VALUES (1506, 'INAMBARI', '02', '01', '17');
INSERT INTO `dir_distrito` VALUES (1507, 'LAS PIEDRAS', '03', '01', '17');
INSERT INTO `dir_distrito` VALUES (1508, 'LABERINTO', '04', '01', '17');
INSERT INTO `dir_distrito` VALUES (1509, 'MANU', '01', '02', '17');
INSERT INTO `dir_distrito` VALUES (1510, 'FITZCARRALD', '02', '02', '17');
INSERT INTO `dir_distrito` VALUES (1511, 'MADRE DE DIOS', '03', '02', '17');
INSERT INTO `dir_distrito` VALUES (1512, 'HUEPETUHE', '04', '02', '17');
INSERT INTO `dir_distrito` VALUES (1513, 'IÑAPARI', '01', '03', '17');
INSERT INTO `dir_distrito` VALUES (1514, 'IBERIA', '02', '03', '17');
INSERT INTO `dir_distrito` VALUES (1515, 'TAHUAMANU', '03', '03', '17');
INSERT INTO `dir_distrito` VALUES (1516, 'MOQUEGUA', '01', '01', '18');
INSERT INTO `dir_distrito` VALUES (1517, 'CARUMAS', '02', '01', '18');
INSERT INTO `dir_distrito` VALUES (1518, 'CUCHUMBAYA', '03', '01', '18');
INSERT INTO `dir_distrito` VALUES (1519, 'SAMEGUA', '04', '01', '18');
INSERT INTO `dir_distrito` VALUES (1520, 'SAN CRISTOBAL', '05', '01', '18');
INSERT INTO `dir_distrito` VALUES (1521, 'TORATA', '06', '01', '18');
INSERT INTO `dir_distrito` VALUES (1522, 'OMATE', '01', '02', '18');
INSERT INTO `dir_distrito` VALUES (1523, 'CHOJATA', '02', '02', '18');
INSERT INTO `dir_distrito` VALUES (1524, 'COALAQUE', '03', '02', '18');
INSERT INTO `dir_distrito` VALUES (1525, 'ICHUÑA', '04', '02', '18');
INSERT INTO `dir_distrito` VALUES (1526, 'LA CAPILLA', '05', '02', '18');
INSERT INTO `dir_distrito` VALUES (1527, 'LLOQUE', '06', '02', '18');
INSERT INTO `dir_distrito` VALUES (1528, 'MATALAQUE', '07', '02', '18');
INSERT INTO `dir_distrito` VALUES (1529, 'PUQUINA', '08', '02', '18');
INSERT INTO `dir_distrito` VALUES (1530, 'QUINISTAQUILLAS', '09', '02', '18');
INSERT INTO `dir_distrito` VALUES (1531, 'UBINAS', '10', '02', '18');
INSERT INTO `dir_distrito` VALUES (1532, 'YUNGA', '11', '02', '18');
INSERT INTO `dir_distrito` VALUES (1533, 'ILO', '01', '03', '18');
INSERT INTO `dir_distrito` VALUES (1534, 'EL ALGARROBAL', '02', '03', '18');
INSERT INTO `dir_distrito` VALUES (1535, 'PACOCHA', '03', '03', '18');
INSERT INTO `dir_distrito` VALUES (1536, 'CHAUPIMARCA', '01', '01', '19');
INSERT INTO `dir_distrito` VALUES (1537, 'HUACHON', '02', '01', '19');
INSERT INTO `dir_distrito` VALUES (1538, 'HUARIACA', '03', '01', '19');
INSERT INTO `dir_distrito` VALUES (1539, 'HUAYLLAY', '04', '01', '19');
INSERT INTO `dir_distrito` VALUES (1540, 'NINACACA', '05', '01', '19');
INSERT INTO `dir_distrito` VALUES (1541, 'PALLANCHACRA', '06', '01', '19');
INSERT INTO `dir_distrito` VALUES (1542, 'PAUCARTAMBO', '07', '01', '19');
INSERT INTO `dir_distrito` VALUES (1543, 'SAN FRANCISCO DE ASIS DE YARUSYACAN', '08', '01', '19');
INSERT INTO `dir_distrito` VALUES (1544, 'SIMON BOLIVAR', '09', '01', '19');
INSERT INTO `dir_distrito` VALUES (1545, 'TICLACAYAN', '10', '01', '19');
INSERT INTO `dir_distrito` VALUES (1546, 'TINYAHUARCO', '11', '01', '19');
INSERT INTO `dir_distrito` VALUES (1547, 'VICCO', '12', '01', '19');
INSERT INTO `dir_distrito` VALUES (1548, 'YANACANCHA', '13', '01', '19');
INSERT INTO `dir_distrito` VALUES (1549, 'YANAHUANCA', '01', '02', '19');
INSERT INTO `dir_distrito` VALUES (1550, 'CHACAYAN', '02', '02', '19');
INSERT INTO `dir_distrito` VALUES (1551, 'GOYLLARISQUIZGA', '03', '02', '19');
INSERT INTO `dir_distrito` VALUES (1552, 'PAUCAR', '04', '02', '19');
INSERT INTO `dir_distrito` VALUES (1553, 'SAN PEDRO DE PILLAO', '05', '02', '19');
INSERT INTO `dir_distrito` VALUES (1554, 'SANTA ANA DE TUSI', '06', '02', '19');
INSERT INTO `dir_distrito` VALUES (1555, 'TAPUC', '07', '02', '19');
INSERT INTO `dir_distrito` VALUES (1556, 'VILCABAMBA', '08', '02', '19');
INSERT INTO `dir_distrito` VALUES (1557, 'OXAPAMPA', '01', '03', '19');
INSERT INTO `dir_distrito` VALUES (1558, 'CHONTABAMBA', '02', '03', '19');
INSERT INTO `dir_distrito` VALUES (1559, 'HUANCABAMBA', '03', '03', '19');
INSERT INTO `dir_distrito` VALUES (1560, 'PALCAZU', '04', '03', '19');
INSERT INTO `dir_distrito` VALUES (1561, 'POZUZO', '05', '03', '19');
INSERT INTO `dir_distrito` VALUES (1562, 'PUERTO BERMUDEZ', '06', '03', '19');
INSERT INTO `dir_distrito` VALUES (1563, 'VILLA RICA', '07', '03', '19');
INSERT INTO `dir_distrito` VALUES (1564, 'CONSTITUCIÓN', '08', '03', '19');
INSERT INTO `dir_distrito` VALUES (1565, 'PIURA', '01', '01', '20');
INSERT INTO `dir_distrito` VALUES (1566, 'CASTILLA', '04', '01', '20');
INSERT INTO `dir_distrito` VALUES (1567, 'CATACAOS', '05', '01', '20');
INSERT INTO `dir_distrito` VALUES (1568, 'CURA MORI', '07', '01', '20');
INSERT INTO `dir_distrito` VALUES (1569, 'EL TALLAN', '08', '01', '20');
INSERT INTO `dir_distrito` VALUES (1570, 'LA ARENA', '09', '01', '20');
INSERT INTO `dir_distrito` VALUES (1571, 'LA UNION', '10', '01', '20');
INSERT INTO `dir_distrito` VALUES (1572, 'LAS LOMAS', '11', '01', '20');
INSERT INTO `dir_distrito` VALUES (1573, 'TAMBO GRANDE', '14', '01', '20');
INSERT INTO `dir_distrito` VALUES (1574, '26 DE OCTUBRE', '15', '01', '20');
INSERT INTO `dir_distrito` VALUES (1575, 'AYABACA', '01', '02', '20');
INSERT INTO `dir_distrito` VALUES (1576, 'FRIAS', '02', '02', '20');
INSERT INTO `dir_distrito` VALUES (1577, 'JILILI', '03', '02', '20');
INSERT INTO `dir_distrito` VALUES (1578, 'LAGUNAS', '04', '02', '20');
INSERT INTO `dir_distrito` VALUES (1579, 'MONTERO', '05', '02', '20');
INSERT INTO `dir_distrito` VALUES (1580, 'PACAIPAMPA', '06', '02', '20');
INSERT INTO `dir_distrito` VALUES (1581, 'PAIMAS', '07', '02', '20');
INSERT INTO `dir_distrito` VALUES (1582, 'SAPILLICA', '08', '02', '20');
INSERT INTO `dir_distrito` VALUES (1583, 'SICCHEZ', '09', '02', '20');
INSERT INTO `dir_distrito` VALUES (1584, 'SUYO', '10', '02', '20');
INSERT INTO `dir_distrito` VALUES (1585, 'HUANCABAMBA', '01', '03', '20');
INSERT INTO `dir_distrito` VALUES (1586, 'CANCHAQUE', '02', '03', '20');
INSERT INTO `dir_distrito` VALUES (1587, 'EL CARMEN DE LA FRONTERA', '03', '03', '20');
INSERT INTO `dir_distrito` VALUES (1588, 'HUARMACA', '04', '03', '20');
INSERT INTO `dir_distrito` VALUES (1589, 'LALAQUIZ', '05', '03', '20');
INSERT INTO `dir_distrito` VALUES (1590, 'SAN MIGUEL DE EL FAIQUE', '06', '03', '20');
INSERT INTO `dir_distrito` VALUES (1591, 'SONDOR', '07', '03', '20');
INSERT INTO `dir_distrito` VALUES (1592, 'SONDORILLO', '08', '03', '20');
INSERT INTO `dir_distrito` VALUES (1593, 'CHULUCANAS', '01', '04', '20');
INSERT INTO `dir_distrito` VALUES (1594, 'BUENOS AIRES', '02', '04', '20');
INSERT INTO `dir_distrito` VALUES (1595, 'CHALACO', '03', '04', '20');
INSERT INTO `dir_distrito` VALUES (1596, 'LA MATANZA', '04', '04', '20');
INSERT INTO `dir_distrito` VALUES (1597, 'MORROPON', '05', '04', '20');
INSERT INTO `dir_distrito` VALUES (1598, 'SALITRAL', '06', '04', '20');
INSERT INTO `dir_distrito` VALUES (1599, 'SAN JUAN DE BIGOTE', '07', '04', '20');
INSERT INTO `dir_distrito` VALUES (1600, 'SANTA CATALINA DE MOSSA', '08', '04', '20');
INSERT INTO `dir_distrito` VALUES (1601, 'SANTO DOMINGO', '09', '04', '20');
INSERT INTO `dir_distrito` VALUES (1602, 'YAMANGO', '10', '04', '20');
INSERT INTO `dir_distrito` VALUES (1603, 'PAITA', '01', '05', '20');
INSERT INTO `dir_distrito` VALUES (1604, 'AMOTAPE', '02', '05', '20');
INSERT INTO `dir_distrito` VALUES (1605, 'ARENAL', '03', '05', '20');
INSERT INTO `dir_distrito` VALUES (1606, 'COLAN', '04', '05', '20');
INSERT INTO `dir_distrito` VALUES (1607, 'LA HUACA', '05', '05', '20');
INSERT INTO `dir_distrito` VALUES (1608, 'TAMARINDO', '06', '05', '20');
INSERT INTO `dir_distrito` VALUES (1609, 'VICHAYAL', '07', '05', '20');
INSERT INTO `dir_distrito` VALUES (1610, 'SULLANA', '01', '06', '20');
INSERT INTO `dir_distrito` VALUES (1611, 'BELLAVISTA', '02', '06', '20');
INSERT INTO `dir_distrito` VALUES (1612, 'IGNACIO ESCUDERO', '03', '06', '20');
INSERT INTO `dir_distrito` VALUES (1613, 'LANCONES', '04', '06', '20');
INSERT INTO `dir_distrito` VALUES (1614, 'MARCAVELICA', '05', '06', '20');
INSERT INTO `dir_distrito` VALUES (1615, 'MIGUEL CHECA', '06', '06', '20');
INSERT INTO `dir_distrito` VALUES (1616, 'QUERECOTILLO', '07', '06', '20');
INSERT INTO `dir_distrito` VALUES (1617, 'SALITRAL', '08', '06', '20');
INSERT INTO `dir_distrito` VALUES (1618, 'PARIÑAS', '01', '07', '20');
INSERT INTO `dir_distrito` VALUES (1619, 'EL ALTO', '02', '07', '20');
INSERT INTO `dir_distrito` VALUES (1620, 'LA BREA', '03', '07', '20');
INSERT INTO `dir_distrito` VALUES (1621, 'LOBITOS', '04', '07', '20');
INSERT INTO `dir_distrito` VALUES (1622, 'LOS ORGANOS', '05', '07', '20');
INSERT INTO `dir_distrito` VALUES (1623, 'MANCORA', '06', '07', '20');
INSERT INTO `dir_distrito` VALUES (1624, 'SECHURA', '01', '08', '20');
INSERT INTO `dir_distrito` VALUES (1625, 'BELLAVISTA DE LA UNION', '02', '08', '20');
INSERT INTO `dir_distrito` VALUES (1626, 'BERNAL', '03', '08', '20');
INSERT INTO `dir_distrito` VALUES (1627, 'CRISTO NOS VALGA', '04', '08', '20');
INSERT INTO `dir_distrito` VALUES (1628, 'VICE', '05', '08', '20');
INSERT INTO `dir_distrito` VALUES (1629, 'RINCONADA LLICUAR', '06', '08', '20');
INSERT INTO `dir_distrito` VALUES (1630, 'PUNO', '01', '01', '21');
INSERT INTO `dir_distrito` VALUES (1631, 'ACORA', '02', '01', '21');
INSERT INTO `dir_distrito` VALUES (1632, 'AMANTANI', '03', '01', '21');
INSERT INTO `dir_distrito` VALUES (1633, 'ATUNCOLLA', '04', '01', '21');
INSERT INTO `dir_distrito` VALUES (1634, 'CAPACHICA', '05', '01', '21');
INSERT INTO `dir_distrito` VALUES (1635, 'CHUCUITO', '06', '01', '21');
INSERT INTO `dir_distrito` VALUES (1636, 'COATA', '07', '01', '21');
INSERT INTO `dir_distrito` VALUES (1637, 'HUATA', '08', '01', '21');
INSERT INTO `dir_distrito` VALUES (1638, 'MAÑAZO', '09', '01', '21');
INSERT INTO `dir_distrito` VALUES (1639, 'PAUCARCOLLA', '10', '01', '21');
INSERT INTO `dir_distrito` VALUES (1640, 'PICHACANI', '11', '01', '21');
INSERT INTO `dir_distrito` VALUES (1641, 'PLATERIA', '12', '01', '21');
INSERT INTO `dir_distrito` VALUES (1642, 'SAN ANTONIO', '13', '01', '21');
INSERT INTO `dir_distrito` VALUES (1643, 'TIQUILLACA', '14', '01', '21');
INSERT INTO `dir_distrito` VALUES (1644, 'VILQUE', '15', '01', '21');
INSERT INTO `dir_distrito` VALUES (1645, 'AZANGARO', '01', '02', '21');
INSERT INTO `dir_distrito` VALUES (1646, 'ACHAYA', '02', '02', '21');
INSERT INTO `dir_distrito` VALUES (1647, 'ARAPA', '03', '02', '21');
INSERT INTO `dir_distrito` VALUES (1648, 'ASILLO', '04', '02', '21');
INSERT INTO `dir_distrito` VALUES (1649, 'CAMINACA', '05', '02', '21');
INSERT INTO `dir_distrito` VALUES (1650, 'CHUPA', '06', '02', '21');
INSERT INTO `dir_distrito` VALUES (1651, 'JOSE DOMINGO CHOQUEHUANCA', '07', '02', '21');
INSERT INTO `dir_distrito` VALUES (1652, 'MUÑANI', '08', '02', '21');
INSERT INTO `dir_distrito` VALUES (1653, 'POTONI', '09', '02', '21');
INSERT INTO `dir_distrito` VALUES (1654, 'SAMAN', '10', '02', '21');
INSERT INTO `dir_distrito` VALUES (1655, 'SAN ANTON', '11', '02', '21');
INSERT INTO `dir_distrito` VALUES (1656, 'SAN JOSE', '12', '02', '21');
INSERT INTO `dir_distrito` VALUES (1657, 'SAN JUAN DE SALINAS', '13', '02', '21');
INSERT INTO `dir_distrito` VALUES (1658, 'SANTIAGO DE PUPUJA', '14', '02', '21');
INSERT INTO `dir_distrito` VALUES (1659, 'TIRAPATA', '15', '02', '21');
INSERT INTO `dir_distrito` VALUES (1660, 'MACUSANI', '01', '03', '21');
INSERT INTO `dir_distrito` VALUES (1661, 'AJOYANI', '02', '03', '21');
INSERT INTO `dir_distrito` VALUES (1662, 'AYAPATA', '03', '03', '21');
INSERT INTO `dir_distrito` VALUES (1663, 'COASA', '04', '03', '21');
INSERT INTO `dir_distrito` VALUES (1664, 'CORANI', '05', '03', '21');
INSERT INTO `dir_distrito` VALUES (1665, 'CRUCERO', '06', '03', '21');
INSERT INTO `dir_distrito` VALUES (1666, 'ITUATA', '07', '03', '21');
INSERT INTO `dir_distrito` VALUES (1667, 'OLLACHEA', '08', '03', '21');
INSERT INTO `dir_distrito` VALUES (1668, 'SAN GABAN', '09', '03', '21');
INSERT INTO `dir_distrito` VALUES (1669, 'USICAYOS', '10', '03', '21');
INSERT INTO `dir_distrito` VALUES (1670, 'JULI', '01', '04', '21');
INSERT INTO `dir_distrito` VALUES (1671, 'DESAGUADERO', '02', '04', '21');
INSERT INTO `dir_distrito` VALUES (1672, 'HUACULLANI', '03', '04', '21');
INSERT INTO `dir_distrito` VALUES (1673, 'KELLUYO', '04', '04', '21');
INSERT INTO `dir_distrito` VALUES (1674, 'PISACOMA', '05', '04', '21');
INSERT INTO `dir_distrito` VALUES (1675, 'POMATA', '06', '04', '21');
INSERT INTO `dir_distrito` VALUES (1676, 'ZEPITA', '07', '04', '21');
INSERT INTO `dir_distrito` VALUES (1677, 'ILAVE', '01', '05', '21');
INSERT INTO `dir_distrito` VALUES (1678, 'CAPAZO', '02', '05', '21');
INSERT INTO `dir_distrito` VALUES (1679, 'PILCUYO', '03', '05', '21');
INSERT INTO `dir_distrito` VALUES (1680, 'SANTA ROSA', '04', '05', '21');
INSERT INTO `dir_distrito` VALUES (1681, 'CONDURIRI', '05', '05', '21');
INSERT INTO `dir_distrito` VALUES (1682, 'HUANCANE', '01', '06', '21');
INSERT INTO `dir_distrito` VALUES (1683, 'COJATA', '02', '06', '21');
INSERT INTO `dir_distrito` VALUES (1684, 'HUATASANI', '03', '06', '21');
INSERT INTO `dir_distrito` VALUES (1685, 'INCHUPALLA', '04', '06', '21');
INSERT INTO `dir_distrito` VALUES (1686, 'PUSI', '05', '06', '21');
INSERT INTO `dir_distrito` VALUES (1687, 'ROSASPATA', '06', '06', '21');
INSERT INTO `dir_distrito` VALUES (1688, 'TARACO', '07', '06', '21');
INSERT INTO `dir_distrito` VALUES (1689, 'VILQUE CHICO', '08', '06', '21');
INSERT INTO `dir_distrito` VALUES (1690, 'LAMPA', '01', '07', '21');
INSERT INTO `dir_distrito` VALUES (1691, 'CABANILLA', '02', '07', '21');
INSERT INTO `dir_distrito` VALUES (1692, 'CALAPUJA', '03', '07', '21');
INSERT INTO `dir_distrito` VALUES (1693, 'NICASIO', '04', '07', '21');
INSERT INTO `dir_distrito` VALUES (1694, 'OCUVIRI', '05', '07', '21');
INSERT INTO `dir_distrito` VALUES (1695, 'PALCA', '06', '07', '21');
INSERT INTO `dir_distrito` VALUES (1696, 'PARATIA', '07', '07', '21');
INSERT INTO `dir_distrito` VALUES (1697, 'PUCARA', '08', '07', '21');
INSERT INTO `dir_distrito` VALUES (1698, 'SANTA LUCIA', '09', '07', '21');
INSERT INTO `dir_distrito` VALUES (1699, 'VILAVILA', '10', '07', '21');
INSERT INTO `dir_distrito` VALUES (1700, 'AYAVIRI', '01', '08', '21');
INSERT INTO `dir_distrito` VALUES (1701, 'ANTAUTA', '02', '08', '21');
INSERT INTO `dir_distrito` VALUES (1702, 'CUPI', '03', '08', '21');
INSERT INTO `dir_distrito` VALUES (1703, 'LLALLI', '04', '08', '21');
INSERT INTO `dir_distrito` VALUES (1704, 'MACARI', '05', '08', '21');
INSERT INTO `dir_distrito` VALUES (1705, 'NUÑOA', '06', '08', '21');
INSERT INTO `dir_distrito` VALUES (1706, 'ORURILLO', '07', '08', '21');
INSERT INTO `dir_distrito` VALUES (1707, 'SANTA ROSA', '08', '08', '21');
INSERT INTO `dir_distrito` VALUES (1708, 'UMACHIRI', '09', '08', '21');
INSERT INTO `dir_distrito` VALUES (1709, 'MOHO', '01', '09', '21');
INSERT INTO `dir_distrito` VALUES (1710, 'CONIMA', '02', '09', '21');
INSERT INTO `dir_distrito` VALUES (1711, 'HUAYRAPATA', '03', '09', '21');
INSERT INTO `dir_distrito` VALUES (1712, 'TILALI', '04', '09', '21');
INSERT INTO `dir_distrito` VALUES (1713, 'PUTINA', '01', '10', '21');
INSERT INTO `dir_distrito` VALUES (1714, 'ANANEA', '02', '10', '21');
INSERT INTO `dir_distrito` VALUES (1715, 'PEDRO VILCA APAZA', '03', '10', '21');
INSERT INTO `dir_distrito` VALUES (1716, 'QUILCAPUNCU', '04', '10', '21');
INSERT INTO `dir_distrito` VALUES (1717, 'SINA', '05', '10', '21');
INSERT INTO `dir_distrito` VALUES (1718, 'JULIACA', '01', '11', '21');
INSERT INTO `dir_distrito` VALUES (1719, 'CABANA', '02', '11', '21');
INSERT INTO `dir_distrito` VALUES (1720, 'CABANILLAS', '03', '11', '21');
INSERT INTO `dir_distrito` VALUES (1721, 'CARACOTO', '04', '11', '21');
INSERT INTO `dir_distrito` VALUES (1722, 'SAN MIGUEL', '05', '11', '21');
INSERT INTO `dir_distrito` VALUES (1723, 'SANDIA', '01', '12', '21');
INSERT INTO `dir_distrito` VALUES (1724, 'CUYOCUYO', '02', '12', '21');
INSERT INTO `dir_distrito` VALUES (1725, 'LIMBANI', '03', '12', '21');
INSERT INTO `dir_distrito` VALUES (1726, 'PATAMBUCO', '04', '12', '21');
INSERT INTO `dir_distrito` VALUES (1727, 'PHARA', '05', '12', '21');
INSERT INTO `dir_distrito` VALUES (1728, 'QUIACA', '06', '12', '21');
INSERT INTO `dir_distrito` VALUES (1729, 'SAN JUAN DEL ORO', '07', '12', '21');
INSERT INTO `dir_distrito` VALUES (1730, 'YANAHUAYA', '08', '12', '21');
INSERT INTO `dir_distrito` VALUES (1731, 'ALTO INAMBARI', '09', '12', '21');
INSERT INTO `dir_distrito` VALUES (1732, 'SAN PEDRO DE PUTINA PUNCO', '10', '12', '21');
INSERT INTO `dir_distrito` VALUES (1733, 'YUNGUYO', '01', '13', '21');
INSERT INTO `dir_distrito` VALUES (1734, 'ANAPIA', '02', '13', '21');
INSERT INTO `dir_distrito` VALUES (1735, 'COPANI', '03', '13', '21');
INSERT INTO `dir_distrito` VALUES (1736, 'CUTURAPI', '04', '13', '21');
INSERT INTO `dir_distrito` VALUES (1737, 'OLLARAYA', '05', '13', '21');
INSERT INTO `dir_distrito` VALUES (1738, 'TINICACHI', '06', '13', '21');
INSERT INTO `dir_distrito` VALUES (1739, 'UNICACHI', '07', '13', '21');
INSERT INTO `dir_distrito` VALUES (1740, 'MOYOBAMBA', '01', '01', '22');
INSERT INTO `dir_distrito` VALUES (1741, 'CALZADA', '02', '01', '22');
INSERT INTO `dir_distrito` VALUES (1742, 'HABANA', '03', '01', '22');
INSERT INTO `dir_distrito` VALUES (1743, 'JEPELACIO', '04', '01', '22');
INSERT INTO `dir_distrito` VALUES (1744, 'SORITOR', '05', '01', '22');
INSERT INTO `dir_distrito` VALUES (1745, 'YANTALO', '06', '01', '22');
INSERT INTO `dir_distrito` VALUES (1746, 'BELLAVISTA', '01', '02', '22');
INSERT INTO `dir_distrito` VALUES (1747, 'ALTO BIAVO', '02', '02', '22');
INSERT INTO `dir_distrito` VALUES (1748, 'BAJO BIAVO', '03', '02', '22');
INSERT INTO `dir_distrito` VALUES (1749, 'HUALLAGA', '04', '02', '22');
INSERT INTO `dir_distrito` VALUES (1750, 'SAN PABLO', '05', '02', '22');
INSERT INTO `dir_distrito` VALUES (1751, 'SAN RAFAEL', '06', '02', '22');
INSERT INTO `dir_distrito` VALUES (1752, 'SAN JOSE DE SISA', '01', '03', '22');
INSERT INTO `dir_distrito` VALUES (1753, 'AGUA BLANCA', '02', '03', '22');
INSERT INTO `dir_distrito` VALUES (1754, 'SAN MARTIN', '03', '03', '22');
INSERT INTO `dir_distrito` VALUES (1755, 'SANTA ROSA', '04', '03', '22');
INSERT INTO `dir_distrito` VALUES (1756, 'SHATOJA', '05', '03', '22');
INSERT INTO `dir_distrito` VALUES (1757, 'SAPOSOA', '01', '04', '22');
INSERT INTO `dir_distrito` VALUES (1758, 'ALTO SAPOSOA', '02', '04', '22');
INSERT INTO `dir_distrito` VALUES (1759, 'EL ESLABON', '03', '04', '22');
INSERT INTO `dir_distrito` VALUES (1760, 'PISCOYACU', '04', '04', '22');
INSERT INTO `dir_distrito` VALUES (1761, 'SACANCHE', '05', '04', '22');
INSERT INTO `dir_distrito` VALUES (1762, 'TINGO DE SAPOSOA', '06', '04', '22');
INSERT INTO `dir_distrito` VALUES (1763, 'LAMAS', '01', '05', '22');
INSERT INTO `dir_distrito` VALUES (1764, 'ALONSO DE ALVARADO', '02', '05', '22');
INSERT INTO `dir_distrito` VALUES (1765, 'BARRANQUITA', '03', '05', '22');
INSERT INTO `dir_distrito` VALUES (1766, 'CAYNARACHI', '04', '05', '22');
INSERT INTO `dir_distrito` VALUES (1767, 'CUÑUMBUQUI', '05', '05', '22');
INSERT INTO `dir_distrito` VALUES (1768, 'PINTO RECODO', '06', '05', '22');
INSERT INTO `dir_distrito` VALUES (1769, 'RUMISAPA', '07', '05', '22');
INSERT INTO `dir_distrito` VALUES (1770, 'SAN ROQUE DE CUMBAZA', '08', '05', '22');
INSERT INTO `dir_distrito` VALUES (1771, 'SHANAO', '09', '05', '22');
INSERT INTO `dir_distrito` VALUES (1772, 'TABALOSOS', '10', '05', '22');
INSERT INTO `dir_distrito` VALUES (1773, 'ZAPATERO', '11', '05', '22');
INSERT INTO `dir_distrito` VALUES (1774, 'JUANJUI', '01', '06', '22');
INSERT INTO `dir_distrito` VALUES (1775, 'CAMPANILLA', '02', '06', '22');
INSERT INTO `dir_distrito` VALUES (1776, 'HUICUNGO', '03', '06', '22');
INSERT INTO `dir_distrito` VALUES (1777, 'PACHIZA', '04', '06', '22');
INSERT INTO `dir_distrito` VALUES (1778, 'PAJARILLO', '05', '06', '22');
INSERT INTO `dir_distrito` VALUES (1779, 'PICOTA', '01', '07', '22');
INSERT INTO `dir_distrito` VALUES (1780, 'BUENOS AIRES', '02', '07', '22');
INSERT INTO `dir_distrito` VALUES (1781, 'CASPISAPA', '03', '07', '22');
INSERT INTO `dir_distrito` VALUES (1782, 'PILLUANA', '04', '07', '22');
INSERT INTO `dir_distrito` VALUES (1783, 'PUCACACA', '05', '07', '22');
INSERT INTO `dir_distrito` VALUES (1784, 'SAN CRISTOBAL', '06', '07', '22');
INSERT INTO `dir_distrito` VALUES (1785, 'SAN HILARION', '07', '07', '22');
INSERT INTO `dir_distrito` VALUES (1786, 'SHAMBOYACU', '08', '07', '22');
INSERT INTO `dir_distrito` VALUES (1787, 'TINGO DE PONASA', '09', '07', '22');
INSERT INTO `dir_distrito` VALUES (1788, 'TRES UNIDOS', '10', '07', '22');
INSERT INTO `dir_distrito` VALUES (1789, 'RIOJA', '01', '08', '22');
INSERT INTO `dir_distrito` VALUES (1790, 'AWAJUN', '02', '08', '22');
INSERT INTO `dir_distrito` VALUES (1791, 'ELIAS SOPLIN VARGAS', '03', '08', '22');
INSERT INTO `dir_distrito` VALUES (1792, 'NUEVA CAJAMARCA', '04', '08', '22');
INSERT INTO `dir_distrito` VALUES (1793, 'PARDO MIGUEL', '05', '08', '22');
INSERT INTO `dir_distrito` VALUES (1794, 'POSIC', '06', '08', '22');
INSERT INTO `dir_distrito` VALUES (1795, 'SAN FERNANDO', '07', '08', '22');
INSERT INTO `dir_distrito` VALUES (1796, 'YORONGOS', '08', '08', '22');
INSERT INTO `dir_distrito` VALUES (1797, 'YURACYACU', '09', '08', '22');
INSERT INTO `dir_distrito` VALUES (1798, 'TARAPOTO', '01', '09', '22');
INSERT INTO `dir_distrito` VALUES (1799, 'ALBERTO LEVEAU', '02', '09', '22');
INSERT INTO `dir_distrito` VALUES (1800, 'CACATACHI', '03', '09', '22');
INSERT INTO `dir_distrito` VALUES (1801, 'CHAZUTA', '04', '09', '22');
INSERT INTO `dir_distrito` VALUES (1802, 'CHIPURANA', '05', '09', '22');
INSERT INTO `dir_distrito` VALUES (1803, 'EL PORVENIR', '06', '09', '22');
INSERT INTO `dir_distrito` VALUES (1804, 'HUIMBAYOC', '07', '09', '22');
INSERT INTO `dir_distrito` VALUES (1805, 'JUAN GUERRA', '08', '09', '22');
INSERT INTO `dir_distrito` VALUES (1806, 'LA BANDA DE SHILCAYO', '09', '09', '22');
INSERT INTO `dir_distrito` VALUES (1807, 'MORALES', '10', '09', '22');
INSERT INTO `dir_distrito` VALUES (1808, 'PAPAPLAYA', '11', '09', '22');
INSERT INTO `dir_distrito` VALUES (1809, 'SAN ANTONIO', '12', '09', '22');
INSERT INTO `dir_distrito` VALUES (1810, 'SAUCE', '13', '09', '22');
INSERT INTO `dir_distrito` VALUES (1811, 'SHAPAJA', '14', '09', '22');
INSERT INTO `dir_distrito` VALUES (1812, 'TOCACHE', '01', '10', '22');
INSERT INTO `dir_distrito` VALUES (1813, 'NUEVO PROGRESO', '02', '10', '22');
INSERT INTO `dir_distrito` VALUES (1814, 'POLVORA', '03', '10', '22');
INSERT INTO `dir_distrito` VALUES (1815, 'SHUNTE', '04', '10', '22');
INSERT INTO `dir_distrito` VALUES (1816, 'UCHIZA', '05', '10', '22');
INSERT INTO `dir_distrito` VALUES (1817, 'TACNA', '01', '01', '23');
INSERT INTO `dir_distrito` VALUES (1818, 'ALTO DE LA ALIANZA', '02', '01', '23');
INSERT INTO `dir_distrito` VALUES (1819, 'CALANA', '03', '01', '23');
INSERT INTO `dir_distrito` VALUES (1820, 'CIUDAD NUEVA', '04', '01', '23');
INSERT INTO `dir_distrito` VALUES (1821, 'INCLAN', '05', '01', '23');
INSERT INTO `dir_distrito` VALUES (1822, 'PACHIA', '06', '01', '23');
INSERT INTO `dir_distrito` VALUES (1823, 'PALCA', '07', '01', '23');
INSERT INTO `dir_distrito` VALUES (1824, 'POCOLLAY', '08', '01', '23');
INSERT INTO `dir_distrito` VALUES (1825, 'SAMA', '09', '01', '23');
INSERT INTO `dir_distrito` VALUES (1826, 'CORONEL GREGORIO ALBARRACIN LANCHIPA', '10', '01', '23');
INSERT INTO `dir_distrito` VALUES (1827, 'LA YARADA-LOS PALOS', '11', '01', '23');
INSERT INTO `dir_distrito` VALUES (1828, 'CANDARAVE', '01', '02', '23');
INSERT INTO `dir_distrito` VALUES (1829, 'CAIRANI', '02', '02', '23');
INSERT INTO `dir_distrito` VALUES (1830, 'CAMILACA', '03', '02', '23');
INSERT INTO `dir_distrito` VALUES (1831, 'CURIBAYA', '04', '02', '23');
INSERT INTO `dir_distrito` VALUES (1832, 'HUANUARA', '05', '02', '23');
INSERT INTO `dir_distrito` VALUES (1833, 'QUILAHUANI', '06', '02', '23');
INSERT INTO `dir_distrito` VALUES (1834, 'LOCUMBA', '01', '03', '23');
INSERT INTO `dir_distrito` VALUES (1835, 'ILABAYA', '02', '03', '23');
INSERT INTO `dir_distrito` VALUES (1836, 'ITE', '03', '03', '23');
INSERT INTO `dir_distrito` VALUES (1837, 'TARATA', '01', '04', '23');
INSERT INTO `dir_distrito` VALUES (1838, 'HEROES ALBARRACIN', '02', '04', '23');
INSERT INTO `dir_distrito` VALUES (1839, 'ESTIQUE', '03', '04', '23');
INSERT INTO `dir_distrito` VALUES (1840, 'ESTIQUE-PAMPA', '04', '04', '23');
INSERT INTO `dir_distrito` VALUES (1841, 'SITAJARA', '05', '04', '23');
INSERT INTO `dir_distrito` VALUES (1842, 'SUSAPAYA', '06', '04', '23');
INSERT INTO `dir_distrito` VALUES (1843, 'TARUCACHI', '07', '04', '23');
INSERT INTO `dir_distrito` VALUES (1844, 'TICACO', '08', '04', '23');
INSERT INTO `dir_distrito` VALUES (1845, 'TUMBES', '01', '01', '24');
INSERT INTO `dir_distrito` VALUES (1846, 'CORRALES', '02', '01', '24');
INSERT INTO `dir_distrito` VALUES (1847, 'LA CRUZ', '03', '01', '24');
INSERT INTO `dir_distrito` VALUES (1848, 'PAMPAS DE HOSPITAL', '04', '01', '24');
INSERT INTO `dir_distrito` VALUES (1849, 'SAN JACINTO', '05', '01', '24');
INSERT INTO `dir_distrito` VALUES (1850, 'SAN JUAN DE LA VIRGEN', '06', '01', '24');
INSERT INTO `dir_distrito` VALUES (1851, 'ZORRITOS', '01', '02', '24');
INSERT INTO `dir_distrito` VALUES (1852, 'CASITAS', '02', '02', '24');
INSERT INTO `dir_distrito` VALUES (1853, 'CANOAS DE PUNTA SAL', '03', '02', '24');
INSERT INTO `dir_distrito` VALUES (1854, 'ZARUMILLA', '01', '03', '24');
INSERT INTO `dir_distrito` VALUES (1855, 'AGUAS VERDES', '02', '03', '24');
INSERT INTO `dir_distrito` VALUES (1856, 'MATAPALO', '03', '03', '24');
INSERT INTO `dir_distrito` VALUES (1857, 'PAPAYAL', '04', '03', '24');
INSERT INTO `dir_distrito` VALUES (1858, 'CALLERIA', '01', '01', '25');
INSERT INTO `dir_distrito` VALUES (1859, 'CAMPOVERDE', '02', '01', '25');
INSERT INTO `dir_distrito` VALUES (1860, 'IPARIA', '03', '01', '25');
INSERT INTO `dir_distrito` VALUES (1861, 'MASISEA', '04', '01', '25');
INSERT INTO `dir_distrito` VALUES (1862, 'YARINACOCHA', '05', '01', '25');
INSERT INTO `dir_distrito` VALUES (1863, 'NUEVA REQUENA', '06', '01', '25');
INSERT INTO `dir_distrito` VALUES (1864, 'MANANTAY', '07', '01', '25');
INSERT INTO `dir_distrito` VALUES (1865, 'RAYMONDI', '01', '02', '25');
INSERT INTO `dir_distrito` VALUES (1866, 'SEPAHUA', '02', '02', '25');
INSERT INTO `dir_distrito` VALUES (1867, 'TAHUANIA', '03', '02', '25');
INSERT INTO `dir_distrito` VALUES (1868, 'YURUA', '04', '02', '25');
INSERT INTO `dir_distrito` VALUES (1869, 'PADRE ABAD', '01', '03', '25');
INSERT INTO `dir_distrito` VALUES (1870, 'IRAZOLA', '02', '03', '25');
INSERT INTO `dir_distrito` VALUES (1871, 'CURIMANA', '03', '03', '25');
INSERT INTO `dir_distrito` VALUES (1872, 'NESHUYA', '04', '03', '25');
INSERT INTO `dir_distrito` VALUES (1873, 'ALEXANDER VON HUMBOLDT', '05', '03', '25');
INSERT INTO `dir_distrito` VALUES (1874, 'PURUS', '01', '04', '25');

-- ----------------------------
-- Table structure for dir_provincia
-- ----------------------------
DROP TABLE IF EXISTS `dir_provincia`;
CREATE TABLE `dir_provincia`  (
  `pro_id` int(11) NOT NULL AUTO_INCREMENT,
  `pro_nombre` varchar(150) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `dep_codigo` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  `pro_cod` varchar(2) CHARACTER SET latin1 COLLATE latin1_spanish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`pro_id`) USING BTREE,
  INDEX `dep_codigo`(`dep_codigo`) USING BTREE,
  INDEX `pro_cod`(`pro_cod`) USING BTREE,
  CONSTRAINT `dir_provincia_ibfk_1` FOREIGN KEY (`dep_codigo`) REFERENCES `dir_departamento` (`dep_cod`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 196 CHARACTER SET = latin1 COLLATE = latin1_spanish_ci ROW_FORMAT = COMPACT;

-- ----------------------------
-- Records of dir_provincia
-- ----------------------------
INSERT INTO `dir_provincia` VALUES (1, 'CHACHAPOYAS', '01', '01');
INSERT INTO `dir_provincia` VALUES (2, 'RODRIGUEZ DE MENDOZA', '01', '06');
INSERT INTO `dir_provincia` VALUES (3, 'CONDORCANQUI', '01', '04');
INSERT INTO `dir_provincia` VALUES (4, 'BAGUA', '01', '02');
INSERT INTO `dir_provincia` VALUES (5, 'UTCUBAMBA', '01', '07');
INSERT INTO `dir_provincia` VALUES (6, 'LUYA', '01', '05');
INSERT INTO `dir_provincia` VALUES (7, 'BONGARA', '01', '03');
INSERT INTO `dir_provincia` VALUES (8, 'HUARMEY', '02', '11');
INSERT INTO `dir_provincia` VALUES (9, 'POMABAMBA', '02', '16');
INSERT INTO `dir_provincia` VALUES (10, 'ASUNCION', '02', '04');
INSERT INTO `dir_provincia` VALUES (11, 'CORONGO', '02', '09');
INSERT INTO `dir_provincia` VALUES (12, 'OCROS', '02', '14');
INSERT INTO `dir_provincia` VALUES (13, 'SIHUAS', '02', '19');
INSERT INTO `dir_provincia` VALUES (14, 'AIJA', '02', '02');
INSERT INTO `dir_provincia` VALUES (15, 'CARLOS FERMIN FITZCA', '02', '07');
INSERT INTO `dir_provincia` VALUES (16, 'HUAYLAS', '02', '12');
INSERT INTO `dir_provincia` VALUES (17, 'RECUAY', '02', '17');
INSERT INTO `dir_provincia` VALUES (18, 'BOLOGNESI', '02', '05');
INSERT INTO `dir_provincia` VALUES (19, 'HUARI', '02', '10');
INSERT INTO `dir_provincia` VALUES (20, 'PALLASCA', '02', '15');
INSERT INTO `dir_provincia` VALUES (21, 'YUNGAY', '02', '20');
INSERT INTO `dir_provincia` VALUES (22, 'ANTONIO RAYMONDI', '02', '03');
INSERT INTO `dir_provincia` VALUES (23, 'CASMA', '02', '08');
INSERT INTO `dir_provincia` VALUES (24, 'MARISCAL LUZURIAGA', '02', '13');
INSERT INTO `dir_provincia` VALUES (25, 'SANTA', '02', '18');
INSERT INTO `dir_provincia` VALUES (26, 'HUARAZ', '02', '01');
INSERT INTO `dir_provincia` VALUES (27, 'CARHUAZ', '02', '06');
INSERT INTO `dir_provincia` VALUES (28, 'ABANCAY', '03', '01');
INSERT INTO `dir_provincia` VALUES (29, 'CHINCHEROS', '03', '06');
INSERT INTO `dir_provincia` VALUES (30, 'AYMARAES', '03', '04');
INSERT INTO `dir_provincia` VALUES (31, 'ANDAHUAYLAS', '03', '02');
INSERT INTO `dir_provincia` VALUES (32, 'GRAU', '03', '07');
INSERT INTO `dir_provincia` VALUES (33, 'COTABAMBAS', '03', '05');
INSERT INTO `dir_provincia` VALUES (34, 'ANTABAMBA', '03', '03');
INSERT INTO `dir_provincia` VALUES (35, 'CASTILLA', '04', '04');
INSERT INTO `dir_provincia` VALUES (36, 'CAMANA', '04', '02');
INSERT INTO `dir_provincia` VALUES (37, 'ISLAY', '04', '07');
INSERT INTO `dir_provincia` VALUES (38, 'CAYLLOMA', '04', '05');
INSERT INTO `dir_provincia` VALUES (39, 'CARAVELI', '04', '03');
INSERT INTO `dir_provincia` VALUES (40, 'LA UNION', '04', '08');
INSERT INTO `dir_provincia` VALUES (41, 'AREQUIPA', '04', '01');
INSERT INTO `dir_provincia` VALUES (42, 'CONDESUYOS', '04', '06');
INSERT INTO `dir_provincia` VALUES (43, 'PAUCAR DEL SARA SARA', '05', '08');
INSERT INTO `dir_provincia` VALUES (44, 'HUAMANGA', '05', '01');
INSERT INTO `dir_provincia` VALUES (45, 'LUCANAS', '05', '06');
INSERT INTO `dir_provincia` VALUES (46, 'VILCAS HUAMAN', '05', '11');
INSERT INTO `dir_provincia` VALUES (47, 'HUANTA', '05', '04');
INSERT INTO `dir_provincia` VALUES (48, 'SUCRE', '05', '09');
INSERT INTO `dir_provincia` VALUES (49, 'CANGALLO', '05', '02');
INSERT INTO `dir_provincia` VALUES (50, 'PARINACOCHAS', '05', '07');
INSERT INTO `dir_provincia` VALUES (51, 'LA MAR', '05', '05');
INSERT INTO `dir_provincia` VALUES (52, 'VICTOR FAJARDO', '05', '10');
INSERT INTO `dir_provincia` VALUES (53, 'HUANCA SANCOS', '05', '03');
INSERT INTO `dir_provincia` VALUES (54, 'CAJABAMBA', '06', '02');
INSERT INTO `dir_provincia` VALUES (55, 'HUALGAYOC', '06', '07');
INSERT INTO `dir_provincia` VALUES (56, 'SAN PABLO', '06', '12');
INSERT INTO `dir_provincia` VALUES (57, 'CONTUMAZA', '06', '05');
INSERT INTO `dir_provincia` VALUES (58, 'SAN MARCOS', '06', '10');
INSERT INTO `dir_provincia` VALUES (59, 'CELENDIN', '06', '03');
INSERT INTO `dir_provincia` VALUES (60, 'JAEN', '06', '08');
INSERT INTO `dir_provincia` VALUES (61, 'SANTA CRUZ', '06', '13');
INSERT INTO `dir_provincia` VALUES (62, 'CAJAMARCA', '06', '01');
INSERT INTO `dir_provincia` VALUES (63, 'CUTERVO', '06', '06');
INSERT INTO `dir_provincia` VALUES (64, 'SAN MIGUEL', '06', '11');
INSERT INTO `dir_provincia` VALUES (65, 'CHOTA', '06', '04');
INSERT INTO `dir_provincia` VALUES (66, 'SAN IGNACIO', '06', '09');
INSERT INTO `dir_provincia` VALUES (67, 'CALLAO', '07', '01');
INSERT INTO `dir_provincia` VALUES (68, 'ANTA', '08', '03');
INSERT INTO `dir_provincia` VALUES (69, 'ESPINAR', '08', '08');
INSERT INTO `dir_provincia` VALUES (70, 'URUBAMBA', '08', '13');
INSERT INTO `dir_provincia` VALUES (71, 'CUSCO', '08', '01');
INSERT INTO `dir_provincia` VALUES (72, 'CANCHIS', '08', '06');
INSERT INTO `dir_provincia` VALUES (73, 'PAUCARTAMBO', '08', '11');
INSERT INTO `dir_provincia` VALUES (74, 'CALCA', '08', '04');
INSERT INTO `dir_provincia` VALUES (75, 'LA CONVENCION', '08', '09');
INSERT INTO `dir_provincia` VALUES (76, 'ACOMAYO', '08', '02');
INSERT INTO `dir_provincia` VALUES (77, 'CHUMBIVILCAS', '08', '07');
INSERT INTO `dir_provincia` VALUES (78, 'QUISPICANCHI', '08', '12');
INSERT INTO `dir_provincia` VALUES (79, 'CANAS', '08', '05');
INSERT INTO `dir_provincia` VALUES (80, 'PARURO', '08', '10');
INSERT INTO `dir_provincia` VALUES (81, 'ACOBAMBA', '09', '02');
INSERT INTO `dir_provincia` VALUES (82, 'TAYACAJA', '09', '07');
INSERT INTO `dir_provincia` VALUES (83, 'CHURCAMPA', '09', '05');
INSERT INTO `dir_provincia` VALUES (84, 'ANGARAES', '09', '03');
INSERT INTO `dir_provincia` VALUES (85, 'HUANCAVELICA', '09', '01');
INSERT INTO `dir_provincia` VALUES (86, 'HUAYTARA', '09', '06');
INSERT INTO `dir_provincia` VALUES (87, 'CASTROVIRREYNA', '09', '04');
INSERT INTO `dir_provincia` VALUES (88, 'HUAMALIES', '10', '05');
INSERT INTO `dir_provincia` VALUES (89, 'LAURICOCHA', '10', '10');
INSERT INTO `dir_provincia` VALUES (90, 'DOS DE MAYO', '10', '03');
INSERT INTO `dir_provincia` VALUES (91, 'PACHITEA', '10', '08');
INSERT INTO `dir_provincia` VALUES (92, 'HUANUCO', '10', '01');
INSERT INTO `dir_provincia` VALUES (93, 'LEONCIO PRADO', '10', '06');
INSERT INTO `dir_provincia` VALUES (94, 'YAROWILCA', '10', '11');
INSERT INTO `dir_provincia` VALUES (95, 'HUACAYBAMBA', '10', '04');
INSERT INTO `dir_provincia` VALUES (96, 'PUERTO INCA', '10', '09');
INSERT INTO `dir_provincia` VALUES (97, 'AMBO', '10', '02');
INSERT INTO `dir_provincia` VALUES (98, 'MARAÑON', '10', '07');
INSERT INTO `dir_provincia` VALUES (99, 'PALPA', '11', '04');
INSERT INTO `dir_provincia` VALUES (100, 'CHINCHA', '11', '02');
INSERT INTO `dir_provincia` VALUES (101, 'PISCO', '11', '05');
INSERT INTO `dir_provincia` VALUES (102, 'NAZCA', '11', '03');
INSERT INTO `dir_provincia` VALUES (103, 'ICA', '11', '01');
INSERT INTO `dir_provincia` VALUES (104, 'JAUJA', '12', '04');
INSERT INTO `dir_provincia` VALUES (105, 'CHUPACA', '12', '09');
INSERT INTO `dir_provincia` VALUES (106, 'CONCEPCION', '12', '02');
INSERT INTO `dir_provincia` VALUES (107, 'TARMA', '12', '07');
INSERT INTO `dir_provincia` VALUES (108, 'JUNIN', '12', '05');
INSERT INTO `dir_provincia` VALUES (109, 'CHANCHAMAYO', '12', '03');
INSERT INTO `dir_provincia` VALUES (110, 'YAULI', '12', '08');
INSERT INTO `dir_provincia` VALUES (111, 'HUANCAYO', '12', '01');
INSERT INTO `dir_provincia` VALUES (112, 'SATIPO', '12', '06');
INSERT INTO `dir_provincia` VALUES (113, 'ASCOPE', '13', '02');
INSERT INTO `dir_provincia` VALUES (114, 'PACASMAYO', '13', '07');
INSERT INTO `dir_provincia` VALUES (115, 'VIRU', '13', '12');
INSERT INTO `dir_provincia` VALUES (116, 'JULCAN', '13', '05');
INSERT INTO `dir_provincia` VALUES (117, 'SANTIAGO DE CHUCO', '13', '10');
INSERT INTO `dir_provincia` VALUES (118, 'BOLIVAR', '13', '03');
INSERT INTO `dir_provincia` VALUES (119, 'PATAZ', '13', '08');
INSERT INTO `dir_provincia` VALUES (120, 'TRUJILLO', '13', '01');
INSERT INTO `dir_provincia` VALUES (121, 'OTUZCO', '13', '06');
INSERT INTO `dir_provincia` VALUES (122, 'GRAN CHIMU', '13', '11');
INSERT INTO `dir_provincia` VALUES (123, 'CHEPEN', '13', '04');
INSERT INTO `dir_provincia` VALUES (124, 'SANCHEZ CARRION', '13', '09');
INSERT INTO `dir_provincia` VALUES (125, 'LAMBAYEQUE', '14', '03');
INSERT INTO `dir_provincia` VALUES (126, 'CHICLAYO', '14', '01');
INSERT INTO `dir_provincia` VALUES (127, 'FERREÑAFE', '14', '02');
INSERT INTO `dir_provincia` VALUES (128, 'BARRANCA', '15', '02');
INSERT INTO `dir_provincia` VALUES (129, 'HUAROCHIRI', '15', '07');
INSERT INTO `dir_provincia` VALUES (130, 'CAÑETE', '15', '05');
INSERT INTO `dir_provincia` VALUES (131, 'YAUYOS', '15', '10');
INSERT INTO `dir_provincia` VALUES (132, 'CAJATAMBO', '15', '03');
INSERT INTO `dir_provincia` VALUES (133, 'HUAURA', '15', '08');
INSERT INTO `dir_provincia` VALUES (134, 'LIMA', '15', '01');
INSERT INTO `dir_provincia` VALUES (135, 'HUARAL', '15', '06');
INSERT INTO `dir_provincia` VALUES (136, 'CANTA', '15', '04');
INSERT INTO `dir_provincia` VALUES (137, 'OYON', '15', '09');
INSERT INTO `dir_provincia` VALUES (138, 'ALTO AMAZONAS', '16', '02');
INSERT INTO `dir_provincia` VALUES (139, 'DATEM DEL MARAÑON', '16', '07');
INSERT INTO `dir_provincia` VALUES (140, 'REQUENA', '16', '05');
INSERT INTO `dir_provincia` VALUES (141, 'LORETO', '16', '03');
INSERT INTO `dir_provincia` VALUES (142, 'MAYNAS', '16', '01');
INSERT INTO `dir_provincia` VALUES (143, 'UCAYALI', '16', '06');
INSERT INTO `dir_provincia` VALUES (144, 'MARISCAL RAMON CASTILLA', '16', '04');
INSERT INTO `dir_provincia` VALUES (145, 'MANU', '17', '02');
INSERT INTO `dir_provincia` VALUES (146, 'TAHUAMANU', '17', '03');
INSERT INTO `dir_provincia` VALUES (147, 'TAMBOPATA', '17', '01');
INSERT INTO `dir_provincia` VALUES (148, 'GENERAL SANCHEZ CERR', '18', '02');
INSERT INTO `dir_provincia` VALUES (149, 'ILO', '18', '03');
INSERT INTO `dir_provincia` VALUES (150, 'MARISCAL NIETO', '18', '01');
INSERT INTO `dir_provincia` VALUES (151, 'PASCO', '19', '01');
INSERT INTO `dir_provincia` VALUES (152, 'DANIEL ALCIDES CARRI', '19', '02');
INSERT INTO `dir_provincia` VALUES (153, 'OXAPAMPA', '19', '03');
INSERT INTO `dir_provincia` VALUES (154, 'HUANCABAMBA', '20', '03');
INSERT INTO `dir_provincia` VALUES (155, 'SECHURA', '20', '08');
INSERT INTO `dir_provincia` VALUES (156, 'PIURA', '20', '01');
INSERT INTO `dir_provincia` VALUES (157, 'SULLANA', '20', '06');
INSERT INTO `dir_provincia` VALUES (158, 'MORROPON', '20', '04');
INSERT INTO `dir_provincia` VALUES (159, 'AYABACA', '20', '02');
INSERT INTO `dir_provincia` VALUES (160, 'TALARA', '20', '07');
INSERT INTO `dir_provincia` VALUES (161, 'PAITA', '20', '05');
INSERT INTO `dir_provincia` VALUES (162, 'EL COLLAO', '21', '05');
INSERT INTO `dir_provincia` VALUES (163, 'SAN ANTONIO DE PUTIN', '21', '10');
INSERT INTO `dir_provincia` VALUES (164, 'CARABAYA', '21', '03');
INSERT INTO `dir_provincia` VALUES (165, 'MELGAR', '21', '08');
INSERT INTO `dir_provincia` VALUES (166, 'YUNGUYO', '21', '13');
INSERT INTO `dir_provincia` VALUES (167, 'PUNO', '21', '01');
INSERT INTO `dir_provincia` VALUES (168, 'HUANCANE', '21', '06');
INSERT INTO `dir_provincia` VALUES (169, 'SAN ROMAN', '21', '11');
INSERT INTO `dir_provincia` VALUES (170, 'CHUCUITO', '21', '04');
INSERT INTO `dir_provincia` VALUES (171, 'MOHO', '21', '09');
INSERT INTO `dir_provincia` VALUES (172, 'AZANGARO', '21', '02');
INSERT INTO `dir_provincia` VALUES (173, 'LAMPA', '21', '07');
INSERT INTO `dir_provincia` VALUES (174, 'SANDIA', '21', '12');
INSERT INTO `dir_provincia` VALUES (175, 'HUALLAGA', '22', '04');
INSERT INTO `dir_provincia` VALUES (176, 'SAN MARTIN', '22', '09');
INSERT INTO `dir_provincia` VALUES (177, 'BELLAVISTA', '22', '02');
INSERT INTO `dir_provincia` VALUES (178, 'PICOTA', '22', '07');
INSERT INTO `dir_provincia` VALUES (179, 'LAMAS', '22', '05');
INSERT INTO `dir_provincia` VALUES (180, 'TOCACHE', '22', '10');
INSERT INTO `dir_provincia` VALUES (181, 'EL DORADO', '22', '03');
INSERT INTO `dir_provincia` VALUES (182, 'RIOJA', '22', '08');
INSERT INTO `dir_provincia` VALUES (183, 'MOYOBAMBA', '22', '01');
INSERT INTO `dir_provincia` VALUES (184, 'MARISCAL CACERES', '22', '06');
INSERT INTO `dir_provincia` VALUES (185, 'TARATA', '23', '04');
INSERT INTO `dir_provincia` VALUES (186, 'CANDARAVE', '23', '02');
INSERT INTO `dir_provincia` VALUES (187, 'JORGE BASADRE', '23', '03');
INSERT INTO `dir_provincia` VALUES (188, 'TACNA', '23', '01');
INSERT INTO `dir_provincia` VALUES (189, 'ZARUMILLA', '24', '03');
INSERT INTO `dir_provincia` VALUES (190, 'TUMBES', '24', '01');
INSERT INTO `dir_provincia` VALUES (191, 'CONTRALMIRANTE VILLA', '24', '02');
INSERT INTO `dir_provincia` VALUES (192, 'ATALAYA', '25', '02');
INSERT INTO `dir_provincia` VALUES (193, 'PADRE ABAD', '25', '03');
INSERT INTO `dir_provincia` VALUES (194, 'CORONEL PORTILLO', '25', '01');
INSERT INTO `dir_provincia` VALUES (195, 'PURUS', '25', '04');

-- ----------------------------
-- Table structure for elemento_acopio
-- ----------------------------
DROP TABLE IF EXISTS `elemento_acopio`;
CREATE TABLE `elemento_acopio`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of elemento_acopio
-- ----------------------------
INSERT INTO `elemento_acopio` VALUES (1, 'TECHO', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (2, 'PUERTA', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (3, 'REJAS/CERCO', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (4, 'SEGUROS', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (5, 'RAMPA/BASE', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (6, 'PAMPA/BASE', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (7, 'BANDEJAS', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (8, 'ROTULACION', NULL, 1);
INSERT INTO `elemento_acopio` VALUES (9, 'SEÑALETICA/LETREROS', NULL, 1);

-- ----------------------------
-- Table structure for empleadores
-- ----------------------------
DROP TABLE IF EXISTS `empleadores`;
CREATE TABLE `empleadores`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of empleadores
-- ----------------------------
INSERT INTO `empleadores` VALUES (1, 'Personal Propio', 1);
INSERT INTO `empleadores` VALUES (2, 'Contratista', 1);
INSERT INTO `empleadores` VALUES (3, 'Cliente', 1);

-- ----------------------------
-- Table structure for empleados
-- ----------------------------
DROP TABLE IF EXISTS `empleados`;
CREATE TABLE `empleados`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dni` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nombre_completo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'activo',
  `operacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `fecha_nacimiento` date NULL DEFAULT NULL,
  `edad` int(11) NULL DEFAULT NULL,
  `sexo` enum('masculino','femenino','otro') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `grupo_sanguineo` enum('A+','A-','B+','B-','AB+','AB-','O+','O-') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `estado_civil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `numero_dependientes` int(11) NULL DEFAULT 0,
  `documento_estado_civil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `cargo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `jornada` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `asignacion_familiar` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '0',
  `tipo_contrato` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `fecha_fin_contrato` date NULL DEFAULT NULL,
  `anios_servicio` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `pensiones` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `personal_confianza` varchar(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT '0',
  `sanciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `motivo_cese` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `observaciones_cese` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `grado_instruccion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `institucion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `colegiatura_registro` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `profesion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `situacion_salud_dx` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `enfermedades_trabajador` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `atencion_salud` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `centro_salud_adscrito` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `condicion_vivienda` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `material_vivienda` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `habitaciones_vivienda` int(11) NULL DEFAULT NULL,
  `dormitorios` int(11) NULL DEFAULT NULL,
  `ambientes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `servicios` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `overol` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `polo_casaca` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `zapato` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `lugar_nacimiento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `direccion_actual` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `departamento` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `provincia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `distrito` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `referencia` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `ubicacion_google_maps` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `correo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `contacto_emergencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `contacto_parentesco` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `parentesco` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `sede` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `empleador` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `celular` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `anios_experencia` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `anios_cargo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `pdf_document` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `dni`(`dni`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of empleados
-- ----------------------------
INSERT INTO `empleados` VALUES (6, '72314107', 'YURI MARTIN MARROQUIN MEJIA', 'activo', NULL, '2000-04-01', 24, 'masculino', 'A+', 'Soltero', 0, NULL, 'ADMINISTRADOR', '14x7', 'Si', 'Indeterminado', '2024-09-13', '2024-09-13', '0', 'ONP', 'Si', NULL, 'FALTA GRAVE', NULL, '1', NULL, NULL, NULL, NULL, NULL, 'ESSALUD', NULL, NULL, 'LADRILLO', NULL, NULL, NULL, 'AGUA', NULL, 'S', '34', 'Pasco', NULL, '01', NULL, NULL, NULL, NULL, 'yurim16@hotmail.com', NULL, NULL, NULL, '2024-09-11 18:21:19', '2024-09-11 18:01:28', 'Minsur', 'Raura', 'Personal Propio', '213421', NULL, NULL, 'pdfs/UpebGHUESUtVsSyp7ftxTB07FjTNg076lAX0VUm8.pdf', 'images/2ufHvV7hHopZTnoWInI9bmCiw4xxzOBfEU9mXjEk.png');

-- ----------------------------
-- Table structure for empresa
-- ----------------------------
DROP TABLE IF EXISTS `empresa`;
CREATE TABLE `empresa`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of empresa
-- ----------------------------
INSERT INTO `empresa` VALUES (1, 'Minsur', 1);
INSERT INTO `empresa` VALUES (2, 'Buenaventura', 1);
INSERT INTO `empresa` VALUES (3, 'Universidad Continental', 1);

-- ----------------------------
-- Table structure for empresas
-- ----------------------------
DROP TABLE IF EXISTS `empresas`;
CREATE TABLE `empresas`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo_grupo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `razon_social_grupo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `direccion_grupo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `codigo_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `ruc_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `razon_social_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `direccion_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `correo_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `condicion_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `dni_empresa` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `nombres_empresa` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `codigo_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `denominacion_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `tipo_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `direccion_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `distrito_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `provincia_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `departamento_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `ubigeo_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `norte_planta` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `sur_planta` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `zona_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `actividad_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `sector_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `dni_planta` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `nombres_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `cargo_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `correo_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `telefono_planta` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `iga_planta` enum('si','no') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `intitucion_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `fecha_aprobacion_planta` date NULL DEFAULT NULL,
  `resolucion_planta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `codigo_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `denominacion_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `tipo_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `dni_area` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `responsable_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `cargo_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `correo_area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `telefono_area` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of empresas
-- ----------------------------
INSERT INTO `empresas` VALUES (1, NULL, 'prueba', 'prueba', NULL, 'prueba', 'prueba', 'prueba', 'prueba', 'contratista', 'prueba', 'prueba', NULL, 'prueba', 'prueba', 'prueba', 'prueba', 'prueba', 'prueba', 'prueba', 'vprueba', 'prueba', 'prueba', 'prueba', 'prueba', NULL, NULL, NULL, NULL, NULL, 'si', 'prueba', '2024-09-19', 'prueba', NULL, 'prueba', 'prueba', '12312312', NULL, '12', 'prueba', 'prueba', '2024-09-18 00:42:18', '2024-09-18 00:42:18');

-- ----------------------------
-- Table structure for estado_residuo
-- ----------------------------
DROP TABLE IF EXISTS `estado_residuo`;
CREATE TABLE `estado_residuo`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of estado_residuo
-- ----------------------------
INSERT INTO `estado_residuo` VALUES (1, 'SOLIDO', NULL, 1);
INSERT INTO `estado_residuo` VALUES (2, 'SEMISOLIDO', NULL, 1);
INSERT INTO `estado_residuo` VALUES (3, 'LIQUIDO', NULL, 1);
INSERT INTO `estado_residuo` VALUES (4, 'GAS', NULL, 1);

-- ----------------------------
-- Table structure for material
-- ----------------------------
DROP TABLE IF EXISTS `material`;
CREATE TABLE `material`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of material
-- ----------------------------
INSERT INTO `material` VALUES (1, 'MADERA', NULL, 1);
INSERT INTO `material` VALUES (2, 'METALICO', NULL, 1);
INSERT INTO `material` VALUES (3, 'PLASTICO', NULL, 1);

-- ----------------------------
-- Table structure for medida
-- ----------------------------
DROP TABLE IF EXISTS `medida`;
CREATE TABLE `medida`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `abreviatura` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of medida
-- ----------------------------
INSERT INTO `medida` VALUES (1, 'Sin Medida', 'SM', 1);
INSERT INTO `medida` VALUES (2, 'Unidad(Und)', 'Und', 1);
INSERT INTO `medida` VALUES (3, 'Toneladas', 'Ton', 1);
INSERT INTO `medida` VALUES (4, 'Galones', 'Gl', 1);
INSERT INTO `medida` VALUES (5, 'Kilogramos', 'Kg', 1);
INSERT INTO `medida` VALUES (6, 'Metros Cubicos', 'm³', 1);

-- ----------------------------
-- Table structure for motivos_cese
-- ----------------------------
DROP TABLE IF EXISTS `motivos_cese`;
CREATE TABLE `motivos_cese`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of motivos_cese
-- ----------------------------
INSERT INTO `motivos_cese` VALUES (1, 'FALTA GRAVE', 1);
INSERT INTO `motivos_cese` VALUES (2, 'RENUNCIA VOLUNTARIA ', 1);
INSERT INTO `motivos_cese` VALUES (3, 'TÉRMINO DE CONTRATO', 1);
INSERT INTO `motivos_cese` VALUES (4, 'NO CUMPLE CON EL PERFIL ', 1);
INSERT INTO `motivos_cese` VALUES (5, 'NINGUNO - NO APLICA ', 1);

-- ----------------------------
-- Table structure for nivel_formacion
-- ----------------------------
DROP TABLE IF EXISTS `nivel_formacion`;
CREATE TABLE `nivel_formacion`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nivel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of nivel_formacion
-- ----------------------------
INSERT INTO `nivel_formacion` VALUES (1, 'SECUNDARIA COMPLETA ', 1);
INSERT INTO `nivel_formacion` VALUES (2, 'TECNICO INCOMPLETA', 1);
INSERT INTO `nivel_formacion` VALUES (3, 'TECNICO COMPLETA', 1);
INSERT INTO `nivel_formacion` VALUES (4, 'UNIVERSITARIA INCOMPLETA', 1);
INSERT INTO `nivel_formacion` VALUES (5, 'UNIVERSITARIA COMPLETA', 1);
INSERT INTO `nivel_formacion` VALUES (6, 'MAESTRIA EN CURSO', 1);
INSERT INTO `nivel_formacion` VALUES (7, 'MAGISTER ', 1);
INSERT INTO `nivel_formacion` VALUES (8, 'DOCTORADO EN CURSO', 1);
INSERT INTO `nivel_formacion` VALUES (9, 'DOCTORADO ', 1);
INSERT INTO `nivel_formacion` VALUES (10, 'OTROS', 1);

-- ----------------------------
-- Table structure for peligrosidad_residuos
-- ----------------------------
DROP TABLE IF EXISTS `peligrosidad_residuos`;
CREATE TABLE `peligrosidad_residuos`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of peligrosidad_residuos
-- ----------------------------
INSERT INTO `peligrosidad_residuos` VALUES (1, 'NO PELIGROSOS', NULL, 1);
INSERT INTO `peligrosidad_residuos` VALUES (2, 'PELIGROSOS', NULL, 1);
INSERT INTO `peligrosidad_residuos` VALUES (3, 'REGIMEN ESPECIAL', NULL, 1);

-- ----------------------------
-- Table structure for punto_acopio_residuo
-- ----------------------------
DROP TABLE IF EXISTS `punto_acopio_residuo`;
CREATE TABLE `punto_acopio_residuo`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_punto_acopio` int(11) NULL DEFAULT NULL,
  `id_detalle_residuo` int(11) NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of punto_acopio_residuo
-- ----------------------------
INSERT INTO `punto_acopio_residuo` VALUES (4, 1, 4, '2024-09-04 12:40:45');
INSERT INTO `punto_acopio_residuo` VALUES (5, 1, 5, '2024-09-17 13:46:50');

-- ----------------------------
-- Table structure for puntos_acopio
-- ----------------------------
DROP TABLE IF EXISTS `puntos_acopio`;
CREATE TABLE `puntos_acopio`  (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `techo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `puerta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rejas_cerco` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `seguros` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rampa_base` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `bandejas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `panel_cartillas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `senalitica` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `nombre`(`nombre`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of puntos_acopio
-- ----------------------------
INSERT INTO `puntos_acopio` VALUES (1, 'prueba nuew', 'Prueba', 'Planta', 'Buen estado', 'Buen estado', 'Buen estado', 'Buen estado', 'Buen estado', 'Buen estado', 'Buen estado', 'Buen estado', '2024-09-04 11:30:57', NULL);

-- ----------------------------
-- Table structure for residuos
-- ----------------------------
DROP TABLE IF EXISTS `residuos`;
CREATE TABLE `residuos`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tipo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `por_peligrosidad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `por_valorizacion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `codigo_basilea` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sub_cod_basilea` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `um` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of residuos
-- ----------------------------
INSERT INTO `residuos` VALUES (2, 'PRUEBA', '3', 'NO PELIGROSOS', 'REAPROVECHABLES', 'SEMISOLIDO', 'A.4. RESIDUOS QUE PUEDEN CONTENER CONSTITUYENTES INORGÁNICOS U ORGÁNICOS', 'A-4060', '4', 'SSSS', '2024-09-04 14:16:41', NULL);

-- ----------------------------
-- Table structure for sedes
-- ----------------------------
DROP TABLE IF EXISTS `sedes`;
CREATE TABLE `sedes`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of sedes
-- ----------------------------
INSERT INTO `sedes` VALUES (1, 'Raura', 1);
INSERT INTO `sedes` VALUES (2, 'Uchucchacua', 1);
INSERT INTO `sedes` VALUES (3, 'Sede Huancayo', 1);
INSERT INTO `sedes` VALUES (4, 'Sede Lima', 1);
INSERT INTO `sedes` VALUES (5, 'Sede Cusco', 1);
INSERT INTO `sedes` VALUES (6, 'Sede Arequipa', 1);

-- ----------------------------
-- Table structure for servicios_basicos
-- ----------------------------
DROP TABLE IF EXISTS `servicios_basicos`;
CREATE TABLE `servicios_basicos`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of servicios_basicos
-- ----------------------------
INSERT INTO `servicios_basicos` VALUES (1, 'AGUA', 1);
INSERT INTO `servicios_basicos` VALUES (2, 'ALCANTARILLADO', 1);
INSERT INTO `servicios_basicos` VALUES (3, 'LUZ', 1);
INSERT INTO `servicios_basicos` VALUES (4, 'AGUA Y ALCANTARILLADO', 1);
INSERT INTO `servicios_basicos` VALUES (5, 'AGUA, ALCANTARILLADO Y LUZ', 1);
INSERT INTO `servicios_basicos` VALUES (8, 'AGUA Y LUZ', 1);
INSERT INTO `servicios_basicos` VALUES (9, 'NINGUNO', 1);

-- ----------------------------
-- Table structure for tallas_ropa
-- ----------------------------
DROP TABLE IF EXISTS `tallas_ropa`;
CREATE TABLE `tallas_ropa`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `talla` enum('S','M','L','XL','XXL') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tallas_ropa
-- ----------------------------
INSERT INTO `tallas_ropa` VALUES (1, 'S', 1);
INSERT INTO `tallas_ropa` VALUES (2, 'M', 1);
INSERT INTO `tallas_ropa` VALUES (3, 'L', 1);
INSERT INTO `tallas_ropa` VALUES (4, 'XL', 1);
INSERT INTO `tallas_ropa` VALUES (5, 'XXL', 1);

-- ----------------------------
-- Table structure for tallas_zapato
-- ----------------------------
DROP TABLE IF EXISTS `tallas_zapato`;
CREATE TABLE `tallas_zapato`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `talla` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 14 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tallas_zapato
-- ----------------------------
INSERT INTO `tallas_zapato` VALUES (1, '34', 1);
INSERT INTO `tallas_zapato` VALUES (2, '35', 1);
INSERT INTO `tallas_zapato` VALUES (3, '36', 1);
INSERT INTO `tallas_zapato` VALUES (4, '37', 1);
INSERT INTO `tallas_zapato` VALUES (5, '38', 1);
INSERT INTO `tallas_zapato` VALUES (6, '39', 1);
INSERT INTO `tallas_zapato` VALUES (7, '40', 1);
INSERT INTO `tallas_zapato` VALUES (8, '41', 1);
INSERT INTO `tallas_zapato` VALUES (9, '42', 1);
INSERT INTO `tallas_zapato` VALUES (10, '43', 1);
INSERT INTO `tallas_zapato` VALUES (11, '44', 1);
INSERT INTO `tallas_zapato` VALUES (12, '45', 1);
INSERT INTO `tallas_zapato` VALUES (13, '46', 1);

-- ----------------------------
-- Table structure for tipo_residuo
-- ----------------------------
DROP TABLE IF EXISTS `tipo_residuo`;
CREATE TABLE `tipo_residuo`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 12 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tipo_residuo
-- ----------------------------
INSERT INTO `tipo_residuo` VALUES (1, 'PELIGROSOS REPROVECHABLES', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (2, 'PELIGROSOS NO REPROVECHABLES', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (3, 'HOSPITALARIOS/BIOCONTAMINADOS', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (4, 'PAPEL/CARTON', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (5, 'METALES', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (6, 'PLASTICO', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (7, 'VIDRIO', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (8, 'ORGANICOS', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (9, 'NO REPROVECHABLES', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (10, 'RAEES', 1, NULL);
INSERT INTO `tipo_residuo` VALUES (11, 'NFU', 1, NULL);

-- ----------------------------
-- Table structure for tipo_sangre
-- ----------------------------
DROP TABLE IF EXISTS `tipo_sangre`;
CREATE TABLE `tipo_sangre`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of tipo_sangre
-- ----------------------------
INSERT INTO `tipo_sangre` VALUES (1, 'A+', 1);
INSERT INTO `tipo_sangre` VALUES (2, 'A-', 1);
INSERT INTO `tipo_sangre` VALUES (3, 'B+', 1);
INSERT INTO `tipo_sangre` VALUES (4, 'B-', 1);
INSERT INTO `tipo_sangre` VALUES (5, 'O+', 1);
INSERT INTO `tipo_sangre` VALUES (6, 'O-', 1);
INSERT INTO `tipo_sangre` VALUES (7, 'AB+', 1);
INSERT INTO `tipo_sangre` VALUES (8, 'AB-', 1);

-- ----------------------------
-- Table structure for usuario
-- ----------------------------
DROP TABLE IF EXISTS `usuario`;
CREATE TABLE `usuario`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `clave` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `nombre` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `estado` smallint(6) NULL DEFAULT 1,
  `rol` smallint(6) NULL DEFAULT NULL,
  `correo` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `celular` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = latin1 COLLATE = latin1_swedish_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of usuario
-- ----------------------------
INSERT INTO `usuario` VALUES (1, 'admin', '123', 'Prueba', 1, 1, 'prueba@gmail.com', '999999999');
INSERT INTO `usuario` VALUES (2, 'asesor', '123', 'Asesor', 1, 3, NULL, NULL);
INSERT INTO `usuario` VALUES (4, 'prueba', '123', 'Yuri', 1, 2, NULL, NULL);
INSERT INTO `usuario` VALUES (5, 'admin2', '123', 'Manuel', 1, 2, NULL, NULL);
INSERT INTO `usuario` VALUES (6, 'Asesor1', '1234', 'Asesor 1', 1, 3, NULL, NULL);
INSERT INTO `usuario` VALUES (7, 'prueba', '123', 'Yuri', 1, 3, 'yurim16@hotmail.com', '955980029');

-- ----------------------------
-- Table structure for valoracion_residuo
-- ----------------------------
DROP TABLE IF EXISTS `valoracion_residuo`;
CREATE TABLE `valoracion_residuo`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `estado` smallint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of valoracion_residuo
-- ----------------------------
INSERT INTO `valoracion_residuo` VALUES (1, 'REAPROVECHABLES', NULL, 1);
INSERT INTO `valoracion_residuo` VALUES (2, 'NO REAPROVECHABLES', NULL, 1);
INSERT INTO `valoracion_residuo` VALUES (3, 'RAEE', NULL, 1);
INSERT INTO `valoracion_residuo` VALUES (4, 'NFU', NULL, 1);

SET FOREIGN_KEY_CHECKS = 1;
