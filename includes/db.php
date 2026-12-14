<?php
/**
 * Database connection helper for Arabinfotec Blog System.
 * Uses PDO MySQL with automatic table initialization.
 */

function ait_is_local_env(): bool {
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $addr = $_SERVER['REMOTE_ADDR'] ?? '';
    return PHP_SAPI === 'cli'
        || in_array($addr, ['127.0.0.1', '::1'], true)
        || (bool)preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/i', $host);
}

if (ait_is_local_env()) {
    define('AIT_DB_HOST', '127.0.0.1');
    define('AIT_DB_PORT', '3306');
    define('AIT_DB_NAME', 'arabinfotec_db');
    define('AIT_DB_USER', 'root');
    define('AIT_DB_PASS', '');
} else {
    // Live server MySQL credentials (update with your cPanel / CWP database details)
    define('AIT_DB_HOST', 'localhost');
    define('AIT_DB_PORT', '3306');
    define('AIT_DB_NAME', 'arabinfotec_db');
    define('AIT_DB_USER', 'your_db_username');
    define('AIT_DB_PASS', 'your_db_password');
}

function ait_get_db(): ?PDO {
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    try {
        $dsnNoDb = 'mysql:host=' . AIT_DB_HOST . ';port=' . AIT_DB_PORT . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        // On local WAMP, auto-create database if missing
        if (ait_is_local_env()) {
            $tmpPdo = new PDO($dsnNoDb, AIT_DB_USER, AIT_DB_PASS, $options);
            $tmpPdo->exec('CREATE DATABASE IF NOT EXISTS `' . AIT_DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }

        $dsn = 'mysql:host=' . AIT_DB_HOST . ';port=' . AIT_DB_PORT . ';dbname=' . AIT_DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, AIT_DB_USER, AIT_DB_PASS, $options);

        $pdo->exec("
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Ensure soft-delete columns exist if table was created earlier
        $hasDeletedCol = $pdo->query("SHOW COLUMNS FROM `blogs` LIKE 'is_deleted'")->fetch();
        if (!$hasDeletedCol) {
            $pdo->exec("ALTER TABLE `blogs` ADD COLUMN `is_deleted` TINYINT(1) NOT NULL DEFAULT 0 AFTER `status`, ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `is_deleted`, ADD KEY `idx_is_deleted` (`is_deleted`)");
        }
    } catch (Throwable $e) {
        error_log('Arabinfotec DB connection error: ' . $e->getMessage());
        $pdo = null;
    }

    return $pdo;
}
