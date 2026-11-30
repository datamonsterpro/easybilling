-- Adminer 4.8.1 MySQL 8.0.45-36 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

SET NAMES utf8mb4;

CREATE DATABASE `easybilling` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `easybilling`;

DROP TABLE IF EXISTS `access_token`;
CREATE TABLE `access_token` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(36) NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_UNIQUE` (`token`),
  KEY `fk_access_token_project1_idx` (`project_id`),
  KEY `fk_access_token_user1_idx` (`user_id`),
  KEY `idx_t_a` (`token`,`is_active`),
  KEY `idx_p` (`project_id`),
  CONSTRAINT `fk_access_token_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_access_token_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `api_request_log`;
CREATE TABLE `api_request_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `headers` text NOT NULL,
  `url` text NOT NULL,
  `body` text,
  `http_code` int unsigned NOT NULL,
  `duration` float unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_p` (`project_id`),
  KEY `idx_c` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `balance_change_log`;
CREATE TABLE `balance_change_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `balance_new` float NOT NULL,
  `balance_prev` float NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customer` (`customer_id`),
  KEY `idx_pc` (`project_id`,`customer_id`),
  KEY `idx_c` (`created_at`),
  CONSTRAINT `fk_bcl_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `card_payment_method`;
CREATE TABLE `card_payment_method` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `service_id` int unsigned NOT NULL,
  `shop_id` varchar(50) NOT NULL,
  `token` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `currency` varchar(3) NOT NULL,
  `redirect_url` varchar(255) NOT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_payment_method_project1_idx` (`project_id`),
  KEY `fk_payment_method_user1_idx` (`user_id`),
  CONSTRAINT `fk_payment_method_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_payment_method_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `click`;
CREATE TABLE `click` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `domain` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `path` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `params` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `module` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `controller` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `day_created_at` int unsigned NOT NULL,
  `month_created_at` int unsigned NOT NULL,
  `year_created_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_p_c_d` (`project_id`,`customer_id`,`day_created_at`),
  KEY `fk_c_c_idx` (`customer_id`),
  CONSTRAINT `fk_c_c` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `closing_doc`;
CREATE TABLE `closing_doc` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `type_id` int unsigned NOT NULL,
  `url` text COLLATE utf8mb4_general_ci NOT NULL,
  `url_hash` varchar(32) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_c_uh_d` (`customer_id`,`url_hash`,`date_at`),
  KEY `fl_cd_c_idx` (`customer_id`),
  CONSTRAINT `fl_cd_c` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `command_execute_log`;
CREATE TABLE `command_execute_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `command` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `params` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_c` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `customer`;
CREATE TABLE `customer` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `external_id` int unsigned DEFAULT NULL,
  `contract_id` varchar(255) DEFAULT NULL,
  `check_access_type_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `email` varchar(45) DEFAULT NULL,
  `phone` varchar(45) DEFAULT NULL,
  `tg_id` int DEFAULT NULL,
  `tg_username` varchar(100) DEFAULT NULL,
  `max_id` int DEFAULT NULL,
  `max_username` varchar(100) DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL,
  `hash` varchar(36) NOT NULL,
  `day_created_at` int unsigned DEFAULT NULL,
  `week_created_at` int unsigned DEFAULT NULL,
  `month_created_at` int unsigned DEFAULT NULL,
  `year_created_at` int unsigned DEFAULT NULL,
  `last_visit_at` int unsigned DEFAULT NULL,
  `last_payment_at` int unsigned DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_p_e` (`project_id`,`email`),
  UNIQUE KEY `idx_p_p` (`project_id`,`phone`),
  KEY `fk_customer_user1_idx` (`user_id`),
  KEY `idx_p_c` (`project_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `customer_discount`;
CREATE TABLE `customer_discount` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `rate_id` int unsigned NOT NULL,
  `discount_percent` int unsigned NOT NULL,
  `discount_amount` float unsigned NOT NULL,
  `expires_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_discount_product1_idx` (`product_id`),
  KEY `fk_discount_customer1_idx` (`customer_id`),
  KEY `fk_discount_list_user1_idx` (`user_id`),
  KEY `fk_cd_r_idx` (`rate_id`),
  KEY `fk_discount_project_idx` (`project_id`),
  CONSTRAINT `fk_discount_customer1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_discount_list_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  CONSTRAINT `fk_discount_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_discount_project` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fl_cd_r` FOREIGN KEY (`rate_id`) REFERENCES `rate` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `customer_promised_payment`;
CREATE TABLE `customer_promised_payment` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `status_id` int unsigned NOT NULL,
  `amount` float unsigned NOT NULL,
  `expires_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  `closed_at` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_promised_payment_customer1_idx` (`customer_id`),
  KEY `fk_promised_payment_list_project1_idx` (`project_id`),
  KEY `fk_promised_payment_list_user1_idx` (`user_id`),
  CONSTRAINT `fk_promised_payment_customer1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_promised_payment_list_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_promised_payment_list_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `detail`;
CREATE TABLE `detail` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `entity_type_id` int unsigned NOT NULL,
  `entity_id` int unsigned NOT NULL,
  `is_default` int unsigned NOT NULL,
  `org_type_id` int DEFAULT NULL,
  `inn` varchar(45) DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detail_user1_idx` (`user_id`),
  KEY `fk_detail_project1_idx` (`project_id`),
  CONSTRAINT `fk_detail_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_detail_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `doc`;
CREATE TABLE `doc` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `doc_template_id` int unsigned NOT NULL,
  `params` text COLLATE utf8mb4_general_ci NOT NULL,
  `hash` varchar(36) COLLATE utf8mb4_general_ci NOT NULL,
  `view_count` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hash_UNIQUE` (`hash`),
  KEY `idx_p` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `doc_macros`;
CREATE TABLE `doc_macros` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `default_value` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_p_code` (`project_id`,`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `doc_template`;
CREATE TABLE `doc_template` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `filename_template` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type_id` int unsigned NOT NULL,
  `page_size` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_p` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `document`;
CREATE TABLE `document` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `type_id` int unsigned NOT NULL,
  `is_public` int unsigned NOT NULL,
  `template` text NOT NULL,
  `hash` varchar(36) NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hash_UNIQUE` (`hash`),
  KEY `fk_document_user1_idx` (`user_id`),
  KEY `fk_document_project1_idx` (`project_id`),
  CONSTRAINT `fk_document_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_document_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `email_event`;
CREATE TABLE `email_event` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `event_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `day` int unsigned NOT NULL,
  `hour` int unsigned NOT NULL,
  `webhook_url` text COLLATE utf8mb4_general_ci NOT NULL,
  `limit` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  `test_customers_id` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_process_at` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_p` (`project_id`),
  CONSTRAINT `fk_ee_p` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `email_event_log`;
CREATE TABLE `email_event_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `email_event_id` int unsigned NOT NULL,
  `event_id` int unsigned NOT NULL,
  `to_email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `webhook_url` text COLLATE utf8mb4_general_ci NOT NULL,
  `status_id` int unsigned NOT NULL,
  `request_body` text COLLATE utf8mb4_general_ci,
  `http_code` int unsigned DEFAULT NULL,
  `http_error` text COLLATE utf8mb4_general_ci,
  `response_body` text COLLATE utf8mb4_general_ci,
  `external_task_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  `day_created_at` int unsigned NOT NULL,
  `processed_at` int unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pces` (`project_id`,`customer_id`,`event_id`,`status_id`),
  KEY `idx_c` (`created_at`),
  KEY `fk_eel_ee_idx` (`email_event_id`),
  CONSTRAINT `fk_eel_ee` FOREIGN KEY (`email_event_id`) REFERENCES `email_event` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `event_queue`;
CREATE TABLE `event_queue` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `event_id` int unsigned NOT NULL,
  `status_id` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cs` (`customer_id`,`status_id`),
  KEY `idx_c` (`created_at`),
  CONSTRAINT `fk_eq_c` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `invoice_log`;
CREATE TABLE `invoice_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `payment_method_id` int unsigned DEFAULT NULL,
  `payment_type_id` int unsigned NOT NULL,
  `status_id` int unsigned NOT NULL,
  `amount` float unsigned NOT NULL,
  `hash` varchar(32) NOT NULL,
  `purpose` text NOT NULL,
  `payment_url` text,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_invoice_customer1_idx` (`customer_id`),
  KEY `fk_invoice_user1_idx` (`user_id`),
  KEY `fk_invoice_project1_idx` (`project_id`),
  KEY `fk_il_pm_idx` (`payment_method_id`),
  CONSTRAINT `fk_il_pm` FOREIGN KEY (`payment_method_id`) REFERENCES `card_payment_method` (`id`) ON DELETE SET NULL ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `log`;
CREATE TABLE `log` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `level` int DEFAULT NULL,
  `category` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `log_time` double DEFAULT NULL,
  `prefix` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `message` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `idx_log_level` (`level`),
  KEY `idx_log_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;


DROP TABLE IF EXISTS `migration`;
CREATE TABLE `migration` (
  `version` varchar(180) COLLATE utf8mb4_general_ci NOT NULL,
  `apply_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `payment_form_method`;
CREATE TABLE `payment_form_method` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `type_id` int unsigned NOT NULL,
  `card_payment_method_id` int unsigned NOT NULL,
  `invoice_template_id` int unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `order_id` int unsigned NOT NULL,
  `payment_amount_min` int unsigned DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pfm_u_idx` (`user_id`),
  KEY `fk_pfm_p_idx` (`project_id`),
  KEY `fk_pfm_cpm_idx` (`card_payment_method_id`),
  KEY `fk_pfm_dt_idx` (`invoice_template_id`),
  CONSTRAINT `fk_pfm_cpm` FOREIGN KEY (`card_payment_method_id`) REFERENCES `card_payment_method` (`id`),
  CONSTRAINT `fk_pfm_dt` FOREIGN KEY (`invoice_template_id`) REFERENCES `doc_template` (`id`),
  CONSTRAINT `fk_pfm_p` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_pfm_u` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `is_auto_create_instance` int unsigned NOT NULL,
  `is_default` int unsigned NOT NULL DEFAULT '0',
  `name` varchar(255) NOT NULL,
  `code` varchar(36) NOT NULL,
  `purchase_type` int NOT NULL,
  `free_period` int unsigned NOT NULL,
  `cost` float unsigned DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_UNIQUE` (`code`),
  KEY `fk_product_project_idx` (`project_id`),
  KEY `fk_product_user1_idx` (`user_id`),
  CONSTRAINT `fk_product_project` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_product_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `product_discount`;
CREATE TABLE `product_discount` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `period` int unsigned NOT NULL,
  `discount` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_p_p_d` (`project_id`,`product_id`,`period`),
  KEY `fk_product_discount_product1_idx` (`product_id`),
  KEY `fk_product_discount_user1_idx` (`user_id`),
  KEY `fk_product_discount_project1_idx` (`project_id`),
  CONSTRAINT `fk_product_discount_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_product_discount_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_product_discount_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `product_instance`;
CREATE TABLE `product_instance` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `is_auto_created` int unsigned NOT NULL,
  `external_id` int DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_p_e` (`product_id`,`external_id`),
  KEY `fk_product_instance_product1_idx` (`product_id`),
  KEY `fk_product_instance_project1_idx` (`project_id`),
  KEY `fk_product_instance_user1_idx` (`user_id`),
  KEY `fk_product_instance_customer1_idx` (`customer_id`),
  CONSTRAINT `fk_product_instance_customer1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_product_instance_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_product_instance_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_product_instance_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `project`;
CREATE TABLE `project` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` int unsigned NOT NULL,
  `updated_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_user1_idx` (`user_id`),
  CONSTRAINT `fk_project_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `promised_payment`;
CREATE TABLE `promised_payment` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `period` int unsigned NOT NULL,
  `transaction_min_period` int unsigned NOT NULL,
  `amount_min` int unsigned NOT NULL,
  `amount_max` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_promised_payment_project1_idx` (`project_id`),
  KEY `fk_promised_payment_user1_idx` (`user_id`),
  CONSTRAINT `fk_promised_payment_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_promised_payment_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `rate`;
CREATE TABLE `rate` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `is_active` int unsigned NOT NULL,
  `is_hidden` int unsigned NOT NULL,
  `is_default` int unsigned NOT NULL,
  `code` varchar(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `cost` float unsigned NOT NULL,
  `payment_period` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_UNIQUE` (`code`),
  KEY `fk_rate_product1_idx` (`product_id`),
  KEY `fk_rate_project1_idx` (`project_id`),
  KEY `fk_rate_user1_idx` (`user_id`),
  CONSTRAINT `fk_rate_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_rate_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_rate_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `subscription`;
CREATE TABLE `subscription` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `product_instance_id` int unsigned NOT NULL,
  `rate_id` int unsigned NOT NULL,
  `is_free_period` int unsigned NOT NULL,
  `free_period_end_date_at` int unsigned DEFAULT NULL,
  `free_period_processed_at` int unsigned DEFAULT NULL,
  `closed_at` int unsigned DEFAULT NULL,
  `expires_at` int unsigned NOT NULL,
  `debiting_date_at` int unsigned NOT NULL,
  `debiting_processed_at` int unsigned DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_c_p_r` (`customer_id`,`product_id`,`product_instance_id`),
  KEY `fk_subcription_customer1_idx` (`customer_id`),
  KEY `fk_subcription_product1_idx` (`product_id`),
  KEY `fk_subcription_rate1_idx` (`rate_id`),
  KEY `fk_subcription_product_instance1_idx` (`product_instance_id`),
  KEY `c_pi` (`customer_id`,`product_instance_id`),
  KEY `fk_subcription_user1_idx` (`user_id`),
  KEY `fk_subcription_project1_idx` (`project_id`),
  KEY `idx_debiting_date_at` (`is_free_period`,`debiting_date_at`),
  CONSTRAINT `fk_subcription_customer1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_subcription_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_subcription_product_instance1` FOREIGN KEY (`product_instance_id`) REFERENCES `product_instance` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_subcription_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_subcription_rate1` FOREIGN KEY (`rate_id`) REFERENCES `rate` (`id`),
  CONSTRAINT `fk_subcription_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `subscription_change_log`;
CREATE TABLE `subscription_change_log` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `action_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `product_instance_id` int unsigned NOT NULL,
  `rate_id` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customer` (`customer_id`),
  KEY `idx_c` (`created_at`),
  KEY `idx_p` (`project_id`),
  KEY `idx_u` (`user_id`),
  CONSTRAINT `fk_scl_c` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `transaction`;
CREATE TABLE `transaction` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `rate_id` int unsigned DEFAULT NULL,
  `type_id` int unsigned NOT NULL,
  `action_id` int unsigned NOT NULL,
  `payment_type_id` int unsigned DEFAULT NULL,
  `category_id` int unsigned NOT NULL,
  `external_transaction_id` varchar(50) DEFAULT NULL,
  `customer_discount_id` int unsigned DEFAULT NULL,
  `customer_promised_payment_id` int unsigned DEFAULT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `amount` float NOT NULL,
  `amount_abs` float NOT NULL,
  `month_created_at` int unsigned DEFAULT NULL,
  `year_created_at` int unsigned DEFAULT NULL,
  `day_created_at` int unsigned DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_c_etid` (`customer_id`,`external_transaction_id`),
  KEY `fk_transaction_customer1_idx` (`customer_id`),
  KEY `fk_transaction_rate1_idx` (`rate_id`),
  KEY `fk_transaction_product1_idx` (`product_id`),
  KEY `fk_transaction_user1_idx` (`user_id`),
  KEY `fk_transaction_project1_idx` (`project_id`),
  KEY `idx_c` (`created_at`),
  KEY `idx_customer` (`customer_id`),
  KEY `fk_transaction_customer_discount_idx` (`customer_discount_id`),
  KEY `fk_transaction_customer_promised_payment_idx` (`customer_promised_payment_id`),
  KEY `idx_p_c_c` (`project_id`,`customer_id`,`category_id`),
  CONSTRAINT `fk_transaction_customer1` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_transaction_customer_discount` FOREIGN KEY (`customer_discount_id`) REFERENCES `customer_discount` (`id`),
  CONSTRAINT `fk_transaction_customer_promised_payment` FOREIGN KEY (`customer_promised_payment_id`) REFERENCES `customer_promised_payment` (`id`),
  CONSTRAINT `fk_transaction_product1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`),
  CONSTRAINT `fk_transaction_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_transaction_rate1` FOREIGN KEY (`rate_id`) REFERENCES `rate` (`id`),
  CONSTRAINT `fk_transaction_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `is_active` int unsigned NOT NULL,
  `customer_id` int unsigned DEFAULT NULL,
  `phone` varchar(45) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `balance` float DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `user_action_log`;
CREATE TABLE `user_action_log` (
  `id` bigint unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `project_id` int unsigned NOT NULL,
  `entity_type_id` int unsigned NOT NULL,
  `entity_id` int unsigned NOT NULL,
  `action_id` int unsigned NOT NULL,
  `before` text,
  `after` text NOT NULL,
  `comment` varchar(255) DEFAULT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_action_log_project1_idx` (`project_id`),
  KEY `fk_user_action_log_user1_idx` (`user_id`),
  CONSTRAINT `fk_user_action_log_project1` FOREIGN KEY (`project_id`) REFERENCES `project` (`id`),
  CONSTRAINT `fk_user_action_log_user1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;


-- 2026-11-30 08:57:45