-- ============================================================================
-- Food King - MySQL schema generated from the up() methods of the migrations.
-- Target: MySQL 8.0+ (InnoDB, utf8mb4)
-- Import:  mysql -u <user> -p <database> < database/migration.sql
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 0001_01_01_000000_create_users_table
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 0001_01_01_000001_create_cache_table
-- ----------------------------------------------------------------------------
CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` BIGINT NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 0001_01_01_000002_create_jobs_table
-- ----------------------------------------------------------------------------
CREATE TABLE `jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` SMALLINT UNSIGNED NOT NULL,
  `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
  `available_at` INT UNSIGNED NOT NULL,
  `created_at` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT NOT NULL,
  `pending_jobs` INT NOT NULL,
  `failed_jobs` INT NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT NULL,
  `cancelled_at` INT NULL DEFAULT NULL,
  `created_at` INT NOT NULL,
  `finished_at` INT NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` VARCHAR(255) NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`, `queue`, `failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2026_11_30_000001_add_admin_fields_to_users_table
-- ----------------------------------------------------------------------------
ALTER TABLE `users`
  ADD COLUMN `role` VARCHAR(20) NOT NULL DEFAULT 'editor' AFTER `password`,
  ADD COLUMN `is_active` TINYINT(1) NOT NULL DEFAULT 1 AFTER `role`,
  ADD COLUMN `must_change_password` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_active`,
  ADD COLUMN `last_login_at` TIMESTAMP NULL DEFAULT NULL AFTER `must_change_password`;

-- ----------------------------------------------------------------------------
-- 2026_11_30_000002_create_site_content_tables
-- ----------------------------------------------------------------------------
CREATE TABLE `site_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `site_name` VARCHAR(40) NOT NULL DEFAULT 'Food King',
  `tagline` VARCHAR(120) NOT NULL DEFAULT 'Pure. Premium. Perfect.',
  `logo_alt` VARCHAR(160) NOT NULL DEFAULT 'Food King crest',
  `contact_email` VARCHAR(190) NULL DEFAULT NULL,
  `contact_phone` VARCHAR(50) NULL DEFAULT NULL,
  `contact_phone_href` VARCHAR(60) NULL DEFAULT NULL,
  `contact_hours` VARCHAR(120) NULL DEFAULT NULL,
  `header_cta_label` VARCHAR(60) NULL DEFAULT NULL,
  `header_cta_href` VARCHAR(2048) NULL DEFAULT NULL,
  `seo_title` VARCHAR(190) NULL DEFAULT NULL,
  `seo_description` VARCHAR(320) NULL DEFAULT NULL,
  `seo_keywords` JSON NULL,
  `og_title` VARCHAR(190) NULL DEFAULT NULL,
  `og_description` VARCHAR(320) NULL DEFAULT NULL,
  `timezone` VARCHAR(64) NOT NULL DEFAULT 'Asia/Tehran',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `mediable_type` VARCHAR(255) NULL DEFAULT NULL,
  `mediable_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `collection` VARCHAR(40) NOT NULL,
  `disk` VARCHAR(40) NOT NULL DEFAULT 'public',
  `path` VARCHAR(2048) NOT NULL,
  `filename` VARCHAR(255) NULL DEFAULT NULL,
  `mime_type` VARCHAR(100) NULL DEFAULT NULL,
  `size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `width` INT UNSIGNED NULL DEFAULT NULL,
  `height` INT UNSIGNED NULL DEFAULT NULL,
  `dominant_color` VARCHAR(7) NULL DEFAULT NULL,
  `alt` VARCHAR(160) NULL DEFAULT NULL,
  `conversions` JSON NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_mediable_type_mediable_id_index` (`mediable_type`, `mediable_id`),
  KEY `media_owner_collection_index` (`mediable_type`, `mediable_id`, `collection`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `hero_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `autoplay_seconds` SMALLINT UNSIGNED NOT NULL DEFAULT 5,
  `scroll_label` VARCHAR(40) NOT NULL DEFAULT 'Scroll',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `hero_slides` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `alt` VARCHAR(160) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `marquee_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `speed_seconds` SMALLINT UNSIGNED NOT NULL DEFAULT 45,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `marquee_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(80) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `story_sections` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow` VARCHAR(80) NULL DEFAULT NULL,
  `heading` VARCHAR(120) NULL DEFAULT NULL,
  `heading_accent` VARCHAR(120) NULL DEFAULT NULL,
  `body_primary` TEXT NULL,
  `body_secondary` TEXT NULL,
  `quote` TEXT NULL,
  `badge_title` VARCHAR(60) NULL DEFAULT NULL,
  `badge_subtitle` VARCHAR(80) NULL DEFAULT NULL,
  `image_alt` VARCHAR(160) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `journey_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow` VARCHAR(80) NULL DEFAULT NULL,
  `heading` VARCHAR(120) NULL DEFAULT NULL,
  `note` TEXT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `journey_steps` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `number` VARCHAR(8) NOT NULL DEFAULT '01',
  `title` VARCHAR(120) NOT NULL,
  `body` TEXT NULL,
  `image_alt` VARCHAR(160) NULL DEFAULT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `catalog_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow` VARCHAR(80) NULL DEFAULT NULL,
  `heading` VARCHAR(120) NULL DEFAULT NULL,
  `heading_accent` VARCHAR(120) NULL DEFAULT NULL,
  `body` TEXT NULL,
  `featured_filter_label` VARCHAR(40) NOT NULL DEFAULT 'Featured',
  `all_filter_label` VARCHAR(40) NOT NULL DEFAULT 'All Products',
  `product_cta_label` VARCHAR(40) NOT NULL DEFAULT 'Enquire',
  `empty_state_text` VARCHAR(190) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `products` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `description` TEXT NOT NULL,
  `long_description` TEXT NULL,
  `origin` VARCHAR(80) NULL DEFAULT NULL,
  `packaging` VARCHAR(80) NULL DEFAULT NULL,
  `moq` VARCHAR(80) NULL DEFAULT NULL,
  `info` VARCHAR(80) NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `image_alt` VARCHAR(160) NULL DEFAULT NULL,
  `hover_image_alt` VARCHAR(160) NULL DEFAULT NULL,
  `meta_title` VARCHAR(190) NULL DEFAULT NULL,
  `meta_description` VARCHAR(320) NULL DEFAULT NULL,
  `qr_path` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  UNIQUE KEY `products_qr_path_unique` (`qr_path`),
  KEY `products_status_sort_order_index` (`status`, `sort_order`),
  KEY `products_category_id_status_sort_order_index` (`category_id`, `status`, `sort_order`),
  KEY `products_is_featured_status_index` (`is_featured`, `status`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `redirects` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `from_path` VARCHAR(255) NOT NULL,
  `to_path` VARCHAR(2048) NOT NULL,
  `status_code` SMALLINT UNSIGNED NOT NULL DEFAULT 301,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `redirects_from_path_unique` (`from_path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wholesale_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `eyebrow` VARCHAR(80) NULL DEFAULT NULL,
  `heading` VARCHAR(120) NULL DEFAULT NULL,
  `heading_accent` VARCHAR(120) NULL DEFAULT NULL,
  `body` TEXT NULL,
  `submit_label` VARCHAR(60) NOT NULL DEFAULT 'Request a Quotation',
  `success_title` VARCHAR(120) NOT NULL DEFAULT 'Thank you',
  `success_body` TEXT NULL,
  `reset_label` VARCHAR(60) NOT NULL DEFAULT 'Send another enquiry',
  `mixed_option_label` VARCHAR(80) NOT NULL DEFAULT 'Mixed / Not sure yet',
  `form_copy` JSON NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `trade_terms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(60) NOT NULL,
  `value` VARCHAR(160) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `navigation_links` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `location` VARCHAR(10) NOT NULL DEFAULT 'header',
  `label` VARCHAR(60) NOT NULL,
  `href` VARCHAR(2048) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `open_in_new_tab` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `footer_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `about` TEXT NULL,
  `explore_heading` VARCHAR(60) NOT NULL DEFAULT 'Explore',
  `contact_heading` VARCHAR(60) NOT NULL DEFAULT 'Get in Touch',
  `copyright_text` VARCHAR(190) NOT NULL DEFAULT '© {year} Food King. All rights reserved.',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `contact_messages` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference` VARCHAR(32) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `company` VARCHAR(160) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `destination_country` VARCHAR(80) NULL DEFAULT NULL,
  `category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `product_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `product_interest` VARCHAR(80) NOT NULL,
  `product_name` VARCHAR(120) NULL DEFAULT NULL,
  `estimated_volume` VARCHAR(80) NULL DEFAULT NULL,
  `message` TEXT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'new',
  `assigned_to` BIGINT UNSIGNED NULL DEFAULT NULL,
  `source` VARCHAR(20) NOT NULL DEFAULT 'web',
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(500) NULL DEFAULT NULL,
  `spam_reason` VARCHAR(80) NULL DEFAULT NULL,
  `read_at` TIMESTAMP NULL DEFAULT NULL,
  `last_contacted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contact_messages_reference_unique` (`reference`),
  KEY `contact_messages_status_created_at_index` (`status`, `created_at`),
  KEY `contact_messages_email_index` (`email`),
  KEY `contact_messages_assigned_to_index` (`assigned_to`),
  KEY `contact_messages_read_at_index` (`read_at`),
  CONSTRAINT `contact_messages_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `contact_messages_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `contact_messages_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `inquiry_notes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `contact_message_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `body` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `inquiry_notes_contact_message_id_foreign` FOREIGN KEY (`contact_message_id`) REFERENCES `contact_messages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `audit_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `event` VARCHAR(40) NOT NULL,
  `auditable_type` VARCHAR(255) NULL DEFAULT NULL,
  `auditable_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `old_values` JSON NULL,
  `new_values` JSON NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` VARCHAR(500) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`, `auditable_id`),
  KEY `audit_logs_event_created_at_index` (`event`, `created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Optional: Laravel migration bookkeeping.
-- Uncomment this block only if you want Laravel to treat these migrations as
-- already run after importing into an empty database. Otherwise omit it and
-- run `php artisan migrate` normally.
-- ----------------------------------------------------------------------------
-- CREATE TABLE `migrations` (
--   `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
--   `migration` VARCHAR(255) NOT NULL,
--   `batch` INT NOT NULL,
--   PRIMARY KEY (`id`)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
--
-- INSERT INTO `migrations` (`migration`, `batch`) VALUES
--   ('0001_01_01_000000_create_users_table', 1),
--   ('0001_01_01_000001_create_cache_table', 1),
--   ('0001_01_01_000002_create_jobs_table', 1),
--   ('2026_11_30_000001_add_admin_fields_to_users_table', 1),
--   ('2026_11_30_000002_create_site_content_tables', 1);
