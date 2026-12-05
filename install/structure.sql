/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.14-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: odin_v2
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB-0ubuntu0.24.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `odin_v2`
--

/*!40000 DROP DATABASE IF EXISTS `odin_v2`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `odin_v2` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `odin_v2`;

--
-- Table structure for table `common_enseignant`
--

DROP TABLE IF EXISTS `common_enseignant`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `common_enseignant` (
  `ENS_ID` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ENS_NOM` text NOT NULL,
  `ENS_NOM_DE_FAMILLE` text NOT NULL,
  `ENS_PRENOM` text NOT NULL,
  `ENS_LOGIN` varchar(15) DEFAULT NULL,
  `ENS_NAISSANCE` text DEFAULT NULL,
  `ENS_MAIL` text DEFAULT NULL,
  `ENS_ADE` int(10) unsigned DEFAULT NULL,
  `ENS_CODE_EMPLOYE` text DEFAULT NULL,
  PRIMARY KEY (`ENS_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `common_enseignant_autorisation`
--

DROP TABLE IF EXISTS `common_enseignant_autorisation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `common_enseignant_autorisation` (
  `AUTH_ENS_ID` int(10) unsigned NOT NULL,
  `AUTH_IS_ADMIN` tinyint(1) NOT NULL,
  KEY `ID_ENS_ID` (`AUTH_ENS_ID`),
  CONSTRAINT `common_enseignant_autorisation_ibfk_1` FOREIGN KEY (`AUTH_ENS_ID`) REFERENCES `common_enseignant` (`ENS_ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05  9:48:47
