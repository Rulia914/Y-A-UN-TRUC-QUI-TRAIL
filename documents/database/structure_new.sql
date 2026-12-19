CREATE DATABASE  IF NOT EXISTS `y-a-un-truc-qui-trail-26` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `y-a-un-truc-qui-trail-26`;
-- MySQL dump 10.13  Distrib 8.0.44, for macos15 (arm64)
--
-- Host: 127.0.0.1    Database: y-a-un-truc-qui-trail-26
-- ------------------------------------------------------
-- Server version 8.0.44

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Vegan Style','2026-06-11 07:38:03','2026-06-11 07:38:03'),(2,'Wild Life','2026-06-11 07:38:32','2026-06-11 07:38:32');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `post_tag`
--

DROP TABLE IF EXISTS `post_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_tag` (
  `post_id` int unsigned NOT NULL,
  `tag_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  KEY `post_tag_post_id_index` (`post_id`),
  KEY `post_tag_tag_id_index` (`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `post_tag`
--

LOCK TABLES `post_tag` WRITE;
/*!40000 ALTER TABLE `post_tag` DISABLE KEYS */;
INSERT INTO `post_tag` VALUES (1,1,NULL,NULL),(1,2,NULL,NULL),(2,3,NULL,NULL),(2,4,NULL,NULL);
/*!40000 ALTER TABLE `post_tag` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,'Recette Chili Sin Carne','<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\"><strong>Etapes de la recette</strong></div>\r\n<div class=\"recipe-step-list__head\">&nbsp;</div>\r\n<div class=\"recipe-step-list__head\">Fondatrice et cr&eacute;atrice du blogue La Recette Parfaite, Katia est une passionn&eacute;e d&rsquo;alimentation saine et v&eacute;gane. V&eacute;g&eacute;tarienne depuis 2016, elle est tranquillement devenue v&eacute;g&eacute;talienne 1 an et demi plus tard. C&rsquo;est lors de cette douce transition qu&rsquo;elle d&eacute;couvrit sa passion pour la cuisine et le bien-&ecirc;tre en g&eacute;n&eacute;ral. Alors travailleuse sociale dans le r&eacute;seau de la sant&eacute; depuis quelques mois, elle d&eacute;cida de transmettre sa passion par le biais d&rsquo;un blogue, La Recette Parfaite. Apr&egrave;s pr&egrave;s de 2 ans dans le r&eacute;seau de la sant&eacute;, Katia d&eacute;cida de quitter son emploi afin de consacrer tout son temps &agrave; sa passion! Elle partage ses recettes, ses d&eacute;couvertes, ses trucs et astuces bien-&ecirc;tre, ainsi que sa passion pour les voyages et petites escapades.</div>\r\n<div class=\"recipe-step-list__head\">&nbsp;</div>\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 1\r\n<div><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67514_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67514_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67621_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67621_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67754_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67754_w40h40c1.jpg\"></div>\r\n</div>\r\n<p>Peler et &eacute;mincer finement l\'ail et l\'oignon. Laver le poivron et le couper en lani&egrave;res.</p>\r\n</div>\r\n<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 2\r\n<div><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20220114/127365_w40h40c1.png\" data-src=\"https://assets.afcdn.com/recipe/20220114/127365_w40h40c1.png\"></div>\r\n</div>\r\n<p>Dans une cocotte, faire revenir l\'ail et l\'oignon dans un peu d\'huile d\'olive. Faire revenir jusqu\'&agrave; ce que l\'oignon devienne translucide.</p>\r\n</div>\r\n<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 3\r\n<div><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67674_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67674_w40h40c1.jpg\"></div>\r\n</div>\r\n<p>Ajouter les haricots &eacute;goutt&eacute;s et laisser cuire 5 minutes.</p>\r\n</div>\r\n<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 4\r\n<div><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67687_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67687_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67557_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67557_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67563_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67563_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67483_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67483_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67405_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67405_w40h40c1.jpg\"><img class=\" lazyloaded\" src=\"https://assets.afcdn.com/recipe/20170607/67770_w40h40c1.jpg\" data-src=\"https://assets.afcdn.com/recipe/20170607/67770_w40h40c1.jpg\"></div>\r\n</div>\r\n<p>Ajouter les tomates et les &eacute;pices, la coriandre cisel&eacute;e, saler et poivrer.</p>\r\n</div>\r\n<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 5</div>\r\n<p>Laisser mijoter 45 minutes. Ajouter un peu d\'eau si besoin.</p>\r\n</div>\r\n<div class=\"recipe-step-list__container\">\r\n<div class=\"recipe-step-list__head\">&Eacute;tape 6</div>\r\n<p>Servir bien chaud avec du riz.</p>\r\n</div>','articles/June2026/lyZAIcfwRf9QnBLrTi2r.jpg',1,'2026-06-11 07:44:00','2026-06-18 06:56:24'),(2,'Le tour des écrins','<p>D&eacute;couvrez le&nbsp;<strong>GR&reg; 54 - Tour de l\'Oisans et des &Eacute;crins</strong>, au c&oelig;ur du Parc national des &Eacute;crins. Cet incontournable de la grande randonn&eacute;e de montagne vous met en prise avec des hauts lieux de l\'alpinisme o&ugrave; les pionniers &eacute;crivirent des pages parmi les plus authentiques de la conqu&ecirc;te alpine. La Meije &ndash; 3983 m, la Barre des &Eacute;crins &ndash; 4102 m, ces noms font r&ecirc;ver et leur vue, voyager !</p>\r\n<p>Ce&nbsp;GR&reg;&nbsp;montagnard est accessible aux initi&eacute;s, fans de grande randonn&eacute;e. Le \"54\" encha&icirc;ne les &eacute;tapes soutenues, piment&eacute;es de passages techniques. De vall&eacute;es alpines en cols majestueux, l\'itin&eacute;raire chemine dans un cadre pr&eacute;serv&eacute; empreint de haute montagne.</p>','articles/June2026/wpiuzscRU7fAAcKujEIn.jpg',2,'2026-06-16 05:02:46','2026-06-16 05:02:46');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_index` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'Sac à dos 40L Trailwood',89.00,'products/sample/sac-a-dos-trailwood.jpg',2,'2026-06-18 07:00:00','2026-06-18 07:00:00'),
(2,'Gourde isotherme 750ml',24.90,'products/sample/gourde-isotherme.jpg',1,'2026-06-18 07:00:00','2026-06-18 07:00:00'),
(3,'Bâtons de marche carbone',59.00,'products/sample/batons-carbone.jpg',2,'2026-06-18 07:00:00','2026-06-18 07:00:00');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (1,'#vegan-diet','2026-06-11 07:43:09','2026-06-11 07:43:09'),(2,'#summer','2026-06-11 07:43:22','2026-06-11 07:43:22'),(3,'#trek','2026-06-16 05:02:34','2026-06-16 05:02:34'),(4,'#mountain','2026-06-16 05:02:44','2026-06-16 05:02:44');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-18