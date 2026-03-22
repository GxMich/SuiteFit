-- ============================================================
--  SuiteFit — Database Migration (Comprehensive)
--  Per eseguire: phpMyAdmin → suitefit_db → SQL → Incolla → Esegui
--  NOTA: sicuro da eseguire più volte (usa IF NOT EXISTS / IGNORE).
-- ============================================================

USE `suitefit_db`;

-- ── 1. Estensione ruolo utenti ────────────────────────────────
ALTER TABLE `users`
    MODIFY COLUMN `role`
        ENUM('admin','pt','client','nutritionist')
        NOT NULL DEFAULT 'client';

-- ── 2. Nuove Tabelle (V2) ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notifications` (
    `id`         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED     NOT NULL,
    `type`       VARCHAR(50)      NOT NULL,
    `title`      VARCHAR(150)     NOT NULL DEFAULT '',
    `body`       TEXT             DEFAULT NULL,
    `link`       VARCHAR(255)     DEFAULT NULL,
    `is_read`    TINYINT(1)       NOT NULL DEFAULT 0,
    `created_at` DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notif_user` (`user_id`, `is_read`),
    CONSTRAINT `fk_notif_user_2` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messages` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sender_id`   INT UNSIGNED NOT NULL,
    `receiver_id` INT UNSIGNED NOT NULL,
    `body`        TEXT         NOT NULL,
    `type`        ENUM('text','appointment_proposal','appointment_confirmed','appointment_cancelled') NOT NULL DEFAULT 'text',
    `is_read`     TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_msg_sender`   (`sender_id`),
    KEY `idx_msg_receiver` (`receiver_id`),
    KEY `idx_msg_thread`   (`sender_id`, `receiver_id`),
    CONSTRAINT `fk_msg_sender_2`   FOREIGN KEY (`sender_id`)   REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_msg_receiver_2` FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `appointments` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pt_id`        INT UNSIGNED NOT NULL,
    `client_id`    INT UNSIGNED NOT NULL,
    `scheduled_at` DATETIME     NOT NULL,
    `notes`        VARCHAR(255) DEFAULT NULL,
    `status`       ENUM('proposed','confirmed','cancelled') NOT NULL DEFAULT 'proposed',
    `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_appt_pt`     (`pt_id`),
    KEY `idx_appt_client` (`client_id`),
    CONSTRAINT `fk_appt_pt_2`     FOREIGN KEY (`pt_id`)     REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_appt_client_2` FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `progress_entries` (
    `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `client_id`    INT UNSIGNED  NOT NULL,
    `logged_by`    INT UNSIGNED  NOT NULL,
    `entry_date`   DATE          NOT NULL,
    `weight_kg`    DECIMAL(5,2)  DEFAULT NULL,
    `body_fat_pct` DECIMAL(4,1)  DEFAULT NULL,
    `notes`        TEXT          DEFAULT NULL,
    `created_at`   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_progress_client` (`client_id`, `entry_date`),
    CONSTRAINT `fk_progress_client_2`    FOREIGN KEY (`client_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_progress_logged_by_2` FOREIGN KEY (`logged_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `exercise_library` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `pt_id`       INT UNSIGNED DEFAULT NULL,
    `name`        VARCHAR(150) NOT NULL,
    `category`    VARCHAR(80)  DEFAULT NULL,
    `description` TEXT         DEFAULT NULL,
    `photo_url`   VARCHAR(255) DEFAULT NULL,
    `is_global`   TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_exlib_pt` (`pt_id`),
    FULLTEXT KEY `ft_exlib_name` (`name`),
    CONSTRAINT `fk_exlib_pt_2` FOREIGN KEY (`pt_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `nutritionist_client_relations` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nutritionist_id`  INT UNSIGNED NOT NULL,
    `client_id`        INT UNSIGNED NOT NULL,
    `status`           ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_nutr_client` (`nutritionist_id`, `client_id`),
    CONSTRAINT `fk_nutr_rel_nutr`   FOREIGN KEY (`nutritionist_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_nutr_rel_client` FOREIGN KEY (`client_id`)       REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `meal_plans` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nutritionist_id`  INT UNSIGNED NOT NULL,
    `client_id`        INT UNSIGNED NOT NULL,
    `title`            VARCHAR(150) NOT NULL,
    `description`      TEXT         DEFAULT NULL,
    `assigned_date`    DATE         DEFAULT NULL,
    `status`           ENUM('active','archived') NOT NULL DEFAULT 'active',
    `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_mealplan_nutr`   (`nutritionist_id`),
    KEY `idx_mealplan_client` (`client_id`),
    CONSTRAINT `fk_mealplan_nutr`   FOREIGN KEY (`nutritionist_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_mealplan_client` FOREIGN KEY (`client_id`)       REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `meal_items` (
    `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `plan_id`    INT UNSIGNED    NOT NULL,
    `meal_name`  VARCHAR(100)    NOT NULL,
    `foods`      TEXT            DEFAULT NULL,
    `calories`   SMALLINT UNSIGNED DEFAULT NULL,
    `notes`      TEXT            DEFAULT NULL,
    `sort_order` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    KEY `idx_mealitem_plan` (`plan_id`),
    CONSTRAINT `fk_mealitem_plan` FOREIGN KEY (`plan_id`) REFERENCES `meal_plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 3. Discount Codes (V3) ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `discount_codes` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `discount_percent` INT NOT NULL DEFAULT 0,
    `max_uses` INT NOT NULL DEFAULT 1,
    `used_count` INT NOT NULL DEFAULT 0,
    `expires_at` DATETIME NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `discount_code_id` INT UNSIGNED NULL;

-- ── 4. Recenti Aggiunte (Features Successive) ─────────────────
ALTER TABLE `progress_entries` ADD COLUMN IF NOT EXISTS `chest_cm`  DECIMAL(5,1) NULL;
ALTER TABLE `progress_entries` ADD COLUMN IF NOT EXISTS `waist_cm`  DECIMAL(5,1) NULL;
ALTER TABLE `progress_entries` ADD COLUMN IF NOT EXISTS `hips_cm`   DECIMAL(5,1) NULL;
ALTER TABLE `progress_entries` ADD COLUMN IF NOT EXISTS `arms_cm`   DECIMAL(5,1) NULL;
ALTER TABLE `progress_entries` ADD COLUMN IF NOT EXISTS `thighs_cm` DECIMAL(5,1) NULL;

CREATE TABLE IF NOT EXISTS `workout_templates` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `pt_id`       INT UNSIGNED NOT NULL,
    `title`       VARCHAR(200) NOT NULL,
    `description` TEXT,
    `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_wt_pt` FOREIGN KEY (`pt_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `workout_template_exercises` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `template_id` INT NOT NULL,
    `name`        VARCHAR(200) NOT NULL,
    `sets`        INT DEFAULT 3,
    `reps`        VARCHAR(50) DEFAULT '10',
    `rest_time`   INT DEFAULT 60,
    `notes`       TEXT,
    `sort_order`  INT DEFAULT 0,
    CONSTRAINT `fk_wtx_wt` FOREIGN KEY (`template_id`) REFERENCES `workout_templates`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- appointments extended status
ALTER TABLE `appointments` ADD COLUMN IF NOT EXISTS `proposed_by` INT UNSIGNED NULL;
ALTER TABLE `appointments` ADD COLUMN IF NOT EXISTS `professional_role` ENUM('pt','nutritionist') NULL;

-- professional_profiles
CREATE TABLE IF NOT EXISTS `professional_profiles` (
    `user_id`             INT UNSIGNED PRIMARY KEY,
    `city`                VARCHAR(100),
    `bio`                 TEXT,
    `specialties`         VARCHAR(500),
    `price_per_session`   DECIMAL(8,2),
    `is_public`           TINYINT(1) DEFAULT 1,
    `updated_at`          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_pp_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Auth & Login Limits
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `email_verified`      TINYINT(1) DEFAULT 0;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `verification_token`  VARCHAR(100) NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token`         VARCHAR(100) NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `reset_token_expires` DATETIME NULL;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `is_onboarded`        TINYINT(1) DEFAULT 0;
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `is_premium`          TINYINT(1) DEFAULT 0;

CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `ip_address`   VARCHAR(45) NOT NULL,
    `email`        VARCHAR(255),
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ip` (`ip_address`),
    INDEX `idx_time` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── 5. Seed Dati Iniziali Di Base ─────────────────────────────
INSERT IGNORE INTO `exercise_library` (`id`, `pt_id`, `name`, `category`, `is_global`) VALUES
(1,  NULL, 'Panca Piana', 'Petto', 1),
(2,  NULL, 'Panca Inclinata con Manubri', 'Petto', 1),
(3,  NULL, 'Squat', 'Gambe', 1),
(4,  NULL, 'Corsa sul Tapis Roulant', 'Cardio', 1),
(5,  NULL, 'Military Press', 'Spalle', 1);

INSERT IGNORE INTO `discount_codes` (`code`, `discount_percent`, `max_uses`, `expires_at`)
VALUES ('SUITEFIT50', 50, 100, '2027-12-31 23:59:59'), ('PTPRO', 100, 50, NULL);

-- ── Done ──────────────────────────────────────────────────────
SELECT 'Migration complete!' AS status;
