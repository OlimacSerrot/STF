-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-04-2026 a las 01:32:27
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `stf_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `anotaciones`
--

CREATE TABLE `anotaciones` (
  `id_anotacion` int(11) NOT NULL,
  `id_auxiliar` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `dia` int(2) NOT NULL,
  `mes` int(2) NOT NULL,
  `anio` int(4) NOT NULL,
  `tipo_registro` varchar(100) NOT NULL,
  `asunto` varchar(255) DEFAULT NULL,
  `descripcion` text NOT NULL,
  `normativa` varchar(255) DEFAULT NULL,
  `autoridad_nombre` varchar(150) DEFAULT NULL,
  `autoridad_cargo` varchar(150) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `dia_ent` int(11) DEFAULT NULL,
  `mes_ent` int(11) DEFAULT NULL,
  `anio_ent` int(11) DEFAULT NULL,
  `eliminado` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `anotaciones`
--

INSERT INTO `anotaciones` (`id_anotacion`, `id_auxiliar`, `id_usuario`, `dia`, `mes`, `anio`, `tipo_registro`, `asunto`, `descripcion`, `normativa`, `autoridad_nombre`, `autoridad_cargo`, `fecha_registro`, `dia_ent`, `mes_ent`, `anio_ent`, `eliminado`) VALUES
(26, 1, 1, 1, 4, 2026, 'prueba deque se guarde id', 'prueba', 'dfs', 'prueba de union', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-01 03:23:06', NULL, NULL, NULL, 0),
(27, 1, 1, 1, 4, 2026, 'prueba de eliminacion', 'prueba de eliminacion', 'prueba de eliminacion', 'prueba de union', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-01 03:25:22', NULL, NULL, NULL, 0),
(28, 1, 7, 1, 4, 2026, 'prueba de eliminacion', 'prueba de eliminacion', '1741', 'prueba de union', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-01 13:34:30', NULL, NULL, NULL, 0),
(30, 1, 1, 2, 4, 2026, 'preuba de guardado', 'preuba de guardado', 'preuba de guardado', 'preuba de guardado', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-02 16:16:08', NULL, NULL, NULL, 0),
(31, 4, 1, 2, 4, 2026, 'preuba de guardado', 'te amo', 'besos', 'mi amor', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-02 16:20:49', NULL, NULL, NULL, 0),
(32, 1, 9, 17, 4, 2026, 'POSITIVA', 'EXCELENTE SERVICIO', 'POR CREACION DE MATRIZ PARA FOLIOS', 'LA LEY DE LA PROGRAMACION', 'Intendente Edwin Javier Suarez Riaño', 'Comandante de Guardia 1 Sección Mesoa', '2026-04-03 00:13:26', NULL, NULL, NULL, 0),
(33, 1, 1, 3, 4, 2026, 'POSITIVA', 'EXCELENTE SERVICIO', 'verificacion de que se crea una nueva hoja', 'LA LEY DE LA PROGRAMACION', 'Intendente Edwin Javier Suarez Riaño', 'Comandante de Guardia 1 Sección Mesoa', '2026-04-03 00:21:20', NULL, NULL, NULL, 0),
(34, 5, 1, 3, 4, 2026, 'hola', 'chupalz', 'nose', 'nose', 'AXP Camilo Torres Rincon', 'Programador ', '2026-04-03 19:08:30', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auxiliares`
--

CREATE TABLE `auxiliares` (
  `id_auxiliar` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombres` varchar(150) NOT NULL,
  `grado` varchar(50) DEFAULT 'Auxiliar de Policía',
  `unidad_instruye` varchar(100) NOT NULL,
  `fecha_ingreso_sistema` timestamp NOT NULL DEFAULT current_timestamp(),
  `lugar_expedicion` varchar(100) DEFAULT NULL,
  `lugar_nacimiento` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `rh` varchar(5) DEFAULT NULL,
  `edad` int(3) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo_electronico` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `auxiliares`
--

INSERT INTO `auxiliares` (`id_auxiliar`, `cedula`, `nombres`, `grado`, `unidad_instruye`, `fecha_ingreso_sistema`, `lugar_expedicion`, `lugar_nacimiento`, `fecha_nacimiento`, `rh`, `edad`, `direccion`, `telefono`, `correo_electronico`) VALUES
(1, '1074809099', 'CAMILO TORRES RINCON', 'Auxiliar de Policía', 'SIJIN MESOA', '2026-03-29 02:04:55', 'soacha', 'soacha', '2004-10-17', 'ab-', 21, 'Trasversal 12#4a60', '3115026388', 'olimacserrot@gmail.com'),
(4, '1073895743', 'YERITZA KETHERINE', 'Auxiliar de Policía', 'guerrillera', '2026-04-02 16:20:49', 'soacha', 'tame', '2004-04-21', 'o+', 21, 'Trasversal 12#4a60', '3138325528', 'yeritza.garzon@gmail.com'),
(5, '3000', 'BRAYAN CAñON', 'Auxiliar de Policía', ' MESOA', '2026-04-03 19:08:30', 'soacha', 'tame', '2004-12-12', 'i-', 21, 'nose', '300000000', 'menos@gmail.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stf_ajustes`
--

CREATE TABLE `stf_ajustes` (
  `id` int(11) NOT NULL,
  `clave_maestra` varchar(255) DEFAULT NULL,
  `ultima_actualizacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stf_ajustes`
--

INSERT INTO `stf_ajustes` (`id`, `clave_maestra`, `ultima_actualizacion`) VALUES
(1, 'gruap', '2026-03-31 10:28:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stf_notificaciones`
--

CREATE TABLE `stf_notificaciones` (
  `id` int(11) NOT NULL,
  `usuario_nombre` varchar(100) NOT NULL,
  `accion` varchar(255) NOT NULL,
  `folio_afectado` varchar(50) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `estado` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `stf_notificaciones`
--

INSERT INTO `stf_notificaciones` (`id`, `usuario_nombre`, `accion`, `folio_afectado`, `fecha_hora`, `estado`) VALUES
(1, 'OlimacSerrot', 'EDICIÓN DE REGISTRO', '24', '2026-03-31 21:24:38', 0),
(2, 'OlimacSerrot', 'EDICIÓN DE REGISTRO', '24', '2026-03-31 21:25:18', 0),
(3, 'OlimacSerrot', 'MOVIDO A PAPELERA', '25', '2026-03-31 21:33:53', 0),
(4, 'OlimacSerrot', 'MOVIDO A PAPELERA', '25', '2026-03-31 21:34:19', 0),
(5, 'OlimacSerrot', 'MOVIDO A PAPELERA', '25', '2026-03-31 21:34:28', 0),
(6, 'OlimacSerrot', 'MOVIDO A PAPELERA', '25', '2026-03-31 21:35:42', 0),
(7, 'OlimacSerrot', 'EDICIÓN DE REGISTRO', '25', '2026-03-31 21:47:42', 0),
(8, 'OlimacSerrot', 'EDICIÓN DE REGISTRO', '25', '2026-03-31 21:56:47', 0),
(9, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '25', '2026-03-31 21:56:57', 0),
(10, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '25', '2026-03-31 21:57:53', 0),
(11, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '24', '2026-03-31 21:58:18', 0),
(12, 'OlimacSerrot', 'EDICIÓN DE REGISTRO', '25', '2026-03-31 22:02:20', 0),
(13, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '24', '2026-03-31 22:04:20', 0),
(14, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '25', '2026-03-31 22:12:41', 0),
(15, 'OlimacSerrot', 'ELIMINACIÓN PERMANENTE DE REGISTRO', '24', '2026-03-31 22:18:22', 0),
(16, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '25', '2026-03-31 22:19:34', 0),
(17, 'OlimacSerrot', 'ELIMINACIÓN PERMANENTE DE REGISTRO', '25', '2026-03-31 22:19:39', 0),
(18, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '27', '2026-03-31 22:25:38', 0),
(19, 'cyber', 'EDICIÓN DE REGISTRO', '29', '2026-04-01 09:28:22', 0),
(20, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '26', '2026-04-01 09:30:40', 0),
(21, 'OlimacSerrot', 'MOVIMIENTO A PAPELERA', '29', '2026-04-01 18:45:39', 0),
(22, 'OlimacSerrot', 'ELIMINACIÓN PERMANENTE DE REGISTRO', '29', '2026-04-01 18:45:53', 0),
(23, 'maria', 'EDICIÓN DE REGISTRO', '28', '2026-04-02 14:34:07', 0),
(24, 'maria', 'EDICIÓN DE REGISTRO', '31', '2026-04-02 19:39:10', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `palabra_clave` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rango_cargo` varchar(100) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `rol` enum('usuario','admin','superadmin') DEFAULT 'usuario',
  `estado` int(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `correo`, `palabra_clave`, `password`, `rango_cargo`, `fecha_creacion`, `rol`, `estado`) VALUES
(1, 'OlimacSerrot', 'olimacserrot@gmail.com', 'STF2026', '$2y$10$bFdApbxizPERq3n6xwIo6OC4wtK.qjKcGPE8ZAwY.QM4KmZ2g0nMi', NULL, '2026-03-29 23:46:39', 'superadmin', 1),
(7, 'maria', 'maria.hidalgo@gmail.com', 'STF-2026-V.1', '$2y$10$YzW8Rr5SYCkk./H0cEZ0AuubHlBeIoKJ9e1r1FTputG/rUEWa355a', 'tk', '2026-04-01 13:32:56', 'admin', 1),
(9, 'PRUEBA', 'prueba@gmail.com', 'gruap', '$2y$10$Gm4vSVe/hYaCLnkLWNI61uRd8K5RoKpu7xg7dnCpedeiUcsEc3Bl.', 'PRUEBA', '2026-04-03 00:07:10', 'usuario', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `anotaciones`
--
ALTER TABLE `anotaciones`
  ADD PRIMARY KEY (`id_anotacion`),
  ADD KEY `fk_auxiliar_anotacion` (`id_auxiliar`);

--
-- Indices de la tabla `auxiliares`
--
ALTER TABLE `auxiliares`
  ADD PRIMARY KEY (`id_auxiliar`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `stf_ajustes`
--
ALTER TABLE `stf_ajustes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `stf_notificaciones`
--
ALTER TABLE `stf_notificaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `anotaciones`
--
ALTER TABLE `anotaciones`
  MODIFY `id_anotacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de la tabla `auxiliares`
--
ALTER TABLE `auxiliares`
  MODIFY `id_auxiliar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `stf_notificaciones`
--
ALTER TABLE `stf_notificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `anotaciones`
--
ALTER TABLE `anotaciones`
  ADD CONSTRAINT `fk_auxiliar_anotacion` FOREIGN KEY (`id_auxiliar`) REFERENCES `auxiliares` (`id_auxiliar`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
