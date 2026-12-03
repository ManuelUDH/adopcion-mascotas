-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: adopcion_mascotas
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `adopcion_mascotas`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `adopcion_mascotas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `adopcion_mascotas`;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-0abdbee57b65764ded622d79d1c25fcd','i:2;',1796161329),('laravel-cache-0abdbee57b65764ded622d79d1c25fcd:timer','i:1796161329;',1796161329),('laravel-cache-19168f2d631d737ae02504f8faa16f44','i:1;',1796323254),('laravel-cache-19168f2d631d737ae02504f8faa16f44:timer','i:1796323254;',1796323254),('laravel-cache-974954b6c0fda2ed24ed074f4a267d56','i:1;',1796167535),('laravel-cache-974954b6c0fda2ed24ed074f4a267d56:timer','i:1796167535;',1796167535),('laravel-cache-admin@ado|127.0.0.1','i:2;',1796161330),('laravel-cache-admin@ado|127.0.0.1:timer','i:1796161330;',1796161330),('laravel-cache-b2357a4da3ea040f737ec364f0dccd0a','i:1;',1796322679),('laravel-cache-b2357a4da3ea040f737ec364f0dccd0a:timer','i:1796322679;',1796322679),('laravel-cache-e0e06dccb8fbebed9fa6c39ddf5d63c9','i:2;',1796323350),('laravel-cache-e0e06dccb8fbebed9fa6c39ddf5d63c9:timer','i:1796323350;',1796323350);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mascotas`
--

DROP TABLE IF EXISTS `mascotas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mascotas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `especie` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `raza` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `edad_anios` decimal(4,1) NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `requisitos` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refugio` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Disponible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mascotas`
--

LOCK TABLES `mascotas` WRITE;
/*!40000 ALTER TABLE `mascotas` DISABLE KEYS */;
INSERT INTO `mascotas` VALUES (1,'Luna','Perro','Labrador',2.0,'Perra juguetona, vacunada y muy cariñosa con niños.','Patio cercado y compromiso de paseos diarios.',NULL,'Refugio Patitas','Disponible','2026-12-02 02:35:48','2026-12-02 04:29:18'),(2,'Michi','Gato','Siamés',1.0,'Gato tranquilo, esterilizado y acostumbrado a interiores.','Departamento o casa con mallas de protección.',NULL,'Refugio Patitas','Disponible','2026-12-02 02:35:48','2026-12-02 02:35:48'),(3,'CANELIN','Perro','Cocker Spaniel',3.0,'Perra sociable, dócil y acostumbrada a convivir en familia.','Hogar con tiempo disponible y controles veterinarios.',NULL,'Refugio Patitas','Adoptada','2026-12-02 02:35:48','2026-12-02 04:28:26'),(4,'Zeus','Perro','Pastor Alemán',2.0,'Perro activo e inteligente, ideal para caminatas largas.','Espacio amplio y experiencia previa con perros grandes.',NULL,'Refugio Patitas','En proceso','2026-12-02 02:35:48','2026-12-02 02:35:48'),(6,'Rocky','Perro','Mestizo',4.0,'Perro guardián, noble y muy leal con su familia.','Espacio amplio y experiencia con perros medianos.',NULL,'Huellas Felices','Adoptada','2026-12-02 02:35:48','2026-12-02 04:29:16'),(7,'Nala','Gato','Mestizo',3.0,'Gata independiente, limpia y muy tranquila.','Hogar tranquilo sin perros agresivos.','mascotas/NkyMZsxB6FlBcVJ9BOLJz3LUoDR7e2QZK9wBIU8a.webp','Huellas Felices','Adoptada','2026-12-02 02:35:48','2026-12-03 23:42:44'),(8,'Simba','Gato','Naranja Atigrado',2.0,'Gato juguetón y sociable con otros gatos.','Compromiso de cuidado veterinario anual.',NULL,'Huellas Felices','Adoptada','2026-12-02 02:35:48','2026-12-02 02:35:48'),(9,'Toby','Perro','Beagle',1.0,'Perro joven lleno de energía y muy amigable.','Disponibilidad de tiempo para entrenamiento y paseos.',NULL,'Hogar Animal','Disponible','2026-12-02 02:35:48','2026-12-02 02:35:48'),(10,'Mía','Gato','Persa',2.0,'Gata de pelo largo, muy dócil y cariñosa.','Cepillado frecuente y ambiente interior.',NULL,'Hogar Animal','Disponible','2026-12-02 02:35:48','2026-12-02 02:35:48'),(11,'tobby','Perro','labrador',2.0,'es un animal muy amigable','tener espacio y paciencia','mascotas/pNVumjwvveiHRoUBEAajPYOE7wCAmgOdAcPHnEPV.webp','Refugio Patitas','Disponible','2026-12-02 04:28:09','2026-12-03 23:40:13'),(12,'Ronny','Perro','salchicha',1.0,'en adopción lindo can con 11 meses','ser paciente, tener buen ambiente en el lugar que vivirá','mascotas/gfysxTFVrPt58pXKYukopV9NMHxWnJ2AV9ZiZyRF.webp','Refugio Patitas','Disponible','2026-12-03 23:41:09','2026-12-03 23:41:09'),(13,'Bills','Gato','angora',2.0,'gato sin pelaje, ojos azules','tener cuidado intensivo con su piel','mascotas/ya8Ae8rCQTVydO3zQJDLOwmWadjroHaMAdm3GIdb.webp','Huellas Felices','Disponible','2026-12-03 23:42:09','2026-12-03 23:42:09');
/*!40000 ALTER TABLE `mascotas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_10_000000_add_role_to_users_table',1),(5,'2026_11_10_100000_create_mascotas_table',1),(6,'2026_11_10_100001_create_solicitudes_table',1),(7,'2026_11_19_100000_create_visitas_table',1),(8,'2026_11_19_100001_add_requisitos_foto_to_mascotas_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('1bQebG63OQNPgUeOYSeaYpiacpENhpRfnH09QbfU',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-PE) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiI5TTRjVkUydXBya0JLdmkxYlpSTUNoRDRtUE1hekZhb3NkU25JNTlGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJ3ZWxjb21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796323488),('7TR9tR5OM1R6NQuuIqAfZbToWK215y2N6QiOOk72',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-PE) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJ2UWFtV3E1UTZZUVFadHBwQVRJZGlvaENuVTFXS1lIY2hCM1lkMzhqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJ3ZWxjb21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796322225),('Cg29HceuaAH8WDF1nHDsJs7iVNcVXNUVZOL6eqLS',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJvT1pKcTVOQTdmdVlzaTlJb3ZmWExiNjM0dFBtQll4NXZ0dVBFY2R1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcLz9wYWdlPTEiLCJyb3V0ZSI6IndlbGNvbWUifX0=',1796323538),('NtBozvyDSHomlT4pyxs5KiwbkRtKjWmTW11dupf5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-PE) WindowsPowerShell/5.1.26100.9818','eyJfdG9rZW4iOiJhdThpZXdlZzZPS2dhV3A5SWk5cTNOeHRZdnRRTnVncWxhcEt0anB3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJ3ZWxjb21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796323084);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitudes`
--

DROP TABLE IF EXISTS `solicitudes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitudes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `mascota_id` bigint unsigned NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vivienda` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `motivo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `solicitudes_user_id_foreign` (`user_id`),
  KEY `solicitudes_mascota_id_foreign` (`mascota_id`),
  CONSTRAINT `solicitudes_mascota_id_foreign` FOREIGN KEY (`mascota_id`) REFERENCES `mascotas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `solicitudes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitudes`
--

LOCK TABLES `solicitudes` WRITE;
/*!40000 ALTER TABLE `solicitudes` DISABLE KEYS */;
INSERT INTO `solicitudes` VALUES (1,5,3,'962418320','Jr. Huallayco 458, Huánuco','casa','Contamos con patio amplio y experiencia cuidando perros pequeños en familia.','Aprobada','2026-12-02 02:35:48','2026-12-02 02:35:48'),(2,6,8,'945123890','Av. Universitaria 1120, Pillco Marca','departamento','Vivo en departamento con mallas de seguridad y trabajo desde casa.','Aprobada','2026-12-02 02:35:48','2026-12-02 02:35:48'),(3,4,7,'999888777','Jr. Los Pinos 123, Amarilis','casa','Quiero darle un hogar tranquilo con espacio y mucho cariño.','Aprobada','2026-12-02 02:35:48','2026-12-02 02:41:41'),(4,7,1,'987654321','Jr. Dos de Mayo 890, Huánuco','casa','Busco una compañera activa para salir a caminar todas las mañanas.','Rechazada','2026-12-02 02:35:48','2026-12-02 04:29:17'),(5,5,4,'962418320','Jr. Huallayco 458, Huánuco','casa','Tenemos jardín cercado y disponibilidad para paseos diarios y entrenamiento.','Pendiente','2026-12-02 02:35:48','2026-12-02 02:35:48'),(6,6,6,'945123890','Av. Universitaria 1120, Pillco Marca','departamento','Me gustaría adoptar un perro guardián para acompañarme en casa.','Rechazada','2026-12-02 02:35:48','2026-12-02 02:35:48'),(7,4,6,'987654321','jr .huanuco 123','casa','deseo adoptar por que me gustan los animales y los perros','Aprobada','2026-12-02 04:25:57','2026-12-02 04:29:16');
/*!40000 ALTER TABLE `solicitudes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'usuario',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrador','admin@adopcion.test','administrador','2026-12-02 02:35:45','$2y$12$wmrgu8TEw/aiL6.1b6sfGeKB51GTzoXxa1CQtwlEQpk2V0ViRhh6y',NULL,'2026-12-02 02:35:45','2026-12-02 02:35:45'),(2,'Refugio Patitas','refugio@adopcion.test','refugio','2026-12-02 02:35:46','$2y$12$PoHz5uZNyTDuKgjZa6iFO.qgJuNxwOA7DQ1/xYXfSdtxyJ9e1W31.',NULL,'2026-12-02 02:35:46','2026-12-02 02:35:46'),(3,'Huellas Felices','contacto@huellasfelices.pe','refugio','2026-12-02 02:35:46','$2y$12$MsouZFZBozdy6x7ofYbnxujAN0ZDm3cQT4DaaKSmXKgeVc5CZ309O',NULL,'2026-12-02 02:35:46','2026-12-02 02:35:46'),(4,'Usuario Adoptante','usuario@adopcion.test','usuario','2026-12-02 02:35:47','$2y$12$0jPluMdT2LOSWxjCEta5M.Cn7eRe8UWvS.Kjd2WU4UPloMZvsAzKm',NULL,'2026-12-02 02:35:47','2026-12-02 02:35:47'),(5,'María Fernanda Gómez','maria.gomez@gmail.com','usuario','2026-12-02 02:35:47','$2y$12$b1DSxGUljciRNGvWdAGSNe9bAyh5GZoz2n/FwG67Ena30tXZtWKP.',NULL,'2026-12-02 02:35:47','2026-12-02 02:35:47'),(6,'Carlos Mendoza Ríos','carlos.mendoza@gmail.com','usuario','2026-12-02 02:35:48','$2y$12$uI/vp/CoPBalEmeACEjenOoXFLIY0Yb0qyrcJjCf4tvGQJtgRxTPq',NULL,'2026-12-02 02:35:48','2026-12-02 02:35:48'),(7,'Lucía Torres Vega','lucia.torres@gmail.com','usuario','2026-12-02 02:35:48','$2y$12$SlTsBnKoU/uCn3oDoQV64.RTzQW/Yr1f2LPxpWgRcQ.blXa6Yk3Pi',NULL,'2026-12-02 02:35:48','2026-12-02 02:35:48');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitas`
--

DROP TABLE IF EXISTS `visitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `visitas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `solicitud_id` bigint unsigned NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `observaciones` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `visitas_solicitud_id_foreign` (`solicitud_id`),
  CONSTRAINT `visitas_solicitud_id_foreign` FOREIGN KEY (`solicitud_id`) REFERENCES `solicitudes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitas`
--

LOCK TABLES `visitas` WRITE;
/*!40000 ALTER TABLE `visitas` DISABLE KEYS */;
INSERT INTO `visitas` VALUES (1,1,'2026-12-04','10:30:00','visita','Verificación de patio cercado en Jr. Huallayco 458.','2026-12-02 02:35:48','2026-12-02 02:35:48'),(2,2,'2026-12-06','16:00:00','entrevista','Entrevista presencial con el adoptante y revisión de mallas.','2026-12-02 02:35:48','2026-12-02 02:35:48'),(3,1,'2026-12-30','03:00:00','visita',NULL,'2026-12-02 04:29:44','2026-12-02 04:29:44');
/*!40000 ALTER TABLE `visitas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 13:53:41
