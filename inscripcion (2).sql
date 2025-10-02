-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 22-09-2025 a las 21:58:39
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inscripcion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `direccion`
--

CREATE TABLE `direccion` (
  `id_direccion` int(11) NOT NULL,
  `id_estado` int(11) DEFAULT NULL,
  `id_municipio` int(11) DEFAULT NULL,
  `id_parroquia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `direccion`
--

INSERT INTO `direccion` (`id_direccion`, `id_estado`, `id_municipio`, `id_parroquia`) VALUES
(1, 1, 1, 1),
(2, 3, 2, 2),
(3, 2, 3, 3),
(4, 4, 4, 4),
(5, 5, 5, 5),
(6, 5, 6, 6),
(7, 6, 7, 7),
(8, 5, 8, 8),
(9, 7, 9, 9),
(10, 8, 10, 10),
(11, 8, 11, 11),
(12, 9, 12, 12),
(13, 2, 13, 13),
(14, 10, 14, 14),
(15, 11, 15, 15),
(16, 8, 10, 10),
(17, 5, 6, 6),
(18, 8, 11, 11),
(19, 5, 6, 6),
(20, 9, 16, 16),
(21, 5, 6, 6),
(22, 5, 6, 6),
(23, 12, 17, 17),
(24, 13, 18, 18),
(25, 5, 5, 19),
(26, 14, 19, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id_estado` int(11) NOT NULL,
  `estado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`id_estado`, `estado`) VALUES
(1, 'Chacao'),
(2, 'Miranda'),
(3, 'Distrito Capital'),
(4, 'Distrito Capital'),
(5, 'Portuguesa'),
(6, 'Monagas'),
(7, 'Carabobo'),
(8, 'Sucre'),
(9, 'Nueva Esparta'),
(10, 'Falcón'),
(11, 'Yaracuy'),
(12, 'Lara'),
(13, 'Mérida'),
(14, 'Amazonas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `estudiante_id` int(11) NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `estudiante_nombres` varchar(100) DEFAULT NULL,
  `estudiante_apellidos` varchar(100) DEFAULT NULL,
  `estudiante_sexo` enum('Masculino','Femenino') DEFAULT NULL,
  `tipo_identidad` enum('Identidad','Escolar') DEFAULT NULL,
  `estudiante_cedula_identidad` varchar(20) DEFAULT NULL,
  `estudiante_cedula_escolar` varchar(20) DEFAULT NULL,
  `sufre_de_enfermedad` enum('Si','No') DEFAULT NULL,
  `enfermedad` varchar(255) DEFAULT NULL,
  `estudiante_activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`estudiante_id`, `fecha_nacimiento`, `estudiante_nombres`, `estudiante_apellidos`, `estudiante_sexo`, `tipo_identidad`, `estudiante_cedula_identidad`, `estudiante_cedula_escolar`, `sufre_de_enfermedad`, `enfermedad`, `estudiante_activo`) VALUES
(0, '2011-03-15', 'Ana', 'Rodriguez', 'Femenino', 'Escolar', NULL, 'ABC12345', 'No', NULL, 1),
(1, '2010-05-10', 'Maria', 'Perez', 'Femenino', 'Identidad', '20123456', NULL, 'No', NULL, 0),
(2, '2009-11-20', 'Juan', 'Gomez', 'Masculino', 'Identidad', '21987654', NULL, 'Si', 'Asma', 0),
(4, '2012-07-01', 'Pedro', 'Lopez', 'Masculino', 'Identidad', '22345678', NULL, 'No', NULL, 0),
(5, '2025-09-15', 'eloy', 'Soaw', 'Masculino', 'Identidad', 'V-12456889', NULL, 'Si', 'ayuno', 0),
(6, '2025-09-15', 'eloy', 'Soaw', 'Masculino', 'Identidad', 'V-12456889', NULL, 'Si', 'ayuno', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gradoseccionperiodo`
--

CREATE TABLE `gradoseccionperiodo` (
  `id_gsp` int(11) NOT NULL,
  `grado` enum('1','2','3','4','5','6') NOT NULL,
  `seccion` varchar(5) NOT NULL,
  `turno` enum('Mañana','Tarde') NOT NULL,
  `periodo_escolar` varchar(20) NOT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `cupo_maximo` int(11) DEFAULT 20,
  `id_profesor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripcion`
--

CREATE TABLE `inscripcion` (
  `inscripcion_id` int(11) NOT NULL,
  `estudiante_id` int(11) DEFAULT NULL,
  `gsp_id` int(11) DEFAULT NULL,
  `responsable_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `fecha_inscripcion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `municipio`
--

CREATE TABLE `municipio` (
  `id_municipio` int(11) NOT NULL,
  `municipio` varchar(255) DEFAULT NULL,
  `id_estado` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `municipio`
--

INSERT INTO `municipio` (`id_municipio`, `municipio`, `id_estado`) VALUES
(1, 'Iribarren', 1),
(2, 'Libertador', 3),
(3, 'Chacao', 2),
(4, 'Libertador', 4),
(5, 'Santa Rosalía', 5),
(6, 'Sucre', 5),
(7, 'Maturín', 6),
(8, 'Esteller', 5),
(9, 'San Joaquín', 7),
(10, 'Sucre', 8),
(11, 'Ribero', 8),
(12, 'Díaz', 9),
(13, 'Baruta', 2),
(14, 'Falcón', 10),
(15, 'San Felipe', 11),
(16, 'Tubores', 9),
(17, 'Iribarren', 12),
(18, 'Sucre', 13),
(19, 'Alto Orinoco', 14);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parentesco`
--

CREATE TABLE `parentesco` (
  `id_parentesco` int(11) NOT NULL,
  `id_estudiante` int(11) DEFAULT NULL,
  `id_representante` int(11) DEFAULT NULL,
  `tipo_parentesco` varchar(50) DEFAULT NULL,
  `prioridad` enum('Principal','Secundario') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parentesco`
--

INSERT INTO `parentesco` (`id_parentesco`, `id_estudiante`, `id_representante`, `tipo_parentesco`, `prioridad`) VALUES
(1, NULL, 1, 'Padre', 'Principal'),
(2, NULL, 2, 'Madre', 'Principal'),
(3, NULL, 3, 'Madre', 'Principal'),
(4, NULL, 4, 'Padre', 'Principal'),
(5, NULL, 5, 'Padre', 'Principal'),
(6, NULL, 6, 'Padre', 'Principal'),
(7, NULL, 7, 'Madre', 'Principal'),
(8, NULL, 8, 'Padre', 'Principal'),
(9, NULL, 9, 'Padre', 'Principal'),
(10, NULL, 1, 'Padre', 'Principal'),
(11, NULL, 3, 'Padre', 'Principal'),
(12, NULL, 2, 'Padre', 'Principal'),
(13, NULL, 4, 'Padre', 'Principal'),
(14, NULL, 5, 'Padre', 'Principal'),
(15, NULL, 6, 'Madre', 'Principal'),
(16, NULL, 7, 'Padre', 'Principal'),
(17, NULL, 8, 'Representante', 'Principal'),
(18, NULL, 9, 'Representante', 'Principal'),
(19, NULL, 10, 'Madre', 'Principal'),
(20, NULL, 11, 'Padre', 'Principal'),
(21, NULL, 12, 'Padre', 'Principal'),
(22, NULL, 13, 'Padre', 'Principal'),
(23, NULL, 14, 'Padre', 'Principal'),
(24, NULL, 15, 'Madre', 'Principal'),
(25, NULL, 16, 'Padre', 'Principal'),
(26, NULL, 17, 'Padre', 'Principal'),
(27, NULL, 18, 'Representante', 'Principal'),
(28, NULL, 19, 'Representante', 'Principal'),
(29, NULL, 20, 'Representante', 'Principal'),
(30, NULL, 21, 'Padre', 'Principal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parroquia`
--

CREATE TABLE `parroquia` (
  `id_parroquia` int(11) NOT NULL,
  `parroquia` varchar(255) DEFAULT NULL,
  `id_municipio` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parroquia`
--

INSERT INTO `parroquia` (`id_parroquia`, `parroquia`, `id_municipio`) VALUES
(1, 'Concepción', 1),
(2, 'San Bernardino', 2),
(3, 'Chacao', 3),
(4, 'San Bernardino', 4),
(5, 'Santa', 5),
(6, 'Biscucuy', 6),
(7, 'Alto de los Godos', 7),
(8, 'Píritu', 8),
(9, 'San Joaquín', 9),
(10, 'Cumaná', 10),
(11, 'Cariaco', 11),
(12, 'San Juan Bautista', 12),
(13, 'El Cafetal', 13),
(14, 'Pueblo Nuevo', 14),
(15, 'San Felipe', 15),
(16, 'Punta de Piedras', 16),
(17, 'Concepción', 17),
(18, 'Chiguará', 18),
(19, 'Santa Rosalía', 5),
(20, 'La Esmeralda', 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id_profesor` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `is_hidden` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id_profesor`, `nombre`, `cedula`, `correo`, `telefono`, `is_hidden`) VALUES
(1, 'Casado', '30489789', 'R@gmail.com', '04125787896', 0),
(2, 'Raul', '21456789', 'R@gmail.com', '04125787896', 0),
(3, 'er', '2222222', 'R@gmail.com', '04125787896', 0),
(4, 'Casado', '214567897', 'R@gmail.com', '04125787896', 0),
(5, 'u', '2145678945', 'R@gmail.com', '04125787896', 0),
(6, 'Raul', '214567894577', 'R@gmail.com', '04125787896', 0),
(7, 'Pedro', '7777777', 'jpp@gmail.com', '04127456892', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `responsable`
--

CREATE TABLE `responsable` (
  `responsable_id` int(11) NOT NULL,
  `responsable_nombre` varchar(100) DEFAULT NULL,
  `responsable_apellido` varchar(100) DEFAULT NULL,
  `responsable_sexo` enum('Masculino','Femenino') DEFAULT NULL,
  `responsable_cedula` varchar(15) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `id_direccion` int(11) DEFAULT NULL,
  `responsable_email` varchar(100) DEFAULT NULL,
  `responsable_telefono` varchar(20) DEFAULT NULL,
  `is_hidden` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `responsable`
--

INSERT INTO `responsable` (`responsable_id`, `responsable_nombre`, `responsable_apellido`, `responsable_sexo`, `responsable_cedula`, `fecha_nacimiento`, `id_direccion`, `responsable_email`, `responsable_telefono`, `is_hidden`) VALUES
(3, 'Junior', 'Picot', 'Masculino', '24587923', '1993-06-15', NULL, 'jpp@gmail.com', '0422879234', 0),
(6, 'Raulioiyu', 'Saul', 'Masculino', '27456789', '2025-07-19', 15, 'fg@gmail.com', '0412745689', 1),
(7, 's', 'Miguel', 'Femenino', '2222222', '2025-07-08', 7, 'fg@gmail.com', '0412745689', 0),
(8, 'Junior', 'Miguel', 'Masculino', '24587924', '2025-07-23', 11, 'fg@gmail.com', '0412745689', 0),
(9, 'Andrew', 'Ascencio', 'Masculino', '45', '2025-07-25', 9, 'fg@gmail.com', '0412745689', 0),
(10, 'sapio', 'Picot', 'Femenino', '2222227', '2025-07-26', 10, 'fg@gmail.com', '0412745689', 0),
(11, 'Pedro', 'RUIZ', 'Masculino', '12456789', '2025-07-28', 16, 'p@gmail.com', '0412745689', 0),
(12, 'a', 'S', 'Femenino', '24587924', '2025-07-28', 17, 'p@gmail.com', '0412745689', 0),
(13, 'Pedro', 'Pasxal', 'Masculino', '2222222', '2025-08-08', 18, 'p@gmail.com', '0412745689', 0),
(14, 's', 'Saul', 'Masculino', '24587924', '2025-07-03', 19, 'p@gmail.com', '0412745689', 0),
(15, 'Pedro', 'Miguel', 'Masculino', '27456789', '2025-07-31', 20, 'p@gmail.com', '04127456895', 0),
(16, 'Pedro', 'RUIZ', 'Masculino', '24587924', '2025-08-22', 21, 'a@gmail.com', '04127456895', 0),
(17, 'Pocoyo', 'Tampocoyo', 'Masculino', '77777770', '2025-08-22', 22, 'a@gmail.com', '04127456895', 0),
(18, '7777777', '77777', 'Masculino', '7879212', '2025-08-15', 23, 'p@gmail.com', '04127456895', 0),
(19, 's', 'Saul', 'Masculino', '27456789', '2025-08-16', 24, 'p@gmail.com', '0412745689', 0),
(20, 's', 'Saul', 'Masculino', '7777777', '2025-08-21', 25, 'fg@gmail.com', '04127456895', 1),
(21, 'Pedro', 'RUIZ', 'Masculino', '24587923', '2025-08-13', 26, 'p@gmail.com', '0412745689', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int(11) NOT NULL,
  `usuario_nombres` varchar(100) DEFAULT NULL,
  `usuario_apellidos` varchar(100) DEFAULT NULL,
  `usuario_email` varchar(100) DEFAULT NULL,
  `perfil_usuario` varchar(100) DEFAULT NULL,
  `usuario_clave` varchar(100) DEFAULT NULL,
  `rol` enum('Administrador','Colaborador','Usuario') NOT NULL,
  `is_hidden` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `usuario_nombres`, `usuario_apellidos`, `usuario_email`, `perfil_usuario`, `usuario_clave`, `rol`, `is_hidden`) VALUES
(1, 'Andrew del Mañana', 'Ruiz Garcia', 'amañana@gmail.com', 'admin', '123', 'Administrador', 0),
(2, 'Nombre del Colaborador', 'Apellido del Colaborador', 'colaborador@example.com', 'colaborador.1', 'la_clave_segura_aqui', 'Colaborador', 0),
(3, 'Super', 'Chambeador', 'a@gmail.com', 'colaborador', '1234', 'Colaborador', 0),
(4, 'J', 'Rondon', 's@gmail.com', 'usuario', '123', 'Usuario', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `direccion`
--
ALTER TABLE `direccion`
  ADD PRIMARY KEY (`id_direccion`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estado`);

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`estudiante_id`);

--
-- Indices de la tabla `gradoseccionperiodo`
--
ALTER TABLE `gradoseccionperiodo`
  ADD PRIMARY KEY (`id_gsp`);

--
-- Indices de la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD PRIMARY KEY (`inscripcion_id`),
  ADD KEY `estudiante_id` (`estudiante_id`),
  ADD KEY `gsp_id` (`gsp_id`),
  ADD KEY `responsable_id` (`responsable_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `municipio`
--
ALTER TABLE `municipio`
  ADD PRIMARY KEY (`id_municipio`);

--
-- Indices de la tabla `parentesco`
--
ALTER TABLE `parentesco`
  ADD PRIMARY KEY (`id_parentesco`);

--
-- Indices de la tabla `parroquia`
--
ALTER TABLE `parroquia`
  ADD PRIMARY KEY (`id_parroquia`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id_profesor`);

--
-- Indices de la tabla `responsable`
--
ALTER TABLE `responsable`
  ADD PRIMARY KEY (`responsable_id`),
  ADD KEY `id_direccion` (`id_direccion`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `direccion`
--
ALTER TABLE `direccion`
  MODIFY `id_direccion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  MODIFY `estudiante_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `gradoseccionperiodo`
--
ALTER TABLE `gradoseccionperiodo`
  MODIFY `id_gsp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  MODIFY `inscripcion_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `municipio`
--
ALTER TABLE `municipio`
  MODIFY `id_municipio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `parentesco`
--
ALTER TABLE `parentesco`
  MODIFY `id_parentesco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `parroquia`
--
ALTER TABLE `parroquia`
  MODIFY `id_parroquia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `profesores`
--
ALTER TABLE `profesores`
  MODIFY `id_profesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `responsable`
--
ALTER TABLE `responsable`
  MODIFY `responsable_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `inscripcion`
--
ALTER TABLE `inscripcion`
  ADD CONSTRAINT `inscripcion_ibfk_1` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiante` (`estudiante_id`),
  ADD CONSTRAINT `inscripcion_ibfk_2` FOREIGN KEY (`gsp_id`) REFERENCES `gradoseccionperiodo` (`id_gsp`),
  ADD CONSTRAINT `inscripcion_ibfk_3` FOREIGN KEY (`responsable_id`) REFERENCES `responsable` (`responsable_id`),
  ADD CONSTRAINT `inscripcion_ibfk_4` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  ADD CONSTRAINT `inscripcion_ibfk_5` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiante` (`estudiante_id`),
  ADD CONSTRAINT `inscripcion_ibfk_6` FOREIGN KEY (`gsp_id`) REFERENCES `gradoseccionperiodo` (`id_gsp`),
  ADD CONSTRAINT `inscripcion_ibfk_7` FOREIGN KEY (`responsable_id`) REFERENCES `responsable` (`responsable_id`),
  ADD CONSTRAINT `inscripcion_ibfk_8` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`);

--
-- Filtros para la tabla `responsable`
--
ALTER TABLE `responsable`
  ADD CONSTRAINT `responsable_ibfk_1` FOREIGN KEY (`id_direccion`) REFERENCES `direccion` (`id_direccion`),
  ADD CONSTRAINT `responsable_ibfk_2` FOREIGN KEY (`id_direccion`) REFERENCES `direccion` (`id_direccion`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
