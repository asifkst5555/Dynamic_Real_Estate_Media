-- Dynamic Real Estate Media demo export
-- Generated: 2026-04-05T14:03:54+00:00
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

--
-- Table structure for table `ai_usage_logs`
--

DROP TABLE IF EXISTS `ai_usage_logs`;
CREATE TABLE `ai_usage_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` char(36) NOT NULL,
  `provider` varchar(50) NOT NULL,
  `model` varchar(80) NOT NULL,
  `tokens_in` int(10) unsigned NOT NULL DEFAULT 0,
  `tokens_out` int(10) unsigned NOT NULL DEFAULT 0,
  `estimated_cost` decimal(12,6) NOT NULL DEFAULT 0.000000,
  `duration_ms` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ai_usage_logs_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  CONSTRAINT `ai_usage_logs_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ai_usage_logs` (`id`, `conversation_id`, `provider`, `model`, `tokens_in`, `tokens_out`, `estimated_cost`, `duration_ms`, `created_at`, `updated_at`) VALUES
(1, 'a17861fd-5a57-4296-826e-ea3de2c26901', 'openai', 'gpt-5.4-mini-demo', 540, 410, 0.031200, 1440, '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 'a17861fd-66f0-4398-85de-1931382bdba9', 'openai', 'gpt-5.4-mini-demo', 420, 300, 0.022400, 1180, '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 'a17861fd-72b1-4861-b980-92f92a8c01f3', 'openai', 'gpt-5.4-mini-demo', 680, 520, 0.039800, 1620, '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 'a17861fd-7a7d-4f54-a25f-407a88e64976', 'openai', 'gpt-5.4-mini-demo', 260, 180, 0.011100, 980, '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 'a17861fd-82ca-4567-807c-a00ac18e385b', 'openai', 'gpt-5.4-mini-demo', 390, 265, 0.019500, 1095, '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `api_integration_settings`
--

DROP TABLE IF EXISTS `api_integration_settings`;
CREATE TABLE `api_integration_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stripe_publishable_key` varchar(255) DEFAULT NULL,
  `stripe_secret_key` varchar(255) DEFAULT NULL,
  `paypal_client_id` varchar(255) DEFAULT NULL,
  `paypal_secret` varchar(255) DEFAULT NULL,
  `paypal_sandbox` tinyint(1) NOT NULL DEFAULT 1,
  `mail_mailer` varchar(255) DEFAULT NULL,
  `mail_host` varchar(255) DEFAULT NULL,
  `mail_port` int(10) unsigned DEFAULT NULL,
  `mail_username` varchar(255) DEFAULT NULL,
  `mail_password` varchar(255) DEFAULT NULL,
  `mail_encryption` varchar(255) DEFAULT NULL,
  `mail_from_address` varchar(255) DEFAULT NULL,
  `mail_from_name` varchar(255) DEFAULT NULL,
  `inbound_mail_enabled` tinyint(1) DEFAULT NULL,
  `inbound_mail_provider` varchar(20) DEFAULT NULL,
  `inbound_mail_host` varchar(160) DEFAULT NULL,
  `inbound_mail_port` int(10) unsigned DEFAULT NULL,
  `inbound_mail_encryption` varchar(20) DEFAULT NULL,
  `inbound_mail_username` varchar(160) DEFAULT NULL,
  `inbound_mail_password` varchar(255) DEFAULT NULL,
  `inbound_mail_mailbox` varchar(120) DEFAULT NULL,
  `inbound_mail_search` varchar(40) DEFAULT NULL,
  `inbound_mail_max_per_run` int(10) unsigned DEFAULT NULL,
  `inbound_mail_delete_after_process` tinyint(1) DEFAULT NULL,
  `media_disk` varchar(20) DEFAULT NULL,
  `s3_key` varchar(255) DEFAULT NULL,
  `s3_secret` varchar(255) DEFAULT NULL,
  `s3_region` varchar(120) DEFAULT NULL,
  `s3_bucket` varchar(120) DEFAULT NULL,
  `s3_endpoint` varchar(255) DEFAULT NULL,
  `s3_path_style` tinyint(1) NOT NULL DEFAULT 0,
  `outbound_webhook_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `outbound_webhook_url` varchar(255) DEFAULT NULL,
  `outbound_webhook_secret` varchar(255) DEFAULT NULL,
  `chat_provider` varchar(255) DEFAULT NULL,
  `chat_api_key` varchar(255) DEFAULT NULL,
  `chat_webhook_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ai_provider` varchar(255) DEFAULT NULL,
  `ai_model` varchar(255) DEFAULT NULL,
  `openai_api_key` varchar(255) DEFAULT NULL,
  `openai_base_url` varchar(255) DEFAULT NULL,
  `openrouter_api_key` varchar(255) DEFAULT NULL,
  `openrouter_base_url` varchar(255) DEFAULT NULL,
  `openrouter_model` varchar(255) DEFAULT NULL,
  `gemini_api_key` varchar(255) DEFAULT NULL,
  `gemini_base_url` varchar(255) DEFAULT NULL,
  `gemini_model` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `backup_settings`
--

DROP TABLE IF EXISTS `backup_settings`;
CREATE TABLE `backup_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `enabled` tinyint(1) NOT NULL DEFAULT 0,
  `run_time` varchar(5) NOT NULL DEFAULT '02:30',
  `run_days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`run_days`)),
  `keep_count` int(10) unsigned NOT NULL DEFAULT 30,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `booking_requests`
--

DROP TABLE IF EXISTS `booking_requests`;
CREATE TABLE `booking_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `lead_profile_id` bigint(20) unsigned DEFAULT NULL,
  `requester_user_id` bigint(20) unsigned DEFAULT NULL,
  `requested_service` varchar(160) NOT NULL,
  `preferred_date` date DEFAULT NULL,
  `preferred_time_window` varchar(80) DEFAULT NULL,
  `alternate_slots` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`alternate_slots`)),
  `notes` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_requests_client_project_id_foreign` (`client_project_id`),
  KEY `booking_requests_lead_profile_id_foreign` (`lead_profile_id`),
  KEY `booking_requests_requester_user_id_foreign` (`requester_user_id`),
  KEY `booking_requests_status_preferred_date_index` (`status`,`preferred_date`),
  KEY `booking_requests_client_id_status_index` (`client_id`,`status`),
  CONSTRAINT `booking_requests_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_requests_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_requests_lead_profile_id_foreign` FOREIGN KEY (`lead_profile_id`) REFERENCES `lead_profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_requests_requester_user_id_foreign` FOREIGN KEY (`requester_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `booking_requests` (`id`, `client_id`, `client_project_id`, `lead_profile_id`, `requester_user_id`, `requested_service`, `preferred_date`, `preferred_time_window`, `alternate_slots`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 2, 'Twilight photography session', '2026-04-06', '4pm-7pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'new', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(2, 3, 2, 2, 1, 'Condo photo and drone visit', '2026-04-07', '10am-1pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'proposed', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(3, 2, 3, 3, 1, 'Estate full production day', '2026-04-06', '9am-4pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'confirmed', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(4, 1, 4, 5, 2, 'Loft staging reshoot', '2026-04-08', '11am-2pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'rescheduled', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(5, 2, 3, 3, 1, 'Final pickup and signage shots', '2026-04-04', '8am-10am', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'closed', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(6, 1, 5, 1, 2, 'Golden-hour exterior session', '2026-04-06', '4pm-7pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'new', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(7, 3, 6, 2, 1, 'Skyline condo capture session', '2026-04-07', '10am-1pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'proposed', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(8, 2, 7, 3, 1, 'Estate signature production day', '2026-04-06', '9am-4pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'confirmed', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(9, 1, 8, 5, 2, 'Loft styling refresh session', '2026-04-08', '11am-2pm', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'rescheduled', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(10, 2, 7, 3, 1, 'Final detail and signage capture', '2026-04-04', '8am-10am', '[{\"date\":\"2026-04-09\",\"window\":\"1pm-4pm\"},{\"date\":\"2026-04-10\",\"window\":\"9am-12pm\"}]', 'Scheduling request with preferred windows, alternate slots, and clear operational notes for the admin team.', 'closed', '2026-04-05 13:37:32', '2026-04-05 13:57:57');

--
-- Table structure for table `client_invoice_payments`
--

DROP TABLE IF EXISTS `client_invoice_payments`;
CREATE TABLE `client_invoice_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_invoice_id` bigint(20) unsigned NOT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `provider` varchar(30) DEFAULT NULL,
  `reference` varchar(120) DEFAULT NULL,
  `method` varchar(30) DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_invoice_payments_created_by_foreign` (`created_by`),
  KEY `client_invoice_payments_client_invoice_id_paid_at_index` (`client_invoice_id`,`paid_at`),
  CONSTRAINT `client_invoice_payments_client_invoice_id_foreign` FOREIGN KEY (`client_invoice_id`) REFERENCES `client_invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_invoice_payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_invoice_payments` (`id`, `client_invoice_id`, `created_by`, `amount`, `currency`, `provider`, `reference`, `method`, `meta`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 202.50, 'USD', 'stripe', 'PMT-INV-DYNAMIC-DEMO-0002', 'card', '{\"seeded\":true}', '2026-04-05 09:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 3, 1, 980.00, 'USD', 'stripe', 'PMT-INV-DYNAMIC-DEMO-0003', 'card', '{\"seeded\":true}', '2026-04-05 08:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 4, 1, 680.00, 'USD', 'stripe', 'PMT-INV-DYNAMIC-DEMO-0004', 'card', '{\"seeded\":true}', '2026-04-05 07:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `client_invoices`
--

DROP TABLE IF EXISTS `client_invoices`;
CREATE TABLE `client_invoices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `balance_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `status` varchar(20) NOT NULL DEFAULT 'sent',
  `issued_at` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `payment_provider` varchar(40) DEFAULT NULL,
  `payment_reference` varchar(120) DEFAULT NULL,
  `payment_method` varchar(60) DEFAULT NULL,
  `payment_meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_meta`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_invoices_invoice_number_unique` (`invoice_number`),
  KEY `client_invoices_client_id_foreign` (`client_id`),
  KEY `client_invoices_client_project_id_foreign` (`client_project_id`),
  KEY `client_invoices_created_by_foreign` (`created_by`),
  CONSTRAINT `client_invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_invoices_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_invoices` (`id`, `client_id`, `client_project_id`, `created_by`, `invoice_number`, `amount`, `amount_paid`, `balance_due`, `currency`, `status`, `issued_at`, `due_date`, `paid_at`, `payment_provider`, `payment_reference`, `payment_method`, `payment_meta`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 1, 'INV-DYNAMIC-DEMO-0001', 640.00, 0.00, 640.00, 'USD', 'sent', '2026-03-28', '2026-04-10', NULL, NULL, NULL, NULL, NULL, 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 3, 6, 1, 'INV-DYNAMIC-DEMO-0002', 405.00, 202.50, 202.50, 'USD', 'partial', '2026-03-29', '2026-04-08', NULL, 'stripe', 'PAY-DEMO-0002', 'card', '{\"seeded\":true,\"gateway\":\"demo_mode\"}', 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 2, 7, 1, 'INV-DYNAMIC-DEMO-0003', 980.00, 980.00, 0.00, 'USD', 'paid', '2026-03-30', '2026-04-04', '2026-04-05 07:57:57', 'stripe', 'PAY-DEMO-0003', 'card', '{\"seeded\":true,\"gateway\":\"demo_mode\"}', 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 1, 8, 1, 'INV-DYNAMIC-DEMO-0004', 680.00, 680.00, 0.00, 'USD', 'paid', '2026-03-31', '2026-04-03', '2026-04-05 06:57:57', 'stripe', 'PAY-DEMO-0004', 'card', '{\"seeded\":true,\"gateway\":\"demo_mode\"}', 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 2, 7, 1, 'INV-DYNAMIC-DEMO-0005', 320.00, 0.00, 320.00, 'USD', 'draft', '2026-04-01', '2026-04-12', NULL, NULL, NULL, NULL, NULL, 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(6, 3, 6, 1, 'INV-DYNAMIC-DEMO-0006', 240.00, 0.00, 240.00, 'USD', 'overdue', '2026-04-02', '2026-04-01', NULL, NULL, NULL, NULL, NULL, 'Client billing record covering reminder, payment, and balance-tracking scenarios.', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `client_messages`
--

DROP TABLE IF EXISTS `client_messages`;
CREATE TABLE `client_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `sender_user_id` bigint(20) unsigned DEFAULT NULL,
  `sender_role` varchar(20) NOT NULL DEFAULT 'admin',
  `message` text NOT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_messages_client_id_foreign` (`client_id`),
  KEY `client_messages_client_project_id_foreign` (`client_project_id`),
  KEY `client_messages_sender_user_id_foreign` (`sender_user_id`),
  CONSTRAINT `client_messages_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_messages_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_messages_sender_user_id_foreign` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_messages` (`id`, `client_id`, `client_project_id`, `sender_user_id`, `sender_role`, `message`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 03:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(2, 1, 1, 2, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 06:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(3, 3, 2, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 04:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(4, 3, 2, NULL, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 07:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(5, 2, 3, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 05:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(6, 2, 3, NULL, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 08:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(7, 1, 4, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 06:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(8, 1, 4, 2, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 09:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(9, 1, 5, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 03:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(10, 1, 5, 2, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 06:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(11, 3, 6, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 04:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(12, 3, 6, NULL, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 07:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(13, 2, 7, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 05:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(14, 2, 7, NULL, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 08:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(15, 1, 8, 1, 'admin', 'Production is moving ahead. Please review the latest schedule and note any access changes.', '2026-04-05 06:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(16, 1, 8, 2, 'client', 'Thanks. Please keep me posted on delivery timing and any revision windows.', '2026-04-05 09:57:57', '2026-04-05 13:37:32', '2026-04-05 13:57:57');

--
-- Table structure for table `client_project_assignments`
--

DROP TABLE IF EXISTS `client_project_assignments`;
CREATE TABLE `client_project_assignments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_project_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `assigned_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_project_assignments_unique` (`client_project_id`,`user_id`),
  KEY `client_project_assignments_user_id_foreign` (`user_id`),
  KEY `client_project_assignments_assigned_by_foreign` (`assigned_by`),
  CONSTRAINT `client_project_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_project_assignments_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_project_assignments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_project_assignments` (`id`, `client_project_id`, `user_id`, `assigned_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 1, 4, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 2, 3, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 2, 4, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 3, 3, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(6, 3, 4, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(7, 4, 3, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(8, 4, 4, 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(9, 5, 3, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(10, 5, 4, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(11, 6, 3, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(12, 6, 4, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(13, 7, 3, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(14, 7, 4, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(15, 8, 3, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(16, 8, 4, 1, '2026-04-05 13:37:31', '2026-04-05 13:37:31');

--
-- Table structure for table `client_project_comments`
--

DROP TABLE IF EXISTS `client_project_comments`;
CREATE TABLE `client_project_comments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_project_id` bigint(20) unsigned NOT NULL,
  `parent_comment_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `sender_role` varchar(30) NOT NULL DEFAULT 'client',
  `body` text NOT NULL,
  `edited_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_project_comments_client_project_id_foreign` (`client_project_id`),
  KEY `client_project_comments_user_id_foreign` (`user_id`),
  KEY `client_project_comments_parent_comment_id_foreign` (`parent_comment_id`),
  CONSTRAINT `client_project_comments_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_project_comments_parent_comment_id_foreign` FOREIGN KEY (`parent_comment_id`) REFERENCES `client_project_comments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_project_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_project_comments` (`id`, `client_project_id`, `parent_comment_id`, `user_id`, `sender_role`, `body`, `edited_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 1, 'admin', 'Welcome aboard. We have reviewed the listing goals and prepared the launch schedule.', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 1, NULL, 2, 'client', 'Please make sure the twilight images are prioritized for the first delivery set.', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 2, NULL, 3, 'photographer', 'Drone weather window looks good. I will upload previews after the shoot.', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 3, NULL, 4, 'editor', 'Editing has started. Expect the first proof gallery later today.', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 4, NULL, 1, 'admin', 'Delivery is complete and the invoice is fully paid.', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(6, 5, NULL, 1, 'admin', 'Welcome aboard. We have reviewed the listing goals and prepared the launch schedule.', NULL, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(7, 5, NULL, 2, 'client', 'Please make sure the twilight images are prioritized for the first delivery set.', NULL, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(8, 6, NULL, 3, 'photographer', 'Drone weather window looks good. I will upload previews after the shoot.', NULL, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(9, 7, NULL, 4, 'editor', 'Editing has started. Expect the first proof gallery later today.', NULL, '2026-04-05 13:37:31', '2026-04-05 13:37:31'),
(10, 8, NULL, 1, 'admin', 'Delivery is complete and the invoice is fully paid.', NULL, '2026-04-05 13:37:32', '2026-04-05 13:37:32');

--
-- Table structure for table `client_project_media`
--

DROP TABLE IF EXISTS `client_project_media`;
CREATE TABLE `client_project_media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_project_id` bigint(20) unsigned NOT NULL,
  `uploaded_by` bigint(20) unsigned DEFAULT NULL,
  `type` varchar(20) NOT NULL,
  `delivery_stage` varchar(32) DEFAULT NULL,
  `disk` varchar(50) NOT NULL DEFAULT 'public',
  `path` varchar(255) NOT NULL,
  `watermark_disk` varchar(50) DEFAULT NULL,
  `watermark_path` varchar(255) DEFAULT NULL,
  `watermark_signature` varchar(120) DEFAULT NULL,
  `original_name` varchar(255) NOT NULL,
  `mime_type` varchar(120) DEFAULT NULL,
  `size_bytes` bigint(20) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_project_media_uploaded_by_foreign` (`uploaded_by`),
  KEY `client_project_media_client_project_id_type_index` (`client_project_id`,`type`),
  KEY `client_project_media_delivery_stage_index` (`delivery_stage`),
  CONSTRAINT `client_project_media_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_project_media_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_project_media` (`id`, `client_project_id`, `uploaded_by`, `type`, `delivery_stage`, `disk`, `path`, `watermark_disk`, `watermark_path`, `watermark_signature`, `original_name`, `mime_type`, `size_bytes`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'image', 'proof', 'public', 'demo-media/45-waterfront-drive-premium-launch/proof-gallery.svg', 'public', 'demo-media/45-waterfront-drive-premium-launch/proof-gallery.svg', 'demo-proof-1', 'proof-gallery-1.svg', 'image/svg+xml', 656, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 1, 4, 'final_zip', 'final_zip', 'public', 'demo-media/45-waterfront-drive-premium-launch/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-1.svg', 'image/svg+xml', 657, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 2, 3, 'image', 'proof', 'public', 'demo-media/12-north-tower-condo-package/proof-gallery.svg', 'public', 'demo-media/12-north-tower-condo-package/proof-gallery.svg', 'demo-proof-2', 'proof-gallery-2.svg', 'image/svg+xml', 650, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 2, 4, 'final_zip', 'final_zip', 'public', 'demo-media/12-north-tower-condo-package/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-2.svg', 'image/svg+xml', 651, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 3, 3, 'image', 'proof', 'public', 'demo-media/88-garden-heights-estate-delivery/proof-gallery.svg', 'public', 'demo-media/88-garden-heights-estate-delivery/proof-gallery.svg', 'demo-proof-3', 'proof-gallery-3.svg', 'image/svg+xml', 655, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(6, 3, 4, 'final_zip', 'final_zip', 'public', 'demo-media/88-garden-heights-estate-delivery/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-3.svg', 'image/svg+xml', 656, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(7, 4, 3, 'image', 'proof', 'public', 'demo-media/240-harbor-view-loft-launch/proof-gallery.svg', 'public', 'demo-media/240-harbor-view-loft-launch/proof-gallery.svg', 'demo-proof-4', 'proof-gallery-4.svg', 'image/svg+xml', 649, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(8, 4, 4, 'final_zip', 'final_zip', 'public', 'demo-media/240-harbor-view-loft-launch/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-4.svg', 'image/svg+xml', 650, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(9, 5, 3, 'image', 'proof', 'public', 'demo-media/45-kingsley-wharf-signature-launch/proof-gallery.svg', 'public', 'demo-media/45-kingsley-wharf-signature-launch/proof-gallery.svg', 'demo-proof-1', 'proof-gallery-1.svg', 'image/svg+xml', 656, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(10, 5, 4, 'final_zip', 'final_zip', 'public', 'demo-media/45-kingsley-wharf-signature-launch/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-1.svg', 'image/svg+xml', 657, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(11, 6, 3, 'image', 'proof', 'public', 'demo-media/12-aurora-tower-skyline-collection/proof-gallery.svg', 'public', 'demo-media/12-aurora-tower-skyline-collection/proof-gallery.svg', 'demo-proof-2', 'proof-gallery-2.svg', 'image/svg+xml', 656, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(12, 6, 4, 'final_zip', 'final_zip', 'public', 'demo-media/12-aurora-tower-skyline-collection/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-2.svg', 'image/svg+xml', 657, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(13, 7, 3, 'image', 'proof', 'public', 'demo-media/88-bellevue-heights-estate-premiere/proof-gallery.svg', 'public', 'demo-media/88-bellevue-heights-estate-premiere/proof-gallery.svg', 'demo-proof-3', 'proof-gallery-3.svg', 'image/svg+xml', 657, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(14, 7, 4, 'final_zip', 'final_zip', 'public', 'demo-media/88-bellevue-heights-estate-premiere/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-3.svg', 'image/svg+xml', 658, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(15, 8, 3, 'image', 'proof', 'public', 'demo-media/240-crescent-harbor-loft-reveal/proof-gallery.svg', 'public', 'demo-media/240-crescent-harbor-loft-reveal/proof-gallery.svg', 'demo-proof-4', 'proof-gallery-4.svg', 'image/svg+xml', 653, '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(16, 8, 4, 'final_zip', 'final_zip', 'public', 'demo-media/240-crescent-harbor-loft-reveal/final-delivery.svg', NULL, NULL, NULL, 'final-delivery-4.svg', 'image/svg+xml', 654, '2026-04-05 13:37:32', '2026-04-05 13:37:32');

--
-- Table structure for table `client_projects`
--

DROP TABLE IF EXISTS `client_projects`;
CREATE TABLE `client_projects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `lead_profile_id` bigint(20) unsigned DEFAULT NULL,
  `quote_build_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `service_type` varchar(255) DEFAULT NULL,
  `property_address` varchar(255) DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `due_at` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'accepted',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_projects_client_id_foreign` (`client_id`),
  KEY `client_projects_lead_profile_id_foreign` (`lead_profile_id`),
  KEY `client_projects_quote_build_id_foreign` (`quote_build_id`),
  KEY `client_projects_created_by_foreign` (`created_by`),
  CONSTRAINT `client_projects_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_projects_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_projects_lead_profile_id_foreign` FOREIGN KEY (`lead_profile_id`) REFERENCES `lead_profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_projects_quote_build_id_foreign` FOREIGN KEY (`quote_build_id`) REFERENCES `quote_builds` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_projects` (`id`, `client_id`, `lead_profile_id`, `quote_build_id`, `created_by`, `title`, `service_type`, `property_address`, `scheduled_at`, `due_at`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, '45 Waterfront Drive - Premium Launch', 'photo,video', '45 Waterfront Drive, Metro Area', '2026-04-06 13:30:55', '2026-04-08 13:30:55', 'accepted', 'Accepted project ready for scheduling approval and onboarding.', '2026-04-05 10:15:21', '2026-04-05 13:30:55'),
(2, 3, 2, 2, 1, '12 North Tower - Condo Package', 'photo,drone,floor_plan', '12 North Tower, Metro Area', '2026-04-05 13:30:55', '2026-04-07 13:30:55', 'shooting', 'Active production project with shoot logistics, field capture, and next-step delivery planning.', '2026-04-05 10:15:21', '2026-04-05 13:30:55'),
(3, 2, 3, 3, 1, '88 Garden Heights - Estate Delivery', 'photo,video,drone', '88 Garden Heights, Metro Area', '2026-04-04 13:30:55', '2026-04-06 13:30:55', 'editing', 'Editing-phase estate project with premium delivery steps.', '2026-04-05 10:15:21', '2026-04-05 13:30:55'),
(4, 1, 5, 4, 1, '240 Harbor View - Loft Launch', 'photo,video,virtual_staging', '240 Harbor View, North District', '2026-04-01 13:30:55', '2026-04-04 13:30:55', 'complete', 'Completed launch project showing delivery, approvals, and invoice closure.', '2026-04-05 10:15:21', '2026-04-05 13:30:55'),
(5, 1, 1, 1, 1, '45 Kingsley Wharf - Signature Launch', 'photo,video', '45 Kingsley Wharf, Metro Area', '2026-04-06 13:57:57', '2026-04-08 13:57:57', 'accepted', 'Accepted project ready for scheduling approval and onboarding.', '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(6, 3, 2, 2, 1, '12 Aurora Tower - Skyline Collection', 'photo,drone,floor_plan', '12 Aurora Tower, Metro Area', '2026-04-05 13:57:57', '2026-04-07 13:57:57', 'shooting', 'Active production project with shoot logistics, field capture, and next-step delivery planning.', '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(7, 2, 3, 3, 1, '88 Bellevue Heights - Estate Premiere', 'photo,video,drone', '88 Bellevue Heights, Metro Area', '2026-04-04 13:57:57', '2026-04-06 13:57:57', 'editing', 'Editing-phase estate project with premium delivery steps.', '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(8, 1, 5, 4, 1, '240 Crescent Harbor - Loft Reveal', 'photo,video,virtual_staging', '240 Crescent Harbor, North District', '2026-04-01 13:57:57', '2026-04-04 13:57:57', 'complete', 'Completed launch project showing delivery, approvals, and invoice closure.', '2026-04-05 13:37:31', '2026-04-05 13:57:57');

--
-- Table structure for table `client_service_requests`
--

DROP TABLE IF EXISTS `client_service_requests`;
CREATE TABLE `client_service_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `requester_user_id` bigint(20) unsigned DEFAULT NULL,
  `requested_service` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_service_requests_client_id_foreign` (`client_id`),
  KEY `client_service_requests_requester_user_id_foreign` (`requester_user_id`),
  KEY `client_service_requests_client_project_id_status_index` (`client_project_id`,`status`),
  CONSTRAINT `client_service_requests_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_service_requests_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `client_service_requests_requester_user_id_foreign` FOREIGN KEY (`requester_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_service_requests` (`id`, `client_id`, `client_project_id`, `requester_user_id`, `requested_service`, `subject`, `details`, `preferred_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 'social teaser edit', 'Rush weekend social teaser', 'Need a short vertical teaser cut before the listing goes live.', '2026-04-07', 'new', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(2, 3, 2, 1, 'floor plan revision', 'Floor plan correction', 'Please update the labeling for the den and balcony dimensions.', '2026-04-06', 'accepted', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(3, 2, 3, 1, 'color grading revision', 'Luxury grade adjustment', 'Request warmer tones for the sunset interior sequence.', '2026-04-06', 'in_progress', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(4, 1, 4, 2, 'extra export package', 'MLS export bundle', 'Need a square crop pack for social plus an MLS-ready folder.', '2026-04-04', 'completed', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(5, 1, 5, 2, 'Social Launch Teaser Edit', 'Rush launch teaser request', 'Please prepare a short vertical launch teaser before the listing campaign goes live.', '2026-04-07', 'new', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(6, 3, 6, 1, 'Premium Floor Plan Revision', 'Floor plan refinement request', 'Please refine the den and balcony labeling so the final floor plan reads more cleanly.', '2026-04-06', 'accepted', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(7, 2, 7, 1, 'Luxury Color Grade Revision', 'Luxury finishing adjustment', 'Please bring warmer luxury tones into the sunset interior sequence for the final review cut.', '2026-04-06', 'in_progress', '2026-04-05 13:37:32', '2026-04-05 13:57:57'),
(8, 1, 8, 2, 'MLS + Social Export Suite', 'MLS and social export bundle', 'Please prepare a polished square social set along with an MLS-ready delivery folder.', '2026-04-04', 'completed', '2026-04-05 13:37:32', '2026-04-05 13:57:57');

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `notify_portal` tinyint(1) NOT NULL DEFAULT 1,
  `notify_invoice_email` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `clients_user_id_foreign` (`user_id`),
  KEY `clients_created_by_foreign` (`created_by`),
  KEY `clients_email_index` (`email`),
  KEY `clients_phone_index` (`phone`),
  CONSTRAINT `clients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `clients` (`id`, `user_id`, `created_by`, `name`, `email`, `phone`, `company`, `address`, `status`, `notes`, `notify_portal`, `notify_invoice_email`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Amelia Carter', 'client@dynamic.com', +15140000002, 'Carter Signature Properties', '125 Kingsley Crescent, Metro Area', 'active', 'Primary portal account used to showcase the full client journey from login through booking, billing, and delivery.', 1, 1, '2026-04-05 10:15:21', '2026-04-05 13:37:31'),
(2, NULL, 1, 'Sophie Laurent', 'vip.client@dynamic-demo.test', +15140000012, 'Laurent Private Collection Realty', '88 Bellevue Heights, Metro Area', 'active', 'VIP brokerage account showing high-value projects, premium media delivery, and recurring work.', 1, 1, '2026-04-05 10:15:21', '2026-04-05 13:37:31'),
(3, NULL, 1, 'Daniel Mercer', 'repeat.client@dynamic-demo.test', +15140000013, 'Mercer Urban Advisory', '12 Aurora Tower, Metro Area', 'active', 'Established brokerage account with repeat business, active projects, and a visible payment history.', 0, 1, '2026-04-05 10:15:21', '2026-04-05 13:37:31'),
(4, NULL, 1, 'Ava Campbell', 'pending.client@dynamic-demo.test', +15140000014, 'Campbell Premier Advisory', '240 Crescent Harbor, North District', 'pending', 'Pending registration sample so buyers can see how new client signups appear for admin review.', 1, 0, '2026-04-05 10:15:21', '2026-04-05 13:37:31'),
(5, NULL, 1, 'Noah Fischer', 'blocked.client@dynamic-demo.test', +15140000015, 'Fischer Residential Advisory', '15 Brookstone Crescent, West End', 'blocked', 'Blocked client example for admin moderation and access-control demos.', 0, 0, '2026-04-05 10:15:21', '2026-04-05 13:37:31');

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
CREATE TABLE `conversations` (
  `id` char(36) NOT NULL,
  `channel` varchar(30) NOT NULL DEFAULT 'web',
  `visitor_id` varchar(100) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'active',
  `started_at` timestamp NULL DEFAULT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `conversations_visitor_id_index` (`visitor_id`),
  KEY `conversations_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `conversations` (`id`, `channel`, `visitor_id`, `status`, `started_at`, `last_message_at`, `closed_at`, `metadata`, `created_at`, `updated_at`) VALUES
('a17861fd-5a57-4296-826e-ea3de2c26901', 'website_widget', 'sales-demo-001', 'active', '2026-03-30 13:57:57', '2026-03-31 13:57:57', NULL, '{\"seeded\":true,\"profile\":\"sales_demo\"}', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
('a17861fd-66f0-4398-85de-1931382bdba9', 'package_builder', 'sales-demo-002', 'active', '2026-03-31 13:57:57', '2026-04-01 13:57:57', NULL, '{\"seeded\":true,\"profile\":\"sales_demo\"}', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
('a17861fd-72b1-4861-b980-92f92a8c01f3', 'website_widget', 'sales-demo-003', 'closed', '2026-04-01 13:57:57', '2026-04-02 13:57:57', '2026-04-04 23:57:57', '{\"seeded\":true,\"profile\":\"sales_demo\"}', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
('a17861fd-7a7d-4f54-a25f-407a88e64976', 'package_builder', 'sales-demo-004', 'closed', '2026-04-02 13:57:57', '2026-04-03 13:57:57', '2026-04-04 22:57:57', '{\"seeded\":true,\"profile\":\"sales_demo\"}', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
('a17861fd-82ca-4567-807c-a00ac18e385b', 'website_widget', 'sales-demo-005', 'active', '2026-04-03 13:57:57', '2026-04-04 13:57:57', NULL, '{\"seeded\":true,\"profile\":\"sales_demo\"}', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `currency_settings`
--

DROP TABLE IF EXISTS `currency_settings`;
CREATE TABLE `currency_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `default_currency` varchar(8) NOT NULL DEFAULT 'USD',
  `enabled_currencies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`enabled_currencies`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `email_drafts`
--

DROP TABLE IF EXISTS `email_drafts`;
CREATE TABLE `email_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `recipient_email` varchar(255) DEFAULT NULL,
  `reply_to` varchar(255) DEFAULT NULL,
  `cc` varchar(500) DEFAULT NULL,
  `bcc` varchar(500) DEFAULT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'draft',
  `last_opened_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_drafts_created_by_foreign` (`created_by`),
  KEY `email_drafts_client_project_id_foreign` (`client_project_id`),
  KEY `email_drafts_recipient_email_index` (`recipient_email`),
  KEY `email_drafts_status_index` (`status`),
  CONSTRAINT `email_drafts_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `email_drafts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `email_drafts` (`id`, `created_by`, `recipient_email`, `reply_to`, `cc`, `bcc`, `client_project_id`, `subject`, `message`, `status`, `last_opened_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'client@dynamic.com', 'info@dynamicrem.com', NULL, NULL, 1, 'Welcome to Dynamic CRM demo portal', 'This draft demonstrates a saved onboarding email with project context and next-step instructions.', 'draft', '2026-04-05 07:15:21', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 4, 'vip.client@dynamic-demo.test', 'info@dynamicrem.com', 'admin@dynamic.com', NULL, 7, 'Proof gallery ready for review', 'This draft shows how team members can prepare a client-facing proof delivery message before sending.', 'draft', '2026-04-05 12:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(3, 1, 'client@dynamic.com', 'info@dynamicrem.com', NULL, NULL, 5, 'Welcome to your Dynamic client portal', 'Welcome to the portal. Your launch schedule, billing, messaging, and delivery links will be available here as your project progresses.', 'draft', '2026-04-05 10:57:58', '2026-04-05 13:30:56', '2026-04-05 13:57:58');

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
CREATE TABLE `email_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `mode` varchar(20) NOT NULL,
  `template_key` varchar(60) DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `reply_to` varchar(255) DEFAULT NULL,
  `cc` varchar(500) DEFAULT NULL,
  `bcc` varchar(500) DEFAULT NULL,
  `subject` varchar(180) NOT NULL,
  `body_preview` text DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `error_message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `provider_message_id` varchar(255) DEFAULT NULL,
  `provider_status` varchar(64) DEFAULT NULL,
  `provider_last_event_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_created_by_foreign` (`created_by`),
  KEY `email_logs_mode_index` (`mode`),
  KEY `email_logs_template_key_index` (`template_key`),
  KEY `email_logs_recipient_email_index` (`recipient_email`),
  KEY `email_logs_status_index` (`status`),
  KEY `email_logs_sent_at_index` (`sent_at`),
  KEY `email_logs_provider_message_id_index` (`provider_message_id`),
  KEY `email_logs_provider_status_index` (`provider_status`),
  KEY `email_logs_provider_last_event_at_index` (`provider_last_event_at`),
  CONSTRAINT `email_logs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `email_logs` (`id`, `created_by`, `mode`, `template_key`, `recipient_email`, `reply_to`, `cc`, `bcc`, `subject`, `body_preview`, `status`, `error_message`, `sent_at`, `provider_message_id`, `provider_status`, `provider_last_event_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'manual', 'sales-demo-template', 'client@dynamic.com', 'info@dynamicrem.com', NULL, NULL, 'Invoice reminder for premium launch', 'Demo email record for the CRM inbox, sent history, and analytics sections.', 'sent', NULL, '2026-04-05 05:57:58', 'demo-email-1', 'sent', '2026-04-05 06:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(2, 1, 'automation', 'sales-demo-template', 'vip.client@dynamic-demo.test', 'info@dynamicrem.com', NULL, NULL, 'Your proof gallery is ready', 'Demo email record for the CRM inbox, sent history, and analytics sections.', 'sent', NULL, '2026-04-05 06:57:58', 'demo-email-2', 'sent', '2026-04-05 07:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(3, 1, 'manual', 'sales-demo-template', 'repeat.client@dynamic-demo.test', 'info@dynamicrem.com', NULL, NULL, 'Booking window updated', 'Demo email record for the CRM inbox, sent history, and analytics sections.', 'delivered', NULL, '2026-04-05 07:57:58', 'demo-email-3', 'delivered', '2026-04-05 08:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58');

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `follow_ups`
--

DROP TABLE IF EXISTS `follow_ups`;
CREATE TABLE `follow_ups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lead_profile_id` bigint(20) unsigned NOT NULL,
  `owner_user_id` bigint(20) unsigned DEFAULT NULL,
  `method` varchar(20) NOT NULL,
  `due_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `result_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `follow_ups_lead_profile_id_foreign` (`lead_profile_id`),
  KEY `follow_ups_owner_user_id_foreign` (`owner_user_id`),
  KEY `follow_ups_due_at_index` (`due_at`),
  KEY `follow_ups_status_index` (`status`),
  CONSTRAINT `follow_ups_lead_profile_id_foreign` FOREIGN KEY (`lead_profile_id`) REFERENCES `lead_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `follow_ups_owner_user_id_foreign` FOREIGN KEY (`owner_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `follow_ups` (`id`, `lead_profile_id`, `owner_user_id`, `method`, `due_at`, `status`, `result_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'call', '2026-04-06 13:57:57', 'pending', 'Review premium package add-ons and confirm booking.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 2, 1, 'email', '2026-04-05 01:57:57', 'completed', 'Quote shared from package builder.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 3, 1, 'call', '2026-04-04 13:57:57', 'completed', 'Lead converted into booked project.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 4, 1, 'sms', '2026-04-03 13:57:57', 'completed', 'Lead lost to a lower-cost provider.', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 5, 1, 'email', '2026-04-06 07:57:57', 'pending', 'Send package overview and sample gallery.', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `inbound_emails`
--

DROP TABLE IF EXISTS `inbound_emails`;
CREATE TABLE `inbound_emails` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `provider` varchar(40) NOT NULL DEFAULT 'sendgrid',
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(160) DEFAULT NULL,
  `to_email` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `body_text` longtext DEFAULT NULL,
  `body_html` longtext DEFAULT NULL,
  `status` varchar(40) NOT NULL DEFAULT 'received',
  `client_id` bigint(20) unsigned DEFAULT NULL,
  `client_project_id` bigint(20) unsigned DEFAULT NULL,
  `raw_headers` longtext DEFAULT NULL,
  `raw_payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_payload`)),
  `received_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inbound_emails_client_project_id_foreign` (`client_project_id`),
  KEY `inbound_emails_client_id_created_at_index` (`client_id`,`created_at`),
  KEY `inbound_emails_provider_index` (`provider`),
  KEY `inbound_emails_from_email_index` (`from_email`),
  KEY `inbound_emails_to_email_index` (`to_email`),
  KEY `inbound_emails_subject_index` (`subject`),
  KEY `inbound_emails_status_index` (`status`),
  KEY `inbound_emails_received_at_index` (`received_at`),
  CONSTRAINT `inbound_emails_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inbound_emails_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inbound_emails` (`id`, `provider`, `from_email`, `from_name`, `to_email`, `subject`, `body_text`, `body_html`, `status`, `client_id`, `client_project_id`, `raw_headers`, `raw_payload`, `received_at`, `created_at`, `updated_at`) VALUES
(1, 'demo_mailbox', 'client@dynamic.com', 'Dynamic Client', 'info@dynamicrem.com', 'Re: Welcome to Dynamic CRM demo portal', 'This is a seeded inbound reply used to showcase the email center and conversation history.', '<p>This is a seeded inbound reply used to showcase the email center and conversation history.</p>', 'received', 1, 1, 'X-Demo-Mailbox: true', '{\"seeded\":true}', '2026-04-05 08:15:21', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 'demo_mailbox', 'vip.client@dynamic-demo.test', 'Sophie Laurent', 'info@dynamicrem.com', 'Re: Proof gallery ready for review', 'Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.', '<p>Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.</p>', 'received', 2, 7, 'X-Demo-Mailbox: true', '{\"seeded\":true}', '2026-04-05 11:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(3, 'demo_mailbox', 'repeat.client@dynamic-demo.test', 'Daniel Mercer', 'info@dynamicrem.com', 'Re: Booking window updated', 'Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.', '<p>Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.</p>', 'received', 3, 6, 'X-Demo-Mailbox: true', '{\"seeded\":true}', '2026-04-05 11:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(4, 'demo_mailbox', 'client@dynamic.com', 'Amelia Carter', 'info@dynamicrem.com', 'Re: Welcome to your Dynamic client portal', 'Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.', '<p>Thank you. The schedule and delivery timing look good on our end. Please keep the same visual direction for the next update.</p>', 'received', 1, 5, 'X-Demo-Mailbox: true', '{\"seeded\":true}', '2026-04-05 11:57:58', '2026-04-05 13:30:56', '2026-04-05 13:57:58');

--
-- Table structure for table `invoice_settings`
--

DROP TABLE IF EXISTS `invoice_settings`;
CREATE TABLE `invoice_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `include_tax_on_pdf` tinyint(1) NOT NULL DEFAULT 0,
  `tax_rate_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stripe_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `paypal_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `manual_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `manual_instructions` text DEFAULT NULL,
  `auto_email_on_invoice_create` tinyint(1) NOT NULL DEFAULT 1,
  `reminder_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `reminder_days_before` int(10) unsigned NOT NULL DEFAULT 3,
  `reminder_send_on_due_date` tinyint(1) NOT NULL DEFAULT 1,
  `overdue_reminder_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `overdue_reminder_every_days` int(10) unsigned NOT NULL DEFAULT 3,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `lead_auto_email_settings`
--

DROP TABLE IF EXISTS `lead_auto_email_settings`;
CREATE TABLE `lead_auto_email_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(80) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `tone` varchar(40) NOT NULL DEFAULT 'professional',
  `template_prompt` text DEFAULT NULL,
  `subject_prefix` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lead_auto_email_settings_source_unique` (`source`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `lead_events`
--

DROP TABLE IF EXISTS `lead_events`;
CREATE TABLE `lead_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `lead_profile_id` bigint(20) unsigned NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_events_lead_profile_id_foreign` (`lead_profile_id`),
  KEY `lead_events_created_by_foreign` (`created_by`),
  KEY `lead_events_event_type_index` (`event_type`),
  CONSTRAINT `lead_events_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lead_events_lead_profile_id_foreign` FOREIGN KEY (`lead_profile_id`) REFERENCES `lead_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lead_events` (`id`, `lead_profile_id`, `event_type`, `payload`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'sales_demo_seeded', '{\"status\":\"qualified\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 2, 'sales_demo_seeded', '{\"status\":\"contacted\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 3, 'sales_demo_seeded', '{\"status\":\"won\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 4, 'sales_demo_seeded', '{\"status\":\"lost\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 5, 'sales_demo_seeded', '{\"status\":\"new\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21');

--
-- Table structure for table `lead_profiles`
--

DROP TABLE IF EXISTS `lead_profiles`;
CREATE TABLE `lead_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` char(36) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `service_type` varchar(255) DEFAULT NULL,
  `property_type` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `budget_min` int(10) unsigned DEFAULT NULL,
  `budget_max` int(10) unsigned DEFAULT NULL,
  `timeline` varchar(255) DEFAULT NULL,
  `decision_maker` varchar(40) DEFAULT NULL,
  `preferred_contact` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `score` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `qualified_at` timestamp NULL DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lead_profiles_conversation_id_unique` (`conversation_id`),
  KEY `lead_profiles_email_index` (`email`),
  KEY `lead_profiles_phone_index` (`phone`),
  KEY `lead_profiles_service_type_index` (`service_type`),
  KEY `lead_profiles_score_index` (`score`),
  KEY `lead_profiles_qualified_at_index` (`qualified_at`),
  KEY `lead_profiles_status_index` (`status`),
  CONSTRAINT `lead_profiles_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `lead_profiles` (`id`, `conversation_id`, `name`, `email`, `phone`, `service_type`, `property_type`, `location`, `budget_min`, `budget_max`, `timeline`, `decision_maker`, `preferred_contact`, `notes`, `score`, `qualified_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 'a17861fd-5a57-4296-826e-ea3de2c26901', 'Olivia Bennett', 'lead.olivia@dynamic-demo.test', +15145550001, 'photo,video', 'luxury_home', '45 Kingsley Wharf', NULL, NULL, 'this week', NULL, NULL, 'Luxury listing requesting premium visuals before launch weekend.', 86, '2026-04-02 13:57:57', 'qualified', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 'a17861fd-66f0-4398-85de-1931382bdba9', 'Daniel Hart', 'lead.daniel@dynamic-demo.test', +15145550002, 'photo,drone,floor_plan', 'condo', '12 Aurora Tower', NULL, NULL, 'next week', NULL, NULL, 'Package-builder lead comparing standard condo options.', 71, '2026-04-03 13:57:57', 'contacted', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 'a17861fd-72b1-4861-b980-92f92a8c01f3', 'Maya Clarke', 'lead.maya@dynamic-demo.test', +15145550003, 'photo,video,drone', 'estate', '88 Bellevue Heights', NULL, NULL, 'asap', NULL, NULL, 'Large estate opportunity already converted into active production with an expedited delivery window.', 94, '2026-03-31 13:57:57', 'won', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 'a17861fd-7a7d-4f54-a25f-407a88e64976', 'Ethan Rowe', 'lead.ethan@dynamic-demo.test', +15145550004, 'photo', 'townhouse', 'Brookstone Crescent', NULL, NULL, 'two weeks', NULL, NULL, 'Lost lead example showing competitive pricing loss and follow-up history.', 48, '2026-03-30 13:57:57', 'lost', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 'a17861fd-82ca-4567-807c-a00ac18e385b', 'Sophia Nguyen', 'lead.sophia@dynamic-demo.test', +15145550005, 'photo,video,virtual_staging', 'loft', 'Crescent Harbor', NULL, NULL, 'this month', NULL, NULL, 'Fresh inbound lead showing early-stage qualification and AI chat capture.', 63, '2026-04-04 13:57:57', 'new', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` char(36) NOT NULL,
  `role` varchar(20) NOT NULL,
  `content` text NOT NULL,
  `tokens_in` int(10) unsigned DEFAULT NULL,
  `tokens_out` int(10) unsigned DEFAULT NULL,
  `model` varchar(80) DEFAULT NULL,
  `latency_ms` int(10) unsigned DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_conversation_id_created_at_index` (`conversation_id`,`created_at`),
  KEY `messages_role_index` (`role`),
  CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`id`, `conversation_id`, `role`, `content`, `tokens_in`, `tokens_out`, `model`, `latency_ms`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 'a17861fd-5a57-4296-826e-ea3de2c26901', 'user', 'I need premium photo and video for a waterfront luxury listing.', 120, 90, 'demo-seeded-assistant', 600, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 'a17861fd-5a57-4296-826e-ea3de2c26901', 'assistant', 'We can cover that with a premium launch package and a quick turnaround schedule.', 138, 106, 'demo-seeded-assistant', 680, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 'a17861fd-66f0-4398-85de-1931382bdba9', 'user', 'Can I get condo photos, drone, and a floor plan next week?', 120, 90, 'demo-seeded-assistant', 600, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 'a17861fd-66f0-4398-85de-1931382bdba9', 'assistant', 'Yes. I can prepare the package with pricing, turnaround, and availability.', 138, 106, 'demo-seeded-assistant', 680, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 'a17861fd-72b1-4861-b980-92f92a8c01f3', 'user', 'We need the full media package for an estate listing this week.', 120, 90, 'demo-seeded-assistant', 600, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(6, 'a17861fd-72b1-4861-b980-92f92a8c01f3', 'assistant', 'Perfect. I can structure the full production timeline and delivery milestones.', 138, 106, 'demo-seeded-assistant', 680, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(7, 'a17861fd-7a7d-4f54-a25f-407a88e64976', 'user', 'I only need standard photos for a townhouse listing.', 120, 90, 'demo-seeded-assistant', 600, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(8, 'a17861fd-7a7d-4f54-a25f-407a88e64976', 'assistant', 'I can provide a simple standard package with optional upgrades if needed.', 138, 106, 'demo-seeded-assistant', 680, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(9, 'a17861fd-82ca-4567-807c-a00ac18e385b', 'user', 'Can you handle loft photography, video, and virtual staging?', 120, 90, 'demo-seeded-assistant', 600, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(10, 'a17861fd-82ca-4567-807c-a00ac18e385b', 'assistant', 'Yes. I can organize a complete launch package and share timing for each item.', 138, 106, 'demo-seeded-assistant', 680, '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 10:15:21');

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_02_23_000001_add_phone_to_users_table', 1),
(6, '2026_03_02_000001_create_conversations_table', 1),
(7, '2026_03_02_000002_create_messages_table', 1),
(8, '2026_03_02_000003_create_lead_profiles_table', 1),
(9, '2026_03_02_000004_create_lead_events_table', 1),
(10, '2026_03_02_000005_create_follow_ups_table', 1),
(11, '2026_03_02_000006_create_ai_usage_logs_table', 1),
(12, '2026_03_02_100442_create_sessions_table', 1),
(13, '2026_03_02_120001_add_role_to_users_table', 1),
(14, '2026_03_02_140001_create_quote_builds_table', 1),
(15, '2026_03_02_140002_create_quote_events_table', 1),
(16, '2026_03_02_190001_create_website_form_submissions_table', 1),
(17, '2026_03_02_210001_create_clients_table', 1),
(18, '2026_03_02_210002_create_client_projects_table', 1),
(19, '2026_03_02_210003_create_client_invoices_table', 1),
(20, '2026_03_02_210004_create_client_messages_table', 1),
(21, '2026_03_02_210005_create_client_service_requests_table', 1),
(22, '2026_03_03_000001_create_panel_notifications_table', 1),
(23, '2026_03_06_000001_create_client_project_media_table', 1),
(24, '2026_03_06_000002_add_watermark_columns_to_client_project_media_table', 1),
(25, '2026_03_06_000003_create_watermark_settings_table', 1),
(26, '2026_03_06_000004_add_watermark_signature_to_client_project_media_table', 1),
(27, '2026_03_06_000005_add_opacity_to_watermark_settings_table', 1),
(28, '2026_03_07_000001_create_email_logs_table', 1),
(29, '2026_03_07_000002_create_jobs_table', 1),
(30, '2026_03_07_000003_create_sendgrid_webhook_events_table', 1),
(31, '2026_03_07_000004_add_provider_tracking_to_email_logs_table', 1),
(32, '2026_03_07_000005_add_email_log_id_to_sendgrid_webhook_events_table', 1),
(33, '2026_03_07_000006_create_inbound_emails_table', 1),
(34, '2026_03_07_000007_create_email_drafts_table', 1),
(35, '2026_03_07_000008_create_lead_auto_email_settings_table', 1),
(36, '2026_03_08_000001_create_invoice_settings_table', 1),
(37, '2026_03_08_000002_add_client_project_id_to_client_service_requests_table', 1),
(38, '2026_03_09_000001_create_client_project_assignments_table', 1),
(39, '2026_03_09_000002_create_client_project_comments_table', 1),
(40, '2026_03_09_000003_add_delivery_stage_to_client_project_media_table', 1),
(41, '2026_03_10_000010_create_user_messages_table', 1),
(42, '2026_03_11_000001_add_reply_fields_to_client_project_comments_table', 1),
(43, '2026_03_15_000001_create_booking_requests_table', 1),
(44, '2026_03_15_120000_create_request_edit_logs_table', 1),
(45, '2026_03_15_130000_add_payment_settings_to_invoice_settings_table', 1),
(46, '2026_03_15_130100_add_payment_fields_to_client_invoices_table', 1),
(47, '2026_03_15_131000_create_api_integration_settings_table', 1),
(48, '2026_03_15_140000_add_ai_settings_to_api_integration_settings_table', 1),
(49, '2026_03_16_000001_add_invoice_reminder_settings_to_invoice_settings_table', 1),
(50, '2026_03_16_120000_expand_request_edit_logs_table', 1),
(51, '2026_03_16_130000_add_partial_payment_fields_to_client_invoices_table', 1),
(52, '2026_03_16_130100_create_client_invoice_payments_table', 1),
(53, '2026_03_16_140000_create_project_tasks_table', 1),
(54, '2026_03_16_150000_add_storage_and_webhook_settings_to_api_integration_settings_table', 1),
(55, '2026_03_16_150100_create_outbound_webhook_deliveries_table', 1),
(56, '2026_03_16_160000_add_notification_preferences_to_clients_table', 1),
(57, '2026_03_16_170000_create_backup_settings_table', 1),
(58, '2026_03_16_180000_create_currency_settings_table', 1),
(59, '2026_03_17_000001_add_inbound_mail_settings_to_api_integration_settings_table', 1),
(60, '2026_04_05_121500_add_address_to_clients_table', 1);

--
-- Table structure for table `outbound_webhook_deliveries`
--

DROP TABLE IF EXISTS `outbound_webhook_deliveries`;
CREATE TABLE `outbound_webhook_deliveries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `event_type` varchar(60) NOT NULL,
  `url` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `response_code` int(10) unsigned DEFAULT NULL,
  `response_body` text DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `error_message` text DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `outbound_webhook_deliveries_event_type_created_at_index` (`event_type`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `panel_notifications`
--

DROP TABLE IF EXISTS `panel_notifications`;
CREATE TABLE `panel_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(60) NOT NULL,
  `title` varchar(160) NOT NULL,
  `body` text DEFAULT NULL,
  `action_url` varchar(500) DEFAULT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`data`)),
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `panel_notifications_user_id_foreign` (`user_id`),
  KEY `panel_notifications_type_index` (`type`),
  KEY `panel_notifications_read_at_index` (`read_at`),
  CONSTRAINT `panel_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `panel_notifications` (`id`, `user_id`, `type`, `title`, `body`, `action_url`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'new_quote_submission', 'New quote ready', 'Q-DYNAMIC-DEMO-0001 is waiting for admin review.', '/admin/reports', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 1, 'new_client_registration', 'Pending client registration', 'Ava Campbell is waiting for approval in client registrations.', '/admin/clients?status=pending', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 1, 'new_service_request', 'Client request update', 'A rush teaser edit request was submitted from the client portal.', '/admin/service-requests', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 2, 'quote_status_updated', 'Quote reviewed', 'Your premium quote is ready for approval.', '/user/dashboard', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 3, 'new_message', 'Project assigned', 'A new property shoot has been assigned to you.', '/admin/projects', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(6, 4, 'new_message', 'Editing task assigned', 'An estate delivery project is ready for editing.', '/admin/projects', '{\"seeded\":true,\"profile\":\"sales_demo\"}', NULL, '2026-04-05 10:15:21', '2026-04-05 10:15:21');

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `project_tasks`
--

DROP TABLE IF EXISTS `project_tasks`;
CREATE TABLE `project_tasks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_project_id` bigint(20) unsigned NOT NULL,
  `title` varchar(200) NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'open',
  `due_date` date DEFAULT NULL,
  `assigned_to` bigint(20) unsigned DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `completed_by` bigint(20) unsigned DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_tasks_created_by_foreign` (`created_by`),
  KEY `project_tasks_completed_by_foreign` (`completed_by`),
  KEY `project_tasks_client_project_id_status_index` (`client_project_id`,`status`),
  KEY `project_tasks_assigned_to_status_index` (`assigned_to`,`status`),
  CONSTRAINT `project_tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `project_tasks_client_project_id_foreign` FOREIGN KEY (`client_project_id`) REFERENCES `client_projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `project_tasks_completed_by_foreign` FOREIGN KEY (`completed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `project_tasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `project_tasks` (`id`, `client_project_id`, `title`, `notes`, `status`, `due_date`, `assigned_to`, `created_by`, `completed_by`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'Confirm shoot checklist', 'Review access instructions and branding notes.', 'open', '2026-04-06', 3, 1, NULL, NULL, '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(2, 2, 'Capture drone exterior set', 'Shoot hero angles and amenity flyover clips.', 'in_progress', '2026-04-06', 3, 1, NULL, NULL, '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(3, 3, 'Edit main showcase video', 'Assemble 60-second cinematic listing cut.', 'in_progress', '2026-04-06', 4, 1, NULL, NULL, '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(4, 3, 'Prepare watermark proof gallery', 'Export proof images for client review.', 'blocked', '2026-04-06', 4, 1, NULL, NULL, '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(5, 4, 'Archive final delivery package', 'Store approved files for long-term access.', 'done', '2026-04-04', 4, 1, 4, '2026-04-05 03:30:56', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(6, 5, 'Confirm shoot checklist', 'Review access instructions and branding notes.', 'open', '2026-04-06', 3, 1, NULL, NULL, '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(7, 6, 'Capture drone exterior set', 'Shoot hero angles and amenity flyover clips.', 'in_progress', '2026-04-06', 3, 1, NULL, NULL, '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(8, 7, 'Edit main showcase video', 'Assemble 60-second cinematic listing cut.', 'in_progress', '2026-04-06', 4, 1, NULL, NULL, '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(9, 7, 'Prepare watermark proof gallery', 'Export proof images for client review.', 'blocked', '2026-04-06', 4, 1, NULL, NULL, '2026-04-05 13:37:31', '2026-04-05 13:57:57'),
(10, 8, 'Archive final delivery package', 'Store approved files for long-term access.', 'done', '2026-04-04', 4, 1, 4, '2026-04-05 03:57:57', '2026-04-05 13:37:31', '2026-04-05 13:57:57');

--
-- Table structure for table `quote_builds`
--

DROP TABLE IF EXISTS `quote_builds`;
CREATE TABLE `quote_builds` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `quote_id` varchar(40) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `conversation_id` char(36) DEFAULT NULL,
  `lead_profile_id` bigint(20) unsigned DEFAULT NULL,
  `visitor_id` varchar(100) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `listing_type` varchar(30) DEFAULT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`services`)),
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `line_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`line_items`)),
  `estimated_total` int(11) NOT NULL DEFAULT 0,
  `currency` varchar(8) NOT NULL DEFAULT 'USD',
  `notes` text DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quote_builds_quote_id_unique` (`quote_id`),
  KEY `quote_builds_user_id_foreign` (`user_id`),
  KEY `quote_builds_lead_profile_id_foreign` (`lead_profile_id`),
  KEY `quote_builds_conversation_id_foreign` (`conversation_id`),
  KEY `quote_builds_visitor_id_index` (`visitor_id`),
  KEY `quote_builds_status_index` (`status`),
  KEY `quote_builds_submitted_at_index` (`submitted_at`),
  CONSTRAINT `quote_builds_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `quote_builds_lead_profile_id_foreign` FOREIGN KEY (`lead_profile_id`) REFERENCES `lead_profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `quote_builds_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quote_builds` (`id`, `quote_id`, `user_id`, `conversation_id`, `lead_profile_id`, `visitor_id`, `status`, `listing_type`, `services`, `options`, `line_items`, `estimated_total`, `currency`, `notes`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 'Q-DYNAMIC-DEMO-0001', 2, 'a17861fd-5a57-4296-826e-ea3de2c26901', 1, 'quote-visitor-1', 'reviewed', 'luxury_home', '[\"photo\",\"video\"]', '{\"contact_name\":\"Olivia Bennett\",\"contact_email\":\"lead.olivia@dynamic-demo.test\",\"contact_phone\":\"+15145550001\"}', '[{\"label\":\"Premium photography\",\"amount\":295},{\"label\":\"Cinematic video\",\"amount\":345}]', 640, 'USD', 'Premium downtown listing quotation.', '2026-03-31 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 'Q-DYNAMIC-DEMO-0002', 2, 'a17861fd-66f0-4398-85de-1931382bdba9', 2, 'quote-visitor-2', 'contacted', 'condo', '[\"photo\",\"drone\",\"floor_plan\"]', '{\"contact_name\":\"Daniel Hart\",\"contact_email\":\"lead.daniel@dynamic-demo.test\",\"contact_phone\":\"+15145550002\"}', '[{\"label\":\"Condo photography\",\"amount\":190},{\"label\":\"Drone package\",\"amount\":130},{\"label\":\"Floor plan\",\"amount\":85}]', 405, 'USD', 'Contacted quote showing next-step follow-up.', '2026-04-01 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 'Q-DYNAMIC-DEMO-0003', 2, 'a17861fd-72b1-4861-b980-92f92a8c01f3', 3, 'quote-visitor-3', 'booked', 'estate', '[\"photo\",\"video\",\"drone\"]', '{\"contact_name\":\"Maya Clarke\",\"contact_email\":\"lead.maya@dynamic-demo.test\",\"contact_phone\":\"+15145550003\"}', '[{\"label\":\"Estate photo package\",\"amount\":350},{\"label\":\"Estate cinematic video\",\"amount\":420},{\"label\":\"Drone showcase\",\"amount\":210}]', 980, 'USD', 'High-value estate package booked.', '2026-04-02 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 'Q-DYNAMIC-DEMO-0004', 2, 'a17861fd-82ca-4567-807c-a00ac18e385b', 5, 'quote-visitor-4', 'booked', 'loft', '[\"photo\",\"video\",\"virtual_staging\"]', '{\"contact_name\":\"Sophia Nguyen\",\"contact_email\":\"lead.sophia@dynamic-demo.test\",\"contact_phone\":\"+15145550005\"}', '[{\"label\":\"Loft photography\",\"amount\":220},{\"label\":\"Launch video\",\"amount\":280},{\"label\":\"Virtual staging\",\"amount\":180}]', 680, 'USD', 'Booked launch proposal showing fast conversion from an inbound AI-captured lead.', '2026-04-03 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 'Q-DYNAMIC-DEMO-0005', 2, 'a17861fd-7a7d-4f54-a25f-407a88e64976', 4, 'quote-visitor-5', 'lost', 'townhouse', '[\"photo\"]', '{\"contact_name\":\"Ethan Rowe\",\"contact_email\":\"lead.ethan@dynamic-demo.test\",\"contact_phone\":\"+15145550004\"}', '[{\"label\":\"Standard photography\",\"amount\":170}]', 170, 'USD', 'Lost quote example for pipeline reporting.', '2026-04-04 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `quote_events`
--

DROP TABLE IF EXISTS `quote_events`;
CREATE TABLE `quote_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `quote_build_id` bigint(20) unsigned NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quote_events_quote_build_id_foreign` (`quote_build_id`),
  KEY `quote_events_created_by_foreign` (`created_by`),
  KEY `quote_events_event_type_index` (`event_type`),
  CONSTRAINT `quote_events_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `quote_events_quote_build_id_foreign` FOREIGN KEY (`quote_build_id`) REFERENCES `quote_builds` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quote_events` (`id`, `quote_build_id`, `event_type`, `payload`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'sales_demo_status', '{\"status\":\"reviewed\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(2, 2, 'sales_demo_status', '{\"status\":\"contacted\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(3, 3, 'sales_demo_status', '{\"status\":\"booked\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(4, 4, 'sales_demo_status', '{\"status\":\"booked\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21'),
(5, 5, 'sales_demo_status', '{\"status\":\"lost\",\"seeded\":true}', 1, '2026-04-05 10:15:21', '2026-04-05 10:15:21');

--
-- Table structure for table `request_edit_logs`
--

DROP TABLE IF EXISTS `request_edit_logs`;
CREATE TABLE `request_edit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `request_type` varchar(32) NOT NULL,
  `entity_type` varchar(40) DEFAULT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `request_id` bigint(20) unsigned NOT NULL,
  `client_id` bigint(20) unsigned DEFAULT NULL,
  `actor_user_id` bigint(20) unsigned DEFAULT NULL,
  `actor_role` varchar(50) DEFAULT NULL,
  `action` varchar(40) DEFAULT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `request_edit_logs_request_type_request_id_index` (`request_type`,`request_id`),
  KEY `request_edit_logs_client_id_created_at_index` (`client_id`,`created_at`),
  KEY `request_edit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  KEY `request_edit_logs_action_created_at_index` (`action`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `request_edit_logs` (`id`, `request_type`, `entity_type`, `entity_id`, `request_id`, `client_id`, `actor_user_id`, `actor_role`, `action`, `summary`, `ip_address`, `user_agent`, `changes`, `created_at`, `updated_at`) VALUES
(1, 'service_request', 'App\\Models\\ClientServiceRequest', 1, 1, 1, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"new\"}}', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(2, 'service_request', 'App\\Models\\ClientServiceRequest', 2, 2, 3, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"accepted\"}}', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(3, 'service_request', 'App\\Models\\ClientServiceRequest', 3, 3, 2, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"in_progress\"}}', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(4, 'service_request', 'App\\Models\\ClientServiceRequest', 4, 4, 1, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"completed\"}}', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(5, 'booking_request', 'App\\Models\\BookingRequest', 1, 1, 1, 1, 'admin', 'seeded_overview', 'Activity entry showing how scheduling changes are captured for auditing and team visibility.', '127.0.0.1', 'SalesDemoSeeder', '{\"seeded\":true}', '2026-04-05 10:15:21', '2026-04-05 13:30:56'),
(6, 'service_request', 'App\\Models\\ClientServiceRequest', 5, 5, 1, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"new\"}}', '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(7, 'service_request', 'App\\Models\\ClientServiceRequest', 6, 6, 3, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"accepted\"}}', '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(8, 'service_request', 'App\\Models\\ClientServiceRequest', 7, 7, 2, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"in_progress\"}}', '2026-04-05 13:37:32', '2026-04-05 13:37:32'),
(9, 'service_request', 'App\\Models\\ClientServiceRequest', 8, 8, 1, 1, 'admin', 'status_synced', 'Status history entry showing how service requests are reviewed and updated over time.', '127.0.0.1', 'SalesDemoSeeder', '{\"status\":{\"to\":\"completed\"}}', '2026-04-05 13:37:32', '2026-04-05 13:37:32');

--
-- Table structure for table `sendgrid_webhook_events`
--

DROP TABLE IF EXISTS `sendgrid_webhook_events`;
CREATE TABLE `sendgrid_webhook_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email_log_id` bigint(20) unsigned DEFAULT NULL,
  `event_type` varchar(64) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `sg_message_id` varchar(255) DEFAULT NULL,
  `sg_event_id` varchar(255) DEFAULT NULL,
  `category` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`category`)),
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `occurred_at` timestamp NULL DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sendgrid_webhook_events_event_type_index` (`event_type`),
  KEY `sendgrid_webhook_events_email_index` (`email`),
  KEY `sendgrid_webhook_events_sg_message_id_index` (`sg_message_id`),
  KEY `sendgrid_webhook_events_sg_event_id_index` (`sg_event_id`),
  KEY `sendgrid_webhook_events_occurred_at_index` (`occurred_at`),
  KEY `sendgrid_webhook_events_processed_at_index` (`processed_at`),
  KEY `1` (`email_log_id`),
  CONSTRAINT `1` FOREIGN KEY (`email_log_id`) REFERENCES `email_logs` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('sCfvZC0bTFc0U5vuu7aQhWvxCiNoYrlbVOOSPffv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiUld5aUhFSWJpZjJoaEtQVW9RSXRqNzUzU2Zkc25QcGh1MlVNZnd4byI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1775397825);

--
-- Table structure for table `user_messages`
--

DROP TABLE IF EXISTS `user_messages`;
CREATE TABLE `user_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sender_user_id` bigint(20) unsigned NOT NULL,
  `recipient_user_id` bigint(20) unsigned NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_messages_sender_user_id_recipient_user_id_index` (`sender_user_id`,`recipient_user_id`),
  KEY `user_messages_recipient_user_id_sent_at_index` (`recipient_user_id`,`sent_at`),
  KEY `user_messages_sender_user_id_sent_at_index` (`sender_user_id`,`sent_at`),
  CONSTRAINT `user_messages_recipient_user_id_foreign` FOREIGN KEY (`recipient_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_messages_sender_user_id_foreign` FOREIGN KEY (`sender_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_messages` (`id`, `sender_user_id`, `recipient_user_id`, `message`, `sent_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Please prioritize the condo package exterior set first thing tomorrow.', '2026-04-05 01:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(2, 3, 1, 'Confirmed. I will upload first selects by noon.', '2026-04-05 02:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(3, 1, 4, 'The estate project proof gallery should be ready before client review this evening.', '2026-04-05 03:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(4, 4, 1, 'Understood. I am exporting the gallery now and will prepare the delivery note.', '2026-04-05 04:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58'),
(5, 2, 1, 'Can you also include a social teaser option on the completed loft delivery?', '2026-04-05 05:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58');

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Dynamic Admin', 'admin@dynamic.com', +15140000001, 'admin', NULL, '$2y$12$spt3PFRTKxCJtE.T6MrkdOBoknKDN.bFXWlFx6CuGbo3aFidP/CL2', NULL, '2026-04-05 10:15:20', '2026-04-05 13:57:56'),
(2, 'Dynamic Client', 'client@dynamic.com', +15140000002, 'client', NULL, '$2y$12$bOy5jh5DF7utzao0e3.YOuZsVCPuxgD4GKQD/xqCsokKwFVV28QUa', NULL, '2026-04-05 10:15:21', '2026-04-05 13:57:56'),
(3, 'Dynamic Photographer', 'photographer@dynamic.com', +15140000003, 'photographer', NULL, '$2y$12$abq.qXIgM8aOH1VL75uXHO7FnKj9ylFzsQj/ppHfH2UBF53vbOSyG', NULL, '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 'Dynamic Editor', 'editor@dynamic.com', +15140000004, 'editor', NULL, '$2y$12$Iv8tLzTWWaDC8R0/ZVAy7eO3EzgP.LGhPJQqX9unVDg06jK4I28w.', NULL, '2026-04-05 10:15:21', '2026-04-05 13:57:57');

--
-- Table structure for table `watermark_settings`
--

DROP TABLE IF EXISTS `watermark_settings`;
CREATE TABLE `watermark_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `logo_disk` varchar(50) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `position` varchar(30) NOT NULL DEFAULT 'center',
  `size` varchar(20) NOT NULL DEFAULT 'medium',
  `opacity_percent` tinyint(3) unsigned NOT NULL DEFAULT 62,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `website_form_submissions`
--

DROP TABLE IF EXISTS `website_form_submissions`;
CREATE TABLE `website_form_submissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `company` varchar(120) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `service` varchar(80) DEFAULT NULL,
  `region` varchar(80) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'new',
  `source` varchar(60) NOT NULL DEFAULT 'website_contact_form',
  `page_url` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `website_form_submissions_status_id_index` (`status`,`id`),
  KEY `website_form_submissions_email_index` (`email`),
  KEY `website_form_submissions_phone_index` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `website_form_submissions` (`id`, `name`, `company`, `phone`, `email`, `service`, `region`, `message`, `status`, `source`, `page_url`, `ip_address`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 'Isabella Monroe', 'Monroe Prestige Realty', +15147770001, 'alyssa.moore@demo-leads.test', 'Signature Photography', 'Metro Area', 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.', 'new', 'website', '/contact', '127.0.0.1', '2026-04-04 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(2, 'Julian Cross', 'Cross Harbor Estates', +15147770002, 'jason.reed@demo-leads.test', 'Photo + Cinematic Video', 'North District', 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.', 'reviewed', 'website', '/contact', '127.0.0.1', '2026-04-03 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(3, 'Celeste Novak', 'Novak Premier Estates', +15147770003, 'claire.novak@demo-leads.test', 'Complete Listing Media Suite', 'Bellevue Heights', 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.', 'qualified', 'website', '/contact', '127.0.0.1', '2026-04-02 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(4, 'Marcus Vale', 'Vale Urban Collection', +15147770004, 'mark.chen@demo-leads.test', 'Drone + Twilight Showcase', 'West End', 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.', 'won', 'website', '/contact', '127.0.0.1', '2026-04-01 13:57:57', '2026-04-05 10:15:21', '2026-04-05 13:57:57'),
(5, 'Nadia Patel', 'Patel Estate Advisory', +15147770005, 'nina.patel@demo-leads.test', 'Signature Photography', 'South Shore', 'Looking for polished media support for an upcoming listing and would like pricing plus availability details.', 'lost', 'website', '/contact', '127.0.0.1', '2026-03-31 13:57:58', '2026-04-05 10:15:21', '2026-04-05 13:57:58');

SET FOREIGN_KEY_CHECKS=1;
