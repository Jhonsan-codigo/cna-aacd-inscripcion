-- Base de datos para el Sistema de Inscripción CNA - IESTP AACD
-- Creación de la base de datos
CREATE DATABASE IF NOT EXISTS `cna_aacd` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE `cna_aacd`;

-- Tabla de Departamentos
DROP TABLE IF EXISTS `distritos`;
DROP TABLE IF EXISTS `provincias`;
DROP TABLE IF EXISTS `departamentos`;

CREATE TABLE `departamentos` (
  `id_departamento` VARCHAR(2) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_departamento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Tabla de Provincias
CREATE TABLE `provincias` (
  `id_provincia` VARCHAR(4) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `id_departamento` VARCHAR(2) NOT NULL,
  PRIMARY KEY (`id_provincia`),
  KEY `fk_prov_dep` (`id_departamento`),
  CONSTRAINT `fk_prov_dep` FOREIGN KEY (`id_departamento`) REFERENCES `departamentos` (`id_departamento`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Tabla de Distritos
CREATE TABLE `distritos` (
  `id_distrito` VARCHAR(6) NOT NULL,
  `nombre` VARCHAR(100) NOT NULL,
  `id_provincia` VARCHAR(4) NOT NULL,
  `id_departamento` VARCHAR(2) NOT NULL,
  PRIMARY KEY (`id_distrito`),
  KEY `fk_dist_prov` (`id_provincia`),
  KEY `fk_dist_dep` (`id_departamento`),
  CONSTRAINT `fk_dist_prov` FOREIGN KEY (`id_provincia`) REFERENCES `provincias` (`id_provincia`) ON DELETE CASCADE,
  CONSTRAINT `fk_dist_dep` FOREIGN KEY (`id_departamento`) REFERENCES `departamentos` (`id_departamento`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Población de Departamentos del Perú
INSERT INTO `departamentos` (`id_departamento`, `nombre`) VALUES
('01', 'AMAZONAS'),
('02', 'ANCASH'),
('03', 'APURIMAC'),
('04', 'AREQUIPA'),
('05', 'AYACUCHO'),
('06', 'CAJAMARCA'),
('07', 'CALLAO'),
('08', 'CUSCO'),
('09', 'HUANCAVELICA'),
('10', 'HUANUCO'),
('11', 'ICA'),
('12', 'JUNIN'),
('13', 'LA LIBERTAD'),
('14', 'LAMBAYEQUE'),
('15', 'LIMA'),
('16', 'LORETO'),
('17', 'MADRE DE DIOS'),
('18', 'MOQUEGUA'),
('19', 'PASCO'),
('20', 'PIURA'),
('21', 'PUNO'),
('22', 'SAN MARTIN'),
('23', 'TACNA'),
('24', 'TUMBES'),
('25', 'UCAYALI');

-- Población de Provincias Clave (Énfasis en Junín 12, Lima 15 y Callao 07)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
-- Junín (12)
('1201', 'HUANCAYO', '12'),
('1202', 'CONCEPCION', '12'),
('1203', 'CHANCHAMAYO', '12'),
('1204', 'JAUJA', '12'),
('1205', 'JUNIN', '12'),
('1206', 'SATIPO', '12'),
('1207', 'TARMA', '12'),
('1208', 'YAULI', '12'),
('1209', 'CHUPACA', '12'),
-- Lima (15)
('1501', 'LIMA', '15'),
('1502', 'BARRANCA', '15'),
('1503', 'CAJATAMBO', '15'),
('1504', 'CANTA', '15'),
('1505', 'CAÑETE', '15'),
('1506', 'HUARAL', '15'),
('1507', 'HUAROCHIRI', '15'),
('1508', 'HUAURA', '15'),
('1509', 'OYON', '15'),
('1510', 'YAUYOS', '15'),
-- Callao (07)
('0701', 'CALLAO', '07'),
-- Huancavelica vecina (09)
('0901', 'HUANCAVELICA', '09'),
('0902', 'ACOBAMBA', '09'),
('0907', 'TAYACAJA', '09'),
-- Pasco vecina (19)
('1901', 'PASCO', '19'),
('1903', 'OXAPAMPA', '19');

-- Población de Distritos Clave (Asegurando Junín -> Huancayo -> San Agustín de Cajas)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
-- Junín -> Huancayo (1201)
('120101', 'HUANCAYO', '1201', '12'),
('120104', 'CARHUACALLANGA', '1201', '12'),
('120105', 'CHACAPAMPA', '1201', '12'),
('120106', 'CHICCHE', '1201', '12'),
('120107', 'CHILCA', '1201', '12'),
('120108', 'CHONGOS ALTO', '1201', '12'),
('120111', 'CHUPURO', '1201', '12'),
('120112', 'COLCA', '1201', '12'),
('120113', 'CULLHUAS', '1201', '12'),
('120114', 'EL TAMBO', '1201', '12'),
('120119', 'HUACRAPUQUIO', '1201', '12'),
('120120', 'HUALHUAS', '1201', '12'),
('120121', 'HUANCAN', '1201', '12'),
('120122', 'HUASICANCHA', '1201', '12'),
('120124', 'INGENIO', '1201', '12'),
('120125', 'PARIAHUANCA', '1201', '12'),
('120126', 'PILCOMAYO', '1201', '12'),
('120127', 'PUCARA', '1201', '12'),
('120128', 'QUICHUAY', '1201', '12'),
('120129', 'QUILCAS', '1201', '12'),
('120130', 'SAN AGUSTIN DE CAJAS', '1201', '12'),
('120132', 'SAN JERONIMO DE TUNAN', '1201', '12'),
('120133', 'SAÑO', '1201', '12'),
('120134', 'SAPALLANGA', '1201', '12'),
('120135', 'SICAYA', '1201', '12'),
('120136', 'SANTO DOMINGO DE ACOBAMBA', '1201', '12'),
('120137', 'VIQUES', '1201', '12'),
-- Junín -> Chupaca (1209)
('120901', 'CHUPACA', '1209', '12'),
('120902', 'AHUAC', '1209', '12'),
-- Junín -> Concepción (1202)
('120201', 'CONCEPCION', '1202', '12'),
('120217', 'ORCOTUNA', '1202', '12'),
-- Junín -> Jauja (1204)
('120401', 'JAUJA', '1204', '12'),
('120434', 'YAUYOS', '1204', '12'),
-- Lima -> Lima (1501)
('150101', 'LIMA', '1501', '15'),
('150103', 'ATE', '1501', '15'),
('150115', 'LA VICTORIA', '1501', '15'),
('150122', 'MIRAFLORES', '1501', '15'),
('150132', 'SAN JUAN DE LURIGANCHO', '1501', '15'),
('150141', 'SURCO', '1501', '15'),
-- Callao -> Callao (0701)
('070101', 'CALLAO', '0701', '07'),
('070102', 'BELLAVISTA', '0701', '07'),
('070106', 'VENTANILLA', '0701', '07');

-- Tabla de Postulantes CNA AACD
DROP TABLE IF EXISTS `postulantes_cna`;
CREATE TABLE `postulantes_cna` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `codigo` VARCHAR(30) NOT NULL UNIQUE,
  `proceso` VARCHAR(50) NOT NULL,
  `modalidad` VARCHAR(100) NOT NULL,
  `primera_opcion` VARCHAR(150) NOT NULL,
  `segunda_opcion` VARCHAR(150) DEFAULT NULL,
  `turno` VARCHAR(30) NOT NULL,
  `foto_ruta` VARCHAR(255) NOT NULL,
  `dni` VARCHAR(8) NOT NULL UNIQUE,
  `apellido_paterno` VARCHAR(100) NOT NULL,
  `apellido_materno` VARCHAR(100) NOT NULL,
  `nombres` VARCHAR(120) NOT NULL,
  `sexo` VARCHAR(20) NOT NULL,
  `correo` VARCHAR(150) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `estado_civil` VARCHAR(30) DEFAULT NULL,
  `discapacidad` VARCHAR(10) DEFAULT 'NO',
  `lengua_materna` VARCHAR(50) DEFAULT 'CASTELLANO',
  `trabaja` VARCHAR(10) DEFAULT 'NO',
  `ocupacion` VARCHAR(100) DEFAULT NULL,
  `fecha_nacimiento` DATE NOT NULL,
  `edad` INT NOT NULL,
  `nacionalidad` VARCHAR(50) DEFAULT 'PERUANA',
  `ubigeo_nacimiento` VARCHAR(6) DEFAULT NULL,
  `lugar_nacimiento` VARCHAR(200) DEFAULT NULL,
  `direccion` VARCHAR(255) NOT NULL,
  `referencia` VARCHAR(255) DEFAULT NULL,
  `ubigeo_domicilio` VARCHAR(6) NOT NULL,
  `ubigeo_colegio` VARCHAR(6) NOT NULL,
  `nombre_colegio` VARCHAR(200) NOT NULL,
  `anio_egreso` INT NOT NULL,
  `observaciones` TEXT DEFAULT NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
