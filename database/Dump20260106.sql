-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: bienesraices_crud
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `apellido` varchar(60) NOT NULL,
  `email` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES (1,'Xavier Alejandro','Lopez','xavier@gmail.com','$2y$12$pBaJFn/gsLgD1zHdJTNQ2uDzcN5MnfkssfosPb2PV0B9X7.B4euCK',NULL),(2,'Diego Rea','Morales','diego@gmail.com','$2y$12$JDK6Zrg0xh3UfPd/n0zwbO0bfgtRAaMm3C9qzjbRqacvMF5pdZIxW',NULL),(3,'Joshua Robert','Lopez','xavier1@gmail.com','$2y$12$n/2ltQzZMOqMkL/KCvMAGOQHSiXjaEm1XvmjBpY..TAj6.xGojJEi','d86761eda36a6a108a758c40bd4fc59b.jpg'),(4,'Diego Rea','Morales','1234@gmail.com','$2y$12$LCOSFYvbGctJjU5ijHmTl.W15Mc/SXdCnQGWmAFKSjUq0Xc2EuKNe',NULL),(5,'Wuicho','Lopez','persona@gmail.com','$2y$12$8e6UK8MYYDYzqYj.MA5V.O2OoFYdDe255VAC.CDqZ8ZrdURzCtPQS','574e012eb69c5e48d1928d14d6f18753.jpg'),(6,'Diego Rea','Morales','persona2@gmail.com','$2y$12$4HUWxHMERcJfyFj/4W6JXuazbVoWIl1wczKts14tBjg7CQg2dD6um','d20d74121bd160e13c78e18bebb3d2a2.jpg'),(7,'Diego Rea ','Morales','usuario@gmail.com','$2y$12$GrW.JWmsaxmRkkxdJh2fiOuTcQ7AX4EpJYXgu0jlptcLj/Hfi6Bly','f9b0fd1e151d39d1c03972bbed219e57.jpg');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `propiedades`
--

DROP TABLE IF EXISTS `propiedades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `propiedades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(45) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `descripcion` longtext,
  `habitaciones` int DEFAULT NULL,
  `wc` int DEFAULT NULL,
  `estacionamiento` int DEFAULT NULL,
  `creado` date DEFAULT NULL,
  `vendedores_id` int NOT NULL,
  `imagen1` varchar(255) DEFAULT NULL,
  `imagen2` varchar(255) DEFAULT NULL,
  `imagen3` varchar(255) DEFAULT NULL,
  `en_oferta` tinyint DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_propiedades_vendedores_idx` (`vendedores_id`),
  CONSTRAINT `fk_propiedades_vendedores` FOREIGN KEY (`vendedores_id`) REFERENCES `vendedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `propiedades`
--

LOCK TABLES `propiedades` WRITE;
/*!40000 ALTER TABLE `propiedades` DISABLE KEYS */;
INSERT INTO `propiedades` VALUES (42,'Casa En Los Bosques',5000000.00,'cc58f1c3a857acc00bb17d3462fa1ea9.jpg','Linda Casa Recien Amueblada rodeada de Naturaleza Pura , a un Excelente Precio ideal para ti.',2,1,2,'2025-11-20',7,'a4f267e5b843eb8b168e2cad1fdb764b.jpg','37386d7bc73e0d4e229bf1f8b6c5628c.jpg','98ccdf0044b65ebb2a18ffd9708f6d66.jpeg',0);
/*!40000 ALTER TABLE `propiedades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resenas`
--

DROP TABLE IF EXISTS `resenas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resenas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vendedor_id` int NOT NULL,
  `usuario_nombre` varchar(60) DEFAULT NULL,
  `comentario` text,
  `calificacion` int DEFAULT NULL,
  `cliente_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendedor_id` (`vendedor_id`),
  CONSTRAINT `resenas_ibfk_1` FOREIGN KEY (`vendedor_id`) REFERENCES `vendedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resenas`
--

LOCK TABLES `resenas` WRITE;
/*!40000 ALTER TABLE `resenas` DISABLE KEYS */;
INSERT INTO `resenas` VALUES (10,10,'Xavier Alejandro','a no mames',5,NULL),(11,10,'A no manches','1213',5,3),(12,7,'Joshua ','Excelente Atencion , me ayudo en todas mis dudas y pude comprar la casa de mis sueños',5,3);
/*!40000 ALTER TABLE `resenas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) DEFAULT NULL,
  `password` char(60) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (8,'correo@correo.com','$2y$12$7BBTZtVJr4TozCYSRdR2Be3/JvWBHpV1vmxX1qbVAQuGdXExgHXyS');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendedores`
--

DROP TABLE IF EXISTS `vendedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vendedores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  `apellido` varchar(45) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `descripcion` text,
  `imagen` varchar(255) DEFAULT NULL,
  `password` varchar(60) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendedores`
--

LOCK TABLES `vendedores` WRITE;
/*!40000 ALTER TABLE `vendedores` DISABLE KEYS */;
INSERT INTO `vendedores` VALUES (7,'Susana Lopez','De La Torre','8714053309','Soy una Agente Inmobiliaria Con Mas de 5 Años De Experiencia En Este Campo ,  Mi principal Prioridad Es Tu Bienestar .','41e785cacdd3ffb9e10b77e9e537e8d0.jpg',NULL,NULL),(8,'Luis Carlos','Vasquez','87134567','Mi Nombre es Luis Carlos , un Agente Inmobiliario con mas de 15 años de experiencia.','88a8b0e6d04048f09eec74390f92e2d3.jpg',NULL,NULL),(10,'Rodrigo','Lopez','8717437865','Soy un Agente Inmobiliario con más de 10 años de experiencia con gran cantidad de referencias, me encantaría ayudarte a cumplir tu sueño.','06ae3df21726bdbd82b7d3809fde6618.jpg','$2y$12$XLH0a5MeGzz6/j.ZCpIA1.PxGQ35UiVF68ZrayeRd.juqsIT2DkJq','agente1@gmail.com');
/*!40000 ALTER TABLE `vendedores` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-06 16:07:40
