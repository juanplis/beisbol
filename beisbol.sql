-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-03-2026 a las 20:49:17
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
-- Base de datos: `beisbol`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga`
--

CREATE TABLE `carga` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `league_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age_min` int(11) DEFAULT NULL,
  `age_max` int(11) DEFAULT NULL,
  `innings_standard` int(11) NOT NULL DEFAULT 7,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `league_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age_min` int(11) DEFAULT NULL,
  `age_max` int(11) DEFAULT NULL,
  `innings_standard` int(11) NOT NULL DEFAULT 7,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `league_id`, `name`, `age_min`, `age_max`, `innings_standard`, `created_at`, `updated_at`) VALUES
(3, 6, 'preparsatorio', 7, 8, 5, '2026-01-22 16:54:39', '2026-01-22 16:54:39'),
(7, 6, 'PREPARATORIO1', NULL, NULL, 7, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(8, 6, 'PRE_INFANTIL.', NULL, NULL, 7, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(9, 6, 'INFANTIL.', NULL, NULL, 7, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(10, 6, 'SEMILLERO.', NULL, NULL, 7, '2026-02-06 06:37:53', '2026-02-06 06:37:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_number` varchar(50) DEFAULT NULL,
  `league_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `game_date` date NOT NULL,
  `game_time` time DEFAULT NULL,
  `field` varchar(255) DEFAULT NULL,
  `home_team_id` int(11) NOT NULL,
  `visitor_team_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `games`
--

INSERT INTO `games` (`id`, `game_number`, `league_id`, `category_id`, `game_date`, `game_time`, `field`, `home_team_id`, `visitor_team_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '1', 2, 2, '2026-01-22', '14:29:00', 'pruebas', 2, 3, NULL, '2026-01-22 08:11:09', '2026-01-22 08:11:09'),
(2, '1', 6, 3, '2026-01-22', '20:56:00', 'Hugo Chavez I', 3, 2, NULL, '2026-01-22 16:57:01', '2026-01-22 16:57:01'),
(3, '1', 6, 7, '2026-01-25', '00:00:00', 'HUGO CHAVEZ III', 4, 4, 1, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(4, '2', 6, 8, '2026-01-25', '00:00:00', 'HUGO CHAVEZ III', 6, 6, 1, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(5, '3', 6, 9, '2026-01-25', '00:00:00', 'HUGO CHAVEZ III', 8, 8, 1, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(6, '4', 6, 9, '2026-01-25', '00:00:00', 'HUGO CHAVEZ III', 10, 10, 1, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(7, '5', 6, 10, '2026-01-24', '00:00:00', 'CORTE MARCIAL', 12, 12, 1, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(8, '6', 6, 9, '2026-01-24', '00:00:00', 'CORTE MARCIAL', 14, 14, 1, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(9, '7', 6, 7, '2026-01-31', '00:00:00', 'CHARNECA', 16, 16, 1, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(10, '8', 6, 8, '2026-01-31', '00:00:00', 'CHARNECA', 18, 18, 1, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(11, '9', 6, 8, '2026-01-31', '00:00:00', 'CHARNECA', 20, 20, 1, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(12, '10', 6, 8, '2026-01-24', '00:00:00', 'CORTE MARCIAL', 22, 22, 1, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(13, '11', 6, 8, '2025-11-30', '00:00:00', 'CORTE MARCIAL', 24, 24, 1, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(14, '12', 6, 9, '2025-11-30', '00:00:00', 'CORTE MARCIAL', 26, 26, 1, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(15, '13', 6, 8, '2025-11-30', '00:00:00', 'CORTE MARCIAL', 28, 28, 1, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(16, '14', 6, 9, '2026-01-24', '00:00:00', 'CORTE MARCIAL', 30, 30, 1, '2026-02-07 05:53:23', '2026-02-07 05:53:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `leagues`
--

CREATE TABLE `leagues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `leagues`
--

INSERT INTO `leagues` (`id`, `name`, `country`, `created_at`, `updated_at`) VALUES
(2, 'pruebas', 'vnzla2', '2026-01-22 06:41:23', '2026-01-22 07:07:29'),
(3, 'pruebas', 'vnzla', '2026-01-22 06:41:42', '2026-01-22 06:41:42'),
(6, 'San Agustin', 'vzla', '2026-01-22 16:54:00', '2026-01-22 16:54:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_14_023602_create_categories_table', 1),
(5, '2026_01_14_023610_create_games_table', 1),
(6, '2026_01_14_023620_create_leagues_table', 1),
(7, '2026_01_14_023635_create_players_table', 1),
(8, '2026_01_14_023643_create_teams_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pitcher_stats`
--

CREATE TABLE `pitcher_stats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_id` bigint(20) UNSIGNED NOT NULL,
  `player_id` bigint(20) UNSIGNED NOT NULL,
  `d` varchar(5) DEFAULT NULL,
  `ip` decimal(4,1) DEFAULT 0.0,
  `vb` int(11) DEFAULT 0,
  `h` int(11) DEFAULT 0,
  `h2` int(11) DEFAULT 0,
  `h3` int(11) DEFAULT 0,
  `hr` int(11) DEFAULT 0,
  `cp` int(11) DEFAULT 0,
  `cl` int(11) DEFAULT 0,
  `k` int(11) DEFAULT 0,
  `bb` int(11) DEFAULT 0,
  `gp` int(11) DEFAULT 0,
  `sf` int(11) DEFAULT 0,
  `bk` int(11) DEFAULT 0,
  `lan` int(11) DEFAULT 0,
  `al` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pitcher_stats`
--

INSERT INTO `pitcher_stats` (`id`, `game_id`, `player_id`, `d`, `ip`, `vb`, `h`, `h2`, `h3`, `hr`, `cp`, `cl`, `k`, `bb`, `gp`, `sf`, `bk`, `lan`, `al`, `created_at`, `updated_at`) VALUES
(9, 3, 3, NULL, 4.0, 12, 0, 0, 0, 0, 0, 0, 10, 6, 0, 0, 0, 0, 9, '2026-02-20 06:57:23', '2026-03-03 05:39:39'),
(10, 3, 4, 'P', 2.2, 8, 2, 2, 0, 0, 2, 2, 0, 0, 0, 0, 0, 0, 4, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(11, 3, 6, NULL, 0.4, 8, 4, 2, 0, 0, 4, 4, 4, 2, 0, 0, 0, 0, 5, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(12, 3, 8, NULL, 8.0, 28, 6, 4, 0, 0, 10, 10, 14, 8, 4, 0, 0, 0, 20, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(13, 3, 9, NULL, 6.0, 20, 2, 0, 0, 0, 0, 0, 14, 2, 0, 0, 0, 0, 11, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(14, 3, 10, NULL, 0.2, 4, 2, 0, 0, 0, 0, 0, 2, 4, 0, 0, 0, 0, 4, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(15, 3, 11, 'G', 2.4, 10, 0, 0, 0, 0, 0, 0, 10, 0, 0, 0, 0, 0, 5, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(16, 3, 13, ' ', 10.6, 34, 4, 0, 0, 0, 0, 0, 26, 6, 0, 0, 0, 0, 20, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(17, 4, 14, 'P', 6.0, 24, 8, 0, 0, 0, 6, 6, 10, 4, 0, 0, 0, 0, 14, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(18, 4, 15, NULL, 2.0, 10, 4, 0, 2, 0, 4, 4, 2, 0, 0, 0, 0, 0, 5, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(19, 4, 16, NULL, 0.2, 6, 4, 0, 2, 0, 4, 4, 0, 0, 0, 0, 0, 0, 3, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(20, 4, 18, NULL, 8.2, 40, 16, 0, 4, 0, 14, 14, 12, 4, 0, 0, 0, 0, 22, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(21, 4, 19, 'G', 8.0, 24, 0, 0, 0, 0, 2, 2, 12, 6, 4, 0, 0, 0, 17, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(22, 4, 20, NULL, 0.4, 8, 4, 0, 0, 0, 4, 4, 4, 0, 2, 0, 0, 0, 5, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(23, 4, 21, NULL, 0.2, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(24, 4, 23, ' ', 10.0, 34, 4, 0, 0, 0, 6, 6, 16, 6, 6, 0, 0, 0, 23, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(25, 5, 24, 'P', 2.0, 10, 4, 0, 0, 0, 12, 12, 0, 10, 0, 0, 0, 0, 10, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(26, 5, 25, NULL, 2.2, 22, 10, 4, 2, 2, 14, 14, 2, 0, 0, 2, 0, 0, 12, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(27, 5, 26, NULL, 0.2, 6, 4, 0, 2, 0, 4, 4, 0, 2, 2, 0, 0, 0, 5, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(28, 5, 28, NULL, 4.4, 38, 18, 4, 4, 2, 30, 30, 2, 12, 2, 2, 0, 0, 27, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(29, 5, 29, 'G', 6.0, 20, 2, 0, 0, 0, 0, 0, 14, 2, 0, 2, 0, 0, 12, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(30, 5, 31, ' ', 6.0, 20, 2, 0, 0, 0, 0, 0, 14, 2, 0, 2, 0, 0, 12, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(31, 6, 32, 'P', 4.0, 28, 14, 4, 0, 0, 12, 12, 0, 4, 0, 0, 0, 0, 16, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(32, 6, 33, NULL, 0.4, 10, 6, 2, 0, 0, 8, 8, 0, 0, 2, 0, 0, 0, 6, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(33, 6, 34, NULL, 0.2, 10, 6, 4, 0, 0, 4, 4, 0, 0, 0, 0, 0, 0, 5, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(34, 6, 36, NULL, 6.0, 48, 26, 10, 0, 0, 24, 24, 0, 4, 2, 0, 0, 0, 27, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(35, 6, 37, 'G', 6.0, 22, 4, 2, 0, 0, 2, 2, 4, 0, 0, 0, 0, 0, 11, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(36, 6, 38, NULL, 0.2, 2, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 1, '2026-02-20 06:57:26', '2026-03-03 05:39:40'),
(37, 6, 39, NULL, 0.4, 4, 0, 0, 0, 0, 0, 0, 4, 0, 0, 0, 0, 0, 2, '2026-02-20 06:57:26', '2026-03-03 05:39:40'),
(38, 6, 41, ' ', 8.0, 28, 4, 2, 0, 0, 2, 2, 10, 0, 0, 0, 0, 0, 14, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(39, 7, 45, ' ', 0.0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(40, 8, 46, NULL, 4.2, 24, 10, 0, 6, 0, 8, 0, 4, 0, 2, 0, 0, 0, 13, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(41, 8, 47, NULL, 0.4, 4, 0, 0, 0, 0, 2, 0, 2, 2, 2, 0, 0, 0, 4, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(42, 8, 48, 'P', 0.0, 0, 0, 0, 0, 0, 2, 0, 0, 2, 0, 0, 0, 0, 1, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(43, 8, 49, NULL, 0.4, 6, 2, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 3, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(44, 8, 51, NULL, 6.4, 34, 12, 0, 6, 0, 12, 0, 8, 4, 4, 0, 0, 0, 21, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(45, 8, 52, NULL, 2.2, 8, 2, 0, 0, 0, 6, 6, 0, 8, 2, 0, 0, 0, 9, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(46, 8, 53, NULL, 4.0, 14, 8, 0, 0, 0, 4, 4, 0, 2, 0, 2, 0, 0, 9, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(47, 8, 54, 'G', 0.4, 4, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 2, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(48, 8, 56, ' ', 8.0, 26, 10, 0, 0, 0, 10, 10, 2, 10, 2, 2, 0, 0, 20, '2026-02-20 06:57:26', '2026-03-03 05:39:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `players`
--

CREATE TABLE `players` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `jersey_number` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `players`
--

INSERT INTO `players` (`id`, `team_id`, `name`, `jersey_number`, `created_at`, `updated_at`) VALUES
(3, 4, 'MATEO PLAZA', 6, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(4, 4, 'ELIAN GIMENEZ', 31, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(5, 4, 'LEONEL BLANCO', 16, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(6, 4, 'JOSE PALMA', 57, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(7, 4, 'Anonimo', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(8, 4, 'TOTALES', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(9, 5, 'MAXIMILIANO MOTA', 45, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(10, 5, 'BENJAMIN PEÑA', 2, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(11, 5, 'JUAN CARIAS', 54, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(12, 5, 'Anonimo', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(13, 5, 'TOTALES', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(14, 6, 'GABRIEL MOLINA', 8, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(15, 6, 'YONAIBER RAMIREZ', 53, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(16, 6, 'GABRIEL MANZANILLA', 24, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(17, 6, 'Anonimo', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(18, 6, 'TOTALES', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(19, 7, 'TAYLOR BONILLA', 22, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(20, 7, 'JUAN AUDRINES', 8, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(21, 7, 'JOAO RODRIGUEZ', 27, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(22, 7, 'Anonimo', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(23, 7, 'TOTALES', 0, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(24, 8, 'YEXAN MARTINEZ', 24, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(25, 8, 'DIEGO AGUADO', 11, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(26, 8, 'GEREMI SALCEDO', 14, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(27, 8, 'Anonimo', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(28, 8, 'TOTALES', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(29, 9, 'SAMUEL CELADA', 23, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(30, 9, 'Anonimo', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(31, 9, 'TOTALES', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(32, 10, 'JESUS TAITA', 28, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(33, 10, 'RAIMOND RAMIREZ', 25, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(34, 10, 'EMISAEL MELENDEZ', 31, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(35, 10, 'Anonimo', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(36, 10, 'TOTALES', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(37, 11, 'RODRIGO SALTRON', 99, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(38, 11, 'REGGIE VERDU', 58, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(39, 11, 'JOSE RODRIGUEZ', 4, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(40, 11, 'Anonimo', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(41, 11, 'TOTALES', 0, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(42, 12, 'Anonimo', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(43, 12, 'TOTALES', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(44, 13, 'Anonimo', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(45, 13, 'TOTALES', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(46, 14, 'JOSE BELISARIO', 20, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(47, 14, 'JESUS SILVA', 7, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(48, 14, 'ROYER PAEZ', 26, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(49, 14, 'MATHIAS FLORES', 14, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(50, 14, 'Anonimo', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(51, 14, 'TOTALES', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(52, 15, 'ROSMER HERNANDEZ', 51, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(53, 15, 'EDUARD FAGUNDEZ', 10, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(54, 15, 'GUISEPPE LINGUANTI', 13, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(55, 15, 'Anonimo', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(56, 15, 'TOTALES', 0, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(57, 16, 'JOSE PALMA', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(58, 16, 'DANIEL GONZALEZ', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(59, 16, 'LEONEL BLANCO', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(60, 16, 'MARIA MARTINEZ', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(61, 16, 'ELIAN JIMENEZ', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(62, 16, 'Anonimo', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(63, 16, 'TOTALES', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(64, 17, 'SANTIAGO GUTIERREZ', 16, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(65, 17, 'DANIEL RANGEL', 21, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(66, 17, 'DEINER MONGES', 10, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(67, 17, 'Anonimo', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(68, 17, 'TOTALES', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(69, 18, 'MATHIAS MENDOZA', 25, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(70, 18, 'CRISTOFER TINEO', 11, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(71, 18, 'Anonimo', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(72, 18, 'TOTALES', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(73, 19, 'LEONARDO MORFFE', 5, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(74, 19, 'DIEGO BLANCO', 27, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(75, 19, 'REINER ARMAS', 11, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(76, 19, 'DANNY ROSARIO', 17, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(77, 19, 'Anonimo', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(78, 19, 'TOTALES', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(79, 20, 'ADONIS MEDINA', 28, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(80, 20, 'LUCIANO CHIRINO', 17, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(81, 20, 'MATHIAS CORREA', 13, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(82, 20, 'JOSNIEL RAMOS', 8, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(83, 20, 'Anonimo', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(84, 20, 'TOTALES', 0, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(85, 21, 'MILAN BORGES', 24, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(86, 21, 'MATIAS GUZMAN', 12, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(87, 21, 'JOAO RODRIGUEZ', 27, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(88, 21, 'Anonimo', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(89, 21, 'TOTALES', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(90, 22, 'AROON LOPEZ', 3, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(91, 22, 'NELKIM PEREZ', 44, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(92, 22, 'DEYKER FEBRE', 12, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(93, 22, 'THIAGO VEGA', 2, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(94, 22, 'Anonimo', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(95, 22, 'TOTALES', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(96, 23, 'ESTEBAN VILLARREAL', 30, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(97, 23, 'SANTIAGO YANEZ', 44, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(98, 23, 'LUCAS CORASPE', 17, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(99, 23, 'Anonimo', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(100, 23, 'TOTALES', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(101, 24, 'UZIEL HEREDIA', 10, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(102, 24, 'CHRISTOFER CARDONA', 44, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(103, 24, 'FABIAN TORRES', 3, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(104, 24, 'Anonimo', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(105, 24, 'TOTALES', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(106, 25, 'XAVIER BENITEZ', 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(107, 25, 'GHANDI BRAVO', 20, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(108, 25, 'ANGEL BLANCO', 11, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(109, 25, 'Anonimo', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(110, 25, 'TOTALES', 0, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(111, 26, 'JOSE BELISARIO', 20, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(112, 26, 'GABRIEL GONZALEZ', 15, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(113, 26, 'SAMUEL MARTINEZ', 31, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(114, 26, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(115, 26, 'TOTALES', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(116, 27, 'JHOISBER LOPEZ', 22, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(117, 27, 'DANIEL LOPEZ', 20, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(118, 27, 'GEREMI SALCEDO', 14, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(119, 27, 'ANTHONY COLINA', 27, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(120, 27, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(121, 27, 'TOTALES', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(122, 28, 'SEBASTIAN SILVA', 3, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(123, 28, 'ANGEL GONZALEZ', 20, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(124, 28, 'JOSHIEL RAMOS', 8, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(125, 28, 'SANTIAGO SANTANA', 12, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(126, 28, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(127, 28, 'TOTALES', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(128, 29, 'CRISTOFER TINEO', 11, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(129, 29, 'GABRIEL MOLINA', 8, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(130, 29, 'JESUS RIASCO', 16, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(131, 29, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(132, 29, 'TOTALES', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(133, 30, 'ALBERT CASIANNI', 18, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(134, 30, 'SEBASTIAN LUGO', 19, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(135, 30, 'DIEGO MATA', 10, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(136, 30, 'ADRIAN GOMEZ', 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(137, 30, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(138, 30, 'TOTALES', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(139, 31, 'LIANKEL MUÑOZ', 18, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(140, 31, 'JONAS MARENCO', 24, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(141, 31, 'LEANDER RAMOS', 42, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(142, 31, 'CARLOS BRICEÑO', 24, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(143, 31, 'Anonimo', 0, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(144, 31, 'TOTALES', 0, '2026-02-07 05:53:24', '2026-02-07 05:53:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('AmIuvJ8ClQU4H47vDDItaau6GBnJh2YqOvkWrNm6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFpDOWFlM3VJZ2d2SXc1UlAyNUJyeldtOW9HakhuMHdXYkZ6QUtkYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9lc3RhZGlzdGljYXM/cGFnZT0xIjtzOjU6InJvdXRlIjtzOjExOiJzdGF0cy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1772502087),
('ARSuTxUKSGeDeyDQGxDqAPAPbmbvssWYlLS3Olv9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzRMN1JTQU1zS25CdW9XV0xlUEs4SkFjeml6elNqbWpzSmViQmJEYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYW1lcyI7czo1OiJyb3V0ZSI7czoxMToiZ2FtZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1770429731),
('bQpfyJtPnWevF7AFLEmO0rLhAGpFOoJglSDtwcc8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1ROb09EdjZmdlZnNzM4bG1mRENzQUVVaUtlWnJlNnkwY0tVaVJkbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWxrL2luZGV4IjtzOjU6InJvdXRlIjtzOjE0OiJzaG93VXBsb2FkRm9ybSI7fX0=', 1770876183),
('FAhrWbzvP1NxBuMwt2BztTAGfeU2f4rxLCityx6E', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0JDRGRvT1RFQmNsMVVPQkMzTEhzZ2JQaUtZWmtiRkdYYUI0dGdDNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWxrL2luZGV4IjtzOjU6InJvdXRlIjtzOjE0OiJzaG93VXBsb2FkRm9ybSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770874877),
('IrS3kaLVGMej2EFiisW1tsqElky7M7SXu2Y0E2va', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNE1PWktqS2xOSkhqNzBiVHBXUlNHdkRpMHIyMGFrblBMUkZDZmtXNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VyIjtzOjU6InJvdXRlIjtzOjExOiJ1c2Vycy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1770350667),
('RrXvZ7KoGQYbIhYHeSBkeZIafIe0xludSDpTj216', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTnFDS0x4TFhhVUxydW96WlB6Y0I5dk1RWTZXaGFHSmw4V2lWUzM5UyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idWxrL2luZGV4IjtzOjU6InJvdXRlIjtzOjE0OiJzaG93VXBsb2FkRm9ybSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1771556251);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `stats`
--

CREATE TABLE `stats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_id` bigint(20) UNSIGNED NOT NULL,
  `player_id` bigint(20) UNSIGNED NOT NULL,
  `pos` varchar(5) DEFAULT NULL,
  `action` varchar(50) DEFAULT 'batting',
  `vb` int(11) DEFAULT 0,
  `ca` int(11) DEFAULT 0,
  `h` int(11) DEFAULT 0,
  `2h` int(11) DEFAULT 0,
  `3h` int(11) DEFAULT 0,
  `hr` int(11) DEFAULT 0,
  `ba` decimal(5,3) DEFAULT 0.000,
  `ci` int(11) DEFAULT 0,
  `bb` int(11) DEFAULT 0,
  `gp` int(11) DEFAULT 0,
  `sf` int(11) DEFAULT 0,
  `k` int(11) DEFAULT 0,
  `br` int(11) DEFAULT 0,
  `al` int(11) DEFAULT 0,
  `ij` decimal(10,2) DEFAULT 0.00,
  `ja` int(11) DEFAULT 0,
  `alj` int(10) DEFAULT NULL,
  `in2` int(11) DEFAULT 0,
  `e2` int(11) DEFAULT 0,
  `in3` int(11) DEFAULT 0,
  `e3` int(11) DEFAULT 0,
  `in4` int(11) DEFAULT 0,
  `e4` int(11) DEFAULT 0,
  `in5` int(11) DEFAULT 0,
  `e5` int(11) DEFAULT 0,
  `in6` int(11) DEFAULT 0,
  `e6` int(11) DEFAULT 0,
  `in7` int(11) DEFAULT 0,
  `e7` int(11) DEFAULT 0,
  `in8` int(11) DEFAULT 0,
  `e8` int(11) DEFAULT 0,
  `in9` int(11) DEFAULT 0,
  `e9` int(11) DEFAULT 0,
  `jersey_number` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `stats`
--

INSERT INTO `stats` (`id`, `game_id`, `player_id`, `pos`, `action`, `vb`, `ca`, `h`, `2h`, `3h`, `hr`, `ba`, `ci`, `bb`, `gp`, `sf`, `k`, `br`, `al`, `ij`, `ja`, `alj`, `in2`, `e2`, `in3`, `e3`, `in4`, `e4`, `in5`, `e5`, `in6`, `e6`, `in7`, `e7`, `in8`, `e8`, `in9`, `e9`, `jersey_number`, `created_at`, `updated_at`) VALUES
(13, 3, 3, '614', 'batting', 12, 0, 0, 0, 0, 0, 1.000, 0, 6, 0, 0, 10, 0, 18, 8.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 6, '2026-02-20 06:57:23', '2026-03-03 05:39:39'),
(14, 3, 4, '41', 'batting', 8, 0, 2, 2, 0, 0, 0.000, 0, 0, 0, 0, 0, 0, 8, 8.00, 2, 40, 0, 0, 0, 0, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 31, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(15, 3, 5, '23', 'batting', 0, 0, 0, 0, 0, 0, 1.000, 0, 0, 4, 0, 0, 0, 4, 8.00, 2, 40, 10, 0, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 16, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(16, 3, 6, '32', 'batting', 8, 0, 4, 2, 0, 0, 0.000, 0, 2, 0, 0, 4, 0, 10, 8.00, 2, 40, 4, 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 57, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(17, 3, 7, '0', 'batting', 0, 0, 0, 0, 0, 0, 2.000, 0, 0, 0, 0, 0, 0, 0, 40.00, 8, 160, 14, 0, 8, 0, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(18, 3, 8, '5', 'batting', 28, 0, 6, 4, 0, 0, 0.000, 0, 8, 4, 0, 14, 0, 40, 8.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(19, 3, 9, '13', 'batting', 20, 0, 2, 0, 0, 0, 2.000, 4, 2, 0, 0, 14, 0, 22, 4.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 45, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(20, 3, 10, '1', 'batting', 4, 0, 2, 0, 0, 0, 0.000, 0, 4, 0, 0, 2, 0, 8, 6.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(21, 3, 11, '51', 'batting', 10, 0, 0, 0, 0, 0, 0.000, 0, 0, 0, 0, 10, 0, 10, 4.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 54, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(22, 3, 12, '0', 'batting', 0, 18, 0, 0, 0, 0, 5.000, 16, 0, 0, 0, 0, 0, 0, 76.00, 18, 360, 52, 0, 0, 0, 8, 0, 0, 0, 4, 0, 0, 0, 4, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(23, 3, 13, '35', 'batting', 34, 2, 4, 0, 0, 0, 0.000, 0, 6, 0, 0, 26, 0, 40, 10.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(24, 4, 14, '7', 'batting', 24, 0, 8, 0, 0, 0, 0.000, 0, 4, 0, 0, 10, 0, 28, 2.20, 2, 46, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 8, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(25, 4, 15, '8', 'batting', 10, 0, 4, 0, 2, 0, 0.000, 0, 0, 0, 0, 2, 0, 10, 6.00, 2, 46, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 53, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(26, 4, 16, '28', 'batting', 6, 2, 4, 0, 2, 0, 1.000, 0, 0, 0, 0, 0, 4, 6, 8.20, 2, 46, 10, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 24, '2026-02-20 06:57:24', '2026-03-03 05:39:39'),
(27, 4, 17, '0', 'batting', 0, 10, 0, 0, 0, 0, 2.000, 4, 0, 0, 0, 0, 20, 0, 63.40, 18, 414, 14, 0, 20, 0, 6, 0, 4, 0, 0, 0, 0, 0, 0, 0, 4, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(28, 4, 18, '14', 'batting', 40, 0, 16, 0, 4, 0, 0.000, 0, 4, 0, 0, 12, 0, 44, 2.20, 2, 46, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(29, 4, 19, '4', 'batting', 24, 0, 0, 0, 0, 0, 0.000, 0, 6, 4, 0, 12, 0, 34, 4.00, 2, 44, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 22, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(30, 4, 20, '4', 'batting', 8, 2, 4, 0, 0, 0, 1.000, 0, 0, 2, 0, 4, 6, 10, 6.00, 2, 44, 0, 0, 0, 0, 4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 8, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(31, 4, 21, '61', 'batting', 2, 2, 0, 0, 0, 0, 4.000, 4, 0, 0, 0, 0, 4, 2, 10.00, 2, 44, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 0, 0, 27, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(32, 4, 22, '0', 'batting', 0, 24, 0, 0, 0, 0, 9.000, 8, 0, 0, 0, 0, 26, 0, 78.00, 24, 528, 36, 0, 8, 0, 8, 0, 4, 0, 2, 0, 0, 0, 4, 0, 4, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(33, 4, 23, '16', 'batting', 34, 0, 4, 0, 0, 0, 0.000, 0, 6, 6, 0, 16, 0, 46, 2.00, 2, 44, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:24', '2026-03-03 05:39:40'),
(34, 5, 24, '6', 'batting', 10, 0, 4, 0, 0, 0, 0.000, 0, 10, 0, 0, 0, 0, 20, 4.40, 2, 24, 0, 0, 0, 0, 0, 0, 0, 0, 6, 0, 0, 0, 0, 0, 0, 0, 24, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(35, 5, 25, '8', 'batting', 22, 0, 10, 4, 2, 2, 0.000, 0, 0, 0, 2, 2, 0, 24, 4.40, 2, 24, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 11, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(36, 5, 26, '13', 'batting', 6, 0, 4, 0, 2, 0, 0.000, 0, 2, 2, 0, 0, 0, 10, 4.40, 2, 24, 0, 0, 6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 14, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(37, 5, 27, '0', 'batting', 0, 0, 0, 0, 0, 0, 1.000, 0, 0, 0, 0, 0, 0, 0, 26.40, 10, 120, 4, 0, 10, 0, 0, 0, 0, 0, 6, 0, 0, 0, 2, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(38, 5, 28, '71', 'batting', 38, 0, 18, 4, 4, 2, 0.000, 0, 12, 2, 2, 2, 0, 54, 4.40, 2, 24, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(39, 5, 29, 'be', 'batting', 20, 2, 2, 0, 0, 0, 0.000, 0, 2, 0, 2, 14, 0, 24, 0.00, 2, 54, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 23, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(40, 5, 30, '0', 'batting', 0, 56, 0, 0, 0, 0, 15.000, 40, 0, 0, 0, 0, 12, 0, 54.00, 18, 486, 14, 0, 4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 4, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(41, 5, 31, '2', 'batting', 20, 2, 2, 0, 0, 0, 5.000, 8, 2, 0, 2, 14, 0, 24, 6.00, 2, 54, 14, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(42, 6, 32, '18', 'batting', 28, 0, 14, 4, 0, 0, 0.000, 0, 4, 0, 0, 0, 0, 32, 2.00, 2, 28, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 28, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(43, 6, 33, '1', 'batting', 10, 0, 6, 2, 0, 0, 0.000, 0, 0, 2, 0, 0, 0, 12, 4.00, 2, 28, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 25, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(44, 6, 34, '41', 'batting', 10, 0, 6, 4, 0, 0, 0.000, 0, 0, 0, 0, 0, 0, 10, 6.00, 2, 28, 0, 0, 0, 0, 4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 31, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(45, 6, 35, '0', 'batting', 0, 4, 0, 0, 0, 0, 3.000, 2, 0, 0, 0, 0, 0, 0, 42.00, 16, 224, 0, 0, 16, 0, 4, 0, 8, 0, 12, 8, 4, 0, 2, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(46, 6, 36, '84', 'batting', 48, 0, 26, 10, 0, 0, 1.000, 2, 4, 2, 0, 0, 0, 54, 6.00, 2, 28, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, NULL, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(47, 6, 37, '14', 'batting', 22, 2, 4, 2, 0, 0, 2.000, 2, 0, 0, 0, 4, 0, 22, 2.00, 2, 54, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 99, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(48, 6, 38, '1', 'batting', 2, 4, 0, 0, 0, 0, 1.000, 0, 0, 0, 0, 2, 2, 2, 6.00, 2, 54, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 58, '2026-02-20 06:57:25', '2026-03-03 05:39:40'),
(49, 6, 39, '9', 'batting', 4, 0, 0, 0, 0, 0, 0.000, 0, 0, 0, 0, 4, 0, 4, 2.00, 2, 54, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 4, '2026-02-20 06:57:26', '2026-03-03 05:39:40'),
(50, 6, 40, '0', 'batting', 0, 42, 0, 0, 0, 0, 17.000, 28, 0, 0, 0, 0, 6, 0, 62.00, 14, 378, 16, 0, 12, 0, 4, 0, 8, 0, 16, 0, 0, 0, 0, 0, 4, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(51, 6, 41, '3', 'batting', 28, 0, 4, 2, 0, 0, 1.000, 2, 0, 0, 0, 10, 0, 28, 8.00, 2, 54, 0, 0, 12, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(52, 7, 42, '0', 'batting', 0, 40, 0, 0, 0, 0, 17.000, 28, 0, 0, 0, 0, 0, 0, 0.00, 16, 512, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(53, 7, 43, '0', 'batting', 0, 0, 0, 0, 0, 0, 0.000, 0, 0, 0, 0, 0, 0, 0, 0.00, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(54, 7, 44, '0', 'batting', 0, 88, 0, 0, 0, 0, 40.000, 60, 0, 0, 0, 0, 0, 0, 0.00, 34, 1224, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(55, 7, 45, '0', 'batting', 0, 0, 0, 0, 0, 0, 2.000, 0, 0, 0, 0, 0, 0, 0, 0.00, 2, 72, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(56, 8, 46, '17', 'batting', 24, 0, 10, 0, 6, 0, 0.000, 0, 0, 2, 0, 4, 0, 26, 2.40, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 20, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(57, 8, 47, '1', 'batting', 4, 0, 0, 0, 0, 0, 1.000, 2, 2, 2, 0, 2, 0, 8, 4.20, 2, 40, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 7, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(58, 8, 48, '8', 'batting', 0, 2, 0, 0, 0, 0, 1.000, 0, 2, 0, 0, 0, 4, 2, 8.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 26, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(59, 8, 49, '61', 'batting', 6, 0, 2, 0, 0, 0, 0.000, 0, 0, 0, 0, 2, 0, 6, 8.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, 0, 0, 14, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(60, 8, 50, '0', 'batting', 0, 14, 0, 0, 0, 0, 5.000, 2, 0, 0, 0, 0, 24, 0, 50.00, 14, 280, 16, 0, 8, 4, 6, 0, 12, 0, 6, 0, 2, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(61, 8, 51, '7', 'batting', 34, 4, 12, 0, 6, 0, 1.000, 0, 4, 4, 0, 8, 4, 42, 6.00, 2, 40, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(62, 8, 52, '2', 'batting', 8, 2, 2, 0, 0, 0, 3.000, 0, 8, 2, 0, 0, 0, 18, 6.40, 2, 42, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 51, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(63, 8, 53, '45', 'batting', 14, 4, 8, 0, 0, 0, 3.000, 2, 2, 0, 2, 0, 2, 18, 6.40, 2, 42, 0, 0, 0, 0, 2, 0, 2, 0, 0, 0, 0, 0, 0, 0, 0, 0, 10, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(64, 8, 54, '3', 'batting', 4, 0, 0, 0, 0, 0, 2.000, 4, 0, 0, 0, 2, 4, 4, 6.40, 2, 42, 0, 0, 14, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 13, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(65, 8, 55, '0', 'batting', 0, 16, 0, 0, 0, 0, 12.000, 10, 0, 0, 0, 0, 20, 0, 38.40, 14, 294, 2, 0, 14, 0, 10, 0, 14, 0, 8, 0, 2, 0, 4, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41'),
(66, 8, 56, '7', 'batting', 26, 2, 10, 0, 0, 0, 0.000, 0, 10, 2, 2, 2, 2, 40, 6.40, 2, 42, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 2, 0, 0, 0, 0, 0, NULL, '2026-02-20 06:57:26', '2026-03-03 05:39:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `league_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `teams`
--

INSERT INTO `teams` (`id`, `name`, `category_id`, `league_id`, `created_at`, `updated_at`) VALUES
(4, 'BRAVOS-16-C-PT', 7, 6, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(5, 'BRAVOS-16-B-PT', 7, 6, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(6, 'BRAVOS-16-C-PI', 8, 6, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(7, 'BRAVOS-16-B-PI', 8, 6, '2026-02-06 06:37:51', '2026-02-06 06:37:51'),
(8, 'BRAVOS-16-D-I', 9, 6, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(9, 'BRAVOS-16-C-I', 9, 6, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(10, 'BRAVOS-16-B-I', 9, 6, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(11, 'BRAVOS-16-A-I', 9, 6, '2026-02-06 06:37:52', '2026-02-06 06:37:52'),
(12, 'BRAVOS-16-B', 10, 6, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(13, 'BRAVOS-16-A', 10, 6, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(14, 'DODGERS-C', 9, 6, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(15, 'DODGERS-B', 9, 6, '2026-02-06 06:37:53', '2026-02-06 06:37:53'),
(16, 'BRAVOS16 C PP', 7, 6, '2026-02-07 05:53:20', '2026-02-07 05:53:20'),
(17, 'DODGERS PP', 7, 6, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(18, 'BRAVOS16 C PI', 8, 6, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(19, 'DODGERS A PI', 8, 6, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(20, 'DODGERS B PI', 8, 6, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(21, 'BRAVOS16 B PI', 8, 6, '2026-02-07 05:53:21', '2026-02-07 05:53:21'),
(22, 'ALPHAS', 8, 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(23, 'AZULEJOS', 8, 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(24, 'BRAVOS16 A', 8, 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(25, 'INCAS A', 8, 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(26, 'DODGERS C I', 9, 6, '2026-02-07 05:53:22', '2026-02-07 05:53:22'),
(27, 'BRAVOS16 D I', 9, 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(28, 'DODGERS B', 8, 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(29, 'BRAVOS16 C', 8, 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(30, 'ALPHAS I', 9, 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23'),
(31, 'AZULEJOS I', 9, 6, '2026-02-07 05:53:23', '2026-02-07 05:53:23');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'pruebas', 'pruebas2@admin.com', NULL, '$2y$12$k7urTpy0Smgmgq9Ynrz.nemFfujyPDhzelYs61TkEIog8tiYCSNfi', NULL, '2026-01-27 05:27:35', '2026-01-27 05:27:42');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indices de la tabla `carga`
--
ALTER TABLE `carga`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `leagues`
--
ALTER TABLE `leagues`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `pitcher_stats`
--
ALTER TABLE `pitcher_stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_id` (`game_id`),
  ADD KEY `player_id` (`player_id`);

--
-- Indices de la tabla `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_id` (`game_id`),
  ADD KEY `player_id` (`player_id`);

--
-- Indices de la tabla `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carga`
--
ALTER TABLE `carga`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `leagues`
--
ALTER TABLE `leagues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pitcher_stats`
--
ALTER TABLE `pitcher_stats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `players`
--
ALTER TABLE `players`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- AUTO_INCREMENT de la tabla `stats`
--
ALTER TABLE `stats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pitcher_stats`
--
ALTER TABLE `pitcher_stats`
  ADD CONSTRAINT `pitcher_stats_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pitcher_stats_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `stats`
--
ALTER TABLE `stats`
  ADD CONSTRAINT `stats_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stats_ibfk_2` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
