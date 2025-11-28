-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql313.byetcluster.com
-- Tiempo de generación: 28-11-2025 a las 12:09:16
-- Versión del servidor: 11.4.7-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_40509140_lscsd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chat_mensajes`
--

CREATE TABLE `chat_mensajes` (
  `id` int(11) NOT NULL,
  `tabla_origen` varchar(50) DEFAULT NULL,
  `id_solicitud` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `clave` varchar(50) DEFAULT NULL,
  `valor` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `clave`, `valor`) VALUES
(1, 'estado_trainee', 'ABIERTO'),
(2, 'estado_lateral', 'ABIERTO'),
(3, 'link_trainee', '#'),
(4, 'link_lateral', '#');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `denuncias`
--

CREATE TABLE `denuncias` (
  `id` int(11) NOT NULL,
  `tipo_delito` varchar(100) NOT NULL,
  `zona` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `horario` time NOT NULL,
  `distrito` varchar(100) NOT NULL,
  `calle` varchar(100) NOT NULL,
  `nombre_denunciante` varchar(150) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_intentos`
--

CREATE TABLE `login_intentos` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `intentos` int(11) DEFAULT 0,
  `ultimo_intento` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personajes`
--

CREATE TABLE `personajes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nombre_completo` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `domicilio` varchar(150) DEFAULT NULL,
  `discord` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_robo`
--

CREATE TABLE `reportes_robo` (
  `id` int(11) NOT NULL,
  `personaje_id` int(11) DEFAULT NULL,
  `modelo_arma` varchar(100) DEFAULT NULL,
  `numero_serie` varchar(50) DEFAULT NULL,
  `detalles_robo` text DEFAULT NULL,
  `estado` enum('Pendiente','Investigando','Cerrado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_gc`
--

CREATE TABLE `solicitudes_gc` (
  `id` int(11) NOT NULL,
  `personaje_id` int(11) DEFAULT NULL,
  `empresa_seguridad` varchar(100) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `estado` enum('Pendiente','Aprobado','Denegado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_lateral`
--

CREATE TABLE `solicitudes_lateral` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nombre_ic` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `domicilio` varchar(150) DEFAULT NULL,
  `antecedentes` text DEFAULT NULL,
  `multas` text DEFAULT NULL,
  `licencias_posee` text DEFAULT NULL,
  `institucion_origen` varchar(150) DEFAULT NULL,
  `motivo_traslado` text DEFAULT NULL,
  `porque_ingresar` text DEFAULT NULL,
  `que_aportar` text DEFAULT NULL,
  `discord` varchar(100) DEFAULT NULL,
  `edad_ooc` int(11) DEFAULT NULL,
  `apodo_ooc` varchar(50) DEFAULT NULL,
  `historia_personaje` text DEFAULT NULL,
  `estado` enum('Pendiente','En Revision','Aceptado','Rechazado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_leo_ccw`
--

CREATE TABLE `solicitudes_leo_ccw` (
  `id` int(11) NOT NULL,
  `personaje_id` int(11) DEFAULT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `segundo_nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `rango` varchar(100) DEFAULT NULL,
  `posee_pf` tinyint(1) DEFAULT NULL,
  `tiene_foto` tinyint(1) DEFAULT NULL,
  `arma_modelo` varchar(100) DEFAULT NULL,
  `arma_serial` varchar(100) DEFAULT NULL,
  `leyo_restricciones` tinyint(1) DEFAULT NULL,
  `info_extra` varchar(10) DEFAULT NULL,
  `detalles_extra` text DEFAULT NULL,
  `nombre_impreso` varchar(150) DEFAULT NULL,
  `fecha_firma` date DEFAULT NULL,
  `firma_texto` varchar(100) DEFAULT NULL,
  `estado` enum('Pendiente','Aprobado','Denegado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_pf`
--

CREATE TABLE `solicitudes_pf` (
  `id` int(11) NOT NULL,
  `personaje_id` int(11) DEFAULT NULL,
  `tipo` varchar(20) DEFAULT 'PF',
  `arma_modelo` varchar(100) DEFAULT NULL,
  `arma_serial` varchar(100) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `estado` enum('Pendiente','Aprobado','Denegado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_trainee`
--

CREATE TABLE `solicitudes_trainee` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `nombre_ic` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `domicilio` varchar(150) DEFAULT NULL,
  `antecedentes` text DEFAULT NULL,
  `multas` text DEFAULT NULL,
  `licencias_posee` text DEFAULT NULL,
  `porque_ingresar` text DEFAULT NULL,
  `que_aportar` text DEFAULT NULL,
  `discord` varchar(100) DEFAULT NULL,
  `edad_ooc` int(11) DEFAULT NULL,
  `apodo_ooc` varchar(50) DEFAULT NULL,
  `historia_personaje` text DEFAULT NULL,
  `estado` enum('Pendiente','En Revision','Aceptado','Rechazado') DEFAULT 'Pendiente',
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('Civil','FTO','FLD','HC') DEFAULT 'Civil',
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `chat_mensajes`
--
ALTER TABLE `chat_mensajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `denuncias`
--
ALTER TABLE `denuncias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `personajes`
--
ALTER TABLE `personajes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `reportes_robo`
--
ALTER TABLE `reportes_robo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personaje_id` (`personaje_id`);

--
-- Indices de la tabla `solicitudes_gc`
--
ALTER TABLE `solicitudes_gc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personaje_id` (`personaje_id`);

--
-- Indices de la tabla `solicitudes_lateral`
--
ALTER TABLE `solicitudes_lateral`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `solicitudes_leo_ccw`
--
ALTER TABLE `solicitudes_leo_ccw`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personaje_id` (`personaje_id`);

--
-- Indices de la tabla `solicitudes_pf`
--
ALTER TABLE `solicitudes_pf`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personaje_id` (`personaje_id`);

--
-- Indices de la tabla `solicitudes_trainee`
--
ALTER TABLE `solicitudes_trainee`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `chat_mensajes`
--
ALTER TABLE `chat_mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `denuncias`
--
ALTER TABLE `denuncias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `login_intentos`
--
ALTER TABLE `login_intentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `personajes`
--
ALTER TABLE `personajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `reportes_robo`
--
ALTER TABLE `reportes_robo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_gc`
--
ALTER TABLE `solicitudes_gc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_lateral`
--
ALTER TABLE `solicitudes_lateral`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_leo_ccw`
--
ALTER TABLE `solicitudes_leo_ccw`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_pf`
--
ALTER TABLE `solicitudes_pf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_trainee`
--
ALTER TABLE `solicitudes_trainee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
