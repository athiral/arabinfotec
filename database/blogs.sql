-- Arabinfotec Blog Database Schema
-- Import this into your MySQL database on live if you prefer manual table creation
-- (includes/db.php also creates this table automatically if permissions allow).

CREATE TABLE IF NOT EXISTS `blogs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(255) NOT NULL,
  `title` VARCHAR(500) NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'web-design',
  `category_label` VARCHAR(120) NOT NULL DEFAULT 'WEB & DESIGN',
  `publish_date` VARCHAR(60) NOT NULL DEFAULT '',
  `read_time` VARCHAR(40) NOT NULL DEFAULT '5 min read',
  `author` VARCHAR(120) NOT NULL DEFAULT 'Admin',
  `image` VARCHAR(500) NOT NULL DEFAULT 'assets/hero.webp',
  `image_alt` VARCHAR(500) NOT NULL DEFAULT '',
  `excerpt` TEXT NULL,
  `content` LONGTEXT NULL,
  `meta_title` VARCHAR(500) NOT NULL DEFAULT '',
  `meta_description` TEXT NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `is_deleted` TINYINT(1) NOT NULL DEFAULT 0,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  `sections_json` LONGTEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`),
  KEY `idx_status_featured` (`status`, `featured`),
  KEY `idx_is_deleted` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
