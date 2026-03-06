<?php

/**
 * @var PDO $connection
 * @noinspection SqlDialectInspection
 */
require_once(__DIR__ . "/includes/database-connect.php");

$migrations = [
    "20260226_001_create_users_table" => "
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(255) NOT NULL UNIQUE,
            `email` VARCHAR(255) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL,
            `aboutYou` TEXT,
            `source` VARCHAR(255),
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",
    "20260226_002_add_users_created_at_index" => "
        ALTER TABLE `users`
        ADD INDEX `idx_users_created_at` (`created_at`);
    ",
    "20260226_003_add_users_remember_me_columns" => "
        ALTER TABLE `users`
        ADD COLUMN `remember_token_hash` VARCHAR(64) NULL DEFAULT NULL,
        ADD COLUMN `remember_token_expires_at` DATETIME NULL DEFAULT NULL,
        ADD INDEX `idx_users_remember_token_hash` (`remember_token_hash`);
    ",
    "20260226_004_add_users_role" => "
        ALTER TABLE `users`
        ADD COLUMN `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER `password`,
        ADD INDEX `idx_users_role` (`role`);
    ",
    "20260227_001_create_app_categories_table" => "
       CREATE TABLE IF NOT EXISTS `app_categories` (
           id INT AUTO_INCREMENT PRIMARY KEY,
           name VARCHAR(255) NOT NULL
       ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",
    "20260228_001_create_wissensportal_categories_table" => "
      CREATE TABLE IF NOT EXISTS `wissensportal_categories` (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(255) NOT NULL,
      value VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",
    "20260227_002_create_wissensportal_pages_table" => "
       CREATE TABLE IF NOT EXISTS `wissensportal_pages` (
           id INT AUTO_INCREMENT PRIMARY KEY,
           title VARCHAR(255) NOT NULL,
           url VARCHAR(255) NOT NULL,
           content TEXT DEFAULT NULL,
           snippet_1_title VARCHAR(255) NOT NULL,
           snippet_1 TEXT NOT NULL,
           snippet_2_title VARCHAR(255) DEFAULT NULL,
           snippet_2 TEXT DEFAULT NULL,
           snippet_3_title VARCHAR(255) DEFAULT NULL,
           snippet_3 TEXT DEFAULT NULL,
           snippet_4_title VARCHAR(255) DEFAULT NULL,
           snippet_4 TEXT DEFAULT NULL,
           snippet_5_title VARCHAR(255) DEFAULT NULL,
           snippet_5 TEXT DEFAULT NULL,
           category INT NOT NULL,
           INDEX idx_wissensportal_pages_category (category),
           FOREIGN KEY (category) REFERENCES wissensportal_categories(id) ON DELETE CASCADE
       ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ",
    "20260228_002_add_category_id_to_wissensportal_pages_table" => function (PDO $connection): void {
        // Legacy-Schritt: bleibt als Name erhalten, damit bestehende schema_migrations konsistent bleiben.
    },
    "20260228_003_switch_wissensportal_pages_to_category_column" => function (PDO $connection): void {
        // Legacy-Schritt: bleibt als Name erhalten, damit bestehende schema_migrations konsistent bleiben.
    },
    "20260228_004_create_app_boxen_table" => function (PDO $connection): void {
        // Legacy-Schritt: Tabelle wird nicht mehr verwendet.
    },
    "20260228_005_normalize_wissensportal_pages_category_schema" => function (PDO $connection): void {
        $tableExists = $connection->query("SHOW TABLES LIKE 'wissensportal_pages'")->fetch(PDO::FETCH_ASSOC);
        if (!$tableExists) {
            return;
        }

        $categoryColumn = $connection->query("SHOW COLUMNS FROM wissensportal_pages LIKE 'category'")->fetch(PDO::FETCH_ASSOC);
        if (!$categoryColumn) {
            $connection->exec("ALTER TABLE `wissensportal_pages` ADD COLUMN `category` INT NULL");
        }

        $categoryIdColumn = $connection->query("SHOW COLUMNS FROM wissensportal_pages LIKE 'category_id'")->fetch(PDO::FETCH_ASSOC);
        if ($categoryIdColumn) {
            $connection->exec("UPDATE `wissensportal_pages` SET `category` = `category_id` WHERE `category` IS NULL");

            $fkStatement = $connection->query(
                "SELECT CONSTRAINT_NAME
                 FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = 'wissensportal_pages'
                   AND COLUMN_NAME = 'category_id'
                   AND REFERENCED_TABLE_NAME IS NOT NULL"
            );
            $foreignKeys = $fkStatement->fetchAll(PDO::FETCH_COLUMN);
            foreach ($foreignKeys as $foreignKeyName) {
                $connection->exec("ALTER TABLE `wissensportal_pages` DROP FOREIGN KEY `{$foreignKeyName}`");
            }

            $indexStatement = $connection->query(
                "SELECT INDEX_NAME
                 FROM information_schema.STATISTICS
                 WHERE TABLE_SCHEMA = DATABASE()
                   AND TABLE_NAME = 'wissensportal_pages'
                   AND COLUMN_NAME = 'category_id'"
            );
            $indexes = array_unique($indexStatement->fetchAll(PDO::FETCH_COLUMN));
            foreach ($indexes as $indexName) {
                if ($indexName !== 'PRIMARY') {
                    $connection->exec("ALTER TABLE `wissensportal_pages` DROP INDEX `{$indexName}`");
                }
            }

            $connection->exec("ALTER TABLE `wissensportal_pages` DROP COLUMN `category_id`");
        }

        $categoryIndex = $connection->query(
            "SELECT INDEX_NAME
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'wissensportal_pages'
               AND INDEX_NAME = 'idx_wissensportal_pages_category'"
        )->fetch(PDO::FETCH_ASSOC);
        if (!$categoryIndex) {
            $connection->exec("ALTER TABLE `wissensportal_pages` ADD INDEX `idx_wissensportal_pages_category` (`category`)");
        }

        $categoryFk = $connection->query(
            "SELECT CONSTRAINT_NAME
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = 'wissensportal_pages'
               AND COLUMN_NAME = 'category'
               AND REFERENCED_TABLE_NAME = 'wissensportal_categories'"
        )->fetch(PDO::FETCH_ASSOC);
        if (!$categoryFk) {
            $connection->exec(
                "ALTER TABLE `wissensportal_pages`
                 ADD CONSTRAINT `fk_wissensportal_pages_category`
                 FOREIGN KEY (`category`) REFERENCES `wissensportal_categories`(`id`) ON DELETE CASCADE"
            );
        }
    },
    "20260228_006_drop_legacy_sidebar_hauptseite_table" => "
       DROP TABLE IF EXISTS `sidebar_hauptseite_information`;
    ",
];

try {
    $connection->exec(
        "CREATE TABLE IF NOT EXISTS `schema_migrations` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `migration_name` VARCHAR(255) NOT NULL UNIQUE,
            `executed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    );

    $existingMigrations = $connection
        ->query("SELECT migration_name FROM schema_migrations")
        ->fetchAll(PDO::FETCH_COLUMN);

    $existingMigrationLookup = array_flip($existingMigrations);

    foreach ($migrations as $name => $sql) {
        if (isset($existingMigrationLookup[$name])) {
            echo "[SKIP] Migration bereits ausgeführt: {$name}<br>";
            continue;
        }

        if (is_callable($sql)) {
            $sql($connection);
        } else {
            $connection->exec($sql);
        }

        $insertMigration = $connection->prepare(
            "INSERT INTO schema_migrations (migration_name) VALUES (:migration_name)"
        );
        $insertMigration->execute([':migration_name' => $name]);

        echo "[OK] Migration ausgeführt: {$name}<br>";
    }

    echo "Fertig.";
} catch (PDOException $e) {
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo "[FEHLER] Migration fehlgeschlagen: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
