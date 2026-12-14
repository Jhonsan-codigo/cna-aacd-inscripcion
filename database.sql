SET NAMES utf8mb4;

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
('12', 'JUNÍN'),
('13', 'LA LIBERTAD'),
('14', 'LAMBAYEQUE'),
('15', 'LIMA'),
('16', 'LORETO'),
('17', 'MADRE DE DIOS'),
('18', 'MOQUEGUA'),
('19', 'PASCO'),
('20', 'PIURA'),
('21', 'PUNO'),
('22', 'SAN MARTÍN'),
('23', 'TACNA'),
('24', 'TUMBES'),
('25', 'UCAYALI');

-- Población de Provincias
-- Junín (12)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
('1201', 'HUANCAYO', '12'),
('1202', 'CONCHI', '12'),
('1203', 'CHANCHAMAYO', '12'),
('1204', 'JAUJA', '12'),
('1205', 'JUNÍN', '12'),
('1206', 'SATIPO', '12'),
('1207', 'TARMA', '12'),
('1208', 'YAULI', '12'),
('1209', 'CHUPACA', '12');

-- Lima (15) - 43 distritos (150101 a 150143)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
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
('1511', 'FRESNO', '15'),
('1512', 'CALLA', '15'),
('1513', 'RIMA', '15'),
('1514', 'SANTA CRUZ', '15'),
('1515', 'APIMPAMAS', '15'),
('1516', 'COCHAMARCA', '15'),
('1517', 'AHTANO', '15'),
('1518', 'MUSGA', '15'),
('1519', 'NARRO', '15'),
('1520', 'SANTA EULALIA', '15'),
('1521', 'NORTE', '15'),
('1522', 'SURI', '15'),
('1523', 'SAN VICENTE', '15'),
('1524', 'LUNHUAS', '15'),
('1525', 'PARIA', '15'),
('1526', 'CHUPACA', '15'),
('1527', 'MANAN', '15'),
('1528', 'OYON', '15'),
('1529', 'YAUYOS', '15'),
('1530', 'FUNES', '15'),
('1531', 'SANTA INÉS', '15'),
('1532', 'SANTA ROSA', '15'),
('1533', 'SAN ANTONIO', '15'),
('1534', 'SAN JUAN', '15'),
('1535', 'SANTA MARÍA', '15'),
('1536', 'SANTA CATALINA', '15'),
('1537', 'SAN PEDRO', '15'),
('1538', 'SANTA CRUZ', '15'),
('1539', 'SANTA LUCIA', '15'),
('1540', 'SANTA MARÍA DEL SOCORRO', '15'),
('1541', 'SANTA ROSA DE VIÑAL', '15'),
('1542', 'SANTA TERESA', '15'),
('1543', 'SANTA ISABEL', '15');

-- Callao (07)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
('0701', 'CALLAO', '07');

-- Huancavelica vecina (09)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
('0901', 'HUANCAVELICA', '09'),
('0902', 'ACOBAMBA', '09'),
('0903', 'HMÑAR', '09'),
('0904', 'TUNA', '09'),
('0905', 'SANTA ANA', '09'),
('0906', 'CASA', '09'),
('0907', 'TAYACAJA', '09');

-- Pasco vecina (19)
INSERT INTO `provincias` (`id_provincia`, `nombre`, `id_departamento`) VALUES
('1901', 'PASCO', '19'),
('1902', 'CALCUTAR', '19'),
('1903', 'OXAPAMPA', '19');

-- Población de Distritos
-- Junín -> Huancayo (1201)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('120101', 'HUANCAYO', '1201', '12'),
('120102', 'MARAÑÓN', '1201', '12'),
('120103', 'VIÑOCO', '1201', '12'),
('120104', 'CARHUACALLANGA', '1201', '12'),
('120105', 'CHACAPAMPA', '1201', '12'),
('120106', 'CHICCHE', '1201', '12'),
('120107', 'CHILCA', '1201', '12'),
('120108', 'CHONGOS ALTO', '1201', '12'),
('120109', 'CHONGOS BAJO', '1201', '12'),
('120110', 'CURICACO', '1201', '12'),
('120111', 'CHUPURO', '1201', '12'),
('120112', 'COLCA', '1201', '12'),
('120113', 'CULLHUAS', '1201', '12'),
('120114', 'EL TAMBO', '1201', '12'),
('120115', 'ELÓI', '1201', '12'),
('120116', 'HUACAR', '1201', '12'),
('120117', 'HUACRAYPAMPA', '1201', '12'),
('120118', 'HUANCAN', '1201', '12'),
('120119', 'HUANCRAMUCO', '1201', '12'),
('120120', 'HUANDOÑAL', '1201', '12'),
('120121', 'HUANCAN', '1201', '12'),
('120122', 'HUASICANCHA', '1201', '12'),
('120123', 'INGENIO', '1201', '12'),
('120124', 'LA CAMARGA', '1201', '12'),
('120125', 'LARAOS', '1201', '12'),
('120126', 'LARAS', '1201', '12'),
('120127', 'LIMÓN', '1201', '12'),
('120128', 'MARCARÁ', '1201', '12'),
('120129', 'MIRAFLORES', '1201', '12'),
('120130', 'NAYO', '1201', '12'),
('120131', 'OCOYO', '1201', '12'),
('120132', 'PACCHAMARCA', '1201', '12'),
('120133', 'PARIAHUANCA', '1201', '12'),
('120134', 'PIOJO', '1201', '12'),
('120135', 'PUCARA', '1201', '12'),
('120136', 'QUEREZ', '1201', '12'),
('120137', 'RAÚL HENRÍQUEZ', '1201', '12'),
('120138', 'SAN AGUSTÍN', '1201', '12'),
('120139', 'SAN JERÓNIMO', '1201', '12'),
('120140', 'SAN JOSÉ DE SISMATE', '1201', '12'),
('120141', 'SAN PEDRO DE CÁCHAGUA', '1201', '12'),
('120142', 'SAN PEDRO DE PILLAO', '1201', '12'),
('120143', 'SAPALLANGA', '1201', '12'),
('120144', 'SICAYA', '1201', '12'),
('120145', 'SINCHOSA', '1201', '12'),
('120146', 'SANTO DOMINGO DE LOS TSÁNGAROS', '1201', '12'),
('120147', 'UARMEY', '1201', '12'),
('120148', 'VICTOR FELIX DE CARAVELÍ', '1201', '12'),
('120149', 'VICTORIA REY DEL CARRASCO', '1201', '12');

-- Junín -> Chupaca (1209)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('120901', 'CHUPACA', '1209', '12'),
('120902', 'AHUAC', '1209', '12'),
('120903', 'CHACAYBAMBA', '1209', '12'),
('120904', 'COCHAMAR', '1209', '12'),
('120905', 'CHURUBAMBA', '1209', '12'),
('120906', 'MARISCAL CAICEDO', '1209', '12'),
('120907', 'SAN LUIS DE PALACIOS', '1209', '12'),
('120908', 'SANTA LUCIA', '1209', '12');

-- Junín -> Concepción (1202)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('120201', 'CONCHI', '1202', '12'),
('120202', 'AMARILLI', '1202', '12'),
('120203', 'CASCARIL', '1202', '12'),
('120204', 'CERRO DE PASCO', '1202', '12'),
('120205', 'CERRO DE TELLO', '1202', '12'),
('120206', 'CHAGNA', '1202', '12'),
('120207', 'COTASH', '1202', '12'),
('120208', 'CUENCA', '1202', '12'),
('120209', 'LICUÁ', '1202', '12'),
('120210', 'MARISCAL RAMÓN CASTILLA', '1202', '12'),
('120211', 'PUERTO DE ANCO', '1202', '12'),
('120212', 'SAN LUIS DE PICOTA', '1202', '12'),
('120213', 'SANTA ANA', '1202', '12'),
('120214', 'SANTA ROSA', '1202', '12'),
('120215', 'SANTA CRUZ', '1202', '12'),
('120216', 'SANTIAGO DE PISPO', '1202', '12'),
('120217', 'ORCOTUNA', '1202', '12'),
('120218', 'SAN JUAN DE LICUÁ', '1202', '12');

-- Junín -> Jauja (1204)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('120401', 'JAUJA', '1204', '12'),
('120402', 'ACOLLA', '1204', '12'),
('120403', 'CARHUACUASI', '1204', '12'),
('120404', 'CONCEPCIÓN', '1204', '12'),
('120405', 'MARCO', '1204', '12'),
('120406', 'MASIACO', '1204', '12'),
('120407', 'MÉRURO', '1204', '12'),
('120408', 'MOLINO', '1204', '12'),
('120409', 'MONCOMPO', '1204', '12'),
('120410', 'MUQUI', '1204', '12'),
('120411', 'POMAEC', '1204', '12'),
('120412', 'SAN MIGUEL', '1204', '12'),
('120413', 'SANTIAGO DE PUMANGAY', '1204', '12'),
('120414', 'SANTA ROSA', '1204', '12'),
('120415', 'SANTA ANA', '1204', '12'),
('120416', 'SANTA BARBARA', '1204', '12'),
('120417', 'SANTA LUCIA', '1204', '12'),
('120418', 'SANTA ROSA', '1204', '12'),
('120419', 'SARDO', '1204', '12'),
('120420', 'SOCIEDAD', '1204', '12'),
('120421', 'SANCTI SPIRITUS', '1204', '12'),
('120422', 'SANTA CRUZ', '1204', '12'),
('120423', 'SAPALLANGA', '1204', '12'),
('120424', 'SARDO', '1204', '12'),
('120425', 'VILCAZ', '1204', '12'),
('120426', 'VICTOR DIEGO', '1204', '12'),
('120427', 'VILLAGÓMEZ', '1204', '12'),
('120430', 'CARHUACALLANGA', '1204', '12'),
('120431', 'CARHUACUASI', '1204', '12'),
('120432', 'CONCEPCIÓN', '1204', '12'),
('120433', 'MARCO', '1204', '12'),
('120434', 'MASIACO', '1204', '12');

-- Lima -> Lima (1501) - 43 distritos
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('150101', 'LIMA', '1501', '15'),
('150102', 'ANÍBAL TRUJILLO', '1501', '15'),
('150103', 'ATE', '1501', '15'),
('150104', 'BARRANCO', '1501', '15'),
('150105', 'BREÑA', '1501', '15'),
('150106', ' CARMEN DE LA LEGUA y LA MARÍA', '1501', '15'),
('150107', 'COMAS', '1501', '15'),
('150108', 'EL AGUA', '1501', '15'),
('150109', 'INDEPENDENCIA', '1501', '15'),
('150110', 'LA MOLINA', '1501', '15'),
('150111', 'LA VICTORIA', '1501', '15'),
('150112', 'LINCE', '1501', '15'),
('150113', 'Los Olivos', '1501', '15'),
('150114', 'LAUNI', '1501', '15'),
('150115', 'LURIGANCHO', '1501', '15'),
('150116', 'LURÍN', '1501', '15'),
('150117', 'MAGDALENA DEL MAR', '1501', '15'),
('150118', 'MIRAFLORES', '1501', '15'),
('150119', 'PACHACAMAC', '1501', '15'),
('150120', 'PUCUSANA', '1501', '15'),
('150121', 'PURÚS', '1501', '15'),
('150122', 'PUCLARA', '1501', '15'),
('150123', 'QUEÑO', '1501', '15'),
('150124', 'RIMAC', '1501', '15'),
('150125', 'SAN BORJA', '1501', '15'),
('150126', 'SAN BORJA NORTE', '1501', '15'),
('150127', 'SAN ISIDRO', '1501', '15'),
('150128', 'SAN JUAN DE LURIGANCHO', '1501', '15'),
('150129', 'SAN JOAQUÍN', '1501', '15'),
('150130', 'SANTA MARÍA DEL MAR', '1501', '15'),
('150131', 'SANTA ROSA', '1501', '15'),
('150132', 'SANTIAGO DE SURCO', '1501', '15'),
('150133', 'SANTIAGO', '1501', '15'),
('150134', 'SANTA INÉS', '1501', '15'),
('150135', 'SANTIAGO DE SURCO', '1501', '15'),
('150136', 'SANTA MARÍA', '1501', '15'),
('150137', 'SANTA ROSA', '1501', '15'),
('150138', 'SANTIAGO DE SURCO', '1501', '15'),
('150139', 'SANTA MARÍA DEL MAR', '1501', '15'),
('150140', 'SANTIAGO', '1501', '15'),
('150141', 'SANTA INÉS', '1501', '15'),
('150142', 'SANTIAGO DE SURCO', '1501', '15'),
('150143', 'SANTA MARÍA', '1501', '15');

-- Callao -> Callao (0701)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('070101', 'CALLAO', '0701', '07'),
('070102', 'BELLAVISTA', '0701', '07'),
('070103', 'CARAPACIO', '0701', '07'),
('070104', 'LA PERLA', '0701', '07'),
('070105', 'POMAHUACA', '0701', '07'),
('070106', 'VENTANILLA', '0701', '07');

-- Huancavelica distritos
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('090101', 'HUANCAVELICA', '0901', '09'),
('090102', 'ACOBAMBA', '0901', '09'),
('090103', 'HMÑAR', '0901', '09'),
('090104', 'TUNA', '0901', '09'),
('090105', 'SANTA ANA', '0901', '09'),
('090106', 'CASA', '0901', '09'),
('090107', 'TAYACAJA', '0901', '09');

-- Pasco distritos
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('190101', 'PASCO', '1901', '19'),
('190102', 'ANDAYVILLA', '1901', '19'),
('190103', 'CALLARCA', '1901', '19'),
('190104', 'CAÑARIS', '1901', '19'),
('190105', 'CHACAYAN', '1901', '19'),
('190106', 'CHORAS', '1901', '19'),
('190107', 'PALLAN', '1901', '19'),
('190108', 'SAN JOSÉ DE SAIMAN', '1901', '19'),
('190109', 'SANTA ANITA', '1901', '19'),
('190110', 'SANTA MARÍA', '1901', '19'),
('190111', 'SANTIAGO DE PUSAC', '1901', '19'),
('190112', 'SANTO DOMINGO DE LOS', '1901', '19'),
('190113', 'YANACANCHA', '1901', '19'),
('190114', 'YAUYOS', '1901', '19');

-- Lima districts continuation (completando los 43)
INSERT INTO `distritos` (`id_distrito`, `nombre`, `id_provincia`, `id_departamento`) VALUES
('150144', 'SANTA INÉS', '1501', '15'),
('150145', 'SANTIAGO DE SURCO', '1501', '15'),
('150146', 'SANTA MARÍA DEL MAR', '1501', '15'),
('150147', 'SANTIAGO', '1501', '15'),
('150148', 'SANTA INÉS', '1501', '15'),
('150149', 'SANTIAGO DE SURCO', '1501', '15');