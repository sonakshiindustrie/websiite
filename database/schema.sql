-- Sonakshi Industries Portal — Reference MySQL Schema
-- 100% compatible with existing production tables and column names.
-- Import into MySQL/MariaDB via phpMyAdmin or CLI for fresh local XAMPP setups.

CREATE DATABASE IF NOT EXISTS `u974865674_sonakshi_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `u974865674_sonakshi_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(64) NOT NULL,
  `username` VARCHAR(150) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 0,
  `role` VARCHAR(32) NOT NULL DEFAULT 'USER',
  `delete_status` TINYINT(1) NOT NULL DEFAULT 1,
  `reset_token` VARCHAR(128) DEFAULT NULL,
  `token_expiry` DATETIME DEFAULT NULL,
  `created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_uuid` (`uuid`),
  UNIQUE KEY `uniq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`, `status`, `delete_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `design_data` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(64) NOT NULL,
  `combination_id` VARCHAR(32) NOT NULL,
  `serial_no` VARCHAR(16) NOT NULL,
  `revision_no` INT NOT NULL DEFAULT 0,
  `description` TEXT NOT NULL,
  `dwg_type` VARCHAR(16) NOT NULL,
  `product_group` VARCHAR(16) NOT NULL,
  `product_category` VARCHAR(16) NOT NULL,
  `product_source` VARCHAR(16) NOT NULL,
  `dwg_sheet_size` VARCHAR(16) NOT NULL,
  `company_name` VARCHAR(16) NOT NULL,
  `created_by` VARCHAR(64) NOT NULL,
  `created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` VARCHAR(32) NOT NULL DEFAULT 'STARTED',
  `parent_id` VARCHAR(64) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_design_uuid` (`uuid`),
  KEY `idx_design_combination` (`combination_id`),
  KEY `idx_design_status` (`status`),
  KEY `idx_design_parent` (`parent_id`),
  KEY `idx_design_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `post` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(64) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `link` VARCHAR(255) NOT NULL,
  `details` TEXT NOT NULL,
  `created_by` VARCHAR(64) NOT NULL,
  `created_on` DATETIME NOT NULL,
  `updated_on` DATETIME NOT NULL,
  `delete_status` TINYINT(1) NOT NULL DEFAULT 1,
  `design_id` VARCHAR(64) NOT NULL,
  `reviewer_id` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_post_uuid` (`uuid`),
  KEY `idx_post_design_id` (`design_id`),
  KEY `idx_post_reviewer_id` (`reviewer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(64) NOT NULL,
  `description` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `status` VARCHAR(16) NOT NULL,
  `created_by` VARCHAR(64) NOT NULL,
  `created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `design_unique_id` VARCHAR(64) NOT NULL,
  `post_id` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_reviews_uuid` (`uuid`),
  KEY `idx_reviews_post_id` (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `created_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
