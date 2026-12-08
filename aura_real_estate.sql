-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-12-2026 a las 07:23:17
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `aura_real_estate`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos`
--

CREATE TABLE `contactos` (
  `id_contacto` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `correo` varchar(160) NOT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contactos`
--

INSERT INTO `contactos` (`id_contacto`, `nombre`, `correo`, `telefono`, `mensaje`, `creado_en`) VALUES
(1, 'jesus moreno', 'jesusmorenocastillo.72@gmail.com', '24116456662', '[Interés: Inversión / Desarrollo] hola como estas', '2026-12-08 03:51:23'),
(2, 'roberto', 'jesusmorenocastillo.72@gmail.com', '24116456662', '[Interés: Consulta General] holaaaaaa', '2026-12-08 03:57:25'),
(3, 'carlos', 'jesusmorenocastillo.72@gmail.com', '2542', '[Interés: Comprar Residencia] ffffffff', '2026-12-08 03:58:39'),
(4, 'jesus moreno', 'jesusmorenocastillo.72@gmail.com', '2', '[Interés: Comprar Residencia] ffffff', '2026-12-08 04:00:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propiedades`
--

CREATE TABLE `propiedades` (
  `id_propiedad` int(10) UNSIGNED NOT NULL,
  `titulo` varchar(160) NOT NULL,
  `tipo` enum('Villa','Penthouse','Terreno','Mansion','Departamento') NOT NULL,
  `precio` decimal(14,2) NOT NULL,
  `ubicacion` varchar(160) NOT NULL,
  `habitaciones` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `banos` decimal(3,1) NOT NULL DEFAULT 0.0,
  `metros_cuadrados` int(10) UNSIGNED NOT NULL,
  `imagen_principal` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('disponible','reservada','vendida') NOT NULL DEFAULT 'disponible',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `propiedades`
--

INSERT INTO `propiedades` (`id_propiedad`, `titulo`, `tipo`, `precio`, `ubicacion`, `habitaciones`, `banos`, `metros_cuadrados`, `imagen_principal`, `descripcion`, `estado`, `creado_en`) VALUES
(1, 'Villa Lumina Private Sanctuary', 'Villa', 4850000.00, 'Lomas de Chapultepec, CDMX', 4, 5.0, 680, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1000&auto=format&fit=crop', 'Residencia de diseno organico con acabados en marmol Calacatta y domotica integral.', 'disponible', '2026-12-08 06:04:18'),
(2, 'Penthouse Horizon Sky Mansion', 'Penthouse', 6200000.00, 'Polanco District, CDMX', 3, 4.5, 520, 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?q=80&w=1000&auto=format&fit=crop', 'Penthouse triplex con terraza panoramica de 360 grados y elevador directo.', 'disponible', '2026-12-08 06:04:18'),
(3, 'Reserva Natural Valle Escondido', 'Terreno', 1350000.00, 'Valle de Bravo, Edo. Mex', 0, 0.0, 4500, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=1000&auto=format&fit=crop', 'Macrolote boscoso plano con uso de suelo residencial y vista al lago.', 'disponible', '2026-12-08 06:04:18'),
(4, 'Mansion Bellavista Estate', 'Mansion', 8900000.00, 'Valle de Bravo, Edo. Mex', 6, 7.0, 1200, 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=1000&auto=format&fit=crop', 'Finca a la orilla del lago con muelle privado, spa y casa de huespedes.', 'disponible', '2026-12-08 06:04:18'),
(5, 'Aura Oceanfront Villa', 'Villa', 2850000.00, 'Punta Mita, Nayarit', 4, 5.0, 610, 'https://images.unsplash.com/photo-1613977257363-707ba9348227?q=80&w=1000&auto=format&fit=crop', 'Residencia con acceso privado a la playa y alberca infinity sobre el Pacifico.', 'disponible', '2026-12-08 06:04:18'),
(6, 'Loft Minimalist Bosque Real', 'Departamento', 1420000.00, 'Santa Fe, CDMX', 2, 2.5, 340, 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?q=80&w=1000&auto=format&fit=crop', 'Departamento urbano de lineas puras con vista al bosque.', 'disponible', '2026-12-08 06:04:18'),
(7, 'Residencia Coral Sunset', 'Villa', 2450000.00, 'Los Cabos, BCS', 4, 4.5, 540, 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?q=80&w=1000&auto=format&fit=crop', 'Residencia en acantilado con vista al atardecer en el Mar de Cortes.', 'disponible', '2026-12-08 06:04:18'),
(8, 'Penthouse Polanco Reserve', 'Penthouse', 7100000.00, 'Polanco I Seccion, CDMX', 4, 5.0, 590, 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?q=80&w=1000&auto=format&fit=crop', 'Residencia vertical de doble altura con cava privada y automatizacion total.', 'disponible', '2026-12-08 06:04:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id_reserva` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_propiedad` int(10) UNSIGNED NOT NULL,
  `folio_transaccion` varchar(80) NOT NULL,
  `metodo_pago` enum('tarjeta','spei','financiamiento') NOT NULL,
  `monto_reserva` decimal(14,2) NOT NULL,
  `estado` enum('pendiente','confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id_reserva`, `id_usuario`, `id_propiedad`, `folio_transaccion`, `metodo_pago`, `monto_reserva`, `estado`, `creado_en`) VALUES
(3, 4, 1, '#AUR-4791-R', 'tarjeta', 71000.00, 'confirmada', '2026-12-08 06:05:30'),
(4, 5, 1, '#AUR-1268-G', 'tarjeta', 24500.00, 'confirmada', '2026-12-08 06:06:04'),
(5, 6, 1, '#AUR-1457-I', 'tarjeta', 62000.00, 'confirmada', '2026-12-08 06:21:21'),
(6, 7, 1, '#AUR-4569-O', 'tarjeta', 13500.00, 'confirmada', '2026-12-08 06:22:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `correo` varchar(160) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `telefono` varchar(25) DEFAULT NULL,
  `rol` enum('cliente','agente','admin') NOT NULL DEFAULT 'cliente',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `password_hash`, `telefono`, `rol`, `creado_en`) VALUES
(1, 'jesus moreno', 'cliente_1796709570@aura.local', '$2y$10$R5jfoIlo2N3gmwRpKYXVA.aXL/Ke8vRxYC6.pD4x1FW.94qOfQ4sm', NULL, 'cliente', '2026-12-08 05:59:31'),
(2, 'Jesusmorenocastillo 72', 'cliente_1796709661@aura.local', '$2y$10$dkPA8prqmHMtwvD48vJ5ge4scfHpHqEdmTvTdnQIWHw655ZHoVC/S', NULL, 'cliente', '2026-12-08 06:01:01'),
(3, 'Jesusmorenocastillo 72', 'cliente_1796709675@aura.local', '$2y$10$jwEdUyQpeVvs3uGpJ6fOteGuLJ7.BIu.6vLuLJOvzv08M/UwWK6IC', NULL, 'cliente', '2026-12-08 06:01:15'),
(4, 'Jesusmorenocastillo 72', 'cliente_1796709929@aura.local', '$2y$10$YLYqpWqU.5jfaZ1iCnp42u7tXGOhrZeQHZBZvSmhxUR/lyey2jz/K', NULL, 'cliente', '2026-12-08 06:05:30'),
(5, 'Jesusmorenocastillo 72', 'cliente_1796709963@aura.local', '$2y$10$3mBYksU0O3Nbqoo64dUh9.vBiJE/FkzsSu3Sg2J2gDbEA.xgMYZ7i', NULL, 'cliente', '2026-12-08 06:06:04'),
(6, 'Carlos Becerro', 'cliente_1796710881@aura.local', '$2y$10$0CP528GGbwV/0d6pMC7JGugqopkMJfTtEnEuGtuz8StAPx9w9L57u', NULL, 'cliente', '2026-12-08 06:21:21'),
(7, 'Jesusmorenocastillo 72', 'cliente_1796710948@aura.local', '$2y$10$lnBaIMJ.0Wsjs2mnmHU1B.6lehCPobJ4Z6cHqcQWTTnoKrdTJ5VRy', NULL, 'cliente', '2026-12-08 06:22:29');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id_contacto`);

--
-- Indices de la tabla `propiedades`
--
ALTER TABLE `propiedades`
  ADD PRIMARY KEY (`id_propiedad`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id_reserva`),
  ADD UNIQUE KEY `folio_transaccion` (`folio_transaccion`),
  ADD KEY `fk_reserva_usuario` (`id_usuario`),
  ADD KEY `fk_reserva_propiedad` (`id_propiedad`);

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
-- AUTO_INCREMENT de la tabla `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id_contacto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `propiedades`
--
ALTER TABLE `propiedades`
  MODIFY `id_propiedad` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id_reserva` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `fk_reserva_propiedad` FOREIGN KEY (`id_propiedad`) REFERENCES `propiedades` (`id_propiedad`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reserva_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
