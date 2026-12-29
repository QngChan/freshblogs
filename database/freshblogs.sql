-- Fresh Blogs veritabanı dışa aktarımı (yapı + örnek veri), MySQL 8+
-- İçe aktarma: boş bir "freshblogs" veritabanı oluşturup bu dosyayı phpMyAdmin > İçe Aktar ile yükleyin.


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
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_action_index` (`action`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `announcement_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcement_user` (
  `announcement_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `header_dismissed_at` timestamp NULL DEFAULT NULL,
  `dismissed_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`announcement_id`,`user_id`),
  KEY `announcement_user_user_id_deleted_at_read_at_index` (`user_id`,`deleted_at`,`read_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `announcement_user` WRITE;
/*!40000 ALTER TABLE `announcement_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcement_user` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `creator_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_url` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `category` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'announcement',
  `audience_role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `display_location` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inbox',
  `published_at` timestamp NULL DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `push_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `push_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `push_success_count` int unsigned NOT NULL DEFAULT '0',
  `push_failure_count` int unsigned NOT NULL DEFAULT '0',
  `push_error` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_creator_id_foreign` (`creator_id`),
  KEY `announcements_published_at_index` (`published_at`),
  KEY `announcements_audience_role_index` (`audience_role`),
  KEY `announcements_display_location_index` (`display_location`),
  KEY `announcements_starts_at_index` (`starts_at`),
  KEY `announcements_ends_at_index` (`ends_at`),
  KEY `announcements_push_sent_at_index` (`push_sent_at`),
  KEY `announcements_category_index` (`category`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bookmarks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookmarks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `post_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookmarks_user_id_post_id_unique` (`user_id`,`post_id`),
  KEY `bookmarks_post_id_foreign` (`post_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bookmarks` WRITE;
/*!40000 ALTER TABLE `bookmarks` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookmarks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Teknoloji','teknoloji','Yazılım, donanım ve internetin nasıl çalıştığı.','2026-12-27 11:11:28','2026-12-27 11:11:28'),(2,'Tasarım','tasarim','Arayüz, renk ve kullanıcı deneyimi.','2026-12-27 11:11:28','2026-12-27 11:11:28'),(3,'Üretkenlik','uretkenlik','Odak, alışkanlık ve düzen.','2026-12-27 11:11:28','2026-12-27 11:11:28'),(4,'Kariyer','kariyer','Öğrenmek, üretmek ve paylaşmak.','2026-12-27 11:11:28','2026-12-27 11:11:28');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `comment_moderation_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comment_moderation_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `post_id` bigint unsigned DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `matched_categories` json NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comment_moderation_attempts_user_id_foreign` (`user_id`),
  KEY `comment_moderation_attempts_post_id_foreign` (`post_id`),
  KEY `comment_moderation_attempts_reviewed_by_foreign` (`reviewed_by`),
  KEY `comment_moderation_attempts_status_created_at_index` (`status`,`created_at`),
  KEY `comment_moderation_attempts_status_index` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `comment_moderation_attempts` WRITE;
/*!40000 ALTER TABLE `comment_moderation_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `comment_moderation_attempts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `comment_reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comment_reactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reaction` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `comment_reactions_comment_id_user_id_unique` (`comment_id`,`user_id`),
  KEY `comment_reactions_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `comment_reactions` WRITE;
/*!40000 ALTER TABLE `comment_reactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `comment_reactions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `comment_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comment_reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reason` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comment_reports_comment_id_foreign` (`comment_id`),
  KEY `comment_reports_user_id_foreign` (`user_id`),
  KEY `comment_reports_status_index` (`status`),
  KEY `comment_reports_reviewed_by_foreign` (`reviewed_by`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `comment_reports` WRITE;
/*!40000 ALTER TABLE `comment_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `comment_reports` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `quoted_comment_id` bigint unsigned DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gif_path` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `giphy_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'visible',
  `is_best` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `comments_user_id_foreign` (`user_id`),
  KEY `comments_parent_id_foreign` (`parent_id`),
  KEY `comments_status_index` (`status`),
  KEY `comments_quoted_comment_id_foreign` (`quoted_comment_id`),
  KEY `comments_post_id_parent_id_created_at_index` (`post_id`,`parent_id`,`created_at`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES (1,1,1,NULL,NULL,'Çok açık anlatmışsın, özellikle örnekler işime yaradı.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(2,1,2,1,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(3,2,3,NULL,NULL,'Bunu bir haftadır deniyorum, gerçekten fark ediyor.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(4,3,3,NULL,NULL,'Bu konunun devamını da okumak isterim.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(5,3,4,4,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(6,4,1,NULL,NULL,'Katılmadığım bir nokta var ama düşündürdü, eline sağlık.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(7,5,2,NULL,NULL,'Çok açık anlatmışsın, özellikle örnekler işime yaradı.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(8,5,4,7,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(9,6,4,NULL,NULL,'Bunu bir haftadır deniyorum, gerçekten fark ediyor.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(10,7,1,NULL,NULL,'Bu konunun devamını da okumak isterim.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(11,7,3,10,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(12,8,2,NULL,NULL,'Katılmadığım bir nokta var ama düşündürdü, eline sağlık.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(13,9,4,NULL,NULL,'Çok açık anlatmışsın, özellikle örnekler işime yaradı.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(14,9,2,13,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(15,10,1,NULL,NULL,'Bunu bir haftadır deniyorum, gerçekten fark ediyor.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(16,11,2,NULL,NULL,'Bu konunun devamını da okumak isterim.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(17,11,4,16,NULL,'Teşekkürler, yorumun için sevindim!',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28'),(18,12,4,NULL,NULL,'Katılmadığım bir nokta var ama düşündürdü, eline sağlık.',NULL,NULL,'visible',0,'2026-12-27 11:11:28','2026-12-27 11:11:28');
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `guest_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guest_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reply` text COLLATE utf8mb4_unicode_ci,
  `replied_by` bigint unsigned DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_messages_status_index` (`status`),
  KEY `contact_messages_replied_by_foreign` (`replied_by`),
  KEY `contact_messages_user_id_created_at_index` (`user_id`,`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `exception_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `exception_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `level` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'error',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolved_by` bigint unsigned DEFAULT NULL,
  `exception` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `line` int unsigned DEFAULT NULL,
  `trace` longtext COLLATE utf8mb4_unicode_ci,
  `method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `user_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `platform` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `accept_language` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referer` text COLLATE utf8mb4_unicode_ci,
  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `environment` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exception_logs_resolved_by_foreign` (`resolved_by`),
  KEY `exception_logs_user_id_foreign` (`user_id`),
  KEY `exception_logs_created_at_index` (`created_at`),
  KEY `exception_logs_status_index` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `exception_logs` WRITE;
/*!40000 ALTER TABLE `exception_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `exception_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `follows`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `follows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `followed_user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `follows_user_id_followed_user_id_unique` (`user_id`,`followed_user_id`),
  KEY `follows_followed_user_id_foreign` (`followed_user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `follows` WRITE;
/*!40000 ALTER TABLE `follows` DISABLE KEYS */;
/*!40000 ALTER TABLE `follows` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_01_000000_create_passkeys_table',1),(5,'2026_12_20_134553_create_posts_table',1),(6,'2026_12_20_134554_create_categories_table',1),(7,'2026_12_20_134555_create_post_images_table',1),(8,'2026_12_20_134556_create_comments_table',1),(9,'2026_12_20_134557_create_post_reactions_table',1),(10,'2026_12_20_134628_create_post_category_table',1),(11,'2026_12_20_134629_add_role_to_users_table',1),(12,'2026_12_20_141044_create_comment_interactions_table',1),(13,'2026_12_20_141045_create_reading_features_table',1),(14,'2026_12_20_141503_create_site_settings_table',1),(15,'2026_12_20_141504_create_announcement_system_tables',1),(16,'2026_12_20_141505_create_contact_messages_table',1),(17,'2026_12_20_141506_create_web_push_subscriptions_table',1),(18,'2026_12_20_143436_create_follows_table',1),(19,'2026_12_20_143437_add_is_best_to_comments_table',1),(20,'2026_12_20_144301_add_two_factor_columns_to_users_table',1),(21,'2026_12_20_144344_create_polls_table',1),(22,'2026_12_20_144345_create_poll_options_table',1),(23,'2026_12_20_144346_create_poll_votes_table',1),(24,'2026_12_20_144839_create_activity_logs_table',1),(25,'2026_12_20_151442_add_baseline_fields_to_comments_table',1),(26,'2026_12_20_151443_create_comment_moderation_attempts_table',1),(27,'2026_12_20_151444_add_baseline_fields_to_announcements_table',1),(28,'2026_12_20_151445_add_baseline_fields_to_announcement_user_table',1),(29,'2026_12_20_151446_add_baseline_fields_to_contact_messages_table',1),(30,'2026_12_20_151447_create_exception_logs_table',1),(31,'2026_12_20_152848_add_review_fields_to_comment_reports_table',1),(32,'2026_12_22_155340_add_subscription_payload_to_web_push_subscriptions_table',1),(33,'2026_12_27_100000_add_exam_baseline_fields',1),(34,'2026_12_27_110000_allow_guest_contact_messages',1),(35,'2026_12_27_120000_add_awaiting_publication_to_posts_table',1),(36,'2026_12_27_140000_add_push_report_fields_to_announcements_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `page_visits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_visits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `post_id` bigint unsigned DEFAULT NULL,
  `path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `session_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visited_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `page_visits_user_id_foreign` (`user_id`),
  KEY `page_visits_post_id_foreign` (`post_id`),
  KEY `page_visits_session_hash_index` (`session_hash`),
  KEY `page_visits_visited_at_index` (`visited_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `page_visits` WRITE;
/*!40000 ALTER TABLE `page_visits` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_visits` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `passkeys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passkeys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential_id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `credential` json NOT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passkeys_credential_id_unique` (`credential_id`),
  KEY `passkeys_user_id_index` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `passkeys` WRITE;
/*!40000 ALTER TABLE `passkeys` DISABLE KEYS */;
/*!40000 ALTER TABLE `passkeys` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `poll_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `poll_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `poll_id` bigint unsigned NOT NULL,
  `label` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `votes` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `poll_options_poll_id_foreign` (`poll_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `poll_options` WRITE;
/*!40000 ALTER TABLE `poll_options` DISABLE KEYS */;
/*!40000 ALTER TABLE `poll_options` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `poll_votes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `poll_votes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `poll_id` bigint unsigned NOT NULL,
  `poll_option_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `poll_votes_poll_id_user_id_unique` (`poll_id`,`user_id`),
  KEY `poll_votes_poll_option_id_foreign` (`poll_option_id`),
  KEY `poll_votes_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `poll_votes` WRITE;
/*!40000 ALTER TABLE `poll_votes` DISABLE KEYS */;
/*!40000 ALTER TABLE `poll_votes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `polls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `polls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `polls_post_id_unique` (`post_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `polls` WRITE;
/*!40000 ALTER TABLE `polls` DISABLE KEYS */;
/*!40000 ALTER TABLE `polls` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `post_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_category` (
  `post_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`post_id`,`category_id`),
  KEY `post_category_category_id_foreign` (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `post_category` WRITE;
/*!40000 ALTER TABLE `post_category` DISABLE KEYS */;
INSERT INTO `post_category` VALUES (1,1),(2,2),(3,1),(4,3),(5,1),(6,2),(7,4),(8,1),(9,3),(10,1),(11,3),(12,4);
/*!40000 ALTER TABLE `post_category` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `post_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `post_images_post_id_foreign` (`post_id`),
  KEY `post_images_user_id_foreign` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `post_images` WRITE;
/*!40000 ALTER TABLE `post_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `post_images` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `post_reactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_reactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reaction` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `post_reactions_post_id_user_id_unique` (`post_id`,`user_id`),
  KEY `post_reactions_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `post_reactions` WRITE;
/*!40000 ALTER TABLE `post_reactions` DISABLE KEYS */;
INSERT INTO `post_reactions` VALUES (1,1,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(2,2,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(3,2,3,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(4,3,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(5,3,2,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(6,3,3,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(7,4,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(8,5,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(9,5,2,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(10,6,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(11,6,3,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(12,6,4,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(13,7,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(14,8,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(15,8,2,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(16,9,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(17,9,3,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(18,9,4,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(19,10,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(20,11,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(21,11,2,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(22,12,1,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(23,12,3,'up','2026-12-27 11:11:28','2026-12-27 11:11:28'),(24,12,4,'up','2026-12-27 11:11:28','2026-12-27 11:11:28');
/*!40000 ALTER TABLE `post_reactions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `post_tag`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `post_tag` (
  `post_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`post_id`,`tag_id`),
  KEY `post_tag_tag_id_foreign` (`tag_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `post_tag` WRITE;
/*!40000 ALTER TABLE `post_tag` DISABLE KEYS */;
INSERT INTO `post_tag` VALUES (1,1),(1,2),(1,3),(2,4),(2,5),(2,6),(3,3),(3,7),(4,8),(4,9),(5,10),(5,11),(6,5),(6,12),(7,13),(7,14),(8,15),(8,16),(9,8),(9,9),(10,15),(10,17),(11,18),(11,19),(12,9),(12,20);
/*!40000 ALTER TABLE `post_tag` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `cover_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read_time_minutes` int unsigned NOT NULL DEFAULT '1',
  `views` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `publication_notified_at` timestamp NULL DEFAULT NULL,
  `awaiting_publication` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`),
  KEY `posts_user_id_foreign` (`user_id`),
  KEY `posts_status_published_at_index` (`status`,`published_at`),
  KEY `posts_status_index` (`status`),
  KEY `posts_awaiting_publication_index` (`awaiting_publication`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,2,'Bir Laravel isteğinin yolculuğu','laravel-istek-yolculugu','Adres çubuğundan Blade görünümüne: rota, middleware, controller ve model sırayla ne yapıyor?','Tarayıcıya bir adres yazıp Enter\'a bastığında Laravel tarafında neler oluyor? Bu yolu bir kez takip edince hataları bulmak çok kolaylaşıyor.\n\n## 1. Rota\n\nHer şey `routes/web.php` dosyasında başlar. Laravel, adrese uyan ilk rotayı bulur.\n\n```php\nRoute::get(\'posts/{post:slug}\', [PostController::class, \'show\'])\n    ->name(\'posts.show\');\n```\n\n## 2. Middleware\n\nİstek controller\'a varmadan önce kontrol noktalarından geçer. Giriş yapılmış mı, site bakımda mı, kullanıcının yetkisi var mı? Cevap olumsuzsa istek burada durur.\n\n## 3. Controller ve model\n\nController işi yönetir, veriyi model getirir. Eloquent sayesinde ilişkiler okunaklı kalır:\n\n```php\n$posts = Post::query()\n    ->with(\'author\')\n    ->latest(\'published_at\')\n    ->paginate(10);\n```\n\nBuradaki `with(\'author\')` önemli. Yazılmazsa her yazı için ayrı bir sorgu çalışır; buna *N+1 problemi* denir.\n\n## 4. Blade\n\nSon olarak veri bir Blade görünümüne verilir ve HTML olarak tarayıcıya döner. `{{ }}` kullandığında çıktı otomatik olarak güvenli hâle getirilir.','published','2026-12-26 09:11:28','posts/covers/ornek-laravel-istek-yolculugu.webp',1,842,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(2,2,'Karanlık mod renkleri ters çevirmek değildir','karanlik-mod-tasarimi','Kontrast, CSS değişkenleri ve kullanıcı tercihi: göz yormayan bir karanlık tema için küçük notlar.','Karanlık mod, renkleri ters çevirmek değildir. Siyah zemine bembeyaz yazı koyunca göz daha çok yorulabilir.\n\n## Kontrastı ayarlamak\n\nMetin ile zemin arasında yeterli fark olmalı; WCAG ölçütü normal metin için en az 4,5:1 oranını ister. Ama en yüksek kontrast her zaman en rahat olan değildir. Kırık beyaz çoğu ekranda daha iyi durur.\n\n## CSS değişkenleri\n\nRenkleri tek yerde toplamak işi çok kolaylaştırıyor:\n\n```css\n:root { --zemin: #ffffff; --metin: #111111; }\n.dark { --zemin: #0b0b0b; --metin: #ededed; }\n\nbody { background: var(--zemin); color: var(--metin); }\n```\n\n## Kullanıcının tercihine uymak\n\nİşletim sistemi tercihi `prefers-color-scheme` ile okunur. Yine de siteye bir düğme koymak gerekir; sistemi karanlık olan biri senin yazını aydınlık okumak isteyebilir.','published','2026-12-25 09:11:28','posts/covers/ornek-karanlik-mod-tasarimi.webp',1,615,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(3,4,'Güçlü parola tek başına yetmez','guclu-parola-yetmez','Parola yöneticisi, iki adımlı doğrulama ve geçiş anahtarları nasıl çalışıyor?','Parolan ne kadar güçlü olursa olsun, aynı parolayı iki sitede kullanıyorsan güvenliğin en zayıf site kadardır.\n\n## Üç temel alışkanlık\n\n1. Her site için farklı parola kullan. Hepsini aklında tutma, bir **parola yöneticisi** kullan.\n2. Uzunluğu karmaşıklığa tercih et. Dört rastgele kelime, tek kelimeye eklenmiş bir ünlemden daha iyidir.\n3. İki adımlı doğrulamayı aç.\n\n## İki adımlı doğrulama nasıl çalışır?\n\nUygulama ile site aynı gizli anahtarı paylaşır. İkisi de o anki saate bakarak aynı altı haneli kodu üretir. Kod her 30 saniyede değiştiği için parolan çalınsa bile tek başına işe yaramaz.\n\n## Geçiş anahtarları\n\n*Passkey* denen yöntemde ortada parola yoktur. Gizli anahtar cihazında kalır, siteye yalnızca doğrulama imzası gider. Üstelik anahtar siteye bağlı olduğu için sahte bir giriş sayfasında çalışmaz.','published','2026-12-23 09:11:28','posts/covers/ornek-guclu-parola-yetmez.webp',1,978,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(4,3,'Üç uygulama yerine tek defter','not-defteri-yontemi','Güne tek sayfa ayırmak, yapılacaklar listesini depodan karar listesine çeviriyor.','Telefonumda üç ayrı not uygulaması var ama en çok işime yarayan hâlâ kâğıt defterim. Sebebi basit: Defteri açtığımda bildirim gelmiyor.\n\n## Tek sayfa kuralı\n\nHer güne tek bir sayfa ayırıyorum. Sayfanın üstüne o gün bitmesi gereken **tek işi** yazıyorum. Altına gelen her şey bonus sayılıyor.\n\n1. Sabah: günün tek işini yaz.\n2. Gün içinde: aklına geleni çizgiyle ekle.\n3. Akşam: bitmeyenleri ya yarına taşı ya da üstünü çiz.\n\n## Neden işe yarıyor?\n\nBir işi yarına elle taşımak zahmetli. Üçüncü kez taşıdığım bir maddeyi görünce kendime şunu soruyorum: Bunu gerçekten yapacak mıyım?\n\n> Yapılacaklar listesi bir depo değil, bir karar listesidir.\n\n## Dijital ile birlikte kullanmak\n\nTarihi olan her şeyi takvime, arayıp bulmam gereken her şeyi dijital nota yazıyorum. Defter yalnızca bugünü tutuyor. Bir hafta dene; en kötü ihtimalle yedi sayfa harcamış olursun.','published','2026-12-21 09:11:28','posts/covers/ornek-not-defteri-yontemi.webp',1,431,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(5,4,'Bir grafiğe kanmamak için üç soru','grafik-okuma-rehberi','Eksen, zaman aralığı ve karşılaştırma: haberlerdeki grafikleri okumanın kısa yolu.','Grafikler ikna edicidir. Bu yüzden bir grafiğe bakarken önce şekle değil, eksenlere bakmak gerekir.\n\n## Üç soruluk kontrol\n\n1. **Eksen sıfırdan mı başlıyor?** Başlamıyorsa küçük bir fark dev gibi görünebilir.\n2. **Hangi zaman aralığı seçilmiş?** Bir haftalık düşüş, bir yıllık yükselişin parçası olabilir.\n3. **Neye göre?** \"Yüzde 50 arttı\" demek, ikiden üçe çıkmak da olabilir.\n\n## Hangi grafik ne zaman?\n\nKarşılaştırma için çubuk, zaman içindeki değişim için çizgi genellikle yeterlidir. Pasta grafik iki üç dilimden sonra okunmaz hâle gelir.\n\n> İyi bir grafik tek bir soruya cevap verir.\n\nBir dahaki sefere haberlerde grafik gördüğünde önce sol alt köşedeki sayıya bak. Ne kadar sık şaşıracağını tahmin edemezsin.','published','2026-12-18 09:11:28','posts/covers/ornek-grafik-okuma-rehberi.webp',1,356,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(6,2,'Arayüzü önce kâğıda çiz','kagitta-arayuz-tasarimi','Altı kare yöntemi ile beş dakikada altı farklı ekran fikri üretmek.','Tasarım programını açmadan önce kâğıda beş dakika ayırmak, bana sonradan saatler kazandırıyor.\n\n## Kâğıdın üstünlüğü\n\nKâğıtta yazı tipi, gölge ve renk seçemezsin. Geriye asıl soru kalır: Bu ekranda en önemli şey ne?\n\n## Altı kare yöntemi\n\nBir kâğıdı altıya böl ve aynı ekranı altı farklı şekilde çiz. İlk iki çizim herkesin aklına gelendir. İlginç fikirler genellikle dördüncüden sonra çıkar.\n\n- Her kare için bir dakika.\n- Metin yerine düz çizgi.\n- Beğenmediğini silme, yanındaki kareye geç.\n\n## Sonra ne olacak?\n\nEn iyi kareyi seç, bir arkadaşına göster ve hiçbir şey açıklamadan sor: *Burada ne yaparsın?* Doğru yere parmak basıyorsa bilgisayara geçme zamanı gelmiştir.','published','2026-12-15 09:11:28','posts/covers/ornek-kagitta-arayuz-tasarimi.webp',1,507,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(7,3,'İlk açık kaynak katkım bir yazım hatasıydı','ilk-acik-kaynak-katkisi','Büyük bir özellik yazmadan da projelere katkı vermek mümkün. İşte ilk adımlar.','Açık kaynak projelere katkı vermek için uzman olmak gerekmiyor. İlk katkının bir yazım hatası düzeltmesi olması son derece normal.\n\n## Nereden başlamalı?\n\nZaten kullandığın bir projeyi seç. Kurulum adımlarını sıfırdan takip et ve takıldığın yeri not al. O not, büyük ihtimalle ilk katkındır.\n\n## Adımlar\n\n1. Depoyu kendi hesabına kopyala (*fork*).\n2. Yeni bir dal aç.\n3. Tek bir şeyi değiştir.\n4. Ne yaptığını ve **neden** yaptığını yaz.\n\n```bash\ngit switch -c kurulum-duzeltmesi\ngit commit -m \"Kurulum adımındaki eksik komutu ekle\"\ngit push -u origin kurulum-duzeltmesi\n```\n\n## Reddedilirse?\n\nOlabilir. Çoğu zaman sebep kodun kötü olması değil, projenin yönüne uymamasıdır. Yorumu oku, teşekkür et, devam et.','published','2026-12-11 09:11:28','posts/covers/ornek-ilk-acik-kaynak-katkisi.webp',1,689,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(8,4,'İşlemci aslında ne yapıyor?','islemci-nasil-dusunur','Getir, çöz, çalıştır: milyarlarca kez tekrarlanan üç basit adım.','Bir işlemci aslında çok az şey bilir: Sayıları toplar, karşılaştırır ve bir yerden başka bir yere taşır. Onu etkileyici yapan, bunu saniyede milyarlarca kez yapmasıdır.\n\n## Getir, çöz, çalıştır\n\nHer komut kabaca üç adımdan geçer:\n\n- **Getir:** Sıradaki komut bellekten okunur.\n- **Çöz:** Komutun ne istediği anlaşılır.\n- **Çalıştır:** İşlem yapılır ve sonuç bir yazmaca konur.\n\n## Bellek neden darboğaz?\n\nİşlemci hızlıdır, ana bellek ona göre yavaştır. Bu yüzden araya küçük ama hızlı önbellekler konur. Sık kullanılan veri L1 önbelleğinde ise işlemci neredeyse hiç beklemez.\n\n## Bunu bilmek ne işe yarar?\n\nBir diziyi sırayla gezmek, bellekte rastgele zıplamaktan çoğu zaman daha hızlıdır; çünkü komşu veriler önbelleğe birlikte gelir. Yani iki kod aynı sayıda işlem yapsa bile süreleri farklı olabilir.','published','2026-12-06 09:11:28','posts/covers/ornek-islemci-nasil-dusunur.webp',1,734,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(9,2,'Daha sakin bir dijital masa','sakin-calisma-masasi','Bildirimleri üçe ayırmak ve günü sekmeleri kapatarak bitirmek üzerine.','Dijital masan da gerçek masan gibi dağılır. Farkı, dağınıklığın görünmemesi ama yorulmana yetmesidir.\n\n## Bildirimleri üçe ayır\n\n- **Hemen:** Beni arayan insanlar.\n- **Günde iki kez:** Mesajlar ve e-posta.\n- **Hiç:** Kampanyalar, öneriler, \"bunu kaçırma\" uyarıları.\n\nTelefonumdaki uygulamaların çoğu üçüncü gruba girdi ve hiçbirini özlemedim.\n\n## Masaüstünde beş simge\n\nMasaüstünü bir raf değil, tezgâh gibi düşün. Üzerinde yalnızca bu hafta kullandıkların dursun. Gerisi için arama kutusu var.\n\n## Kapanış ritüeli\n\nGünün sonunda sekmeleri kapatmak iki dakika sürüyor. Ertesi sabah boş bir ekranla başlamak ise bütün günü değiştiriyor.','published','2026-11-30 09:11:28','posts/covers/ornek-sakin-calisma-masasi.webp',1,298,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(10,3,'İnternet bulutta değil, okyanusun dibinde','internet-okyanusun-altinda','Kıtaları birbirine bağlayan denizaltı kabloları nasıl çalışıyor, kopunca ne oluyor?','İnternet bulutta değil, okyanusun dibinde. Kıtalar arası verinin çok büyük bölümü denizaltı kablolarından geçiyor.\n\n## Bir kablonun içinde ne var?\n\nBahçe hortumu kalınlığındaki kablonun ortasında saç teli inceliğinde cam lifler bulunur. Veri bu liflerin içinde ışık olarak yol alır. Belirli aralıklarla konan yükselticiler zayıflayan ışığı güçlendirir.\n\n## Uydu varken neden kablo?\n\n- **Kapasite:** Tek bir kablo çok büyük miktarda veri taşır.\n- **Gecikme:** Yer sabit uydular yaklaşık 36 bin kilometre yukarıdadır; sinyalin gidip gelmesi hissedilir.\n\n## Kopunca ne oluyor?\n\nKabloların başlıca düşmanı gemi çapaları ve balıkçılıktır. Bir hat koptuğunda trafik başka hatlara yönlendirilir, özel gemiler kabloyu yukarı çekip onarır. Biz de çoğu zaman hiçbir şey fark etmeyiz.','published','2026-11-23 09:11:28','posts/covers/ornek-internet-okyanusun-altinda.webp',1,1204,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(11,4,'Toplantı yerine dört satır yazı','toplanti-yerine-yazi','Grup ödevlerinde \"ben öyle anlamamıştım\" cümlesini bitiren kısa karar notu.','Grup ödevlerinde en çok zaman kaybettiren şey işin kendisi değil, kimin ne yaptığını öğrenmeye çalışmak oluyor.\n\n## Tek sayfalık karar notu\n\nBir konuşmadan sonra şu dört satırı yazmak yeterli:\n\n- Neye karar verdik?\n- Neden bunu seçtik?\n- Kim, ne yapacak?\n- Ne zaman tekrar bakacağız?\n\n## Ne zaman gerçekten konuşmalı?\n\nFikir ayrılığı varsa yazışmak uzatır, konuşmak çözer. Ama bilgi vermek için toplanmaya gerek yok; bunun için bir mesaj yeter.\n\n> Yazıya dökülmeyen karar, herkesin kafasında farklı hatırlanır.\n\nBizim ekipte bu nottan sonra \"ben öyle anlamamıştım\" cümlesi neredeyse kayboldu.','published','2026-11-12 09:11:28','posts/covers/ornek-toplanti-yerine-yazi.webp',1,263,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0),(12,2,'Öğrenirken doğru projeyi seçmek','ogrenirken-proje-secmek','Video izlemekten üretmeye geçmek için bir haftada bitecek küçük projeler.','Eğitim videosu izlerken her şeyi anlıyorum, boş dosyayı açınca hiçbir şey yazamıyorum. Tanıdık geldiyse sorun sende değil, yöntemde.\n\n## İyi bir öğrenme projesi\n\n- Bir hafta içinde ilk hâli bitebilmeli.\n- Senin gerçekten kullanacağın bir şey olmalı.\n- İçinde **bir tane** bilmediğin konu bulunmalı; beş tane değil.\n\n## Örnek bir merdiven\n\n1. Okuduğun kitapları listeleyen bir sayfa.\n2. Kitap ekleme ve silme.\n3. Giriş sistemi.\n4. Arkadaşlarının listelerini görebilme.\n\nHer basamak tek başına çalışan bir ürün. Üçüncüde bıraksan bile elinde işe yarayan bir şey olur.\n\n## Takılınca\n\nHata mesajını sonuna kadar oku, sonra sorunu bir cümleyle yaz. Cümleyi yazarken çözümü bulduğum günlerin sayısını unuttum.','published','2026-10-26 09:11:28','posts/covers/ornek-ogrenirken-proje-secmek.webp',1,582,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,'2026-12-27 11:11:28',0);
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reading_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reading_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `post_id` bigint unsigned NOT NULL,
  `progress` tinyint unsigned NOT NULL DEFAULT '100',
  `last_read_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reading_histories_user_id_post_id_unique` (`user_id`,`post_id`),
  KEY `reading_histories_post_id_foreign` (`post_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reading_histories` WRITE;
/*!40000 ALTER TABLE `reading_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `reading_histories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (1,'laravel','laravel','2026-12-27 11:11:28','2026-12-27 11:11:28'),(2,'php','php','2026-12-27 11:11:28','2026-12-27 11:11:28'),(3,'web','web','2026-12-27 11:11:28','2026-12-27 11:11:28'),(4,'css','css','2026-12-27 11:11:28','2026-12-27 11:11:28'),(5,'arayüz','arayuz','2026-12-27 11:11:28','2026-12-27 11:11:28'),(6,'erişilebilirlik','erisilebilirlik','2026-12-27 11:11:28','2026-12-27 11:11:28'),(7,'güvenlik','guvenlik','2026-12-27 11:11:28','2026-12-27 11:11:28'),(8,'odak','odak','2026-12-27 11:11:28','2026-12-27 11:11:28'),(9,'alışkanlık','aliskanlik','2026-12-27 11:11:28','2026-12-27 11:11:28'),(10,'veri','veri','2026-12-27 11:11:28','2026-12-27 11:11:28'),(11,'tasarım','tasarim','2026-12-27 11:11:28','2026-12-27 11:11:28'),(12,'eskiz','eskiz','2026-12-27 11:11:28','2026-12-27 11:11:28'),(13,'git','git','2026-12-27 11:11:28','2026-12-27 11:11:28'),(14,'açık kaynak','acik-kaynak','2026-12-27 11:11:28','2026-12-27 11:11:28'),(15,'donanım','donanim','2026-12-27 11:11:28','2026-12-27 11:11:28'),(16,'performans','performans','2026-12-27 11:11:28','2026-12-27 11:11:28'),(17,'ağ','ag','2026-12-27 11:11:28','2026-12-27 11:11:28'),(18,'ekip','ekip','2026-12-27 11:11:28','2026-12-27 11:11:28'),(19,'iletişim','iletisim','2026-12-27 11:11:28','2026-12-27 11:11:28'),(20,'öğrenme','ogrenme','2026-12-27 11:11:28','2026-12-27 11:11:28');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspension_reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_suspended_at_index` (`suspended_at`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Fresh Blogs Admin','admin@freshblogs.test','2026-12-27 11:11:28','$2y$12$s7kZeMg6HVQh7PSFZjI5A.RD82j9Vntf7dNS4bCaCceGV0jm86iaK','admin',NULL,NULL,NULL,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,NULL),(2,'Fresh Blogs Editör','editor@freshblogs.test','2026-12-27 11:11:28','$2y$12$HBlBIz/acm9WS2LarLEMs.3h38tHRB3esX6817FZmeP6tWTYZeyUG','content_manager',NULL,NULL,NULL,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,NULL),(3,'Fresh Blogs Okur','user@freshblogs.test','2026-12-27 11:11:28','$2y$12$rgymQa2ogq4KTCcCednhDurHUDB/C2CX9r9g0pk725GuHfYw2anN2','user',NULL,NULL,NULL,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,NULL),(4,'Deniz Aydın','deniz@freshblogs.test','2026-12-27 11:11:28','$2y$12$au7maCpZu5Nkep/qjaSGT.0V3tcZJsggKYRONF.Y9Rpaar1o4KEnG','user',NULL,NULL,NULL,'2026-12-27 11:11:28','2026-12-27 11:11:28',NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `web_push_subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `web_push_subscriptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `endpoint` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `endpoint_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `public_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `auth_token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_encoding` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aesgcm',
  `subscription` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web_push_subscriptions_user_id_endpoint_hash_unique` (`user_id`,`endpoint_hash`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `web_push_subscriptions` WRITE;
/*!40000 ALTER TABLE `web_push_subscriptions` DISABLE KEYS */;
/*!40000 ALTER TABLE `web_push_subscriptions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

