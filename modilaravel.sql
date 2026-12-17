-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 14, 2026 at 05:38 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `modilaravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `advocates`
--

CREATE TABLE `advocates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `registration_number` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL DEFAULT 'Advocate',
  `profile_photo_path` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `alternative_contact_number` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `educational_qualification` varchar(255) NOT NULL,
  `law_degree` varchar(255) NOT NULL,
  `university_name` varchar(255) NOT NULL,
  `graduation_year` smallint(5) UNSIGNED NOT NULL,
  `bar_council_enrollment_number` varchar(255) NOT NULL,
  `state_bar_council` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `professional_address` text NOT NULL,
  `years_of_experience` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `primary_practice_area` varchar(255) NOT NULL,
  `secondary_practice_areas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`secondary_practice_areas`)),
  `languages_known` varchar(255) NOT NULL,
  `previous_experience` text DEFAULT NULL,
  `professional_profile` text DEFAULT NULL,
  `collaboration_types` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`collaboration_types`)),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `verification_notes` text DEFAULT NULL,
  `is_featured_on_website` tinyint(1) NOT NULL DEFAULT 0,
  `is_public_in_directory` tinyint(1) NOT NULL DEFAULT 1,
  `show_contact_in_directory` tinyint(1) NOT NULL DEFAULT 0,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `advocates`
--

INSERT INTO `advocates` (`id`, `user_id`, `registration_number`, `full_name`, `designation`, `profile_photo_path`, `email`, `whatsapp_number`, `alternative_contact_number`, `gender`, `date_of_birth`, `educational_qualification`, `law_degree`, `university_name`, `graduation_year`, `bar_council_enrollment_number`, `state_bar_council`, `state`, `city`, `professional_address`, `years_of_experience`, `primary_practice_area`, `secondary_practice_areas`, `languages_known`, `previous_experience`, `professional_profile`, `collaboration_types`, `status`, `verification_notes`, `is_featured_on_website`, `is_public_in_directory`, `show_contact_in_directory`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'CYM-ADV-2026-0001', 'Adv. Chirag Desai', 'Managing Partner & Senior Advocate', NULL, 'advocate@cymlegalassociates.com', '+919800000002', NULL, NULL, NULL, 'B.Com, LL.B., LL.M.', 'LLM', 'Gujarat University', 2011, 'G/1425/2011', 'Bar Council of Gujarat', 'Gujarat', 'Ahmedabad', 'Navrangpura Legal Chambers, Ahmedabad, Gujarat', 15, 'NRI Legal Assistance', '[\"Property Law\",\"Immigration Law\",\"Civil Law\"]', 'English, Hindi', 'High Court of Gujarat litigation, NRI property & documentation advisory, European immigration coordination.', 'Senior advocate leading cross-border property, family, and immigration documentation coordination.', '[\"Legal Case Handling\",\"Court Representation\",\"NRI Legal Assistance\",\"Online Legal Consultation\"]', 'approved', NULL, 1, 1, 0, 1, '2026-12-14 10:33:16', '2026-12-14 10:33:16', '2026-12-14 10:33:16'),
(2, NULL, 'CYM-ADV-2026-0002', 'Adv. Meera Patel', 'Senior Immigration & Family Law Consultant', NULL, 'meera.patel@cymlegalassociates.com', '+919800000003', NULL, NULL, NULL, 'B.A., LL.B., Diploma in International Migration Law', 'LLB', 'Maharaja Sayajirao University of Baroda', 2014, 'G/2198/2014', 'Bar Council of Gujarat', 'Gujarat', 'Vadodara', 'Alkapuri Legal Suite, Vadodara, Gujarat', 12, 'Immigration Law', '[\"Family Law\",\"Documentation & Notary Coordination\"]', 'English, Hindi', NULL, 'Advises families and professionals on Portugal, UK, USA, Canada, and Australia documentation.', '[\"Immigration Documentation\",\"Client Consultation\",\"Documentation\"]', 'approved', NULL, 1, 1, 0, 1, '2026-12-14 10:33:16', '2026-12-14 10:33:16', '2026-12-14 10:33:16');

-- --------------------------------------------------------

--
-- Table structure for table `advocate_documents`
--

CREATE TABLE `advocate_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `advocate_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `advocate_qualifications`
--

CREATE TABLE `advocate_qualifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `advocate_id` bigint(20) UNSIGNED NOT NULL,
  `degree_name` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `year_completed` smallint(5) UNSIGNED DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ai_interaction_logs`
--

CREATE TABLE `ai_interaction_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `module` varchar(255) NOT NULL,
  `language` varchar(10) NOT NULL DEFAULT 'en',
  `prompt_summary` text NOT NULL,
  `response_summary` longtext DEFAULT NULL,
  `model_used` varchar(255) DEFAULT NULL,
  `safeguard_triggered` tinyint(1) NOT NULL DEFAULT 0,
  `safeguard_reason` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `appointment_code` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `advocate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `case_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `appointment_type` varchar(255) NOT NULL DEFAULT 'Online Consultation',
  `scheduled_at` datetime NOT NULL,
  `duration_minutes` smallint(5) UNSIGNED NOT NULL DEFAULT 30,
  `meeting_link` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `notes` text DEFAULT NULL,
  `reminder_sent` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `appointment_code`, `client_id`, `advocate_id`, `case_id`, `created_by`, `title`, `appointment_type`, `scheduled_at`, `duration_minutes`, `meeting_link`, `location`, `status`, `notes`, `reminder_sent`, `created_at`, `updated_at`) VALUES
(1, 'CYM-APT-2026-0001', 1, 1, 1, 1, 'POA & Revenue Document Review Call', 'Online Video Consultation', '2026-12-17 16:00:00', 45, 'https://meet.cymlegalassociates.com/poa-review', NULL, 'scheduled', NULL, 0, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `title_gu` varchar(255) DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Legal Updates',
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `content_gu` longtext DEFAULT NULL,
  `featured_image_path` varchar(255) DEFAULT NULL,
  `image_alt_text` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `is_ai_draft` tinyint(1) NOT NULL DEFAULT 0,
  `author_id` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `slug`, `title`, `title_gu`, `category`, `excerpt`, `content`, `content_gu`, `featured_image_path`, `image_alt_text`, `meta_title`, `meta_description`, `canonical_url`, `is_published`, `is_ai_draft`, `author_id`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'nri-power-of-attorney-apostille-guide', 'Complete Guide to NRI Power of Attorney & Apostille Attestation', NULL, 'Legal Updates', 'Key documentation steps for Indians residing in Portugal, UK, USA, Canada, and Australia to manage legal and property matters in India.', 'Managing property, banking, or court representation in India from abroad requires a properly drafted and attested Power of Attorney (POA). Depending on whether your country of residence is a Hague Apostille Convention member (such as Portugal, UK, USA, or Australia), the POA must be notarized, apostilled or embassy-attested, and adjudicated in India within the statutory timeframe.\n\nCYM Legal Associates coordinates drafting, verification, and local advocate representation across Indian states.', NULL, NULL, NULL, 'NRI Power of Attorney & Apostille Guide | CYM Legal Associates', 'Step-by-step documentation guide for NRI Power of Attorney, Apostille, and property verification.', NULL, 1, 0, 2, '2026-12-11 10:33:17', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `preset_key` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `poster_path` varchar(255) DEFAULT NULL,
  `banner_path` varchar(255) DEFAULT NULL,
  `target_audience` varchar(255) NOT NULL DEFAULT 'all_consented',
  `target_country` varchar(255) DEFAULT NULL,
  `target_state` varchar(255) DEFAULT NULL,
  `target_city` varchar(255) DEFAULT NULL,
  `target_client_category` varchar(255) DEFAULT NULL,
  `language` varchar(10) NOT NULL DEFAULT 'en',
  `channels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`channels`)),
  `email_subject` varchar(255) DEFAULT NULL,
  `email_message` text DEFAULT NULL,
  `whatsapp_message` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `total_recipients` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sent_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `delivered_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `failed_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `email_opens_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `clicks_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `unsubscribes_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `campaign_code`, `name`, `preset_key`, `description`, `poster_path`, `banner_path`, `target_audience`, `target_country`, `target_state`, `target_city`, `target_client_category`, `language`, `channels`, `email_subject`, `email_message`, `whatsapp_message`, `status`, `scheduled_at`, `sent_at`, `created_by`, `approved_by`, `approved_at`, `total_recipients`, `sent_count`, `delivered_count`, `failed_count`, `email_opens_count`, `clicks_count`, `unsubscribes_count`, `created_at`, `updated_at`) VALUES
(1, 'CYM-CMP-2026-0001', 'Weekly Legal Awareness - NRI Property & Documentation Checklist', 'legal_awareness_campaign', 'Weekly awareness bulletin on verifying 7/12 extracts and safe Power of Attorney practices for NRI families.', NULL, NULL, 'all_consented', NULL, NULL, NULL, NULL, 'en', '[\"email\",\"whatsapp\",\"website\"]', 'Weekly Legal Awareness: Protecting Ancestral Property for NRIs', 'Learn the essential checklist for land record verification, apostille Power of Attorney, and legal representation across India.', 'CYM Weekly Legal Awareness: Protect your family property with verified 7/12 & POA checks. Attend our upcoming Saturday seminar!', 'sent', NULL, '2026-12-12 10:33:17', 1, 1, '2026-12-12 10:33:17', 1, 1, 1, 0, 0, 0, 0, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_recipients`
--

CREATE TABLE `campaign_recipients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `channel` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `opened` tinyint(1) NOT NULL DEFAULT 0,
  `clicked` tinyint(1) NOT NULL DEFAULT 0,
  `error_message` varchar(255) DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cases`
--

CREATE TABLE `cases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `enquiry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_advocate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `case_number` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `case_category` varchar(255) NOT NULL,
  `court_authority` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `case_registration_date` date DEFAULT NULL,
  `current_status` varchar(255) NOT NULL DEFAULT 'open',
  `next_hearing_date` date DEFAULT NULL,
  `important_deadlines` text DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `case_summary` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cases`
--

INSERT INTO `cases` (`id`, `case_id`, `client_id`, `enquiry_id`, `assigned_advocate_id`, `case_number`, `title`, `case_category`, `court_authority`, `state`, `city`, `case_registration_date`, `current_status`, `next_hearing_date`, `important_deadlines`, `internal_notes`, `case_summary`, `created_at`, `updated_at`) VALUES
(1, 'CYM-CASE-2026-0001', 1, 1, 1, 'REV/SRT/2026/114', 'NRI Ancestral Property Title & Revenue Mutation', 'Property & Revenue Matters', 'Mamlatdar & Revenue Authority, Surat', 'Gujarat', 'Surat', '2026-12-04', 'hearing_scheduled', '2026-12-26', 'Submit apostilled POA and 7/12 extract prior to next hearing.', 'CONFIDENTIAL: Verify original sale deed index-II copy before submitting to Mamlatdar office.', 'Verification of 7/12 extracts, Index-II records, and NRI POA attestation.', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `case_assignments`
--

CREATE TABLE `case_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `advocate_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assignment_role` varchar(255) NOT NULL DEFAULT 'lead_advocate',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `collaboration_notes` text DEFAULT NULL,
  `assigned_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_assignments`
--

INSERT INTO `case_assignments` (`id`, `case_id`, `advocate_id`, `user_id`, `assignment_role`, `is_active`, `collaboration_notes`, `assigned_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 'lead_advocate', 1, NULL, '2026-12-04 10:33:17', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `case_documents`
--

CREATE TABLE `case_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `document_category` varchar(255) NOT NULL DEFAULT 'general',
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `is_client_visible` tinyint(1) NOT NULL DEFAULT 0,
  `is_client_requested` tinyint(1) NOT NULL DEFAULT 0,
  `extracted_text` text DEFAULT NULL,
  `ai_summary` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `case_updates`
--

CREATE TABLE `case_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED NOT NULL,
  `updated_by` bigint(20) UNSIGNED NOT NULL,
  `update_datetime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `previous_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `work_completed` text NOT NULL,
  `next_action` text DEFAULT NULL,
  `next_hearing_date` date DEFAULT NULL,
  `supporting_documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`supporting_documents`)),
  `is_client_visible` tinyint(1) NOT NULL DEFAULT 1,
  `internal_notes` text DEFAULT NULL,
  `email_delivery_status` varchar(255) NOT NULL DEFAULT 'not_sent',
  `whatsapp_delivery_status` varchar(255) NOT NULL DEFAULT 'not_sent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `case_updates`
--

INSERT INTO `case_updates` (`id`, `case_id`, `updated_by`, `update_datetime`, `previous_status`, `new_status`, `work_completed`, `next_action`, `next_hearing_date`, `supporting_documents`, `is_client_visible`, `internal_notes`, `email_delivery_status`, `whatsapp_delivery_status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-12-09 10:33:17', 'open', 'active', 'Collected certified 7/12 and 8A revenue extracts from Taluka office and initiated title chain verification.', 'Prepare draft Power of Attorney for Portugal apostille.', '2026-12-26', NULL, 1, NULL, 'sent', 'simulated', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_code` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `alternative_contact_number` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'General',
  `preferred_language` varchar(10) NOT NULL DEFAULT 'en',
  `date_of_birth` date DEFAULT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 0,
  `marketing_consent` tinyint(1) NOT NULL DEFAULT 0,
  `whatsapp_consent` tinyint(1) NOT NULL DEFAULT 0,
  `is_unsubscribed` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `client_code`, `full_name`, `email`, `whatsapp_number`, `alternative_contact_number`, `country`, `state`, `city`, `address`, `category`, `preferred_language`, `date_of_birth`, `privacy_consent`, `marketing_consent`, `whatsapp_consent`, `is_unsubscribed`, `notes`, `created_at`, `updated_at`) VALUES
(1, 3, 'CYM-CL-2026-0001', 'Rajeshbhai Shah', 'client@cymlegalassociates.com', '+919800000004', NULL, 'Portugal', 'Lisbon', 'Lisbon', 'Av. da Liberdade, Lisbon (Origin: Surat, Gujarat)', 'NRI', 'en', NULL, 1, 1, 1, 0, NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `consent_records`
--

CREATE TABLE `consent_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `consent_type` varchar(255) NOT NULL,
  `granted` tinyint(1) NOT NULL DEFAULT 0,
  `source` varchar(255) NOT NULL DEFAULT 'web_form',
  `ip_address` varchar(45) DEFAULT NULL,
  `granted_at` timestamp NULL DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `consent_records`
--

INSERT INTO `consent_records` (`id`, `client_id`, `email`, `whatsapp_number`, `consent_type`, `granted`, `source`, `ip_address`, `granted_at`, `revoked_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'client@cymlegalassociates.com', '+919800000004', 'marketing_email', 1, 'seed', NULL, '2026-12-14 10:33:17', NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text DEFAULT NULL,
  `template_key` varchar(255) DEFAULT NULL,
  `dedup_key` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'sent',
  `error_message` text DEFAULT NULL,
  `related_type` varchar(255) DEFAULT NULL,
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enquiry_code` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `alternative_contact_number` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `complete_address` text DEFAULT NULL,
  `service_required` varchar(255) NOT NULL,
  `enquiry_category` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `preferred_contact_method` varchar(255) NOT NULL DEFAULT 'WhatsApp',
  `preferred_language` varchar(10) NOT NULL DEFAULT 'en',
  `document_path` varchar(255) DEFAULT NULL,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 0,
  `marketing_consent` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `priority` varchar(255) NOT NULL DEFAULT 'normal',
  `ai_category` varchar(255) DEFAULT NULL,
  `ai_department` varchar(255) DEFAULT NULL,
  `ai_priority` varchar(255) DEFAULT NULL,
  `ai_summary` text DEFAULT NULL,
  `source_page` varchar(255) DEFAULT NULL,
  `converted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`id`, `enquiry_code`, `client_id`, `assigned_to`, `full_name`, `email`, `whatsapp_number`, `alternative_contact_number`, `country`, `state`, `city`, `complete_address`, `service_required`, `enquiry_category`, `description`, `preferred_contact_method`, `preferred_language`, `document_path`, `privacy_consent`, `marketing_consent`, `status`, `priority`, `ai_category`, `ai_department`, `ai_priority`, `ai_summary`, `source_page`, `converted_at`, `created_at`, `updated_at`) VALUES
(1, 'CYM-ENQ-2026-0001', 1, 2, 'Rajeshbhai Shah', 'client@cymlegalassociates.com', '+919800000004', NULL, 'Portugal', 'Gujarat', 'Surat', NULL, 'NRI Legal Assistance', 'Property & Documentation', 'Need ancestral agricultural land title verification, revenue mutation check, and apostille Power of Attorney coordination from Portugal.', 'WhatsApp', 'en', NULL, 1, 1, 'converted', 'high', 'NRI Property & Documentation', 'NRI Legal & Revenue Department', 'high', NULL, NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `follow_ups`
--

CREATE TABLE `follow_ups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enquiry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `lead_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `follow_up_at` datetime NOT NULL,
  `channel` varchar(255) NOT NULL DEFAULT 'Phone',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `ai_draft_message` text DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `issue_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `client_id`, `case_id`, `created_by`, `title`, `description`, `subtotal`, `tax_amount`, `total_amount`, `currency`, `issue_date`, `due_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CYM-INV-2026-0001', 1, 1, 1, 'NRI Title Verification & Documentation Retainer', NULL, '25000.00', '4500.00', '29500.00', 'INR', '2026-12-07', '2026-12-21', 'paid', '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enquiry_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `lead_code` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `service_interest` varchar(255) DEFAULT NULL,
  `source` varchar(255) NOT NULL DEFAULT 'website',
  `stage` varchar(255) NOT NULL DEFAULT 'new',
  `priority` varchar(255) NOT NULL DEFAULT 'normal',
  `notes` text DEFAULT NULL,
  `last_contacted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `enquiry_id`, `assigned_to`, `lead_code`, `full_name`, `email`, `phone`, `whatsapp_number`, `country`, `state`, `city`, `service_interest`, `source`, `stage`, `priority`, `notes`, `last_contacted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'CYM-LD-2026-0001', 'Rajeshbhai Shah', 'client@cymlegalassociates.com', NULL, '+919800000004', 'Portugal', 'Gujarat', 'Surat', 'NRI Legal Assistance', 'website', 'converted', 'high', NULL, NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `login_activities`
--

CREATE TABLE `login_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'success',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `logged_in_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_activities`
--

INSERT INTO `login_activities` (`id`, `user_id`, `email`, `status`, `ip_address`, `user_agent`, `logged_in_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 'admin@cydlegalassociation.com', 'failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-12-14 10:36:00', '2026-12-14 10:36:00', '2026-12-14 10:36:00'),
(2, NULL, 'admin@cydlegalassociation.com', 'failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-12-14 10:36:13', '2026-12-14 10:36:13', '2026-12-14 10:36:13'),
(3, NULL, 'admin@cydlegalassociation.com', 'failed', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-12-14 10:36:33', '2026-12-14 10:36:33', '2026-12-14 10:36:33'),
(4, 1, 'admin@cymlegalassociates.com', 'success', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', '2026-12-14 10:42:10', '2026-12-14 10:42:10', '2026-12-14 10:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `message_templates`
--

CREATE TABLE `message_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `channel` varchar(255) NOT NULL DEFAULT 'both',
  `language` varchar(10) NOT NULL DEFAULT 'en',
  `email_subject` varchar(255) DEFAULT NULL,
  `email_body` text DEFAULT NULL,
  `whatsapp_template_name` varchar(255) DEFAULT NULL,
  `whatsapp_body` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `message_templates`
--

INSERT INTO `message_templates` (`id`, `key`, `name`, `channel`, `language`, `email_subject`, `email_body`, `whatsapp_template_name`, `whatsapp_body`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'enquiry_acknowledgement', 'Enquiry Acknowledgement', 'both', 'en', 'CYM Legal Associates - Enquiry Received ({{enquiry_code}})', 'Dear {{full_name}},\n\nThank you for contacting CYM Legal Associates regarding {{service_required}}. Your unique Enquiry ID is {{enquiry_code}}.\n\nOur authorized coordinator will review your enquiry and reach out via {{preferred_contact_method}}.\n\nRegards,\nCYM Legal Associates', 'cym_enquiry_ack', 'Hello {{full_name}}, thank you for contacting CYM Legal Associates. Your Enquiry ID is {{enquiry_code}} for {{service_required}}. Our team will contact you shortly.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(2, 'advocate_registration_ack', 'Advocate Registration Acknowledgement', 'both', 'en', 'CYM Legal Associates - Advocate Registration Received ({{registration_number}})', 'Dear {{full_name}},\n\nYour registration with the CYM Lawyer Network has been received. Your Registration Number is {{registration_number}}.\n\nOur verification team will review your Bar Council credentials and documents shortly.\n\nRegards,\nCYM Legal Associates', 'cym_advocate_ack', 'Dear {{full_name}}, your CYM Advocate Registration ({{registration_number}}) has been received and is under verification.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(3, 'advocate_approved', 'Advocate Approval & Credentials', 'both', 'en', 'CYM Legal Associates - Advocate Profile Approved ({{registration_number}})', 'Dear {{full_name}},\n\nCongratulations! Your CYM Legal Associates advocate registration ({{registration_number}}) has been approved.\n\nLawyer Portal Login: {{login_url}}\nEmail: {{email}}\nTemporary Password: {{temporary_password}}\n\nPlease change your password after signing in.', 'cym_advocate_approved', 'Congratulations {{full_name}}! Your CYM Advocate profile ({{registration_number}}) is approved. Check your email for Lawyer Portal login details.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(4, 'case_daily_update', 'Client-Visible Daily Case Update', 'both', 'en', 'Case Update for {{case_id}} - {{new_status}}', 'Dear {{client_name}},\n\nA new update has been published for Case {{case_id}} ({{title}}):\nStatus: {{previous_status}} -> {{new_status}}\nWork Completed: {{work_completed}}\nNext Action: {{next_action}}\nNext Hearing Date: {{next_hearing_date}}\n\nLog in to the Client Portal to view full history and permitted documents.', 'cym_case_update', 'CYM Case Update ({{case_id}}): Status is now {{new_status}}. Next Hearing: {{next_hearing_date}}. Please log in to your Client Portal for details.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(5, 'seminar_confirmation', 'Seminar Registration Confirmation', 'both', 'en', 'Seminar Registration Confirmed - {{seminar_title}} ({{registration_code}})', 'Dear {{full_name}},\n\nYour registration for \"{{seminar_title}}\" on {{seminar_date}} at {{seminar_time}} ({{mode}}) is confirmed.\nRegistration ID: {{registration_code}}\nVenue/Mode: {{venue}}\n\nRegards,\nCYM Legal Associates', 'cym_seminar_confirm', 'Confirmed! Your registration ID for {{seminar_title}} ({{seminar_date}}) is {{registration_code}}. Thank you for joining CYM Legal Associates.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(6, 'appointment_reminder', 'Appointment Reminder', 'both', 'en', 'Appointment Reminder - {{appointment_code}}', 'Dear {{client_name}},\n\nThis is a reminder for your appointment ({{appointment_code}}): {{title}} scheduled on {{scheduled_at}}.\n\nRegards,\nCYM Legal Associates', 'cym_appointment_reminder', 'Reminder: Your CYM Legal Associates appointment ({{appointment_code}}) is scheduled for {{scheduled_at}}.', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_01_000001_extend_users_and_create_rbac_tables', 1),
(6, '2026_01_01_000002_create_clients_enquiries_leads_tables', 1),
(7, '2026_01_01_000003_create_advocates_tables', 1),
(8, '2026_01_01_000004_create_cases_tables', 1),
(9, '2026_01_01_000005_create_operations_billing_tables', 1),
(10, '2026_01_01_000006_create_seminars_and_campaigns_tables', 1),
(11, '2026_01_01_000007_create_communication_and_cms_tables', 1),
(12, '2026_01_01_000008_create_ai_consent_audit_tables', 1),
(13, '2026_01_01_000009_create_site_settings_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_reference` varchar(255) NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `payment_method` varchar(255) NOT NULL DEFAULT 'Bank Transfer',
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `payment_reference`, `invoice_id`, `client_id`, `recorded_by`, `amount`, `currency`, `payment_method`, `transaction_id`, `payment_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'CYM-PAY-2026-0001', 1, 1, 1, '29500.00', 'INR', 'Bank Transfer', 'NEFT88441200', '2026-12-08', 'completed', NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `slug`, `name`, `module`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.view', 'Dashboard View', 'dashboard', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(2, 'leads.manage', 'Leads Manage', 'leads', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(3, 'enquiries.manage', 'Enquiries Manage', 'enquiries', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(4, 'clients.manage', 'Clients Manage', 'clients', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(5, 'cases.manage', 'Cases Manage', 'cases', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(6, 'cases.view_assigned', 'Cases View Assigned', 'cases', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(7, 'case_updates.publish', 'Case Updates Publish', 'case_updates', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(8, 'case_updates.internal_notes', 'Case Updates Internal Notes', 'case_updates', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(9, 'lawyers.manage', 'Lawyers Manage', 'lawyers', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(10, 'lawyers.approve', 'Lawyers Approve', 'lawyers', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(11, 'documents.manage', 'Documents Manage', 'documents', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(12, 'documents.view_private', 'Documents View Private', 'documents', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(13, 'appointments.manage', 'Appointments Manage', 'appointments', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(14, 'follow_ups.manage', 'Follow Ups Manage', 'follow_ups', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(15, 'invoices.manage', 'Invoices Manage', 'invoices', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(16, 'payments.manage', 'Payments Manage', 'payments', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(17, 'seminars.manage', 'Seminars Manage', 'seminars', '2026-12-14 10:33:12', '2026-12-14 10:33:12'),
(18, 'campaigns.manage', 'Campaigns Manage', 'campaigns', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(19, 'campaigns.approve_send', 'Campaigns Approve Send', 'campaigns', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(20, 'templates.manage', 'Templates Manage', 'templates', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(21, 'reports.view', 'Reports View', 'reports', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(22, 'tasks.manage', 'Tasks Manage', 'tasks', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(23, 'users.manage', 'Users Manage', 'users', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(24, 'roles.manage', 'Roles Manage', 'roles', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(25, 'seo.manage', 'Seo Manage', 'seo', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(26, 'cms.manage', 'Cms Manage', 'cms', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(27, 'ai.crm_assistant', 'Ai Crm Assistant', 'ai', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(28, 'ai.document_assistant', 'Ai Document Assistant', 'ai', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(29, 'ai.content_assistant', 'Ai Content Assistant', 'ai', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(30, 'audit.view', 'Audit View', 'audit', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(31, 'consent.manage', 'Consent Manage', 'consent', '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(32, 'backup.manage', 'Backup Manage', 'backup', '2026-12-14 10:33:13', '2026-12-14 10:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`id`, `permission_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(2, 2, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(3, 3, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(4, 4, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(5, 5, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(6, 6, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(7, 7, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(8, 8, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(9, 9, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(10, 10, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(11, 11, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(12, 12, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(13, 13, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(14, 14, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(15, 15, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(16, 16, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(17, 17, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(18, 18, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(19, 19, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(20, 20, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(21, 21, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(22, 22, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(23, 23, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(24, 24, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(25, 25, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(26, 26, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(27, 27, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(28, 28, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(29, 29, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(30, 30, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(31, 31, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(32, 32, 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(33, 1, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(34, 2, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(35, 3, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(36, 4, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(37, 5, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(38, 6, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(39, 7, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(40, 8, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(41, 9, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(42, 10, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(43, 11, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(44, 12, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(45, 13, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(46, 14, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(47, 15, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(48, 16, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(49, 17, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(50, 18, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(51, 19, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(52, 20, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(53, 21, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(54, 22, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(55, 23, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(56, 25, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(57, 26, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(58, 27, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(59, 28, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(60, 29, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(61, 30, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(62, 31, 2, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(63, 1, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(64, 3, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(65, 4, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(66, 5, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(67, 9, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(68, 10, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(69, 21, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(70, 30, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(71, 17, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(72, 18, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(73, 19, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(74, 27, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(75, 29, 3, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(76, 1, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(77, 4, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(78, 5, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(79, 6, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(80, 7, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(81, 8, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(82, 11, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(83, 12, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(84, 13, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(85, 22, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(86, 27, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(87, 28, 4, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(88, 1, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(89, 6, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(90, 7, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(91, 8, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(92, 11, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(93, 12, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(94, 13, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(95, 22, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(96, 28, 5, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(97, 1, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(98, 2, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(99, 3, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(100, 4, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(101, 6, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(102, 7, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(103, 11, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(104, 12, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(105, 13, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(106, 14, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(107, 28, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(108, 27, 6, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(109, 1, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(110, 2, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(111, 3, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(112, 4, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(113, 13, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(114, 14, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(115, 22, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(116, 21, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(117, 27, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(118, 31, 7, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(119, 1, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(120, 17, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(121, 18, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(122, 20, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(123, 25, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(124, 26, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(125, 21, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(126, 29, 8, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(127, 1, 9, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(128, 15, 9, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(129, 16, 9, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(130, 21, 9, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(131, 6, 11, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(132, 7, 11, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(133, 12, 11, '2026-12-14 10:33:13', '2026-12-14 10:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `practice_areas`
--

CREATE TABLE `practice_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'legal',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `practice_areas`
--

INSERT INTO `practice_areas` (`id`, `name`, `slug`, `category`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Civil Law', 'civil-law', 'legal', 'Dedicated legal expertise and consultation in Civil Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(2, 'Criminal Law', 'criminal-law', 'legal', 'Dedicated legal expertise and consultation in Criminal Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(3, 'Family Law', 'family-law', 'legal', 'Dedicated legal expertise and consultation in Family Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(4, 'Divorce & Matrimonial Matters', 'divorce-matrimonial-matters', 'legal', 'Dedicated legal expertise and consultation in Divorce & Matrimonial Matters.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(5, 'Property Law', 'property-law', 'legal', 'Dedicated legal expertise and consultation in Property Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(6, 'Revenue & Land Matters', 'revenue-land-matters', 'legal', 'Dedicated legal expertise and consultation in Revenue & Land Matters.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(7, 'Corporate Law', 'corporate-law', 'legal', 'Dedicated legal expertise and consultation in Corporate Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(8, 'Commercial Law', 'commercial-law', 'legal', 'Dedicated legal expertise and consultation in Commercial Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(9, 'Consumer Law', 'consumer-law', 'legal', 'Dedicated legal expertise and consultation in Consumer Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(10, 'Labour & Employment Law', 'labour-employment-law', 'legal', 'Dedicated legal expertise and consultation in Labour & Employment Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(11, 'Administrative Law', 'administrative-law', 'legal', 'Dedicated legal expertise and consultation in Administrative Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(12, 'Constitutional Law', 'constitutional-law', 'legal', 'Dedicated legal expertise and consultation in Constitutional Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(13, 'Taxation', 'taxation', 'legal', 'Dedicated legal expertise and consultation in Taxation.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(14, 'Banking & Finance', 'banking-finance', 'legal', 'Dedicated legal expertise and consultation in Banking & Finance.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(15, 'Cyber Crime', 'cyber-crime', 'legal', 'Dedicated legal expertise and consultation in Cyber Crime.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(16, 'Intellectual Property', 'intellectual-property', 'legal', 'Dedicated legal expertise and consultation in Intellectual Property.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(17, 'Immigration Law', 'immigration-law', 'immigration', 'Dedicated legal expertise and consultation in Immigration Law.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(18, 'Documentation & Notary Coordination', 'documentation-notary-coordination', 'documentation', 'Dedicated legal expertise and consultation in Documentation & Notary Coordination.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(19, 'Legal Research', 'legal-research', 'legal', 'Dedicated legal expertise and consultation in Legal Research.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(20, 'Legal Drafting', 'legal-drafting', 'documentation', 'Dedicated legal expertise and consultation in Legal Drafting.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(21, 'Other', 'other', 'legal', 'Dedicated legal expertise and consultation in Other.', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_privileged` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `slug`, `name`, `description`, `is_privileged`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'Super Admin', 'Super Admin role for CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(2, 'administrator', 'Administrator', 'Administrator role for CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(3, 'founder_management', 'Founder / Management', 'Founder / Management role for CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(4, 'senior_advocate', 'Senior Advocate', 'Senior Advocate role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(5, 'advocate', 'Advocate', 'Advocate role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(6, 'immigration_consultant', 'Immigration Consultant', 'Immigration Consultant role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(7, 'crm_manager', 'CRM Manager', 'CRM Manager role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(8, 'marketing_manager', 'Marketing Manager', 'Marketing Manager role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(9, 'accountant', 'Accountant', 'Accountant role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(10, 'client', 'Client', 'Client role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(11, 'registered_lawyer', 'Registered Lawyer', 'Registered Lawyer role for CYM Legal Associates', 0, '2026-12-14 10:33:13', '2026-12-14 10:33:13');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`id`, `role_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12-14 10:33:15', '2026-12-14 10:33:15'),
(2, 4, 2, '2026-12-14 10:33:16', '2026-12-14 10:33:16'),
(3, 11, 2, '2026-12-14 10:33:16', '2026-12-14 10:33:16'),
(4, 10, 3, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `seminars`
--

CREATE TABLE `seminars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `seminar_date` date NOT NULL,
  `seminar_time` varchar(255) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `mode` varchar(255) NOT NULL DEFAULT 'Hybrid',
  `speaker_name` varchar(255) NOT NULL,
  `speaker_photo_path` varchar(255) DEFAULT NULL,
  `speaker_designation` varchar(255) DEFAULT NULL,
  `speaker_experience` varchar(255) DEFAULT NULL,
  `registration_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_participants` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `registration_deadline` date DEFAULT NULL,
  `poster_path` varchar(255) DEFAULT NULL,
  `registration_status` varchar(255) NOT NULL DEFAULT 'open',
  `schedule_type` varchar(255) NOT NULL DEFAULT 'one_time',
  `monthly_saturday_ordinal` tinyint(3) UNSIGNED DEFAULT NULL,
  `weekday` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seminars`
--

INSERT INTO `seminars` (`id`, `slug`, `title`, `topic`, `description`, `seminar_date`, `seminar_time`, `venue`, `mode`, `speaker_name`, `speaker_photo_path`, `speaker_designation`, `speaker_experience`, `registration_fee`, `max_participants`, `registration_deadline`, `poster_path`, `registration_status`, `schedule_type`, `monthly_saturday_ordinal`, `weekday`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'nri-property-and-portugal-immigration-seminar', 'NRI Property Protection & Portugal / European Immigration Legal Awareness', 'NRI Legal Rights, POA Attestation & European Residency Documentation', 'An interactive legal awareness session covering ancestral property safeguards, revenue record checks, apostille documentation, and lawful European/Portugal immigration pathways.', '2026-12-28', '11:00 AM IST', 'CYM Legal Auditorium, Ahmedabad & Live Online Zoom', 'Hybrid', 'Adv. Chirag Desai & Adv. Meera Patel', NULL, 'Senior Advocates & Immigration Documentation Leads', '15+ Years Combined Legal Practice', '0.00', 200, '2026-12-27', NULL, 'open', 'monthly_saturday', 2, NULL, 1, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `seminar_registrations`
--

CREATE TABLE `seminar_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `registration_code` varchar(255) NOT NULL,
  `seminar_id` bigint(20) UNSIGNED NOT NULL,
  `lead_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp_number` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `city` varchar(255) NOT NULL,
  `professional_category` varchar(255) NOT NULL,
  `seminar_topic` varchar(255) DEFAULT NULL,
  `attendance_type` varchar(255) NOT NULL DEFAULT 'Online',
  `questions_comments` text DEFAULT NULL,
  `reminder_sent` tinyint(1) NOT NULL DEFAULT 0,
  `feedback_sent` tinyint(1) NOT NULL DEFAULT 0,
  `feedback_response` text DEFAULT NULL,
  `feedback_rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `case_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `due_date` date DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `case_id`, `assigned_to`, `created_by`, `title`, `description`, `priority`, `status`, `due_date`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 'Verify Index-II Certified Copy', 'Cross-check Sub-Registrar Index-II entry from 1998.', 'high', 'in_progress', '2026-12-19', NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_location` varchar(255) DEFAULT NULL,
  `service_category` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `quote_gu` text DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `client_consent_given` tinyint(1) NOT NULL DEFAULT 1,
  `is_case_study` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `client_location`, `service_category`, `quote`, `quote_gu`, `rating`, `client_consent_given`, `is_case_study`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'Rajeshbhai Shah', 'Lisbon, Portugal', 'NRI Legal Assistance', 'CYM Legal Associates provided transparent daily case updates and helped verify our family revenue records smoothly without repeated international travel.', NULL, 5, 1, 1, 1, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `preferred_language` varchar(10) NOT NULL DEFAULT 'en',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `two_factor_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `data_retention_until` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `whatsapp_number`, `preferred_language`, `is_active`, `two_factor_enabled`, `two_factor_secret`, `two_factor_confirmed_at`, `last_login_at`, `last_login_ip`, `data_retention_until`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'CYM Super Admin', 'admin@cymlegalassociates.com', '+91 98000 00001', '+919800000001', 'en', 1, 0, NULL, NULL, '2026-12-14 10:42:10', '127.0.0.1', NULL, '2026-12-14 10:33:15', '$2y$12$AMUahMjTeNMDj.QCOitMMuDuy6AZ7mrw1eRlQd6pmuYesD301UQ/K', 'kKBzyk9PaLHHyvyBTwuWnfttb4TpvytEs6bnDqZO3mNiL0VlTF0EJZ4sI05k', '2026-12-14 10:33:15', '2026-12-14 10:42:10'),
(2, 'Adv. Chirag Desai', 'advocate@cymlegalassociates.com', '+91 98000 00002', '+919800000002', 'en', 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-14 10:33:16', '$2y$12$9/iOXp6aU04aN5Mg0YNuN.AjimK4MomAuItLKBELrKPWwVur0wbaG', NULL, '2026-12-14 10:33:16', '2026-12-14 10:33:16'),
(3, 'Rajeshbhai Shah', 'client@cymlegalassociates.com', '+91 98000 00004', '+919800000004', 'en', 1, 0, NULL, NULL, NULL, NULL, NULL, '2026-12-14 10:33:17', '$2y$12$YwaZxxZBP8g1Fqy/QFC.YuvYFRBPw9PNqYWMGy5pPfWMBAWo24k7m', NULL, '2026-12-14 10:33:17', '2026-12-14 10:33:17');

-- --------------------------------------------------------

--
-- Table structure for table `website_pages`
--

CREATE TABLE `website_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `page_type` varchar(255) NOT NULL DEFAULT 'general',
  `title` varchar(255) NOT NULL,
  `title_gu` varchar(255) DEFAULT NULL,
  `h1_heading` varchar(255) DEFAULT NULL,
  `h1_heading_gu` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `subtitle_gu` varchar(255) DEFAULT NULL,
  `body_content` longtext DEFAULT NULL,
  `body_content_gu` longtext DEFAULT NULL,
  `faqs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`faqs`)),
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `schema_type` varchar(255) NOT NULL DEFAULT 'LegalService',
  `image_alt_text` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_pages`
--

INSERT INTO `website_pages` (`id`, `slug`, `page_type`, `title`, `title_gu`, `h1_heading`, `h1_heading_gu`, `subtitle`, `subtitle_gu`, `body_content`, `body_content_gu`, `faqs`, `meta_title`, `meta_description`, `canonical_url`, `schema_type`, `image_alt_text`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 'home', 'core', 'Home', NULL, 'Home', NULL, 'Trusted guidance and structured legal coordination for Home through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Home. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Home?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Home | CYM Legal Associates', 'Professional Home support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost', 'LegalService', 'Home - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(2, 'about', 'core', 'About CYM Legal Associates', NULL, 'About CYM Legal Associates', NULL, 'Trusted guidance and structured legal coordination for About CYM Legal Associates through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for About CYM Legal Associates. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for About CYM Legal Associates?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'About CYM Legal Associates | CYM Legal Associates', 'Professional About CYM Legal Associates support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/about', 'AboutPage', 'About CYM Legal Associates - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(3, 'founder-leadership', 'core', 'Our Founders & Leadership', NULL, 'Our Founders & Leadership', NULL, 'Trusted guidance and structured legal coordination for Our Founders & Leadership through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Our Founders & Leadership. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Our Founders & Leadership?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Our Founders & Leadership | CYM Legal Associates', 'Professional Our Founders & Leadership support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/founder-leadership', 'AboutPage', 'Our Founders & Leadership - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(4, 'legal-team', 'core', 'Our Legal Team', NULL, 'Our Legal Team', NULL, 'Trusted guidance and structured legal coordination for Our Legal Team through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Our Legal Team. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Our Legal Team?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Our Legal Team | CYM Legal Associates', 'Professional Our Legal Team support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/legal-team', 'Organization', 'Our Legal Team - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(5, 'our-expertise', 'core', 'Our Expertise', NULL, 'Our Expertise', NULL, 'Trusted guidance and structured legal coordination for Our Expertise through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Our Expertise. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Our Expertise?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Our Expertise | CYM Legal Associates', 'Professional Our Expertise support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/our-expertise', 'LegalService', 'Our Expertise - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(6, 'legal-services', 'service', 'Legal Services', NULL, 'Legal Services', NULL, 'Trusted guidance and structured legal coordination for Legal Services through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Legal Services. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Legal Services?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Legal Services | CYM Legal Associates', 'Professional Legal Services support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/legal-services', 'LegalService', 'Legal Services - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(7, 'family-law', 'service', 'Family Law', NULL, 'Family Law', NULL, 'Trusted guidance and structured legal coordination for Family Law through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Family Law. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Family Law?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Family Law | CYM Legal Associates', 'Professional Family Law support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/family-law', 'LegalService', 'Family Law - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(8, 'criminal-law', 'service', 'Criminal Law', NULL, 'Criminal Law', NULL, 'Trusted guidance and structured legal coordination for Criminal Law through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Criminal Law. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Criminal Law?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Criminal Law | CYM Legal Associates', 'Professional Criminal Law support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/criminal-law', 'LegalService', 'Criminal Law - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(9, 'civil-law', 'service', 'Civil Law', NULL, 'Civil Law', NULL, 'Trusted guidance and structured legal coordination for Civil Law through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Civil Law. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Civil Law?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Civil Law | CYM Legal Associates', 'Professional Civil Law support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/civil-law', 'LegalService', 'Civil Law - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(10, 'property-revenue-matters', 'service', 'Property & Revenue Matters', NULL, 'Property & Revenue Matters', NULL, 'Trusted guidance and structured legal coordination for Property & Revenue Matters through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Property & Revenue Matters. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Property & Revenue Matters?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Property & Revenue Matters | CYM Legal Associates', 'Professional Property & Revenue Matters support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/property-revenue-matters', 'LegalService', 'Property & Revenue Matters - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(11, 'fraud-financial-disputes', 'service', 'Fraud & Financial Disputes', NULL, 'Fraud & Financial Disputes', NULL, 'Trusted guidance and structured legal coordination for Fraud & Financial Disputes through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Fraud & Financial Disputes. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Fraud & Financial Disputes?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Fraud & Financial Disputes | CYM Legal Associates', 'Professional Fraud & Financial Disputes support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/fraud-financial-disputes', 'LegalService', 'Fraud & Financial Disputes - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(12, 'nri-legal-services', 'service', 'NRI Legal Services', NULL, 'NRI Legal Services', NULL, 'Trusted guidance and structured legal coordination for NRI Legal Services through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for NRI Legal Services. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for NRI Legal Services?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'NRI Legal Services | CYM Legal Associates', 'Professional NRI Legal Services support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/nri-legal-services', 'LegalService', 'NRI Legal Services - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(13, 'legal-documentation', 'service', 'Legal Documentation', NULL, 'Legal Documentation', NULL, 'Trusted guidance and structured legal coordination for Legal Documentation through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Legal Documentation. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Legal Documentation?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Legal Documentation | CYM Legal Associates', 'Professional Legal Documentation support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/legal-documentation', 'LegalService', 'Legal Documentation - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(14, 'notary-attestation-assistance', 'service', 'Notary & Attestation Assistance', NULL, 'Notary & Attestation Assistance', NULL, 'Trusted guidance and structured legal coordination for Notary & Attestation Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Notary & Attestation Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Notary & Attestation Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Notary & Attestation Assistance | CYM Legal Associates', 'Professional Notary & Attestation Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/notary-attestation-assistance', 'LegalService', 'Notary & Attestation Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(15, 'affidavit-certificate-assistance', 'service', 'Affidavit & Certificate Assistance', NULL, 'Affidavit & Certificate Assistance', NULL, 'Trusted guidance and structured legal coordination for Affidavit & Certificate Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Affidavit & Certificate Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Affidavit & Certificate Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Affidavit & Certificate Assistance | CYM Legal Associates', 'Professional Affidavit & Certificate Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/affidavit-certificate-assistance', 'LegalService', 'Affidavit & Certificate Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(16, 'passport-police-clearance-assistance', 'service', 'Passport & Police Clearance Assistance', NULL, 'Passport & Police Clearance Assistance', NULL, 'Trusted guidance and structured legal coordination for Passport & Police Clearance Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Passport & Police Clearance Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Passport & Police Clearance Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Passport & Police Clearance Assistance | CYM Legal Associates', 'Professional Passport & Police Clearance Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/passport-police-clearance-assistance', 'LegalService', 'Passport & Police Clearance Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(17, 'immigration-services', 'immigration', 'Immigration Services', NULL, 'Immigration Services', NULL, 'Trusted guidance and structured legal coordination for Immigration Services through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Immigration Services. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Immigration Services?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Immigration Services | CYM Legal Associates', 'Professional Immigration Services support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/immigration-services', 'LegalService', 'Immigration Services - CYM Legal Associates', 1, '2026-12-14 10:33:13', '2026-12-14 10:33:13'),
(18, 'portugal-european-immigration', 'immigration', 'Portugal & European Immigration', NULL, 'Portugal & European Immigration', NULL, 'Trusted guidance and structured legal coordination for Portugal & European Immigration through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Portugal & European Immigration. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Portugal & European Immigration?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Portugal & European Immigration | CYM Legal Associates', 'Professional Portugal & European Immigration support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/portugal-european-immigration', 'LegalService', 'Portugal & European Immigration - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(19, 'uk-immigration-assistance', 'immigration', 'UK Immigration Assistance', NULL, 'UK Immigration Assistance', NULL, 'Trusted guidance and structured legal coordination for UK Immigration Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for UK Immigration Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for UK Immigration Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'UK Immigration Assistance | CYM Legal Associates', 'Professional UK Immigration Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/uk-immigration-assistance', 'LegalService', 'UK Immigration Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(20, 'usa-immigration-assistance', 'immigration', 'USA Immigration Assistance', NULL, 'USA Immigration Assistance', NULL, 'Trusted guidance and structured legal coordination for USA Immigration Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for USA Immigration Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for USA Immigration Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'USA Immigration Assistance | CYM Legal Associates', 'Professional USA Immigration Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/usa-immigration-assistance', 'LegalService', 'USA Immigration Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(21, 'canada-immigration-assistance', 'immigration', 'Canada Immigration Assistance', NULL, 'Canada Immigration Assistance', NULL, 'Trusted guidance and structured legal coordination for Canada Immigration Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Canada Immigration Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Canada Immigration Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Canada Immigration Assistance | CYM Legal Associates', 'Professional Canada Immigration Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/canada-immigration-assistance', 'LegalService', 'Canada Immigration Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(22, 'australia-immigration-assistance', 'immigration', 'Australia Immigration Assistance', NULL, 'Australia Immigration Assistance', NULL, 'Trusted guidance and structured legal coordination for Australia Immigration Assistance through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Australia Immigration Assistance. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Australia Immigration Assistance?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Australia Immigration Assistance | CYM Legal Associates', 'Professional Australia Immigration Assistance support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/australia-immigration-assistance', 'LegalService', 'Australia Immigration Assistance - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(23, 'lawyer-network', 'core', 'Lawyer Network', NULL, 'Lawyer Network', NULL, 'Trusted guidance and structured legal coordination for Lawyer Network through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Lawyer Network. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Lawyer Network?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Lawyer Network | CYM Legal Associates', 'Professional Lawyer Network support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/lawyer-network', 'WebPage', 'Lawyer Network - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(24, 'register-as-an-advocate', 'core', 'Register as an Advocate', NULL, 'Register as an Advocate', NULL, 'Trusted guidance and structured legal coordination for Register as an Advocate through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Register as an Advocate. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Register as an Advocate?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Register as an Advocate | CYM Legal Associates', 'Professional Register as an Advocate support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/register-as-an-advocate', 'WebPage', 'Register as an Advocate - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(25, 'success-stories', 'core', 'Success Stories / Case Studies', NULL, 'Success Stories / Case Studies', NULL, 'Trusted guidance and structured legal coordination for Success Stories / Case Studies through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Success Stories / Case Studies. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Success Stories \\/ Case Studies?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Success Stories / Case Studies | CYM Legal Associates', 'Professional Success Stories / Case Studies support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/success-stories', 'CollectionPage', 'Success Stories / Case Studies - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(26, 'blog-legal-updates', 'core', 'Blog & Legal Updates', NULL, 'Blog & Legal Updates', NULL, 'Trusted guidance and structured legal coordination for Blog & Legal Updates through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Blog & Legal Updates. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Blog & Legal Updates?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Blog & Legal Updates | CYM Legal Associates', 'Professional Blog & Legal Updates support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/blog-legal-updates', 'Blog', 'Blog & Legal Updates - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(27, 'news-announcements', 'core', 'News & Announcements', NULL, 'News & Announcements', NULL, 'Trusted guidance and structured legal coordination for News & Announcements through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for News & Announcements. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for News & Announcements?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'News & Announcements | CYM Legal Associates', 'Professional News & Announcements support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/news-announcements', 'CollectionPage', 'News & Announcements - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(28, 'seminars-events', 'core', 'Seminars & Events', NULL, 'Seminars & Events', NULL, 'Trusted guidance and structured legal coordination for Seminars & Events through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Seminars & Events. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Seminars & Events?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Seminars & Events | CYM Legal Associates', 'Professional Seminars & Events support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/seminars-events', 'Event', 'Seminars & Events - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(29, 'weekly-campaigns', 'core', 'Weekly Campaigns', NULL, 'Weekly Campaigns', NULL, 'Trusted guidance and structured legal coordination for Weekly Campaigns through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Weekly Campaigns. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Weekly Campaigns?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Weekly Campaigns | CYM Legal Associates', 'Professional Weekly Campaigns support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/weekly-campaigns', 'WebPage', 'Weekly Campaigns - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(30, 'online-legal-consultation', 'core', 'Online Legal Consultation', NULL, 'Online Legal Consultation', NULL, 'Trusted guidance and structured legal coordination for Online Legal Consultation through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Online Legal Consultation. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Online Legal Consultation?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Online Legal Consultation | CYM Legal Associates', 'Professional Online Legal Consultation support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/online-legal-consultation', 'LegalService', 'Online Legal Consultation - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(31, 'contact-us', 'core', 'Contact Us', NULL, 'Contact Us', NULL, 'Trusted guidance and structured legal coordination for Contact Us through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Contact Us. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Contact Us?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Contact Us | CYM Legal Associates', 'Professional Contact Us support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/contact-us', 'ContactPage', 'Contact Us - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(32, 'faq', 'core', 'FAQ', NULL, 'FAQ', NULL, 'Trusted guidance and structured legal coordination for FAQ through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for FAQ. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for FAQ?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'FAQ | CYM Legal Associates', 'Professional FAQ support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/faq', 'FAQPage', 'FAQ - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(33, 'privacy-policy', 'legal_policy', 'Privacy Policy', NULL, 'Privacy Policy', NULL, 'Trusted guidance and structured legal coordination for Privacy Policy through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Privacy Policy. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Privacy Policy?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Privacy Policy | CYM Legal Associates', 'Professional Privacy Policy support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/privacy-policy', 'WebPage', 'Privacy Policy - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(34, 'terms-conditions', 'legal_policy', 'Terms & Conditions', NULL, 'Terms & Conditions', NULL, 'Trusted guidance and structured legal coordination for Terms & Conditions through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Terms & Conditions. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Terms & Conditions?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Terms & Conditions | CYM Legal Associates', 'Professional Terms & Conditions support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/terms-conditions', 'WebPage', 'Terms & Conditions - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14'),
(35, 'disclaimer', 'legal_policy', 'Disclaimer', NULL, 'Disclaimer', NULL, 'Trusted guidance and structured legal coordination for Disclaimer through CYM Legal Associates (Chavda • Yagnik • Modi).', NULL, 'CYM Legal Associates (Chavda • Yagnik • Modi) provides organized, transparent, and professional assistance for Disclaimer. Our verified advocates, documentation coordinators, and international support specialists guide clients step by step with strict confidentiality and clear case tracking.', NULL, '[{\"question\":\"How do I start an enquiry for Disclaimer?\",\"answer\":\"Submit the online enquiry form on this page with your contact details and supporting documents. You will receive an instant Enquiry ID.\"},{\"question\":\"Can I track my case progress online?\",\"answer\":\"Yes. Once your matter is registered as a case, you receive secure Client Portal credentials to review chronological updates, hearing dates, and authorized documents.\"}]', 'Disclaimer | CYM Legal Associates', 'Professional Disclaimer support by CYM Legal Associates. Connect with verified advocates and international immigration specialists.', 'http://localhost/disclaimer', 'WebPage', 'Disclaimer - CYM Legal Associates', 1, '2026-12-14 10:33:14', '2026-12-14 10:33:14');

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_logs`
--

CREATE TABLE `whatsapp_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recipient_number` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `template_name` varchar(255) DEFAULT NULL,
  `message_body` text NOT NULL,
  `dedup_key` varchar(255) DEFAULT NULL,
  `provider_message_id` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'queued',
  `provider_response` text DEFAULT NULL,
  `related_type` varchar(255) DEFAULT NULL,
  `related_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advocates`
--
ALTER TABLE `advocates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `advocates_registration_number_unique` (`registration_number`),
  ADD UNIQUE KEY `advocates_email_unique` (`email`),
  ADD KEY `advocates_user_id_foreign` (`user_id`),
  ADD KEY `advocates_verified_by_foreign` (`verified_by`),
  ADD KEY `advocates_bar_council_enrollment_number_index` (`bar_council_enrollment_number`),
  ADD KEY `advocates_state_index` (`state`),
  ADD KEY `advocates_city_index` (`city`),
  ADD KEY `advocates_primary_practice_area_index` (`primary_practice_area`),
  ADD KEY `advocates_status_index` (`status`);

--
-- Indexes for table `advocate_documents`
--
ALTER TABLE `advocate_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `advocate_documents_advocate_id_foreign` (`advocate_id`);

--
-- Indexes for table `advocate_qualifications`
--
ALTER TABLE `advocate_qualifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `advocate_qualifications_advocate_id_foreign` (`advocate_id`);

--
-- Indexes for table `ai_interaction_logs`
--
ALTER TABLE `ai_interaction_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_interaction_logs_user_id_foreign` (`user_id`),
  ADD KEY `ai_interaction_logs_module_index` (`module`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointments_appointment_code_unique` (`appointment_code`),
  ADD KEY `appointments_client_id_foreign` (`client_id`),
  ADD KEY `appointments_advocate_id_foreign` (`advocate_id`),
  ADD KEY `appointments_case_id_foreign` (`case_id`),
  ADD KEY `appointments_created_by_foreign` (`created_by`),
  ADD KEY `appointments_scheduled_at_index` (`scheduled_at`),
  ADD KEY `appointments_status_index` (`status`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_action_index` (`action`),
  ADD KEY `audit_logs_entity_type_index` (`entity_type`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_author_id_foreign` (`author_id`),
  ADD KEY `blogs_category_index` (`category`),
  ADD KEY `blogs_is_published_index` (`is_published`);

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaigns_campaign_code_unique` (`campaign_code`),
  ADD KEY `campaigns_created_by_foreign` (`created_by`),
  ADD KEY `campaigns_approved_by_foreign` (`approved_by`),
  ADD KEY `campaigns_status_index` (`status`);

--
-- Indexes for table `campaign_recipients`
--
ALTER TABLE `campaign_recipients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaign_recipient_dedup` (`campaign_id`,`email`,`whatsapp_number`,`channel`),
  ADD KEY `campaign_recipients_client_id_foreign` (`client_id`),
  ADD KEY `campaign_recipients_status_index` (`status`);

--
-- Indexes for table `cases`
--
ALTER TABLE `cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cases_case_id_unique` (`case_id`),
  ADD KEY `cases_client_id_foreign` (`client_id`),
  ADD KEY `cases_enquiry_id_foreign` (`enquiry_id`),
  ADD KEY `cases_assigned_advocate_id_foreign` (`assigned_advocate_id`),
  ADD KEY `cases_case_number_index` (`case_number`),
  ADD KEY `cases_case_category_index` (`case_category`),
  ADD KEY `cases_state_index` (`state`),
  ADD KEY `cases_current_status_index` (`current_status`),
  ADD KEY `cases_next_hearing_date_index` (`next_hearing_date`);

--
-- Indexes for table `case_assignments`
--
ALTER TABLE `case_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_assignments_case_id_foreign` (`case_id`),
  ADD KEY `case_assignments_advocate_id_foreign` (`advocate_id`),
  ADD KEY `case_assignments_user_id_foreign` (`user_id`);

--
-- Indexes for table `case_documents`
--
ALTER TABLE `case_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_documents_case_id_foreign` (`case_id`),
  ADD KEY `case_documents_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `case_updates`
--
ALTER TABLE `case_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `case_updates_case_id_foreign` (`case_id`),
  ADD KEY `case_updates_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_client_code_unique` (`client_code`),
  ADD KEY `clients_user_id_foreign` (`user_id`),
  ADD KEY `clients_email_index` (`email`);

--
-- Indexes for table `consent_records`
--
ALTER TABLE `consent_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `consent_records_client_id_foreign` (`client_id`),
  ADD KEY `consent_records_email_index` (`email`),
  ADD KEY `consent_records_whatsapp_number_index` (`whatsapp_number`),
  ADD KEY `consent_records_consent_type_index` (`consent_type`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_logs_related_type_related_id_index` (`related_type`,`related_id`),
  ADD KEY `email_logs_recipient_email_index` (`recipient_email`),
  ADD KEY `email_logs_dedup_key_index` (`dedup_key`),
  ADD KEY `email_logs_status_index` (`status`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enquiries_enquiry_code_unique` (`enquiry_code`),
  ADD KEY `enquiries_client_id_foreign` (`client_id`),
  ADD KEY `enquiries_assigned_to_foreign` (`assigned_to`),
  ADD KEY `enquiries_email_index` (`email`),
  ADD KEY `enquiries_service_required_index` (`service_required`),
  ADD KEY `enquiries_status_index` (`status`),
  ADD KEY `enquiries_priority_index` (`priority`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `follow_ups`
--
ALTER TABLE `follow_ups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `follow_ups_enquiry_id_foreign` (`enquiry_id`),
  ADD KEY `follow_ups_lead_id_foreign` (`lead_id`),
  ADD KEY `follow_ups_client_id_foreign` (`client_id`),
  ADD KEY `follow_ups_assigned_to_foreign` (`assigned_to`),
  ADD KEY `follow_ups_follow_up_at_index` (`follow_up_at`),
  ADD KEY `follow_ups_status_index` (`status`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_client_id_foreign` (`client_id`),
  ADD KEY `invoices_case_id_foreign` (`case_id`),
  ADD KEY `invoices_created_by_foreign` (`created_by`),
  ADD KEY `invoices_status_index` (`status`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `leads_lead_code_unique` (`lead_code`),
  ADD KEY `leads_enquiry_id_foreign` (`enquiry_id`),
  ADD KEY `leads_assigned_to_foreign` (`assigned_to`),
  ADD KEY `leads_email_index` (`email`),
  ADD KEY `leads_stage_index` (`stage`);

--
-- Indexes for table `login_activities`
--
ALTER TABLE `login_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_activities_user_id_foreign` (`user_id`),
  ADD KEY `login_activities_email_index` (`email`);

--
-- Indexes for table `message_templates`
--
ALTER TABLE `message_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `message_templates_key_unique` (`key`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_reference_unique` (`payment_reference`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`),
  ADD KEY `payments_client_id_foreign` (`client_id`),
  ADD KEY `payments_recorded_by_foreign` (`recorded_by`),
  ADD KEY `payments_status_index` (`status`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`),
  ADD KEY `permissions_module_index` (`module`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_role_permission_id_role_id_unique` (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `practice_areas`
--
ALTER TABLE `practice_areas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `practice_areas_name_unique` (`name`),
  ADD UNIQUE KEY `practice_areas_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_user_role_id_user_id_unique` (`role_id`,`user_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `seminars`
--
ALTER TABLE `seminars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seminars_slug_unique` (`slug`),
  ADD KEY `seminars_created_by_foreign` (`created_by`),
  ADD KEY `seminars_seminar_date_index` (`seminar_date`),
  ADD KEY `seminars_registration_status_index` (`registration_status`);

--
-- Indexes for table `seminar_registrations`
--
ALTER TABLE `seminar_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seminar_registrations_registration_code_unique` (`registration_code`),
  ADD KEY `seminar_registrations_seminar_id_foreign` (`seminar_id`),
  ADD KEY `seminar_registrations_lead_id_foreign` (`lead_id`),
  ADD KEY `seminar_registrations_email_index` (`email`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_case_id_foreign` (`case_id`),
  ADD KEY `tasks_assigned_to_foreign` (`assigned_to`),
  ADD KEY `tasks_created_by_foreign` (`created_by`),
  ADD KEY `tasks_status_index` (`status`),
  ADD KEY `tasks_due_date_index` (`due_date`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `testimonials_is_published_index` (`is_published`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `website_pages`
--
ALTER TABLE `website_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `website_pages_slug_unique` (`slug`);

--
-- Indexes for table `whatsapp_logs`
--
ALTER TABLE `whatsapp_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `whatsapp_logs_related_type_related_id_index` (`related_type`,`related_id`),
  ADD KEY `whatsapp_logs_recipient_number_index` (`recipient_number`),
  ADD KEY `whatsapp_logs_dedup_key_index` (`dedup_key`),
  ADD KEY `whatsapp_logs_status_index` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advocates`
--
ALTER TABLE `advocates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `advocate_documents`
--
ALTER TABLE `advocate_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `advocate_qualifications`
--
ALTER TABLE `advocate_qualifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ai_interaction_logs`
--
ALTER TABLE `ai_interaction_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `campaign_recipients`
--
ALTER TABLE `campaign_recipients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cases`
--
ALTER TABLE `cases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `case_assignments`
--
ALTER TABLE `case_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `case_documents`
--
ALTER TABLE `case_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `case_updates`
--
ALTER TABLE `case_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `consent_records`
--
ALTER TABLE `consent_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `follow_ups`
--
ALTER TABLE `follow_ups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login_activities`
--
ALTER TABLE `login_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `message_templates`
--
ALTER TABLE `message_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `permission_role`
--
ALTER TABLE `permission_role`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `practice_areas`
--
ALTER TABLE `practice_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `seminars`
--
ALTER TABLE `seminars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seminar_registrations`
--
ALTER TABLE `seminar_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `website_pages`
--
ALTER TABLE `website_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `whatsapp_logs`
--
ALTER TABLE `whatsapp_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `advocates`
--
ALTER TABLE `advocates`
  ADD CONSTRAINT `advocates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `advocates_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `advocate_documents`
--
ALTER TABLE `advocate_documents`
  ADD CONSTRAINT `advocate_documents_advocate_id_foreign` FOREIGN KEY (`advocate_id`) REFERENCES `advocates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `advocate_qualifications`
--
ALTER TABLE `advocate_qualifications`
  ADD CONSTRAINT `advocate_qualifications_advocate_id_foreign` FOREIGN KEY (`advocate_id`) REFERENCES `advocates` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ai_interaction_logs`
--
ALTER TABLE `ai_interaction_logs`
  ADD CONSTRAINT `ai_interaction_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_advocate_id_foreign` FOREIGN KEY (`advocate_id`) REFERENCES `advocates` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `campaigns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `campaign_recipients`
--
ALTER TABLE `campaign_recipients`
  ADD CONSTRAINT `campaign_recipients_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `campaign_recipients_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cases`
--
ALTER TABLE `cases`
  ADD CONSTRAINT `cases_assigned_advocate_id_foreign` FOREIGN KEY (`assigned_advocate_id`) REFERENCES `advocates` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cases_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cases_enquiry_id_foreign` FOREIGN KEY (`enquiry_id`) REFERENCES `enquiries` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `case_assignments`
--
ALTER TABLE `case_assignments`
  ADD CONSTRAINT `case_assignments_advocate_id_foreign` FOREIGN KEY (`advocate_id`) REFERENCES `advocates` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `case_assignments_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `case_assignments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `case_documents`
--
ALTER TABLE `case_documents`
  ADD CONSTRAINT `case_documents_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `case_documents_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `case_updates`
--
ALTER TABLE `case_updates`
  ADD CONSTRAINT `case_updates_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `case_updates_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `consent_records`
--
ALTER TABLE `consent_records`
  ADD CONSTRAINT `consent_records_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `enquiries_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `enquiries_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `follow_ups`
--
ALTER TABLE `follow_ups`
  ADD CONSTRAINT `follow_ups_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `follow_ups_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `follow_ups_enquiry_id_foreign` FOREIGN KEY (`enquiry_id`) REFERENCES `enquiries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `follow_ups_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leads_enquiry_id_foreign` FOREIGN KEY (`enquiry_id`) REFERENCES `enquiries` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `login_activities`
--
ALTER TABLE `login_activities`
  ADD CONSTRAINT `login_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seminars`
--
ALTER TABLE `seminars`
  ADD CONSTRAINT `seminars_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `seminar_registrations`
--
ALTER TABLE `seminar_registrations`
  ADD CONSTRAINT `seminar_registrations_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `seminar_registrations_seminar_id_foreign` FOREIGN KEY (`seminar_id`) REFERENCES `seminars` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_case_id_foreign` FOREIGN KEY (`case_id`) REFERENCES `cases` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
