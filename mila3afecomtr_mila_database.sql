-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 04 Ara 2026, 20:08:00
-- Sunucu sürümü: 10.11.20-MariaDB
-- PHP Sürümü: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `mila3afecomtr_mila_database`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(180) DEFAULT NULL,
  `display_name` varchar(120) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `is_super` tinyint(1) NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `display_name`, `avatar`, `bio`, `active`, `is_super`, `password`, `created_at`) VALUES
(1, 'MilaAdmin', NULL, NULL, NULL, NULL, 1, 1, '$2y$12$hNcf7q.7brSCQLN1vfDtsuW6XkUIJyEwYfqSVxQRUUu8usP6YJoLK', '2026-10-02 13:29:09'),
(2, 'disodgvnb', 'disodgvnb@gmail.com', 'Disod GvNb', 'uploads/admins/6b1151a5922805.23761707.png', NULL, 1, 1, '$2y$10$H8yKnoJGX.apEloE4N86z.mw/IP9ByY0ltlYLUrlc5qox6lFLcqmq', '2026-12-03 11:25:25');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_activity`
--

CREATE TABLE `admin_activity` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_username` varchar(80) DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity_type` varchar(60) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `detail` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `admin_activity`
--

INSERT INTO `admin_activity` (`id`, `admin_id`, `admin_username`, `action`, `entity_type`, `entity_id`, `detail`, `created_at`) VALUES
(1, 1, 'MilaAdmin', 'languages_all', 'settings', 0, 'Tüm diller açıldı', '2026-12-03 11:37:21'),
(2, 1, 'MilaAdmin', 'languages_all', 'settings', 0, 'Tüm diller açıldı', '2026-12-03 11:37:23'),
(3, 1, 'MilaAdmin', 'languages_update', 'settings', 0, 'Diller: tr, en', '2026-12-03 11:37:58'),
(4, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-03 11:53:35'),
(5, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-03 11:57:16'),
(6, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-03 11:57:50'),
(7, 1, 'MilaAdmin', 'login', 'admins', 1, 'MilaAdmin', '2026-12-04 12:18:39'),
(8, 1, 'MilaAdmin', 'ribbon_create', 'promo_ribbons', 1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', '2026-12-04 12:47:05'),
(9, 1, 'MilaAdmin', 'ribbon_update', 'promo_ribbons', 1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', '2026-12-04 12:52:21'),
(10, 1, 'MilaAdmin', 'login', 'admins', 1, 'MilaAdmin', '2026-12-04 14:34:28'),
(11, 1, 'MilaAdmin', 'ribbon_update', 'promo_ribbons', 1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', '2026-12-04 14:35:00'),
(12, 1, 'MilaAdmin', 'ribbon_update', 'promo_ribbons', 1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', '2026-12-04 14:35:23'),
(13, 1, 'MilaAdmin', 'ribbon_create', 'promo_ribbons', 2, '1250 TL VE ÜZERİ SİPARİŞLERİNİZDE <strong>KARGO BEDAVA!</strong>', '2026-12-04 14:35:55'),
(14, 1, 'MilaAdmin', 'ribbon_toggle', 'promo_ribbons', 2, NULL, '2026-12-04 14:36:03'),
(15, 1, 'MilaAdmin', 'ribbon_update', 'promo_ribbons', 1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', '2026-12-04 14:42:51'),
(16, 1, 'MilaAdmin', 'languages_none', 'settings', 0, 'Sadece Türkçe', '2026-12-04 15:12:08'),
(17, 1, 'MilaAdmin', 'languages_update', 'settings', 0, 'Diller: tr', '2026-12-04 15:12:10'),
(18, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-04 15:15:59'),
(19, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-04 15:20:35'),
(20, 1, 'MilaAdmin', 'settings_update', 'settings', 0, 'Site ayarları', '2026-12-04 15:21:31');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `announcements`
--

CREATE TABLE `announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `bg_color` varchar(7) NOT NULL DEFAULT '#1B1319',
  `text_color` varchar(7) NOT NULL DEFAULT '#FFFFFF',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `announcements`
--

INSERT INTO `announcements` (`id`, `content`, `bg_color`, `text_color`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Ürün stokları mağazaya göre değişebilir.', '#0d0d0d', '#ffffff', 0, 0, '2026-11-26 17:35:54', '2026-12-04 12:22:38'),
(2, 'Ücretsiz İade ve Standart Gönderim', '#121112', '#ffffff', 0, 0, '2026-11-27 16:18:55', '2026-11-27 16:46:23'),
(3, 'Yeni Yıl İndirimi !', '#db0000', '#ffffff', 0, 0, '2026-12-04 12:23:15', '2026-12-04 12:48:05');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `title` varchar(220) NOT NULL,
  `slug` varchar(240) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `blogs`
--

INSERT INTO `blogs` (`id`, `category_id`, `author_id`, `title`, `slug`, `excerpt`, `content`, `image`, `active`, `created_at`) VALUES
(6, 5, 1, 'Ekler Tarifi', 'Ekler-Tarifi', '', '𝑷𝒂𝒔𝒕𝒂𝒏𝒆 𝑼𝒔𝒖𝒍ü 𝑬𝒌𝒍𝒆𝒓 𝑻𝒂𝒓𝒊𝒇𝒊: 𝑫ışı Çı𝒕ı𝒓, İç𝒊 𝒀𝒖𝒎𝒖ş𝒂𝒄ı𝒌\r\n\r\n𝑷𝒂𝒔𝒕𝒂𝒏𝒆 𝒗𝒊𝒕𝒓𝒊𝒏𝒍𝒆𝒓𝒊𝒏𝒊𝒏 𝒗𝒂𝒛𝒈𝒆ç𝒊𝒍𝒎𝒆𝒛𝒊 𝒆𝒌𝒍𝒆𝒓… 𝑫ışı 𝒉𝒂𝒇𝒊𝒇 çı𝒕ı𝒓, 𝒊ç𝒊 𝒃𝒐𝒍 𝒌𝒓𝒆𝒎𝒂 𝒅𝒐𝒍𝒖, ü𝒛𝒆𝒓𝒊𝒏𝒆 𝒑𝒂𝒓𝒍𝒂𝒌 ç𝒊𝒌𝒐𝒍𝒂𝒕𝒂 𝒔𝒐𝒔𝒖… 𝑬𝒗𝒅𝒆 𝒚𝒂𝒑𝒎𝒂𝒌 ç𝒐ğ𝒖 𝒌𝒊ş𝒊𝒚𝒆 𝒛𝒐𝒓 𝒈𝒆𝒍𝒊𝒓 𝒂𝒎𝒂 𝒅𝒐ğ𝒓𝒖 𝒕𝒆𝒌𝒏𝒊𝒌𝒍𝒆 𝒑𝒂𝒔𝒕𝒂𝒏𝒆 𝒍𝒆𝒛𝒛𝒆𝒕𝒊𝒏𝒆 ç𝒐𝒌 𝒚𝒂𝒌𝒍𝒂ş𝒎𝒂𝒌 𝒎ü𝒎𝒌ü𝒏. 𝑩𝒖𝒈ü𝒏 𝒔𝒊𝒛𝒍𝒆𝒓𝒍𝒆 𝒚ı𝒍𝒍𝒂𝒓𝒅ı𝒓 𝒎𝒖𝒕𝒇𝒂ğı𝒎ı𝒛𝒅𝒂 𝒌𝒖𝒍𝒍𝒂𝒏𝒅ığı𝒎ı𝒛 𝒑𝒂𝒔𝒕𝒂𝒏𝒆 𝒖𝒔𝒖𝒍ü 𝒆𝒌𝒍𝒆𝒓 𝒕𝒂𝒓𝒊𝒇𝒊𝒏𝒊 𝒑𝒂𝒚𝒍𝒂şı𝒚𝒐𝒓𝒖𝒎. 𝑯𝒆𝒎 𝒈ö𝒓ü𝒏ü𝒎ü 𝒉𝒆𝒎 𝒕𝒂𝒅ı 𝒊𝒍𝒆 𝒎𝒊𝒔𝒂𝒇𝒊𝒓𝒍𝒆𝒓𝒊𝒏𝒊𝒛𝒊 ş𝒂şı𝒓𝒕𝒂𝒄𝒂𝒌\r\n\r\n𝑴𝒂𝒍𝒛𝒆𝒎𝒆𝒍𝒆𝒓:\r\n(12-14 𝒂𝒅𝒆𝒕 𝒊ç𝒊𝒏)𝑯𝒂𝒎𝒖𝒓 𝒊ç𝒊𝒏:\r\n1 𝒔𝒖 𝒃𝒂𝒓𝒅𝒂ğı 𝒔𝒖 (200 𝒎𝒍)\r\n100 𝒈 𝒕𝒆𝒓𝒆𝒚𝒂ğı\r\n1 𝒔𝒖 𝒃𝒂𝒓𝒅𝒂ğı 𝒖𝒏 (120-130 𝒈)\r\n3 𝒂𝒅𝒆𝒕 𝒚𝒖𝒎𝒖𝒓𝒕𝒂 (𝒐𝒅𝒂 𝒔ı𝒄𝒂𝒌𝒍ığı𝒏𝒅𝒂)\r\n1 𝒕𝒖𝒕𝒂𝒎 𝒕𝒖𝒛\r\n𝑲𝒓𝒆𝒎𝒂 𝒊ç𝒊𝒏:\r\n500 𝒎𝒍 𝒔ü𝒕\r\n3 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒖𝒏\r\n2 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒏𝒊ş𝒂𝒔𝒕𝒂\r\n4 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı ş𝒆𝒌𝒆𝒓\r\n1 𝒑𝒂𝒌𝒆𝒕 𝒗𝒂𝒏𝒊𝒍𝒊𝒏\r\n1 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒕𝒆𝒓𝒆𝒚𝒂ğı\r\nÜ𝒛𝒆𝒓𝒊 𝒊ç𝒊𝒏:\r\n100 𝒈 𝒃𝒊𝒕𝒕𝒆𝒓 𝒗𝒆𝒚𝒂 𝒔ü𝒕𝒍ü ç𝒊𝒌𝒐𝒍𝒂𝒕𝒂\r\n1 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒔ı𝒗ı 𝒚𝒂ğ 𝒗𝒆𝒚𝒂 𝒕𝒆𝒓𝒆𝒚𝒂ğı\r\n\r\n𝒀𝒂𝒑ı𝒍ışı\r\n𝑯𝒂𝒎𝒖𝒓𝒖 𝒉𝒂𝒛ı𝒓𝒍𝒂𝒚ı𝒏\r\n𝑮𝒆𝒏𝒊ş 𝒃𝒊𝒓 𝒕𝒆𝒏𝒄𝒆𝒓𝒆𝒚𝒆 𝒔𝒖, 𝒕𝒆𝒓𝒆𝒚𝒂ğı 𝒗𝒆 𝒕𝒖𝒛𝒖 𝒌𝒐𝒚𝒖𝒑 𝒌𝒂𝒚𝒏𝒂𝒕ı𝒏. 𝑲𝒂𝒚𝒏𝒂𝒎𝒂𝒚𝒂 𝒃𝒂ş𝒍𝒂𝒚ı𝒏𝒄𝒂 𝒖𝒏𝒖 𝒃𝒊𝒓 𝒔𝒆𝒇𝒆𝒓𝒅𝒆 𝒆𝒌𝒍𝒆𝒚𝒊𝒑 𝒕𝒂𝒉𝒕𝒂 𝒌𝒂şı𝒌𝒍𝒂 𝒉ı𝒛𝒍ı𝒄𝒂 𝒌𝒂𝒓ış𝒕ı𝒓ı𝒏. 𝑯𝒂𝒎𝒖𝒓 𝒕𝒆𝒏𝒄𝒆𝒓𝒆𝒚𝒆 𝒚𝒂𝒑ış𝒎𝒂𝒚ı𝒑 𝒕𝒐𝒑𝒂𝒌 𝒉𝒂𝒍𝒊𝒏𝒆 𝒈𝒆𝒍𝒆𝒏𝒆 𝒌𝒂𝒅𝒂𝒓 1-2 𝒅𝒂𝒌𝒊𝒌𝒂 𝒑𝒊ş𝒊𝒓𝒊𝒏. 𝑶𝒄𝒂𝒌𝒕𝒂𝒏 𝒂𝒍ı𝒏 𝒗𝒆 5 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏 (ç𝒐𝒌 𝒔ı𝒄𝒂𝒌 𝒐𝒍𝒎𝒂𝒎𝒂𝒍ı).\r\n𝒀𝒖𝒎𝒖𝒓𝒕𝒂𝒍𝒂𝒓ı 𝒆𝒌𝒍𝒆𝒚𝒊𝒏\r\n𝒀𝒖𝒎𝒖𝒓𝒕𝒂𝒍𝒂𝒓ı 𝒕𝒆𝒌𝒆𝒓 𝒕𝒆𝒌𝒆𝒓 𝒆𝒌𝒍𝒆𝒚𝒊𝒑 𝒉𝒆𝒓 𝒔𝒆𝒇𝒆𝒓𝒊𝒏𝒅𝒆 𝒊𝒚𝒊𝒄𝒆 çı𝒓𝒑ı𝒏. 𝑯𝒂𝒎𝒖𝒓 𝒑𝒂𝒓𝒍𝒂𝒌 𝒗𝒆 𝒂𝒌ış𝒌𝒂𝒏 𝒂𝒎𝒂 ş𝒆𝒌𝒊𝒍 𝒂𝒍𝒂𝒄𝒂𝒌 𝒌ı𝒗𝒂𝒎𝒂 𝒈𝒆𝒍𝒔𝒊𝒏. (𝑯𝒂𝒎𝒖𝒓𝒖𝒏 𝒌ı𝒗𝒂𝒎ı ç𝒐𝒌 ö𝒏𝒆𝒎𝒍𝒊; 𝒇𝒂𝒛𝒍𝒂 𝒚𝒖𝒎𝒖𝒓𝒕𝒂 𝒆𝒌𝒍𝒆𝒎𝒆𝒚𝒊𝒏.)\r\nŞ𝒆𝒌𝒊𝒍𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏 𝒗𝒆 𝒑𝒊ş𝒊𝒓𝒊𝒏\r\n𝑭ı𝒓ı𝒏ı 200 𝒅𝒆𝒓𝒆𝒄𝒆𝒚𝒆 ı𝒔ı𝒕ı𝒏. 𝒀𝒂ğ𝒍ı 𝒌𝒂ğı𝒕 𝒔𝒆𝒓𝒊𝒍𝒊 𝒕𝒆𝒑𝒔𝒊𝒚𝒆 𝒉𝒂𝒎𝒖𝒓𝒖 𝒔ı𝒌𝒎𝒂 𝒕𝒐𝒓𝒃𝒂𝒔ı 𝒗𝒆𝒚𝒂 𝒊𝒌𝒊 𝒌𝒂şı𝒌 𝒚𝒂𝒓𝒅ı𝒎ı𝒚𝒍𝒂 𝒄𝒆𝒗𝒊𝒛 𝒃ü𝒚ü𝒌𝒍üğü𝒏𝒅𝒆 𝒚𝒖𝒗𝒂𝒓𝒍𝒂𝒌𝒍𝒂𝒓 𝒉𝒂𝒍𝒊𝒏𝒆 𝒈𝒆𝒕𝒊𝒓𝒊𝒏. Ü𝒛𝒆𝒓𝒍𝒆𝒓𝒊𝒏𝒆 𝒃𝒊𝒓𝒂𝒛 𝒔𝒖 𝒔𝒆𝒓𝒑𝒊𝒏.\r\nÖ𝒏𝒄𝒆 200 𝒅𝒆𝒓𝒆𝒄𝒆𝒅𝒆 10 𝒅𝒂𝒌𝒊𝒌𝒂, 𝒔𝒐𝒏𝒓𝒂 180 𝒅𝒆𝒓𝒆𝒄𝒆𝒚𝒆 𝒅üşü𝒓ü𝒑 20-25 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒂𝒉𝒂 𝒑𝒊ş𝒊𝒓𝒊𝒏. 𝑭ı𝒓ı𝒏 𝒌𝒂𝒑𝒂ğı𝒏ı 𝒂ç𝒎𝒂𝒚ı𝒏. 𝑷𝒊ş𝒆𝒏 𝒆𝒌𝒍𝒆𝒓𝒊 𝒇ı𝒓ı𝒏𝒅𝒂 5 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒂𝒉𝒂 𝒃𝒆𝒌𝒍𝒆𝒕𝒊𝒑 çı𝒌𝒂𝒓ı𝒏.\r\n𝑲𝒓𝒆𝒎𝒂𝒚ı 𝒚𝒂𝒑ı𝒏\r\n𝑺ü𝒕, 𝒖𝒏, 𝒏𝒊ş𝒂𝒔𝒕𝒂, ş𝒆𝒌𝒆𝒓 𝒗𝒆 𝒗𝒂𝒏𝒊𝒍𝒊𝒏𝒊 𝒕𝒆𝒏𝒄𝒆𝒓𝒆𝒅𝒆 𝒌𝒂𝒓ış𝒕ı𝒓ı𝒑 𝒐𝒓𝒕𝒂 𝒂𝒕𝒆ş𝒕𝒆 𝒔ü𝒓𝒆𝒌𝒍𝒊 𝒌𝒂𝒓ış𝒕ı𝒓𝒂𝒓𝒂𝒌 𝒑𝒊ş𝒊𝒓𝒊𝒏. 𝑲𝒐𝒚𝒖𝒍𝒂şı𝒏𝒄𝒂 𝒕𝒆𝒓𝒆𝒚𝒂ğı𝒏ı 𝒆𝒌𝒍𝒆𝒚𝒊𝒑 𝒌𝒂𝒓ış𝒕ı𝒓ı𝒏. 𝑺𝒐ğ𝒖𝒎𝒂𝒚𝒂 𝒃ı𝒓𝒂𝒌ı𝒏 (ü𝒛𝒆𝒓𝒊𝒏𝒊 𝒔𝒕𝒓𝒆ç 𝒇𝒊𝒍𝒎𝒍𝒆 𝒌𝒂𝒑𝒂𝒕ı𝒓𝒔𝒂𝒏ı𝒛 𝒌𝒂𝒃𝒖𝒌 𝒃𝒂ğ𝒎𝒂𝒛).\r\n𝑫𝒐𝒍𝒅𝒖𝒓𝒖𝒏 𝒗𝒆 𝒔𝒐𝒔𝒍𝒂𝒚ı𝒏\r\n𝑺𝒐ğ𝒖𝒚𝒂𝒏 𝒆𝒌𝒍𝒆𝒓𝒊𝒏 𝒂𝒍𝒕ı𝒏ı 𝒗𝒆𝒚𝒂 𝒚𝒂𝒏ı𝒏ı 𝒃ıç𝒂𝒌𝒍𝒂 𝒅𝒆𝒍𝒊𝒑 𝒌𝒓𝒆𝒎𝒂𝒚ı 𝒔ı𝒌ı𝒏.\r\nÇ𝒊𝒌𝒐𝒍𝒂𝒕𝒂𝒚ı 𝒃𝒆𝒏𝒎𝒂𝒓𝒊 𝒖𝒔𝒖𝒍ü 𝒆𝒓𝒊𝒕𝒊𝒑 𝒔ı𝒗ı 𝒚𝒂ğ 𝒆𝒌𝒍𝒆𝒚𝒊𝒏. 𝑬𝒌𝒍𝒆𝒓𝒊𝒏 ü𝒛𝒆𝒓𝒊𝒏𝒆 𝒈𝒆𝒛𝒅𝒊𝒓𝒊𝒏 𝒗𝒆𝒚𝒂 𝒃𝒂𝒕ı𝒓ı𝒏. 𝑩𝒖𝒛𝒅𝒐𝒍𝒂𝒃ı𝒏𝒅𝒂 30 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏.\r\n𝑷ü𝒇 𝑵𝒐𝒌𝒕𝒂𝒍𝒂𝒓ı\r\n𝑯𝒂𝒎𝒖𝒓𝒖𝒏 𝒌ı𝒗𝒂𝒎ı ç𝒐𝒌 𝒌𝒓𝒊𝒕𝒊𝒌. Ç𝒐𝒌 𝒂𝒌ış𝒌𝒂𝒏 𝒐𝒍𝒖𝒓𝒔𝒂 ş𝒊ş𝒎𝒆𝒛, ç𝒐𝒌 𝒔𝒆𝒓𝒕 𝒐𝒍𝒖𝒓𝒔𝒂 𝒊ç𝒊 𝒃𝒐ş 𝒌𝒂𝒍ı𝒓.\r\n𝑭ı𝒓ı𝒏 𝒌𝒂𝒑𝒂ğı𝒏ı 𝒊𝒍𝒌 25-30 𝒅𝒂𝒌𝒊𝒌𝒂 𝒂ç𝒎𝒂𝒚ı𝒏, 𝒚𝒐𝒌𝒔𝒂 𝒔ö𝒏𝒆𝒓.\r\n𝑲𝒓𝒆𝒎𝒂𝒚ı 𝒕𝒂𝒎𝒂𝒎𝒆𝒏 𝒔𝒐ğ𝒖𝒕𝒖𝒑 𝒅𝒐𝒍𝒅𝒖𝒓𝒖𝒏, 𝒂𝒌𝒔𝒊 𝒉𝒂𝒍𝒅𝒆 𝒉𝒂𝒎𝒖𝒓 ı𝒔𝒍𝒂𝒏ı𝒓.\r\n𝑫𝒂𝒉𝒂 𝒑𝒂𝒔𝒕𝒂𝒏𝒆 𝒈𝒊𝒃𝒊 𝒈ö𝒓ü𝒏𝒎𝒆𝒔𝒊 𝒊ç𝒊𝒏 ü𝒛𝒆𝒓𝒊𝒏𝒆 𝒇ı𝒔𝒕ı𝒌 𝒗𝒆𝒚𝒂 𝒉𝒊𝒏𝒅𝒊𝒔𝒕𝒂𝒏 𝒄𝒆𝒗𝒊𝒛𝒊 𝒅𝒆 𝒔𝒆𝒓𝒑𝒆𝒃𝒊𝒍𝒊𝒓𝒔𝒊𝒏𝒊𝒛.', 'uploads/blogs/6ae726cbdefc42.69142302.jpg', 1, '2026-11-01 11:45:43'),
(7, 5, 1, 'Boyoz Tarifi', 'Boyoz-Tarifi', '', 'İ𝒛𝒎𝒊𝒓’𝒊𝒏 𝑴𝒆ş𝒉𝒖𝒓 𝑩𝒐𝒚𝒐𝒛𝒖: 𝑲𝒂𝒕 𝑲𝒂𝒕, Çı𝒕ı𝒓 𝒗𝒆 𝑬𝒇𝒔𝒂𝒏𝒆 𝑳𝒆𝒛𝒛𝒆𝒕\r\n\r\nİ𝒛𝒎𝒊𝒓 𝒅𝒆𝒏𝒊𝒏𝒄𝒆 𝒂𝒌𝒍ı𝒏𝒂 𝒊𝒍𝒌 𝒈𝒆𝒍𝒆𝒏 𝒍𝒆𝒛𝒛𝒆𝒕𝒍𝒆𝒓𝒅𝒆𝒏 𝒃𝒊𝒓𝒊 𝒃𝒐𝒚𝒐𝒛𝒅𝒖𝒓. 𝑫ışı çı𝒕ı𝒓, 𝒊ç𝒊 𝒌𝒂𝒕 𝒌𝒂𝒕, 𝒎𝒂𝒚𝒂𝒔ı𝒛 𝒗𝒆 𝒃𝒐𝒍 𝒚𝒂ğ𝒍ı 𝒃𝒖 ö𝒛𝒆𝒍 𝒉𝒂𝒎𝒖𝒓 𝒊ş𝒊, 𝒔𝒂𝒃𝒂𝒉 𝒌𝒂𝒉𝒗𝒂𝒍𝒕ı𝒍𝒂𝒓ı𝒏ı𝒏 𝒗𝒂𝒛𝒈𝒆ç𝒊𝒍𝒎𝒆𝒛𝒊𝒅𝒊𝒓. 𝑮𝒆𝒏𝒆𝒍𝒍𝒊𝒌𝒍𝒆 𝒉𝒂ş𝒍𝒂𝒏𝒎ış 𝒚𝒖𝒎𝒖𝒓𝒕𝒂 𝒗𝒆 𝒅𝒆𝒎𝒍𝒊 ç𝒂𝒚𝒍𝒂 𝒚𝒆𝒏𝒊𝒓. 𝑩𝒖𝒈ü𝒏 𝒔𝒊𝒛𝒆 𝒆𝒗𝒅𝒆 𝒑𝒂𝒔𝒕𝒂𝒏𝒆 𝒍𝒆𝒛𝒛𝒆𝒕𝒊𝒏𝒅𝒆 𝒃𝒐𝒚𝒐𝒛 𝒏𝒂𝒔ı𝒍 𝒚𝒂𝒑ı𝒍ı𝒓, 𝒑ü𝒇 𝒏𝒐𝒌𝒕𝒂𝒍𝒂𝒓ı𝒚𝒍𝒂 𝒃𝒊𝒓𝒍𝒊𝒌𝒕𝒆 𝒂𝒏𝒍𝒂𝒕ı𝒚𝒐𝒓𝒖𝒎.\r\n\r\n𝑴𝒂𝒍𝒛𝒆𝒎𝒆𝒍𝒆𝒓:\r\n(8-10 𝒂𝒅𝒆𝒕 𝒊ç𝒊𝒏)𝑯𝒂𝒎𝒖𝒓 𝒊ç𝒊𝒏:\r\n4 𝒔𝒖 𝒃𝒂𝒓𝒅𝒂ğı 𝒖𝒏\r\n1 𝒕𝒂𝒕𝒍ı 𝒌𝒂şığı 𝒕𝒖𝒛\r\n1 𝒕𝒂𝒕𝒍ı 𝒌𝒂şığı ş𝒆𝒌𝒆𝒓 (𝒊𝒔𝒕𝒆ğ𝒆 𝒃𝒂ğ𝒍ı)\r\n1 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒔𝒊𝒓𝒌𝒆 (𝒈𝒆𝒗𝒓𝒆𝒌𝒍𝒊𝒌 𝒊ç𝒊𝒏)\r\n1 – 1,5 𝒔𝒖 𝒃𝒂𝒓𝒅𝒂ğı ı𝒍ı𝒌 𝒔𝒖 (𝒌𝒐𝒏𝒕𝒓𝒐𝒍𝒍ü 𝒆𝒌𝒍𝒆𝒚𝒊𝒏)\r\n2 𝒚𝒆𝒎𝒆𝒌 𝒌𝒂şığı 𝒔ı𝒗ı 𝒚𝒂ğ\r\n𝑨𝒓𝒂𝒍𝒂𝒓ı𝒏𝒂 𝒔ü𝒓𝒎𝒆𝒌 𝒊ç𝒊𝒏:\r\n150 𝒈 𝒕𝒆𝒓𝒆𝒚𝒂ğı (𝒐𝒅𝒂 𝒔ı𝒄𝒂𝒌𝒍ığı𝒏𝒅𝒂 𝒚𝒖𝒎𝒖ş𝒂𝒌)\r\n𝒀𝒂𝒓ı𝒎 ç𝒂𝒚 𝒃𝒂𝒓𝒅𝒂ğı 𝒔ı𝒗ı 𝒚𝒂ğ\r\nÜ𝒛𝒆𝒓𝒊 𝒊ç𝒊𝒏:\r\nÇ𝒐𝒌 𝒂𝒛 𝒔ı𝒗ı 𝒚𝒂ğ 𝒗𝒆𝒚𝒂 𝒚𝒖𝒎𝒖𝒓𝒕𝒂 𝒔𝒂𝒓ı𝒔ı (𝒊𝒔𝒕𝒆ğ𝒆 𝒃𝒂ğ𝒍ı)\r\n\r\n𝒀𝒂𝒑ı𝒍ışı\r\n𝑯𝒂𝒎𝒖𝒓𝒖 𝒚𝒐ğ𝒖𝒓𝒖𝒏\r\n𝑼𝒏𝒖 𝒈𝒆𝒏𝒊ş 𝒃𝒊𝒓 𝒌𝒂𝒃𝒂 𝒂𝒍ı𝒏. 𝑶𝒓𝒕𝒂𝒔ı𝒏𝒂 𝒕𝒖𝒛, ş𝒆𝒌𝒆𝒓, 𝒔𝒊𝒓𝒌𝒆 𝒗𝒆 𝒔ı𝒗ı 𝒚𝒂ğı 𝒆𝒌𝒍𝒆𝒚𝒊𝒏. 𝑰𝒍ı𝒌 𝒔𝒖𝒚𝒖 𝒂𝒛𝒂𝒓 𝒂𝒛𝒂𝒓 𝒊𝒍𝒂𝒗𝒆 𝒆𝒅𝒆𝒓𝒆𝒌 𝒚𝒖𝒎𝒖ş𝒂𝒌, 𝒆𝒍𝒆 𝒚𝒂𝒑ış𝒎𝒂𝒚𝒂𝒏 𝒃𝒊𝒓 𝒉𝒂𝒎𝒖𝒓 𝒚𝒐ğ𝒖𝒓𝒖𝒏. 𝑯𝒂𝒎𝒖𝒓𝒖 𝒕𝒐𝒑𝒂𝒓𝒍𝒂𝒚ı𝒑 ü𝒛𝒆𝒓𝒊𝒏𝒊 ö𝒓𝒕ü𝒏 𝒗𝒆 30-45 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏.\r\n𝑩𝒆𝒛𝒆𝒍𝒆𝒓𝒆 𝒂𝒚ı𝒓ı𝒏\r\n𝑫𝒊𝒏𝒍𝒆𝒏𝒆𝒏 𝒉𝒂𝒎𝒖𝒓𝒖 8-10 𝒆ş𝒊𝒕 𝒃𝒆𝒛𝒆𝒚𝒆 𝒃ö𝒍ü𝒏. 𝑩𝒆𝒛𝒆𝒍𝒆𝒓𝒊 𝒚𝒖𝒗𝒂𝒓𝒍𝒂𝒚ı𝒑 ü𝒛𝒆𝒓𝒍𝒆𝒓𝒊𝒏𝒊 ö𝒓𝒕ü𝒏 𝒗𝒆 30 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒂𝒉𝒂 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏.\r\n𝑨çı𝒏 𝒗𝒆 𝒚𝒂ğ𝒍𝒂𝒚ı𝒏\r\n𝑯𝒆𝒓 𝒃𝒆𝒛𝒆𝒚𝒊 𝒕𝒆𝒛𝒈â𝒉𝒕𝒂 𝒆𝒍𝒊𝒏𝒊𝒛𝒍𝒆 𝒗𝒆𝒚𝒂 𝒎𝒆𝒓𝒅𝒂𝒏𝒆 𝒊𝒍𝒆 𝒎ü𝒎𝒌ü𝒏 𝒐𝒍𝒅𝒖ğ𝒖𝒏𝒄𝒂 𝒊𝒏𝒄𝒆 𝒂çı𝒏 (𝒏𝒆𝒓𝒆𝒅𝒆𝒚𝒔𝒆 ş𝒆𝒇𝒇𝒂𝒇 𝒐𝒍𝒂𝒄𝒂𝒌 𝒌𝒂𝒅𝒂𝒓). Ü𝒛𝒆𝒓𝒊𝒏𝒆 𝒕𝒆𝒓𝒆𝒚𝒂ğı + 𝒔ı𝒗ı 𝒚𝒂ğ 𝒌𝒂𝒓ışı𝒎ı𝒏𝒅𝒂𝒏 𝒔ü𝒓ü𝒏. 𝑯𝒂𝒎𝒖𝒓𝒖 𝒓𝒖𝒍𝒐 ş𝒆𝒌𝒍𝒊𝒏𝒅𝒆 𝒔𝒂𝒓ı𝒏, 𝒔𝒐𝒏𝒓𝒂 𝒌𝒆𝒏𝒅𝒊 𝒆𝒕𝒓𝒂𝒇ı𝒏𝒅𝒂 𝒅𝒐𝒍𝒂𝒚𝒂𝒓𝒂𝒌 𝒚𝒖𝒗𝒂𝒓𝒍𝒂𝒌 𝒃𝒊𝒓 𝒕𝒐𝒑 𝒉𝒂𝒍𝒊𝒏𝒆 𝒈𝒆𝒕𝒊𝒓𝒊𝒏. 𝑩𝒖 𝒊ş𝒍𝒆𝒎𝒊 𝒕ü𝒎 𝒃𝒆𝒛𝒆𝒍𝒆𝒓 𝒊ç𝒊𝒏 𝒕𝒆𝒌𝒓𝒂𝒓𝒍𝒂𝒚ı𝒏.\r\n𝑺𝒐𝒏 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒎𝒆\r\nŞ𝒆𝒌𝒊𝒍 𝒗𝒆𝒓𝒅𝒊ğ𝒊𝒏𝒊𝒛 𝒃𝒐𝒚𝒐𝒛𝒍𝒂𝒓ı 𝒕𝒆𝒑𝒔𝒊𝒚𝒆 𝒅𝒊𝒛𝒊𝒏, ü𝒛𝒆𝒓𝒍𝒆𝒓𝒊𝒏𝒊 ö𝒓𝒕ü𝒏 𝒗𝒆 𝒆𝒏 𝒂𝒛 30-45 𝒅𝒂𝒌𝒊𝒌𝒂 (𝒎ü𝒎𝒌ü𝒏𝒔𝒆 1 𝒔𝒂𝒂𝒕) 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒏. 𝑩𝒖 𝒔ü𝒓𝒆 𝒌𝒂𝒕𝒍𝒂𝒓ı𝒏 𝒐𝒍𝒖ş𝒎𝒂𝒔ı 𝒊ç𝒊𝒏 ç𝒐𝒌 ö𝒏𝒆𝒎𝒍𝒊.\r\n𝑷𝒊ş𝒊𝒓𝒊𝒏\r\n𝑭ı𝒓ı𝒏ı 200 𝒅𝒆𝒓𝒆𝒄𝒆𝒚𝒆 ı𝒔ı𝒕ı𝒏. 𝑩𝒐𝒚𝒐𝒛𝒍𝒂𝒓ı𝒏 ü𝒛𝒆𝒓𝒊𝒏𝒆 ç𝒐𝒌 𝒂𝒛 𝒚𝒂ğ 𝒔ü𝒓ü𝒏. Ö𝒏𝒄𝒆𝒅𝒆𝒏 ı𝒔ı𝒕ı𝒍𝒎ış 𝒇ı𝒓ı𝒏𝒅𝒂 25-30 𝒅𝒂𝒌𝒊𝒌𝒂, ü𝒛𝒆𝒓𝒍𝒆𝒓𝒊 𝒂𝒍𝒕ı𝒏 𝒓𝒆𝒏𝒈𝒊 𝒐𝒍𝒂𝒏𝒂 𝒌𝒂𝒅𝒂𝒓 𝒑𝒊ş𝒊𝒓𝒊𝒏.\r\n𝑷ü𝒇 𝑵𝒐𝒌𝒕𝒂𝒍𝒂𝒓ı\r\n𝑯𝒂𝒎𝒖𝒓𝒖 𝒏𝒆 𝒌𝒂𝒅𝒂𝒓 𝒊𝒏𝒄𝒆 𝒂ç𝒂𝒓𝒔𝒂𝒏ı𝒛 𝒌𝒂𝒕𝒍𝒂𝒓 𝒐 𝒌𝒂𝒅𝒂𝒓 𝒈ü𝒛𝒆𝒍 çı𝒌𝒂𝒓.\r\n𝑫𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒎𝒆 𝒔ü𝒓𝒆𝒍𝒆𝒓𝒊𝒏𝒊 𝒂𝒕𝒍𝒂𝒎𝒂𝒚ı𝒏, 𝒂𝒌𝒔𝒊 𝒉𝒂𝒍𝒅𝒆 𝒉𝒂𝒎𝒖𝒓 𝒔𝒆𝒓𝒕 𝒌𝒂𝒍ı𝒓.\r\n𝑻𝒆𝒓𝒆𝒚𝒂ğı 𝒚𝒆𝒓𝒊𝒏𝒆 𝒔𝒂𝒅𝒆𝒄𝒆 𝒔ı𝒗ı 𝒚𝒂ğ 𝒅𝒂 𝒌𝒖𝒍𝒍𝒂𝒏𝒂𝒃𝒊𝒍𝒊𝒓𝒔𝒊𝒏𝒊𝒛 𝒂𝒎𝒂 𝒕𝒆𝒓𝒆𝒚𝒂ğ𝒍ı 𝒐𝒍𝒂𝒏ı 𝒅𝒂𝒉𝒂 𝒍𝒆𝒛𝒛𝒆𝒕𝒍𝒊 𝒐𝒍𝒖𝒓.\r\n𝑭ı𝒓ı𝒏𝒅𝒂𝒏 çı𝒌𝒕ı𝒌𝒕𝒂𝒏 𝒔𝒐𝒏𝒓𝒂 5-10 𝒅𝒂𝒌𝒊𝒌𝒂 𝒅𝒊𝒏𝒍𝒆𝒏𝒅𝒊𝒓𝒊𝒑 𝒔ı𝒄𝒂𝒌 𝒔ı𝒄𝒂𝒌 𝒔𝒆𝒓𝒗𝒊𝒔 𝒆𝒅𝒊𝒏.\r\n𝑺𝒆𝒓𝒗𝒊𝒔 Ö𝒏𝒆𝒓𝒊𝒔𝒊\r\n\r\n𝑲𝒍𝒂𝒔𝒊𝒌 İ𝒛𝒎𝒊𝒓 𝒖𝒔𝒖𝒍ü: 𝑯𝒂ş𝒍𝒂𝒏𝒎ış 𝒚𝒖𝒎𝒖𝒓𝒕𝒂 (ü𝒛𝒆𝒓𝒊𝒏𝒆 𝒌𝒂𝒓𝒂𝒃𝒊𝒃𝒆𝒓), 𝒛𝒆𝒚𝒕𝒊𝒏, 𝒑𝒆𝒚𝒏𝒊𝒓 𝒗𝒆 𝒅𝒆𝒎𝒍𝒊 ç𝒂𝒚 𝒊𝒍𝒆 𝒔𝒆𝒓𝒗𝒊𝒔 𝒆𝒅𝒊𝒏.\r\n\r\nİ𝒔𝒕𝒆𝒓𝒔𝒆𝒏𝒊𝒛 𝒊ç𝒊𝒏𝒆 𝒍𝒐𝒓 𝒑𝒆𝒚𝒏𝒊𝒓𝒊 𝒗𝒆𝒚𝒂 ı𝒔𝒑𝒂𝒏𝒂𝒌 𝒌𝒐𝒚𝒂𝒓𝒂𝒌 𝒅𝒐𝒍𝒈𝒖𝒍𝒖 𝒅𝒂 𝒚𝒂𝒑𝒂𝒃𝒊𝒍𝒊𝒓𝒔𝒊𝒏𝒊𝒛.', 'uploads/blogs/6ae7288ca64778.79359533.jpg', 1, '2026-11-01 11:54:52'),
(8, 5, 1, 'Bomba Tarifi', 'Bomba-Tarifi', '', 'İzmir\'in meşhur Bomba tatlısı Tarifi.\r\n\r\nHazırlama süresi: 20 dakika\r\nPişirme süresi: 7-9 dakika\r\nPorsiyon: 10-12 adet\r\nMalzemeler\r\n\r\nHamuru için:\r\n- 1 çay bardağı sıvı yağ\r\n- 1 çay bardağı ılık su\r\n- 1 yemek kaşığı şeker\r\n- 1 paket vanilin\r\n- 2 su bardağı un (kontrollü ekleyin)\r\n\r\nİç dolgusu için:\r\n\r\n- 200 gram sürülebilir çikolata veya kakaolu fındık kreması\r\nYapılışı\r\n1. Çikolata kremasını küçük parçalar halinde yağlı kâğıt üzerine koyun.\r\n2. Dondurucuda yaklaşık 1 saat bekletin.\r\n3. Sıvı yağ, ılık su, şeker ve vanilini karıştırın.\r\n4. Unu yavaş yavaş ekleyerek yumuşak, ele yapışmayan bir hamur hazırlayın.\r\n5. Hamuru 15 dakika dinlendirin.\r\n6. Hamurdan küçük bezeler koparıp çok ince açın.\r\n7. Ortasına dondurulmuş çikolatayı yerleştirin.\r\n8. Kenarlarını birleştirerek tamamen kapatın.\r\n9. Yağlı kâğıt serilmiş tepsiye birleşim yeri alta gelecek şekilde dizin.\r\n10. Önceden ısıtılmış 220 derece fırında yaklaşık 7-9 dakika pişirin.\r\n\r\n\r\nPüf noktaları:\r\n- Hamuru mümkün olduğunca ince aç.\r\n- Çikolata dolgusunu önceden dondur.\r\n- Fazla pişirme; dışının çok kızarmaması gerekir.\r\n- Fırından çıktığında biraz dinlendir.', 'uploads/blogs/6aee65dd482672.07869168.png', 1, '2026-11-06 23:42:21'),
(9, 3, 1, 'Workshop Hakkında', 'Workshop-Hakkinda', '', 'Workshop\'unuz için harika bir mekan arıyorsanız Doğru yerdesiniz!\r\n\r\n\r\nMila Pastanesi, Bayraklı Osman Gazi Mahallesi\'nde;\r\n\r\nPasta atölyeleri, Çocuk etkinlikleriniz ve butik eğitimleriniz için kapılarını açıyor.\r\n\r\nKeyifli ve samimi ortamımızda etkinliklerinize ev sahipliği yapıyoruz.\r\n\r\n\r\nSİZ KONUYA ODAKLANIN GERİZİ BİZDE!', 'uploads/blogs/6b023b711b2688.77116317.png', 1, '2026-11-22 00:46:41'),
(10, NULL, 1, 'aaaaaaaaaaaaaaaaaa', 'aaaaaaaaaaaaaaaaaa', '', '<p><img src=\"/uploads/blogs/6b0d31ad3b1579.77573291.jpg\"></p><p>aaaaaaaaaaaaaaaa</p><p><br></p><p><br></p><p><br></p><p><br></p><p>aaaaaaaaa</p>', '', 1, '2026-11-30 08:19:39'),
(11, NULL, 1, 'yazı1', 'yazi1', '', '<p>nüfusun %95’i Müslüman zorunlu din dersi diye birşey yok dinimiz gereği bu ders verilir,verilecektir.Ekstra olarak si*tirme laikliğini sürekli bahsettiğiniz Avrupa’da,Amerika’da seçimlerden sonra İncil’in üzerine yeminler edilir günümüzde sembolik veya sınırlı yetki ile Krallık,Prenslik,Düklük ile yönetilen onlarca Avrupa ülkesi var iken şuanda eğitim gördüğün ülke İngiliz milletler toopluluğunda Birleşik Krallık Kralını tanıyan monarşik yapıyla yönetilirken sen ne anlatıyorsun avel laikmiş şu mübarek ramazanda sövdürtme kendine</p>', '', 1, '2026-12-02 23:28:10'),
(12, NULL, 1, 'Burası Laik bir ülke değildir', 'burasi-laik-bir-ulke-degildir', '', '<p>Burasi laik Türkiye devleti degil. Burasi %80\'i Müslüman olan Osmanlı Devletinin devami islam devleti.</p>', '', 1, '2026-12-02 23:28:59');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `sort_order`) VALUES
(1, 'Kahve Kültürü', 'kahve-kulturu', 1),
(2, 'Tatlı Rehberi', 'tatli-rehberi', 2),
(3, 'Mila\'dan Haberler', 'miladan-haberler', 3),
(4, 'Genel', 'Genel', 0),
(5, 'Tarifler', 'Tarifler', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `business_hours`
--

CREATE TABLE `business_hours` (
  `id` int(11) NOT NULL,
  `day_name` varchar(80) NOT NULL,
  `open_time` time DEFAULT NULL,
  `close_time` time DEFAULT NULL,
  `is_closed` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `business_hours`
--

INSERT INTO `business_hours` (`id`, `day_name`, `open_time`, `close_time`, `is_closed`, `sort_order`) VALUES
(8, 'Pazartesi', '06:00:00', '00:00:00', 0, 0),
(9, 'Salı', '06:00:00', '00:00:00', 0, 2),
(10, 'Çarşamba', '06:00:00', '00:00:00', 0, 3),
(11, 'Perşembe', '06:00:00', '00:00:00', 0, 4),
(12, 'Cuma', '06:00:00', '00:00:00', 0, 5),
(13, 'Cumartesi', '06:00:00', '00:00:00', 0, 6),
(14, 'Pazar', '06:00:00', '00:00:00', 0, 7);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `career_positions`
--

CREATE TABLE `career_positions` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `apply_url` varchar(500) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `career_positions`
--

INSERT INTO `career_positions` (`id`, `title`, `description`, `requirements`, `apply_url`, `active`, `sort_order`, `created_at`) VALUES
(12, 'Garson', 'Mila Cafe & Patisserie\'de çalışmak ister misin dış mekanımızın garsonu olmak isterseniz. Başvurunuzu bekliyoruz.', '', 'https://docs.google.com/forms/d/e/1FAIpQLSfEMqHOBle1fDPYRyU_B5MLHS7e60i7IWQS9BDB1u0G75J8kg/viewform?usp=dialog', 1, 0, '2026-12-02 22:25:29');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(180) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `image`, `sort_order`) VALUES
(1, NULL, 'Sıcak İçecekler', 'sicak-icecekler', 'uploads/categories/6aee112fb7b4b7.29195905.jpg', 1),
(2, NULL, 'Soğuk İçecekler', 'soguk-icecekler', 'uploads/categories/6aee113f846418.77710576.jpg', 2),
(3, NULL, 'Sütlü Tatlılar', 'sutlu-tatlilar', 'uploads/categories/6aee11577fb4f1.29475476.jpg', 3),
(4, NULL, 'Yiyecekler', 'yiyecekler', 'uploads/categories/6aee115eb12925.47909187.jpg', 4),
(5, NULL, 'Pastalar', 'pastalar', 'uploads/categories/6aee11656429b2.43337079.jpg', 5),
(9, NULL, 'Şerbetli Tatlılar', 'serbetli-tatlilar', 'uploads/categories/6b0234587e4162.78744877.png', 6),
(10, NULL, 'Yılbaşı Ürünleri', 'yilbasi-urunleri', 'uploads/categories/6b02397e6d2bb0.16909272.png', 7),
(11, NULL, 'Ramazan Bayramı', 'ramazan-bayrami', 'uploads/categories/6b024803baf208.65116882.png', 7);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_items`
--

CREATE TABLE `contact_items` (
  `id` int(11) NOT NULL,
  `type` enum('phone','email','address','other') NOT NULL,
  `label` varchar(120) DEFAULT NULL,
  `value` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `contact_items`
--

INSERT INTO `contact_items` (`id`, `type`, `label`, `value`, `sort_order`) VALUES
(4, 'phone', 'Telefon', '(0232) 341 41 46', 0),
(8, 'address', 'Adres', 'Osmangazi Mah., 617. Sok., No: 1/A (Erva Hanım Apartmanı), Bayraklı, İzmir', 4),
(9, 'email', '', 'iletisim@milacafe.com.tr', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(180) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `content_translations`
--

CREATE TABLE `content_translations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entity_type` varchar(60) NOT NULL,
  `entity_id` bigint(20) NOT NULL,
  `field_name` varchar(100) NOT NULL,
  `lang` char(2) NOT NULL,
  `field_value` longtext NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `content_translations`
--

INSERT INTO `content_translations` (`id`, `entity_type`, `entity_id`, `field_name`, `lang`, `field_value`, `updated_at`) VALUES
(1, 'settings', 0, 'site_name', 'en', '', '2026-11-04 17:47:28'),
(2, 'settings', 0, 'tagline', 'en', '', '2026-11-02 21:48:51'),
(3, 'settings', 0, 'description', 'en', '', '2026-11-02 21:48:51'),
(4, 'settings', 0, 'about_text', 'en', '', '2026-11-02 21:48:51'),
(5, 'settings', 0, 'address', 'en', '', '2026-11-02 21:48:51'),
(6, 'settings', 0, 'header_cta1_text', 'en', '', '2026-11-02 21:48:51'),
(7, 'settings', 0, 'header_cta2_text', 'en', '', '2026-11-02 21:48:51'),
(8, 'settings', 0, 'header_store_text', 'en', '', '2026-11-02 21:48:51'),
(9, 'settings', 0, 'footer_col1_title', 'en', '', '2026-11-02 21:48:51'),
(10, 'settings', 0, 'footer_col2_title', 'en', '', '2026-11-02 21:48:51'),
(11, 'settings', 0, 'footer_col3_title', 'en', '', '2026-11-02 21:48:51'),
(12, 'settings', 0, 'footer_col4_title', 'en', '', '2026-11-02 21:48:51'),
(13, 'settings', 0, 'footer_copy', 'en', '', '2026-11-02 21:48:51'),
(14, 'settings', 0, 'career_title', 'en', '', '2026-11-02 21:48:51'),
(15, 'settings', 0, 'career_subtitle', 'en', '', '2026-11-02 21:48:51'),
(16, 'settings', 0, 'career_intro', 'en', '', '2026-11-02 21:48:51'),
(17, 'settings', 0, 'career_how_title', 'en', '', '2026-11-02 21:48:51'),
(18, 'settings', 0, 'career_how_text', 'en', '', '2026-11-02 21:48:51'),
(19, 'sliders', 7, 'eyebrow', 'en', '', '2026-11-04 14:34:19'),
(20, 'sliders', 7, 'title', 'en', '', '2026-11-19 08:58:40'),
(21, 'sliders', 7, 'description', 'en', '', '2026-11-04 14:34:19'),
(22, 'sliders', 7, 'button_text', 'en', '', '2026-11-04 14:34:19'),
(27, 'sliders', 9, 'eyebrow', 'en', '', '2026-11-04 14:34:43'),
(28, 'sliders', 9, 'title', 'en', '', '2026-11-22 00:49:03'),
(29, 'sliders', 9, 'description', 'en', '', '2026-11-04 14:34:43'),
(30, 'sliders', 9, 'button_text', 'en', '', '2026-11-04 14:34:43'),
(31, 'sliders', 10, 'eyebrow', 'en', '', '2026-11-04 14:34:49'),
(32, 'sliders', 10, 'title', 'en', '', '2026-11-22 00:49:10'),
(33, 'sliders', 10, 'description', 'en', '', '2026-11-04 14:34:49'),
(34, 'sliders', 10, 'button_text', 'en', '', '2026-11-04 14:34:49'),
(35, 'sliders', 11, 'eyebrow', 'en', '', '2026-11-04 14:34:55'),
(36, 'sliders', 11, 'title', 'en', '', '2026-11-22 00:49:17'),
(37, 'sliders', 11, 'description', 'en', '', '2026-11-04 14:34:55'),
(38, 'sliders', 11, 'button_text', 'en', '', '2026-11-04 14:34:55'),
(39, 'sliders', 12, 'eyebrow', 'en', '', '2026-11-04 14:35:15'),
(40, 'sliders', 12, 'title', 'en', '', '2026-11-22 00:49:23'),
(41, 'sliders', 12, 'description', 'en', '', '2026-11-04 14:35:15'),
(42, 'sliders', 12, 'button_text', 'en', '', '2026-11-04 14:35:15'),
(43, 'sliders', 8, 'eyebrow', 'en', '', '2026-11-04 14:35:40'),
(44, 'sliders', 8, 'title', 'en', 'A sweet break for your coffee enjoyment.', '2026-11-11 17:16:02'),
(45, 'sliders', 8, 'description', 'en', '', '2026-11-04 14:35:40'),
(46, 'sliders', 8, 'button_text', 'en', '', '2026-11-04 14:35:40'),
(47, 'sliders', 13, 'eyebrow', 'en', '', '2026-11-04 14:35:58'),
(48, 'sliders', 13, 'title', 'en', '', '2026-11-13 14:16:49'),
(49, 'sliders', 13, 'description', 'en', '', '2026-11-04 14:35:58'),
(50, 'sliders', 13, 'button_text', 'en', '', '2026-11-04 14:35:58'),
(67, 'products', 15, 'name', 'en', '', '2026-11-04 14:41:08'),
(68, 'products', 15, 'description', 'en', '', '2026-11-04 14:41:08'),
(69, 'products', 15, 'badge', 'en', '', '2026-11-04 14:41:08'),
(73, 'products', 41, 'name', 'en', '', '2026-11-04 14:41:53'),
(74, 'products', 41, 'description', 'en', '', '2026-11-04 14:41:53'),
(75, 'products', 41, 'badge', 'en', '', '2026-11-04 14:41:53'),
(76, 'products', 37, 'name', 'en', '', '2026-11-04 14:42:15'),
(77, 'products', 37, 'description', 'en', '', '2026-11-04 14:42:15'),
(78, 'products', 37, 'badge', 'en', '', '2026-11-04 14:42:15'),
(79, 'products', 36, 'name', 'en', '', '2026-11-04 14:42:34'),
(80, 'products', 36, 'description', 'en', '', '2026-11-04 14:42:34'),
(81, 'products', 36, 'badge', 'en', '', '2026-11-04 14:42:34'),
(82, 'products', 35, 'name', 'en', '', '2026-11-04 14:42:51'),
(83, 'products', 35, 'description', 'en', '', '2026-11-04 14:42:51'),
(84, 'products', 35, 'badge', 'en', '', '2026-11-04 14:42:51'),
(85, 'products', 39, 'name', 'en', '', '2026-11-04 14:43:21'),
(86, 'products', 39, 'description', 'en', '', '2026-11-04 14:43:21'),
(87, 'products', 39, 'badge', 'en', '', '2026-11-04 14:43:21'),
(88, 'products', 40, 'name', 'en', '', '2026-11-04 14:44:15'),
(89, 'products', 40, 'description', 'en', '', '2026-11-04 14:44:15'),
(90, 'products', 40, 'badge', 'en', '', '2026-11-04 14:44:15'),
(94, 'products', 26, 'name', 'en', '', '2026-11-04 14:44:53'),
(95, 'products', 26, 'description', 'en', '', '2026-11-04 14:44:53'),
(96, 'products', 26, 'badge', 'en', '', '2026-11-04 14:44:53'),
(97, 'products', 27, 'name', 'en', '', '2026-11-04 14:49:19'),
(98, 'products', 27, 'description', 'en', '', '2026-11-04 14:49:19'),
(99, 'products', 27, 'badge', 'en', '', '2026-11-04 14:49:19'),
(103, 'products', 29, 'name', 'en', '', '2026-11-04 14:49:54'),
(104, 'products', 29, 'description', 'en', '', '2026-11-04 14:49:55'),
(105, 'products', 29, 'badge', 'en', '', '2026-11-04 14:49:55'),
(106, 'products', 30, 'name', 'en', '', '2026-11-04 14:50:00'),
(107, 'products', 30, 'description', 'en', '', '2026-11-04 14:50:00'),
(108, 'products', 30, 'badge', 'en', '', '2026-11-04 14:50:00'),
(109, 'products', 28, 'name', 'en', '', '2026-11-04 14:50:06'),
(110, 'products', 28, 'description', 'en', '', '2026-11-04 14:50:06'),
(111, 'products', 28, 'badge', 'en', '', '2026-11-04 14:50:06'),
(112, 'products', 31, 'name', 'en', '', '2026-11-04 14:50:12'),
(113, 'products', 31, 'description', 'en', '', '2026-11-04 14:50:12'),
(114, 'products', 31, 'badge', 'en', '', '2026-11-04 14:50:12'),
(115, 'products', 32, 'name', 'en', '', '2026-11-04 14:50:17'),
(116, 'products', 32, 'description', 'en', '', '2026-11-04 14:50:17'),
(117, 'products', 32, 'badge', 'en', '', '2026-11-04 14:50:17'),
(118, 'products', 33, 'name', 'en', '', '2026-11-04 14:50:21'),
(119, 'products', 33, 'description', 'en', '', '2026-11-04 14:50:21'),
(120, 'products', 33, 'badge', 'en', '', '2026-11-04 14:50:21'),
(121, 'products', 34, 'name', 'en', '', '2026-11-04 14:50:27'),
(122, 'products', 34, 'description', 'en', '', '2026-11-04 14:50:27'),
(123, 'products', 34, 'badge', 'en', '', '2026-11-04 14:50:27'),
(124, 'products', 25, 'name', 'en', '', '2026-11-04 14:50:44'),
(125, 'products', 25, 'description', 'en', '', '2026-11-04 14:50:44'),
(126, 'products', 25, 'badge', 'en', '', '2026-11-04 14:50:44'),
(127, 'products', 24, 'name', 'en', '', '2026-11-04 14:50:51'),
(128, 'products', 24, 'description', 'en', '', '2026-11-04 14:50:51'),
(129, 'products', 24, 'badge', 'en', '', '2026-11-04 14:50:51'),
(130, 'products', 23, 'name', 'en', '', '2026-11-04 14:51:05'),
(131, 'products', 23, 'description', 'en', '', '2026-11-04 14:51:05'),
(132, 'products', 23, 'badge', 'en', '', '2026-11-04 14:51:05'),
(133, 'navigation_items', 2, 'title', 'en', '', '2026-11-19 07:31:01'),
(134, 'navigation_items', 2, 'group_name', 'en', '', '2026-11-04 14:52:02'),
(135, 'products', 38, 'name', 'en', '', '2026-11-04 14:55:20'),
(136, 'products', 38, 'description', 'en', '', '2026-11-04 14:55:20'),
(137, 'products', 38, 'badge', 'en', '', '2026-11-04 14:55:20'),
(138, 'products', 22, 'name', 'en', '', '2026-11-04 14:55:56'),
(139, 'products', 22, 'description', 'en', '', '2026-11-04 14:55:56'),
(140, 'products', 22, 'badge', 'en', '', '2026-11-04 14:55:56'),
(141, 'blogs', 7, 'title', 'en', '', '2026-11-04 17:10:11'),
(142, 'blogs', 7, 'excerpt', 'en', '', '2026-11-04 17:10:11'),
(143, 'blogs', 7, 'content', 'en', '', '2026-11-04 17:10:11'),
(162, 'settings', 0, 'home_story_kicker', 'en', '', '2026-11-04 17:47:28'),
(163, 'settings', 0, 'home_story_title', 'en', '', '2026-11-04 17:47:28'),
(164, 'settings', 0, 'home_story_text', 'en', '', '2026-11-04 17:47:28'),
(165, 'settings', 0, 'home_story_btn', 'en', '', '2026-11-04 17:47:28'),
(166, 'settings', 0, 'home_story_url', 'en', '', '2026-11-04 17:47:28'),
(167, 'settings', 0, 'home_promo_kicker', 'en', '', '2026-11-04 17:47:28'),
(168, 'settings', 0, 'home_promo_title', 'en', '', '2026-11-04 17:47:28'),
(169, 'settings', 0, 'home_promo_text', 'en', '', '2026-11-04 17:47:28'),
(170, 'settings', 0, 'home_promo_btn', 'en', '', '2026-11-04 17:47:28'),
(171, 'settings', 0, 'home_promo_url', 'en', '', '2026-11-04 17:47:28'),
(172, 'settings', 0, 'home_values_title', 'en', '', '2026-11-04 17:47:28'),
(173, 'settings', 0, 'home_values_sub', 'en', '', '2026-11-04 17:47:28'),
(174, 'settings', 0, 'home_v1_title', 'en', '', '2026-11-04 17:47:28'),
(175, 'settings', 0, 'home_v1_text', 'en', '', '2026-11-04 17:47:28'),
(176, 'settings', 0, 'home_v2_title', 'en', '', '2026-11-04 17:47:28'),
(177, 'settings', 0, 'home_v2_text', 'en', '', '2026-11-04 17:47:28'),
(178, 'settings', 0, 'home_v3_title', 'en', '', '2026-11-04 17:47:28'),
(179, 'settings', 0, 'home_v3_text', 'en', '', '2026-11-04 17:47:28'),
(180, 'settings', 0, 'home_cta_title', 'en', '', '2026-11-04 17:47:28'),
(181, 'settings', 0, 'home_cta_text', 'en', '', '2026-11-04 17:47:28'),
(182, 'settings', 0, 'home_cta_btn', 'en', '', '2026-11-04 17:47:28'),
(183, 'settings', 0, 'home_cta_url', 'en', '', '2026-11-04 17:47:28'),
(184, 'settings', 0, 'home_cats_title', 'en', '', '2026-11-04 17:47:28'),
(185, 'settings', 0, 'home_cats_sub', 'en', '', '2026-11-04 17:47:28'),
(186, 'settings', 0, 'home_feat_title', 'en', '', '2026-11-04 17:47:28'),
(187, 'settings', 0, 'home_feat_sub', 'en', '', '2026-11-04 17:47:28'),
(188, 'settings', 0, 'home_gallery_title', 'en', '', '2026-11-04 17:47:28'),
(189, 'settings', 0, 'home_gallery_sub', 'en', '', '2026-11-04 17:47:28'),
(190, 'settings', 0, 'home_blog_title', 'en', '', '2026-11-04 17:47:28'),
(191, 'settings', 0, 'home_blog_sub', 'en', '', '2026-11-04 17:47:28'),
(192, 'settings', 0, 'about_hero_sub', 'en', '', '2026-11-04 17:47:28'),
(193, 'settings', 0, 'about_story_kicker', 'en', '', '2026-11-04 17:47:28'),
(194, 'settings', 0, 'about_story_title', 'en', '', '2026-11-04 17:47:28'),
(195, 'settings', 0, 'about_mission_title', 'en', '', '2026-11-04 17:47:28'),
(196, 'settings', 0, 'about_mission_text', 'en', '', '2026-11-04 17:47:28'),
(197, 'settings', 0, 'about_promise_title', 'en', '', '2026-11-04 17:47:28'),
(198, 'settings', 0, 'about_promise_text', 'en', '', '2026-11-04 17:47:28'),
(199, 'settings', 0, 'about_values_title', 'en', '', '2026-11-04 17:47:28'),
(200, 'settings', 0, 'about_values_sub', 'en', '', '2026-11-04 17:47:28'),
(201, 'settings', 0, 'about_gallery_title', 'en', '', '2026-11-04 17:47:28'),
(202, 'settings', 0, 'about_gallery_sub', 'en', '', '2026-11-04 17:47:28'),
(203, 'settings', 0, 'about_visit_title', 'en', '', '2026-11-04 17:47:28'),
(204, 'settings', 0, 'about_visit_text', 'en', '', '2026-11-04 17:47:28'),
(212, 'settings', 0, 'home_story_image', 'en', '', '2026-11-04 17:52:57'),
(510, 'categories', 1, 'name', 'en', '', '2026-11-06 17:41:03'),
(511, 'categories', 2, 'name', 'en', '', '2026-11-06 17:41:19'),
(512, 'categories', 3, 'name', 'en', '', '2026-11-06 17:41:43'),
(513, 'categories', 4, 'name', 'en', '', '2026-11-06 17:41:50'),
(514, 'categories', 5, 'name', 'en', '', '2026-11-06 17:41:57'),
(515, 'contact_items', 9, 'label', 'en', '', '2026-11-06 22:27:20'),
(516, 'navigation_items', 24, 'title', 'en', '', '2026-11-06 22:30:34'),
(517, 'navigation_items', 24, 'group_name', 'en', '', '2026-11-06 22:30:34'),
(520, 'pages', 1, 'title', 'en', '', '2026-11-06 22:32:41'),
(521, 'pages', 1, 'content', 'en', '<p><br></p>', '2026-11-30 08:21:13'),
(522, 'pages', 1, 'meta_description', 'en', '', '2026-11-06 22:32:41'),
(523, 'navigation_items', 25, 'title', 'en', '', '2026-11-06 23:02:52'),
(524, 'navigation_items', 25, 'group_name', 'en', '', '2026-11-06 23:02:52'),
(529, 'blogs', 8, 'title', 'en', '', '2026-11-06 23:42:21'),
(530, 'blogs', 8, 'excerpt', 'en', '', '2026-11-06 23:42:21'),
(531, 'blogs', 8, 'content', 'en', '', '2026-11-06 23:42:21'),
(596, 'products', 43, 'name', 'en', '', '2026-11-10 10:42:47'),
(597, 'products', 43, 'description', 'en', '', '2026-11-10 10:42:47'),
(598, 'products', 43, 'badge', 'en', '', '2026-11-10 10:42:47'),
(599, 'products', 44, 'name', 'en', '', '2026-11-10 10:43:05'),
(600, 'products', 44, 'description', 'en', '', '2026-11-10 10:43:05'),
(601, 'products', 44, 'badge', 'en', '', '2026-11-10 10:43:05'),
(602, 'products', 45, 'name', 'en', '', '2026-11-10 10:43:14'),
(603, 'products', 45, 'description', 'en', '', '2026-11-10 10:43:14'),
(604, 'products', 45, 'badge', 'en', '', '2026-11-10 10:43:14'),
(605, 'products', 46, 'name', 'en', '', '2026-11-10 10:43:36'),
(606, 'products', 46, 'description', 'en', '', '2026-11-10 10:43:36'),
(607, 'products', 46, 'badge', 'en', '', '2026-11-10 10:43:36'),
(608, 'products', 47, 'name', 'en', '', '2026-11-10 10:43:49'),
(609, 'products', 47, 'description', 'en', '', '2026-11-10 10:43:49'),
(610, 'products', 47, 'badge', 'en', '', '2026-11-10 10:43:49'),
(611, 'products', 48, 'name', 'en', '', '2026-11-10 10:44:08'),
(612, 'products', 48, 'description', 'en', '', '2026-11-10 10:44:08'),
(613, 'products', 48, 'badge', 'en', '', '2026-11-10 10:44:08'),
(614, 'products', 49, 'name', 'en', '', '2026-11-10 10:44:26'),
(615, 'products', 49, 'description', 'en', '', '2026-11-10 10:44:26'),
(616, 'products', 49, 'badge', 'en', '', '2026-11-10 10:44:26'),
(617, 'products', 50, 'name', 'en', '', '2026-11-10 10:44:41'),
(618, 'products', 50, 'description', 'en', '', '2026-11-10 10:44:41'),
(619, 'products', 50, 'badge', 'en', '', '2026-11-10 10:44:41'),
(620, 'products', 51, 'name', 'en', '', '2026-11-10 10:45:09'),
(621, 'products', 51, 'description', 'en', '', '2026-11-10 10:45:09'),
(622, 'products', 51, 'badge', 'en', '', '2026-11-10 10:45:09'),
(623, 'products', 52, 'name', 'en', '', '2026-11-10 10:45:21'),
(624, 'products', 52, 'description', 'en', '', '2026-11-10 10:45:21'),
(625, 'products', 52, 'badge', 'en', '', '2026-11-10 10:45:21'),
(626, 'products', 53, 'name', 'en', '', '2026-11-10 10:46:01'),
(627, 'products', 53, 'description', 'en', '', '2026-11-10 10:46:01'),
(628, 'products', 53, 'badge', 'en', '', '2026-11-10 10:46:01'),
(629, 'products', 54, 'name', 'en', '', '2026-11-10 10:46:14'),
(630, 'products', 54, 'description', 'en', '', '2026-11-10 10:46:14'),
(631, 'products', 54, 'badge', 'en', '', '2026-11-10 10:46:14'),
(632, 'products', 55, 'name', 'en', '', '2026-11-10 10:46:25'),
(633, 'products', 55, 'description', 'en', '', '2026-11-10 10:46:25'),
(634, 'products', 55, 'badge', 'en', '', '2026-11-10 10:46:25'),
(635, 'products', 56, 'name', 'en', '', '2026-11-10 10:46:41'),
(636, 'products', 56, 'description', 'en', '', '2026-11-10 10:46:41'),
(637, 'products', 56, 'badge', 'en', '', '2026-11-10 10:46:41'),
(638, 'products', 57, 'name', 'en', '', '2026-11-10 10:46:54'),
(639, 'products', 57, 'description', 'en', '', '2026-11-10 10:46:54'),
(640, 'products', 57, 'badge', 'en', '', '2026-11-10 10:46:54'),
(641, 'products', 58, 'name', 'en', '', '2026-11-10 10:47:03'),
(642, 'products', 58, 'description', 'en', '', '2026-11-10 10:47:03'),
(643, 'products', 58, 'badge', 'en', '', '2026-11-10 10:47:03'),
(647, 'products', 59, 'name', 'en', '', '2026-11-10 10:50:10'),
(648, 'products', 59, 'description', 'en', '', '2026-11-10 10:50:10'),
(649, 'products', 59, 'badge', 'en', '', '2026-11-10 10:50:10'),
(650, 'products', 60, 'name', 'en', '', '2026-11-10 10:50:27'),
(651, 'products', 60, 'description', 'en', '', '2026-11-10 10:50:27'),
(652, 'products', 60, 'badge', 'en', '', '2026-11-10 10:50:27'),
(653, 'products', 61, 'name', 'en', '', '2026-11-10 10:50:45'),
(654, 'products', 61, 'description', 'en', '', '2026-11-10 10:50:45'),
(655, 'products', 61, 'badge', 'en', '', '2026-11-10 10:50:45'),
(656, 'products', 62, 'name', 'en', '', '2026-11-10 10:50:56'),
(657, 'products', 62, 'description', 'en', '', '2026-11-10 10:50:56'),
(658, 'products', 62, 'badge', 'en', '', '2026-11-10 10:50:56'),
(659, 'products', 63, 'name', 'en', '', '2026-11-10 10:51:18'),
(660, 'products', 63, 'description', 'en', '', '2026-11-10 10:51:18'),
(661, 'products', 63, 'badge', 'en', '', '2026-11-10 10:51:18'),
(662, 'products', 64, 'name', 'en', '', '2026-11-10 10:51:37'),
(663, 'products', 64, 'description', 'en', '', '2026-11-10 10:51:37'),
(664, 'products', 64, 'badge', 'en', '', '2026-11-10 10:51:37'),
(665, 'products', 65, 'name', 'en', '', '2026-11-10 10:51:55'),
(666, 'products', 65, 'description', 'en', '', '2026-11-10 10:51:55'),
(667, 'products', 65, 'badge', 'en', '', '2026-11-10 10:51:55'),
(668, 'products', 66, 'name', 'en', '', '2026-11-10 10:52:16'),
(669, 'products', 66, 'description', 'en', '', '2026-11-10 10:52:16'),
(670, 'products', 66, 'badge', 'en', '', '2026-11-10 10:52:16'),
(671, 'products', 67, 'name', 'en', '', '2026-11-10 10:54:17'),
(672, 'products', 67, 'description', 'en', '', '2026-11-10 10:54:17'),
(673, 'products', 67, 'badge', 'en', '', '2026-11-10 10:54:17'),
(674, 'products', 68, 'name', 'en', '', '2026-11-10 10:54:31'),
(675, 'products', 68, 'description', 'en', '', '2026-11-10 10:54:31'),
(676, 'products', 68, 'badge', 'en', '', '2026-11-10 10:54:31'),
(677, 'products', 69, 'name', 'en', '', '2026-11-10 10:54:48'),
(678, 'products', 69, 'description', 'en', '', '2026-11-10 10:54:48'),
(679, 'products', 69, 'badge', 'en', '', '2026-11-10 10:54:48'),
(680, 'products', 70, 'name', 'en', '', '2026-11-10 10:55:38'),
(681, 'products', 70, 'description', 'en', '', '2026-11-10 10:55:38'),
(682, 'products', 70, 'badge', 'en', '', '2026-11-10 10:55:38'),
(683, 'products', 71, 'name', 'en', '', '2026-11-10 10:55:49'),
(684, 'products', 71, 'description', 'en', '', '2026-11-10 10:55:49'),
(685, 'products', 71, 'badge', 'en', '', '2026-11-10 10:55:49'),
(686, 'products', 72, 'name', 'en', '', '2026-11-10 10:56:02'),
(687, 'products', 72, 'description', 'en', '', '2026-11-10 10:56:02'),
(688, 'products', 72, 'badge', 'en', '', '2026-11-10 10:56:02'),
(689, 'products', 73, 'name', 'en', '', '2026-11-10 10:56:15'),
(690, 'products', 73, 'description', 'en', '', '2026-11-10 10:56:15'),
(691, 'products', 73, 'badge', 'en', '', '2026-11-10 10:56:15'),
(692, 'products', 74, 'name', 'en', '', '2026-11-10 10:56:31'),
(693, 'products', 74, 'description', 'en', '', '2026-11-10 10:56:31'),
(694, 'products', 74, 'badge', 'en', '', '2026-11-10 10:56:31'),
(695, 'products', 75, 'name', 'en', '', '2026-11-10 10:57:02'),
(696, 'products', 75, 'description', 'en', '', '2026-11-10 10:57:02'),
(697, 'products', 75, 'badge', 'en', '', '2026-11-10 10:57:02'),
(698, 'products', 76, 'name', 'en', '', '2026-11-10 10:57:31'),
(699, 'products', 76, 'description', 'en', '', '2026-11-10 10:57:31'),
(700, 'products', 76, 'badge', 'en', '', '2026-11-10 10:57:31'),
(701, 'products', 77, 'name', 'en', '', '2026-11-10 10:57:43'),
(702, 'products', 77, 'description', 'en', '', '2026-11-10 10:57:43'),
(703, 'products', 77, 'badge', 'en', '', '2026-11-10 10:57:43'),
(704, 'products', 78, 'name', 'en', '', '2026-11-10 10:58:01'),
(705, 'products', 78, 'description', 'en', '', '2026-11-10 10:58:01'),
(706, 'products', 78, 'badge', 'en', '', '2026-11-10 10:58:01'),
(707, 'products', 79, 'name', 'en', '', '2026-11-10 10:58:24'),
(708, 'products', 79, 'description', 'en', '', '2026-11-10 10:58:24'),
(709, 'products', 79, 'badge', 'en', '', '2026-11-10 10:58:24'),
(716, 'products', 80, 'name', 'en', '', '2026-11-10 10:58:58'),
(717, 'products', 80, 'description', 'en', '', '2026-11-10 10:58:58'),
(718, 'products', 80, 'badge', 'en', '', '2026-11-10 10:58:58'),
(719, 'products', 81, 'name', 'en', '', '2026-11-10 10:59:34'),
(720, 'products', 81, 'description', 'en', '', '2026-11-10 10:59:34'),
(721, 'products', 81, 'badge', 'en', '', '2026-11-10 10:59:34'),
(722, 'products', 82, 'name', 'en', '', '2026-11-10 10:59:43'),
(723, 'products', 82, 'description', 'en', '', '2026-11-10 10:59:43'),
(724, 'products', 82, 'badge', 'en', '', '2026-11-10 10:59:43'),
(725, 'products', 83, 'name', 'en', '', '2026-11-10 10:59:56'),
(726, 'products', 83, 'description', 'en', '', '2026-11-10 10:59:56'),
(727, 'products', 83, 'badge', 'en', '', '2026-11-10 10:59:56'),
(728, 'products', 84, 'name', 'en', '', '2026-11-10 11:00:08'),
(729, 'products', 84, 'description', 'en', '', '2026-11-10 11:00:08'),
(730, 'products', 84, 'badge', 'en', '', '2026-11-10 11:00:08'),
(731, 'products', 85, 'name', 'en', '', '2026-11-10 11:00:41'),
(732, 'products', 85, 'description', 'en', '', '2026-11-10 11:00:41'),
(733, 'products', 85, 'badge', 'en', '', '2026-11-10 11:00:41'),
(734, 'products', 86, 'name', 'en', '', '2026-11-10 11:01:09'),
(735, 'products', 86, 'description', 'en', '', '2026-11-10 11:01:09'),
(736, 'products', 86, 'badge', 'en', '', '2026-11-10 11:01:09'),
(737, 'products', 87, 'name', 'en', '', '2026-11-10 11:01:22'),
(738, 'products', 87, 'description', 'en', '', '2026-11-10 11:01:22'),
(739, 'products', 87, 'badge', 'en', '', '2026-11-10 11:01:22'),
(740, 'products', 88, 'name', 'en', '', '2026-11-10 11:01:31'),
(741, 'products', 88, 'description', 'en', '', '2026-11-10 11:01:31'),
(742, 'products', 88, 'badge', 'en', '', '2026-11-10 11:01:31'),
(743, 'products', 89, 'name', 'en', '', '2026-11-10 11:02:16'),
(744, 'products', 89, 'description', 'en', '', '2026-11-10 11:02:16'),
(745, 'products', 89, 'badge', 'en', '', '2026-11-10 11:02:16'),
(749, 'products', 90, 'name', 'en', '', '2026-11-10 11:07:39'),
(750, 'products', 90, 'description', 'en', '', '2026-11-10 11:07:39'),
(751, 'products', 90, 'badge', 'en', '', '2026-11-10 11:07:39'),
(761, 'products', 91, 'name', 'en', '', '2026-11-10 11:09:09'),
(762, 'products', 91, 'description', 'en', '', '2026-11-10 11:09:09'),
(763, 'products', 91, 'badge', 'en', '', '2026-11-10 11:09:09'),
(764, 'products', 92, 'name', 'en', '', '2026-11-10 11:09:21'),
(765, 'products', 92, 'description', 'en', '', '2026-11-10 11:09:21'),
(766, 'products', 92, 'badge', 'en', '', '2026-11-10 11:09:21'),
(767, 'products', 93, 'name', 'en', '', '2026-11-10 11:09:35'),
(768, 'products', 93, 'description', 'en', '', '2026-11-10 11:09:35'),
(769, 'products', 93, 'badge', 'en', '', '2026-11-10 11:09:35'),
(770, 'products', 94, 'name', 'en', '', '2026-11-10 11:09:52'),
(771, 'products', 94, 'description', 'en', '', '2026-11-10 11:09:52'),
(772, 'products', 94, 'badge', 'en', '', '2026-11-10 11:09:52'),
(773, 'products', 95, 'name', 'en', '', '2026-11-10 11:10:05'),
(774, 'products', 95, 'description', 'en', '', '2026-11-10 11:10:05'),
(775, 'products', 95, 'badge', 'en', '', '2026-11-10 11:10:05'),
(776, 'products', 96, 'name', 'en', '', '2026-11-10 11:10:25'),
(777, 'products', 96, 'description', 'en', '', '2026-11-10 11:10:25'),
(778, 'products', 96, 'badge', 'en', '', '2026-11-10 11:10:25'),
(779, 'products', 97, 'name', 'en', '', '2026-11-10 11:10:55'),
(780, 'products', 97, 'description', 'en', '', '2026-11-10 11:10:55'),
(781, 'products', 97, 'badge', 'en', '', '2026-11-10 11:10:55'),
(782, 'products', 98, 'name', 'en', '', '2026-11-10 11:11:10'),
(783, 'products', 98, 'description', 'en', '', '2026-11-10 11:11:10'),
(784, 'products', 98, 'badge', 'en', '', '2026-11-10 11:11:10'),
(785, 'products', 99, 'name', 'en', '', '2026-11-10 11:11:22'),
(786, 'products', 99, 'description', 'en', '', '2026-11-10 11:11:22'),
(787, 'products', 99, 'badge', 'en', '', '2026-11-10 11:11:22'),
(788, 'products', 100, 'name', 'en', '', '2026-11-10 11:11:37'),
(789, 'products', 100, 'description', 'en', '', '2026-11-10 11:11:37'),
(790, 'products', 100, 'badge', 'en', '', '2026-11-10 11:11:37'),
(791, 'products', 101, 'name', 'en', '', '2026-11-10 11:11:50'),
(792, 'products', 101, 'description', 'en', '', '2026-11-10 11:11:50'),
(793, 'products', 101, 'badge', 'en', '', '2026-11-10 11:11:50'),
(794, 'products', 102, 'name', 'en', '', '2026-11-10 11:12:20'),
(795, 'products', 102, 'description', 'en', '', '2026-11-10 11:12:20'),
(796, 'products', 102, 'badge', 'en', '', '2026-11-10 11:12:20'),
(797, 'products', 103, 'name', 'en', '', '2026-11-10 11:12:49'),
(798, 'products', 103, 'description', 'en', '', '2026-11-10 11:12:49'),
(799, 'products', 103, 'badge', 'en', '', '2026-11-10 11:12:49'),
(800, 'products', 104, 'name', 'en', '', '2026-11-10 11:13:33'),
(801, 'products', 104, 'description', 'en', '', '2026-11-10 11:13:33'),
(802, 'products', 104, 'badge', 'en', '', '2026-11-10 11:13:33'),
(803, 'products', 105, 'name', 'en', '', '2026-11-10 11:13:47'),
(804, 'products', 105, 'description', 'en', '', '2026-11-10 11:13:47'),
(805, 'products', 105, 'badge', 'en', '', '2026-11-10 11:13:47'),
(862, 'navigation_items', 26, 'title', 'en', '', '2026-11-12 03:38:36'),
(863, 'navigation_items', 26, 'group_name', 'en', '', '2026-11-12 03:38:36'),
(866, 'navigation_items', 9, 'title', 'en', '', '2026-11-12 03:39:40'),
(867, 'navigation_items', 9, 'group_name', 'en', '', '2026-11-12 03:39:40'),
(870, 'navigation_items', 8, 'title', 'en', '', '2026-11-12 03:40:30'),
(871, 'navigation_items', 8, 'group_name', 'en', '', '2026-11-12 03:40:30'),
(1057, 'products', 106, 'name', 'en', '', '2026-11-14 20:29:13'),
(1058, 'products', 106, 'description', 'en', '', '2026-11-13 13:20:12'),
(1059, 'products', 106, 'badge', 'en', '', '2026-11-13 13:20:12'),
(1125, 'career_positions', 10, 'title', 'en', '', '2026-11-13 19:48:55'),
(1126, 'career_positions', 10, 'description', 'en', '', '2026-11-13 19:48:55'),
(1127, 'career_positions', 10, 'requirements', 'en', '', '2026-11-13 19:48:55'),
(1265, 'products', 42, 'name', 'en', '', '2026-11-15 00:49:22'),
(1266, 'products', 42, 'description', 'en', '', '2026-11-15 00:49:22'),
(1267, 'products', 42, 'badge', 'en', '', '2026-11-15 00:49:22'),
(1268, 'products', 107, 'name', 'en', '', '2026-11-15 10:54:09'),
(1269, 'products', 107, 'description', 'en', '', '2026-11-15 10:54:09'),
(1270, 'products', 107, 'badge', 'en', '', '2026-11-15 10:54:09'),
(1274, 'product_attributes', 15, 'attr_key', 'en', '', '2026-11-15 10:57:45'),
(1275, 'product_attributes', 15, 'attr_value', 'en', '', '2026-11-15 10:57:45'),
(1276, 'products', 108, 'name', 'en', '', '2026-11-15 10:58:51'),
(1277, 'products', 108, 'description', 'en', '', '2026-11-15 10:58:51'),
(1278, 'products', 108, 'badge', 'en', '', '2026-11-15 10:58:51'),
(1282, 'product_attributes', 16, 'attr_key', 'en', '', '2026-11-15 10:59:12'),
(1283, 'product_attributes', 16, 'attr_value', 'en', '', '2026-11-15 10:59:12'),
(1287, 'products', 109, 'name', 'en', '', '2026-11-15 11:00:21'),
(1288, 'products', 109, 'description', 'en', '', '2026-11-15 11:00:21'),
(1289, 'products', 109, 'badge', 'en', '', '2026-11-15 11:00:21'),
(1293, 'products', 110, 'name', 'en', '', '2026-11-15 11:01:41'),
(1294, 'products', 110, 'description', 'en', '', '2026-11-15 11:01:41'),
(1295, 'products', 110, 'badge', 'en', '', '2026-11-15 11:01:41'),
(1296, 'products', 111, 'name', 'en', '', '2026-11-15 11:02:02'),
(1297, 'products', 111, 'description', 'en', '', '2026-11-15 11:02:02'),
(1298, 'products', 111, 'badge', 'en', '', '2026-11-15 11:02:02'),
(1302, 'products', 112, 'name', 'en', '', '2026-11-15 11:03:09'),
(1303, 'products', 112, 'description', 'en', '', '2026-11-15 11:03:09'),
(1304, 'products', 112, 'badge', 'en', '', '2026-11-15 11:03:09'),
(1305, 'products', 113, 'name', 'en', '', '2026-11-15 11:04:23'),
(1306, 'products', 113, 'description', 'en', '', '2026-11-15 11:04:23'),
(1307, 'products', 113, 'badge', 'en', '', '2026-11-15 11:04:23'),
(1308, 'products', 114, 'name', 'en', '', '2026-11-15 11:04:51'),
(1309, 'products', 114, 'description', 'en', '', '2026-11-15 11:04:51'),
(1310, 'products', 114, 'badge', 'en', '', '2026-11-15 11:04:51'),
(1314, 'products', 115, 'name', 'en', '', '2026-11-15 11:08:36'),
(1315, 'products', 115, 'description', 'en', '', '2026-11-15 11:08:36'),
(1316, 'products', 115, 'badge', 'en', '', '2026-11-15 11:08:36'),
(1317, 'products', 116, 'name', 'en', '', '2026-11-15 11:09:32'),
(1318, 'products', 116, 'description', 'en', '', '2026-11-15 11:09:32'),
(1319, 'products', 116, 'badge', 'en', '', '2026-11-15 11:09:32'),
(1320, 'products', 117, 'name', 'en', '', '2026-11-15 11:11:30'),
(1321, 'products', 117, 'description', 'en', '', '2026-11-15 11:11:30'),
(1322, 'products', 117, 'badge', 'en', '', '2026-11-15 11:11:30'),
(1323, 'products', 118, 'name', 'en', '', '2026-11-15 11:12:35'),
(1324, 'products', 118, 'description', 'en', '', '2026-11-15 11:12:35'),
(1325, 'products', 118, 'badge', 'en', '', '2026-11-15 11:12:35'),
(1332, 'products', 119, 'name', 'en', '', '2026-11-15 11:15:25'),
(1333, 'products', 119, 'description', 'en', '', '2026-11-15 11:15:25'),
(1334, 'products', 119, 'badge', 'en', '', '2026-11-15 11:15:25'),
(1335, 'products', 120, 'name', 'en', '', '2026-11-15 11:15:56'),
(1336, 'products', 120, 'description', 'en', '', '2026-11-15 11:15:56'),
(1337, 'products', 120, 'badge', 'en', '', '2026-11-15 11:15:56'),
(1341, 'products', 121, 'name', 'en', '', '2026-11-15 11:18:30'),
(1342, 'products', 121, 'description', 'en', '', '2026-11-15 11:18:30'),
(1343, 'products', 121, 'badge', 'en', '', '2026-11-15 11:18:30'),
(1344, 'products', 122, 'name', 'en', '', '2026-11-15 11:19:37'),
(1345, 'products', 122, 'description', 'en', '', '2026-11-15 11:19:37'),
(1346, 'products', 122, 'badge', 'en', '', '2026-11-15 11:19:37'),
(1353, 'products', 123, 'name', 'en', '', '2026-11-15 11:26:01'),
(1354, 'products', 123, 'description', 'en', '', '2026-11-15 11:26:01'),
(1355, 'products', 123, 'badge', 'en', '', '2026-11-15 11:26:01'),
(1362, 'products', 124, 'name', 'en', '', '2026-11-15 11:27:50'),
(1363, 'products', 124, 'description', 'en', '', '2026-11-15 11:27:50'),
(1364, 'products', 124, 'badge', 'en', '', '2026-11-15 11:27:50'),
(1365, 'products', 125, 'name', 'en', '', '2026-11-15 11:28:40'),
(1366, 'products', 125, 'description', 'en', '', '2026-11-15 11:28:40'),
(1367, 'products', 125, 'badge', 'en', '', '2026-11-15 11:28:40'),
(1371, 'products', 126, 'name', 'en', '', '2026-11-15 11:30:51'),
(1372, 'products', 126, 'description', 'en', '', '2026-11-15 11:30:51'),
(1373, 'products', 126, 'badge', 'en', '', '2026-11-15 11:30:51'),
(1374, 'products', 127, 'name', 'en', '', '2026-11-15 11:33:55'),
(1375, 'products', 127, 'description', 'en', '', '2026-11-15 11:33:55'),
(1376, 'products', 127, 'badge', 'en', '', '2026-11-15 11:33:55'),
(1380, 'products', 128, 'name', 'en', '', '2026-11-15 11:36:18'),
(1381, 'products', 128, 'description', 'en', '', '2026-11-15 11:36:18'),
(1382, 'products', 128, 'badge', 'en', '', '2026-11-15 11:36:18'),
(1386, 'products', 129, 'name', 'en', '', '2026-11-15 11:38:16'),
(1387, 'products', 129, 'description', 'en', '', '2026-11-15 11:38:16'),
(1388, 'products', 129, 'badge', 'en', '', '2026-11-15 11:38:16'),
(1398, 'products', 130, 'name', 'en', '', '2026-11-15 11:42:48'),
(1399, 'products', 130, 'description', 'en', '', '2026-11-15 11:42:48'),
(1400, 'products', 130, 'badge', 'en', '', '2026-11-15 11:42:48'),
(1401, 'products', 131, 'name', 'en', '', '2026-11-15 11:44:27'),
(1402, 'products', 131, 'description', 'en', '', '2026-11-15 11:44:27'),
(1403, 'products', 131, 'badge', 'en', '', '2026-11-15 11:44:27'),
(1407, 'products', 132, 'name', 'en', '', '2026-11-15 11:46:09'),
(1408, 'products', 132, 'description', 'en', '', '2026-11-15 11:46:09'),
(1409, 'products', 132, 'badge', 'en', '', '2026-11-15 11:46:09'),
(1410, 'products', 133, 'name', 'en', '', '2026-11-15 11:46:46'),
(1411, 'products', 133, 'description', 'en', '', '2026-11-15 11:46:46'),
(1412, 'products', 133, 'badge', 'en', '', '2026-11-15 11:46:46'),
(1890, 'products', 134, 'name', 'en', '', '2026-11-19 07:35:11'),
(1891, 'products', 134, 'description', 'en', '', '2026-11-19 07:35:11'),
(1892, 'products', 134, 'badge', 'en', '', '2026-11-19 07:35:11'),
(1926, 'products', 21, 'name', 'en', '', '2026-11-19 08:40:38'),
(1927, 'products', 21, 'description', 'en', '', '2026-11-19 08:40:38'),
(1928, 'products', 21, 'badge', 'en', '', '2026-11-19 08:40:38'),
(1993, 'products', 20, 'name', 'en', '', '2026-11-19 08:46:08'),
(1994, 'products', 20, 'description', 'en', '', '2026-11-19 08:46:08'),
(1995, 'products', 20, 'badge', 'en', '', '2026-11-19 08:46:08'),
(1996, 'products', 19, 'name', 'en', '', '2026-11-19 08:47:54'),
(1997, 'products', 19, 'description', 'en', '', '2026-11-19 08:47:54'),
(1998, 'products', 19, 'badge', 'en', '', '2026-11-19 08:47:54'),
(1999, 'products', 18, 'name', 'en', '', '2026-11-19 08:48:44'),
(2000, 'products', 18, 'description', 'en', '', '2026-11-19 08:48:44'),
(2001, 'products', 18, 'badge', 'en', '', '2026-11-19 08:48:44'),
(2012, 'products', 135, 'name', 'en', '', '2026-11-19 08:59:11'),
(2013, 'products', 135, 'description', 'en', '', '2026-11-19 08:59:11'),
(2014, 'products', 135, 'badge', 'en', '', '2026-11-19 08:59:11'),
(2140, 'products', 136, 'name', 'en', '', '2026-11-19 09:02:42'),
(2141, 'products', 136, 'description', 'en', '', '2026-11-19 09:02:42'),
(2142, 'products', 136, 'badge', 'en', '', '2026-11-19 09:02:42'),
(2149, 'career_positions', 11, 'title', 'en', 'Products', '2026-11-19 09:03:50'),
(2150, 'career_positions', 11, 'description', 'en', '', '2026-11-19 09:03:50'),
(2151, 'career_positions', 11, 'requirements', 'en', '', '2026-11-19 09:03:50'),
(2161, 'products', 137, 'name', 'en', '', '2026-11-19 09:18:53'),
(2162, 'products', 137, 'description', 'en', '', '2026-11-19 09:18:53'),
(2163, 'products', 137, 'badge', 'en', '', '2026-11-19 09:18:53'),
(2167, 'products', 138, 'name', 'en', '', '2026-11-19 09:40:11'),
(2168, 'products', 138, 'description', 'en', '', '2026-11-19 09:40:11'),
(2169, 'products', 138, 'badge', 'en', '', '2026-11-19 09:40:11'),
(2176, 'products', 139, 'name', 'en', '', '2026-11-19 09:41:55'),
(2177, 'products', 139, 'description', 'en', '', '2026-11-19 09:41:55'),
(2178, 'products', 139, 'badge', 'en', '', '2026-11-19 09:41:55'),
(2179, 'products', 140, 'name', 'en', '', '2026-11-19 09:43:35'),
(2180, 'products', 140, 'description', 'en', '', '2026-11-19 09:43:35'),
(2181, 'products', 140, 'badge', 'en', '', '2026-11-19 09:43:35'),
(2182, 'products', 141, 'name', 'en', '', '2026-11-19 09:44:09'),
(2183, 'products', 141, 'description', 'en', '', '2026-11-19 09:44:09'),
(2184, 'products', 141, 'badge', 'en', '', '2026-11-19 09:44:09'),
(2188, 'products', 142, 'name', 'en', '', '2026-11-19 09:46:18'),
(2189, 'products', 142, 'description', 'en', '', '2026-11-19 09:46:18'),
(2190, 'products', 142, 'badge', 'en', '', '2026-11-19 09:46:18'),
(2191, 'products', 143, 'name', 'en', '', '2026-11-19 09:47:21'),
(2192, 'products', 143, 'description', 'en', '', '2026-11-19 09:47:21'),
(2193, 'products', 143, 'badge', 'en', '', '2026-11-19 09:47:21'),
(2194, 'products', 144, 'name', 'en', '', '2026-11-19 09:48:12'),
(2195, 'products', 144, 'description', 'en', '', '2026-11-19 09:48:12'),
(2196, 'products', 144, 'badge', 'en', '', '2026-11-19 09:48:12'),
(2197, 'products', 145, 'name', 'en', '', '2026-11-19 09:55:51'),
(2198, 'products', 145, 'description', 'en', '', '2026-11-19 09:55:51'),
(2199, 'products', 145, 'badge', 'en', '', '2026-11-19 09:55:51'),
(2200, 'products', 146, 'name', 'en', '', '2026-11-19 09:56:35'),
(2201, 'products', 146, 'description', 'en', '', '2026-11-19 09:56:35'),
(2202, 'products', 146, 'badge', 'en', '', '2026-11-19 09:56:35'),
(2209, 'products', 147, 'name', 'en', '', '2026-11-19 10:15:37'),
(2210, 'products', 147, 'description', 'en', '', '2026-11-19 10:15:37'),
(2211, 'products', 147, 'badge', 'en', '', '2026-11-19 10:15:37'),
(2212, 'products', 148, 'name', 'en', '', '2026-11-19 10:16:28'),
(2213, 'products', 148, 'description', 'en', '', '2026-11-19 10:16:28'),
(2214, 'products', 148, 'badge', 'en', '', '2026-11-19 10:16:28'),
(2215, 'products', 149, 'name', 'en', '', '2026-11-19 10:17:13'),
(2216, 'products', 149, 'description', 'en', '', '2026-11-19 10:17:13'),
(2217, 'products', 149, 'badge', 'en', '', '2026-11-19 10:17:13'),
(2218, 'products', 150, 'name', 'en', '', '2026-11-19 10:18:05'),
(2219, 'products', 150, 'description', 'en', '', '2026-11-19 10:18:05'),
(2220, 'products', 150, 'badge', 'en', '', '2026-11-19 10:18:05'),
(2221, 'products', 151, 'name', 'en', '', '2026-11-19 10:19:01'),
(2222, 'products', 151, 'description', 'en', '', '2026-11-19 10:19:01'),
(2223, 'products', 151, 'badge', 'en', '', '2026-11-19 10:19:01'),
(2224, 'products', 152, 'name', 'en', '', '2026-11-19 10:23:31'),
(2225, 'products', 152, 'description', 'en', '', '2026-11-19 10:23:31'),
(2226, 'products', 152, 'badge', 'en', '', '2026-11-19 10:23:31'),
(2227, 'products', 153, 'name', 'en', '', '2026-11-19 10:26:16'),
(2228, 'products', 153, 'description', 'en', '', '2026-11-19 10:26:16'),
(2229, 'products', 153, 'badge', 'en', '', '2026-11-19 10:26:16'),
(2239, 'products', 154, 'name', 'en', '', '2026-11-19 10:44:05'),
(2240, 'products', 154, 'description', 'en', '', '2026-11-19 10:44:05'),
(2241, 'products', 154, 'badge', 'en', '', '2026-11-19 10:44:05'),
(2245, 'products', 155, 'name', 'en', '', '2026-11-19 10:47:18'),
(2246, 'products', 155, 'description', 'en', '', '2026-11-19 10:47:18'),
(2247, 'products', 155, 'badge', 'en', '', '2026-11-19 10:47:18'),
(2251, 'products', 156, 'name', 'en', '', '2026-11-19 10:49:34'),
(2252, 'products', 156, 'description', 'en', '', '2026-11-19 10:49:34'),
(2253, 'products', 156, 'badge', 'en', '', '2026-11-19 10:49:34'),
(2257, 'products', 157, 'name', 'en', '', '2026-11-19 10:51:34'),
(2258, 'products', 157, 'description', 'en', '', '2026-11-19 10:51:34'),
(2259, 'products', 157, 'badge', 'en', '', '2026-11-19 10:51:34'),
(2281, 'gallery', 9, 'title', 'en', '', '2026-11-19 14:01:49'),
(2297, 'gallery', 10, 'title', 'en', '', '2026-11-20 08:32:12'),
(2306, 'products', 158, 'name', 'en', '', '2026-11-21 23:18:44'),
(2307, 'products', 158, 'description', 'en', '', '2026-11-21 23:18:44'),
(2308, 'products', 158, 'badge', 'en', '', '2026-11-21 23:18:44'),
(2312, 'products', 159, 'name', 'en', '', '2026-11-21 23:19:11'),
(2313, 'products', 159, 'description', 'en', '', '2026-11-21 23:19:11'),
(2314, 'products', 159, 'badge', 'en', '', '2026-11-21 23:19:11'),
(2324, 'products', 160, 'name', 'en', '', '2026-11-21 23:26:18'),
(2325, 'products', 160, 'description', 'en', '', '2026-11-21 23:26:18'),
(2326, 'products', 160, 'badge', 'en', '', '2026-11-21 23:26:18'),
(2333, 'categories', 9, 'name', 'en', '', '2026-11-22 00:14:14'),
(2335, 'products', 161, 'name', 'en', '', '2026-11-22 00:18:20'),
(2336, 'products', 161, 'description', 'en', '', '2026-11-22 00:18:20'),
(2337, 'products', 161, 'badge', 'en', '', '2026-11-22 00:18:20'),
(2344, 'products', 162, 'name', 'en', '', '2026-11-22 00:26:42'),
(2345, 'products', 162, 'description', 'en', '', '2026-11-22 00:26:42'),
(2346, 'products', 162, 'badge', 'en', '', '2026-11-22 00:26:42'),
(2347, 'categories', 10, 'name', 'en', '', '2026-11-22 00:38:22'),
(2348, 'blogs', 9, 'title', 'en', '', '2026-11-22 00:46:41'),
(2349, 'blogs', 9, 'excerpt', 'en', '', '2026-11-22 00:46:41'),
(2350, 'blogs', 9, 'content', 'en', '', '2026-11-22 00:46:41'),
(2354, 'sliders', 14, 'eyebrow', 'en', '', '2026-11-22 00:48:44'),
(2355, 'sliders', 14, 'title', 'en', '', '2026-11-22 00:48:44'),
(2356, 'sliders', 14, 'description', 'en', '', '2026-11-22 00:48:44'),
(2357, 'sliders', 14, 'button_text', 'en', '', '2026-11-22 00:48:44'),
(2386, 'gallery', 11, 'title', 'en', '', '2026-11-22 00:53:38'),
(2387, 'gallery', 12, 'title', 'en', '', '2026-11-22 00:53:43'),
(2388, 'gallery', 13, 'title', 'en', '', '2026-11-22 00:53:49'),
(2389, 'gallery', 14, 'title', 'en', '', '2026-11-22 00:53:54'),
(2390, 'gallery', 15, 'title', 'en', '', '2026-11-22 00:54:02'),
(2391, 'navigation_items', 10, 'title', 'en', '', '2026-11-22 01:06:35'),
(2392, 'navigation_items', 10, 'group_name', 'en', '', '2026-11-22 01:06:35'),
(2393, 'categories', 11, 'name', 'en', '', '2026-11-22 01:40:19'),
(2394, 'categories', 12, 'name', 'en', '', '2026-11-22 01:41:22'),
(2399, 'products', 163, 'name', 'en', '', '2026-11-22 01:47:03'),
(2400, 'products', 163, 'description', 'en', '', '2026-11-22 01:47:03'),
(2401, 'products', 163, 'badge', 'en', '', '2026-11-22 01:47:03'),
(2405, 'products', 164, 'name', 'en', '', '2026-11-22 11:54:12'),
(2406, 'products', 164, 'description', 'en', '', '2026-11-22 11:54:12'),
(2407, 'products', 164, 'badge', 'en', '', '2026-11-22 11:54:12'),
(2408, 'products', 165, 'name', 'en', '', '2026-11-22 11:54:56'),
(2409, 'products', 165, 'description', 'en', '', '2026-11-22 11:54:56'),
(2410, 'products', 165, 'badge', 'en', '', '2026-11-22 11:54:56'),
(2545, 'products', 166, 'name', 'en', '', '2026-11-22 16:51:46'),
(2546, 'products', 166, 'description', 'en', '', '2026-11-22 16:51:46'),
(2547, 'products', 166, 'badge', 'en', '', '2026-11-22 16:51:46'),
(2615, 'products', 167, 'name', 'en', '', '2026-11-24 10:04:16'),
(2616, 'products', 167, 'description', 'en', '', '2026-11-24 10:04:16'),
(2617, 'products', 167, 'badge', 'en', '', '2026-11-24 10:04:16'),
(2621, 'products', 168, 'name', 'en', '', '2026-11-24 10:07:53'),
(2622, 'products', 168, 'description', 'en', '', '2026-11-24 10:07:53'),
(2623, 'products', 168, 'badge', 'en', '', '2026-11-24 10:07:53'),
(2632, 'navigation_items', 20, 'title', 'en', '', '2026-11-27 07:25:59'),
(2633, 'navigation_items', 20, 'group_name', 'en', '', '2026-11-27 07:25:59'),
(2634, 'navigation_items', 21, 'title', 'en', '', '2026-11-27 07:26:16'),
(2635, 'navigation_items', 21, 'group_name', 'en', '', '2026-11-27 07:26:16'),
(2638, 'products', 169, 'name', 'en', '', '2026-11-29 16:06:59'),
(2639, 'products', 169, 'description', 'en', '', '2026-11-29 16:06:59'),
(2640, 'products', 169, 'badge', 'en', '', '2026-11-29 16:06:59'),
(2641, 'products', 170, 'name', 'en', '', '2026-11-29 16:07:53'),
(2642, 'products', 170, 'description', 'en', '', '2026-11-29 16:07:53'),
(2643, 'products', 170, 'badge', 'en', '', '2026-11-29 16:07:53'),
(2644, 'products', 171, 'name', 'en', '', '2026-11-29 16:08:13'),
(2645, 'products', 171, 'description', 'en', '', '2026-11-29 16:08:13'),
(2646, 'products', 171, 'badge', 'en', '', '2026-11-29 16:08:13'),
(2647, 'products', 172, 'name', 'en', '', '2026-11-29 16:08:56'),
(2648, 'products', 172, 'description', 'en', '', '2026-11-29 16:08:56'),
(2649, 'products', 172, 'badge', 'en', '', '2026-11-29 16:08:56'),
(2653, 'products', 173, 'name', 'en', '', '2026-11-29 16:10:27'),
(2654, 'products', 173, 'description', 'en', '', '2026-11-29 16:10:27'),
(2655, 'products', 173, 'badge', 'en', '', '2026-11-29 16:10:27'),
(2656, 'products', 174, 'name', 'en', '', '2026-11-29 16:56:05'),
(2657, 'products', 174, 'description', 'en', '', '2026-11-29 16:56:05'),
(2658, 'products', 174, 'badge', 'en', '', '2026-11-29 16:56:05'),
(2661, 'navigation_items', 4, 'title', 'en', '', '2026-11-29 17:04:03'),
(2662, 'navigation_items', 4, 'group_name', 'en', '', '2026-11-29 17:04:03'),
(2663, 'navigation_items', 1, 'title', 'en', '', '2026-11-30 07:57:47'),
(2664, 'navigation_items', 1, 'group_name', 'en', '', '2026-11-30 07:57:47'),
(2667, 'navigation_items', 3, 'title', 'en', '', '2026-11-30 07:58:10'),
(2668, 'navigation_items', 3, 'group_name', 'en', '', '2026-11-30 07:58:10'),
(2671, 'navigation_items', 5, 'title', 'en', '', '2026-11-30 07:59:01'),
(2672, 'navigation_items', 5, 'group_name', 'en', '', '2026-11-30 07:59:01'),
(2673, 'navigation_items', 6, 'title', 'en', '', '2026-11-30 07:59:06'),
(2674, 'navigation_items', 6, 'group_name', 'en', '', '2026-11-30 07:59:06'),
(2675, 'navigation_items', 7, 'title', 'en', '', '2026-11-30 07:59:18'),
(2676, 'navigation_items', 7, 'group_name', 'en', '', '2026-11-30 07:59:18'),
(2691, 'blogs', 10, 'title', 'en', '', '2026-11-30 08:19:39'),
(2692, 'blogs', 10, 'excerpt', 'en', '', '2026-11-30 08:19:39'),
(2693, 'blogs', 10, 'content', 'en', '<p><br></p>', '2026-11-30 08:19:39'),
(2723, 'social_links', 9, 'name', 'en', '', '2026-11-30 11:20:20'),
(2724, 'videos', 1, 'title', 'en', '', '2026-11-30 22:20:27'),
(2725, 'videos', 1, 'description', 'en', '', '2026-11-30 22:20:27'),
(2731, 'navigation_items', 27, 'title', 'en', '', '2026-12-01 21:08:58'),
(2732, 'navigation_items', 27, 'group_name', 'en', '', '2026-12-01 21:08:58'),
(2747, 'navigation_items', 18, 'title', 'en', '', '2026-12-02 22:12:33'),
(2748, 'navigation_items', 18, 'group_name', 'en', '', '2026-12-02 22:12:33'),
(2749, 'career_positions', 12, 'title', 'en', '', '2026-12-02 22:25:29'),
(2750, 'career_positions', 12, 'description', 'en', '', '2026-12-02 22:25:29'),
(2751, 'career_positions', 12, 'requirements', 'en', '', '2026-12-02 22:25:29'),
(2752, 'blogs', 11, 'title', 'en', '', '2026-12-02 23:28:10'),
(2753, 'blogs', 11, 'excerpt', 'en', '', '2026-12-02 23:28:10'),
(2754, 'blogs', 11, 'content', 'en', '<p><br></p>', '2026-12-02 23:28:10'),
(2755, 'blogs', 12, 'title', 'en', '', '2026-12-02 23:28:59'),
(2756, 'blogs', 12, 'excerpt', 'en', '', '2026-12-02 23:28:59'),
(2757, 'blogs', 12, 'content', 'en', '<p><br></p>', '2026-12-02 23:28:59'),
(2832, 'settings', 0, 'footer_credit_brands', 'en', '', '2026-12-03 11:57:16');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `delivery_partners`
--

CREATE TABLE `delivery_partners` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `url` varchar(500) NOT NULL DEFAULT '#',
  `button_text` varchar(80) DEFAULT 'Sipariş Ver',
  `color` varchar(40) DEFAULT '#00704A',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `delivery_partners`
--

INSERT INTO `delivery_partners` (`id`, `name`, `logo`, `url`, `button_text`, `color`, `active`, `sort_order`, `created_at`) VALUES
(1, 'Yemeksepeti', NULL, 'https://www.milacafe.com.tr/teslimat', 'Sipariş Ver', '#e91e63', 0, 1, '2026-11-12 02:44:38'),
(2, 'Getir Yemek', NULL, 'https://www.milacafe.com.tr/teslimat', 'Sipariş Ver', '#5d3ebc', 0, 2, '2026-11-12 02:44:38'),
(3, 'Trendyol Go', NULL, 'https://www.milacafe.com.tr/teslimat', 'Sipariş Ver', '#f27a1a', 0, 5, '2026-11-12 02:44:38'),
(4, 'Migros Yemek', NULL, 'https://www.milacafe.com.tr/teslimat', 'Sipariş Ver', '#ff6600', 0, 6, '2026-11-12 02:44:38'),
(5, 'Uber Eats: Trendyol Go', 'uploads/delivery/6af7659a747849.71537407.svg', 'https://tgoyemek.com/restoranlar/416347?utm_source=google_food_ordering&utm_medium=organic&utm_campaign=CM2826747-search-free-nonbrand-google-pas_e-tygo_ios-and-web_acq_Global&utm_term=order', 'Sipariş Ver', '#00704a', 1, 3, '2026-11-12 14:54:58'),
(6, 'Shopier', 'uploads/delivery/6af78dacc3e405.43321361.svg', 'https://www.shopier.com/milacafepatisserie', 'Sipariş Ver', '#2204b9', 1, 4, '2026-11-13 22:22:10');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `description`, `image`, `created_at`) VALUES
(9, 'Logo', NULL, 'uploads/gallery/6aff014dd4ced4.47321629.png', '2026-11-19 14:01:49'),
(10, '', NULL, 'uploads/gallery/6b00058c856fd0.01300818.jpeg', '2026-11-20 08:32:12'),
(11, '', NULL, 'uploads/gallery/6b023d121510f9.38505921.png', '2026-11-22 00:53:38'),
(12, '', NULL, 'uploads/gallery/6b023d1795bbe7.31300624.png', '2026-11-22 00:53:43'),
(13, '', NULL, 'uploads/gallery/6b023d1d06e737.11031921.png', '2026-11-22 00:53:49'),
(14, '', NULL, 'uploads/gallery/6b023d22d5fae8.44976557.png', '2026-11-22 00:53:54'),
(15, '', NULL, 'uploads/gallery/6b023d2a0acf32.53826860.png', '2026-11-22 00:54:02');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `maps`
--

CREATE TABLE `maps` (
  `id` int(11) NOT NULL,
  `title` varchar(120) DEFAULT NULL,
  `embed_url` text NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `maps`
--

INSERT INTO `maps` (`id`, `title`, `embed_url`, `sort_order`) VALUES
(2, 'Ana Şubemiz', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1561.9565707646752!2d27.183888202587276!3d38.46656651570891!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14b97d455435560d%3A0xf45a9a4088742c3!2sMila%20Cafe%20%26%20Patisserie!5e0!3m2!1str!2str!4v1790998606695!5m2!1str!2str', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `navigation_items`
--

CREATE TABLE `navigation_items` (
  `id` int(11) NOT NULL,
  `area` enum('header','footer') NOT NULL DEFAULT 'header',
  `group_name` varchar(120) DEFAULT '',
  `title` varchar(160) NOT NULL,
  `url` varchar(500) NOT NULL,
  `icon` varchar(80) DEFAULT '',
  `target_blank` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `navigation_items`
--

INSERT INTO `navigation_items` (`id`, `area`, `group_name`, `title`, `url`, `icon`, `target_blank`, `active`, `sort_order`, `created_at`) VALUES
(1, 'header', '', 'Ana Sayfa', '/', '', 0, 1, 1, '2026-10-07 16:59:06'),
(2, 'header', '', 'Menü', '/menu', '', 0, 1, 2, '2026-10-07 16:59:06'),
(3, 'header', '', 'Hakkımızda', '/about', '', 0, 1, 3, '2026-10-07 16:59:06'),
(4, 'header', '', 'Blog', '/miladan-haberler', '', 0, 1, 4, '2026-10-07 16:59:06'),
(5, 'header', '', 'Galeri', '/gallery', '', 0, 1, 5, '2026-10-07 16:59:06'),
(6, 'header', '', 'Kariyer', '/career', '', 0, 1, 6, '2026-10-07 16:59:06'),
(7, 'header', '', 'İletişim', '/contact', '', 0, 1, 7, '2026-10-07 16:59:06'),
(8, 'footer', 'Hakkımızda', 'Ana Sayfa', '/', '', 0, 1, 1, '2026-10-07 16:59:06'),
(9, 'footer', 'Hakkımızda', 'Hakkımızda', '/about.php', '', 0, 1, 2, '2026-10-07 16:59:06'),
(10, 'footer', 'Hakkımızda', 'Mila\'dan Haberler', '/miladan-haberler', '', 0, 1, 3, '2026-10-07 16:59:06'),
(11, 'footer', 'Hakkımızda', 'Galeri', '/gallery.php', '', 0, 1, 4, '2026-10-07 16:59:06'),
(12, 'footer', 'Hakkımızda', 'Kariyer', '/career.php', '', 0, 1, 5, '2026-10-07 16:59:06'),
(13, 'footer', 'Menü', 'Tüm Menü', '/menu.php', '', 0, 1, 1, '2026-10-07 16:59:06'),
(14, 'footer', 'Menü', 'Kahveler', '/menu.php', '', 0, 1, 2, '2026-10-07 16:59:06'),
(15, 'footer', 'Menü', 'Tatlılar', '/menu.php', '', 0, 1, 3, '2026-10-07 16:59:06'),
(16, 'footer', 'Menü', 'Yiyecekler', '/menu.php', '', 0, 1, 4, '2026-10-07 16:59:06'),
(17, 'footer', 'İletişim', 'Bize Ulaşın', '/contact.php', '', 0, 1, 1, '2026-10-07 16:59:06'),
(18, 'footer', 'İletişim', 'Mağazalarımız', '/magazalar', '', 0, 1, 2, '2026-10-07 16:59:06'),
(19, 'footer', 'İletişim', 'Yardım', '/contact.php', '', 0, 1, 3, '2026-10-07 16:59:06'),
(20, 'footer', 'Yasal', 'Kullanım Koşulları', '/terms', '', 0, 0, 6, '2026-10-07 16:59:06'),
(21, 'footer', 'Yasal', 'Gizlilik Politikası', '/privacy', '', 0, 0, 7, '2026-10-07 16:59:06'),
(24, 'header', '', 'Franchise', '/sayfa/franchise', '', 0, 0, 8, '2026-11-06 22:30:34'),
(25, 'footer', 'İletişim', 'Franchise', '/sayfa/franchise-hakkinda', '', 0, 1, 4, '2026-11-06 23:02:52'),
(26, 'footer', 'MİLA DELİVERY', 'Teslimat', '/delivery', '', 0, 1, 5, '2026-11-12 03:38:36'),
(27, 'footer', 'MİLA DELİVERY', 'Mağazalar', '/magazalar', '', 0, 1, 6, '2026-12-01 21:08:56');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `title` varchar(220) NOT NULL,
  `slug` varchar(240) NOT NULL,
  `content` longtext NOT NULL,
  `meta_description` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `meta_description`, `active`, `sort_order`, `created_at`) VALUES
(1, 'Franchise', 'franchise-hakkinda', '<p><img src=\"/uploads/pages/6b0d3a0ed8bb45.27109455.jpg\"></p><h2><br></h2><h2>Mila Franchise Fırsatları</h2><p><br></p><p>Mila ailesine katılmak ister misiniz?</p><p>Kaliteli kahve, taze tatlılar ve sıcak bir atmosferle büyüyen markamızın parçası olun.</p><p>Detaylı bilgi için iletişime geçin.</p><p><br></p><p>E-Posta: <a href=\"mailto:iletisim@milacafe.com.tr\" rel=\"noopener noreferrer\" target=\"_blank\">iletisim@milacafe.com.tr</a></p>', 'Mila Patisserie franchise başvurusu ve fırsatları', 1, 0, '2026-10-03 17:49:07'),
(2, 'Hikayemiz', 'hikayemiz', 'Mila Cafe & Patisserie, İzmir\'in Bayraklı ilçesinde (Osmangazi Mahallesi, Bayraklı Metro durağı yakınında) uzun süredir hizmet veren, mahalle sakinlerinin ve tatlı severlerin buluşma noktası haline gelmiş yerel bir işletmedir.', 'Mila\'nın Hikayesi', 1, 0, '2026-10-03 18:16:31');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(180) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `badge` varchar(50) DEFAULT NULL,
  `order_link` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `badge`, `order_link`, `image`, `active`, `sort_order`, `created_at`) VALUES
(15, 1, 'Küçük Çay', 'cay', '', 25.00, '', NULL, 'uploads/products/6ac64aa56b3fd8.04618667.webp', 1, 0, '2026-10-07 13:35:33'),
(18, 4, 'Patatesli Gözleme', 'patatesli-gozleme', '', 100.00, '', NULL, 'uploads/products/6afeb7ec163f85.76794618.jpeg', 1, 0, '2026-10-28 11:59:21'),
(19, 4, 'Patatesli kaşarlı Gözleme', 'patatesli-kasarli-gozleme', '', 140.00, '', NULL, 'uploads/products/6afeb93911dc62.80759603.webp', 1, 0, '2026-10-28 11:59:45'),
(20, 4, 'Kaşarlı gözleme', 'kasarli-gozleme', '', 150.00, '', NULL, 'uploads/products/6afeb750190a60.60202625.jpeg', 1, 0, '2026-10-28 11:59:57'),
(21, 4, 'Patlıcanlı Gözleme', 'patlicanli-gozleme', '', 150.00, '', NULL, 'uploads/products/6afeb60618ab80.62490162.jpeg', 1, 0, '2026-10-28 12:00:33'),
(22, 4, 'Ispanaklı kaşarlı gözleme', 'ispanakli-kasarli-gozleme', '', 140.00, '', NULL, 'uploads/products/6afeb4d38a4e00.03247914.jpeg', 1, 0, '2026-10-28 12:00:52'),
(23, 4, 'Kıymalı gözleme', 'kiymali-gozleme', 'Kaşarlı şeçenegi mevcut', 150.00, '', NULL, 'uploads/products/6afeb53000cea6.17919006.jpeg', 1, 0, '2026-10-28 12:01:06'),
(35, 2, 'Ayran Küçük', 'ayran-kucuk', '', 30.00, '', NULL, 'uploads/products/6afea467a14228.38061107.jpg', 1, 0, '2026-10-28 13:50:14'),
(36, 2, 'Ayran Büyük', 'ayran-buyuk', '', 40.00, '', NULL, 'uploads/products/6afea45fcbf220.56085683.jpg', 1, 0, '2026-10-28 13:50:32'),
(38, 2, 'Coca cola  1 LT', 'pepsi-max-1-lt', '', 100.00, '', NULL, 'uploads/products/6afec0b0d90904.42787151.jpeg', 1, 0, '2026-10-28 13:51:02'),
(39, 2, 'Sade Soda', 'sade-soda', '', 40.00, '', NULL, 'uploads/products/6afea95138d507.72249473.jpeg', 1, 0, '2026-10-28 13:51:16'),
(40, 2, 'Su', 'su', '', 20.00, '', NULL, 'uploads/products/6afea928147486.88067401.png', 1, 0, '2026-10-28 13:51:32'),
(41, 2, 'Su (Büyük)', 'su-buyuk', '', 30.00, '', NULL, 'uploads/products/6afea9107b13a7.04319731.jpg', 1, 0, '2026-10-28 13:51:49'),
(42, 5, 'MOZAİK KEK', 'mozaik-kek', '', 50.00, '', NULL, 'uploads/products/6ae1ff815a5d60.62363456.jpg', 1, 0, '2026-10-28 13:54:14'),
(43, 1, 'Türk Kahvesi', 'turk-kahvesi', '', 100.00, '', NULL, 'uploads/products/6afd7662d87ca4.24510994.jpeg', 1, 0, '2026-11-10 10:42:47'),
(44, 1, 'Sütlü Kahve', 'sutlu-kahve', '', 125.00, '', NULL, 'uploads/products/6afd76b7127bf7.82601201.jpeg', 1, 0, '2026-11-10 10:43:05'),
(45, 1, 'Latte', 'latte', 'Soğuk seçenekleri mevcut', 125.00, '', NULL, 'uploads/products/6afea64f938821.42535084.png', 1, 0, '2026-11-10 10:43:14'),
(46, 1, 'Macchiato', 'macchiato', '', 125.00, '', NULL, 'uploads/products/6afd7a1f0db265.41473397.jpeg', 1, 0, '2026-11-10 10:43:36'),
(47, 1, 'Cappuchino', 'kappuchino', '', 125.00, '', NULL, 'uploads/products/6afd7a9396abd7.90004580.jpeg', 1, 0, '2026-11-10 10:43:49'),
(48, 1, 'Espresso', 'espresso', '', 100.00, '', NULL, 'uploads/products/6afd7bfd12d0a9.62617339.jpeg', 1, 0, '2026-11-10 10:44:08'),
(50, 2, 'Meyveli soda', 'meyveli-soda', 'Meyve çeşitleri:\r\nLimonlu \r\nElmalı\r\nPortakallı\r\nKarpuz/Çilekli', 60.00, '', NULL, 'uploads/products/6afec960ea96a4.02322779.jpeg', 1, 0, '2026-11-10 10:44:41'),
(52, 2, 'Limonata', 'limonata', '', 0.00, '', NULL, 'uploads/products/6afd7cda0d51a0.69336775.jpeg', 1, 0, '2026-11-10 10:45:21'),
(53, 4, 'Kaşarlı açma', 'kasarli-acma', '', 50.00, '', NULL, 'uploads/products/6afee852ea9273.13629208.png', 1, 0, '2026-11-10 10:46:01'),
(54, 4, 'Zeytinli açma', 'zeytinli-acma', '', 50.00, '', NULL, 'uploads/products/6afd7d51442b39.99459501.jpg', 1, 0, '2026-11-10 10:46:14'),
(55, 4, 'Peynirli açma', 'peynirli-acma', '', 50.00, '', NULL, 'uploads/products/6afeb4039aa9c0.10031946.jpeg', 1, 0, '2026-11-10 10:46:25'),
(56, 4, 'Çikolatalı açma', 'cikolatali-acma', '', 50.00, '', NULL, 'uploads/products/6afd7e0ba2e1d2.93583783.jpg', 1, 0, '2026-11-10 10:46:41'),
(57, 4, 'Haşaşlı açma', 'hasasli-acma', '', 50.00, '', NULL, 'uploads/products/6afd7e4042e629.05877099.jpg', 1, 0, '2026-11-10 10:46:54'),
(58, 4, 'Tahinli açma', 'tahinli-acma', '', 50.00, '', NULL, 'uploads/products/6afd7e87f3add2.01530015.jpg', 1, 0, '2026-11-10 10:47:03'),
(64, 3, 'San Sebastian', 'san-sebastian', '', 200.00, '', NULL, 'uploads/products/6afd902a9b4ee8.75545435.jpeg', 1, 0, '2026-11-10 10:51:37'),
(66, 3, 'Profiterol', 'profiterol', '', 200.00, '', NULL, 'uploads/products/6afd809fee0246.51171707.jpg', 0, 0, '2026-11-10 10:52:16'),
(67, 3, 'Magnolya', 'magnolya', '', 200.00, '', NULL, 'uploads/products/6afd80450e0813.23451525.jpeg', 1, 0, '2026-11-10 10:54:17'),
(68, 4, 'Snickers', 'snickers', '', 100.00, '', NULL, 'uploads/products/6afd810cda2c59.87704021.jpeg', 1, 0, '2026-11-10 10:54:31'),
(70, 4, 'Pişi Patatesli', 'pisi', '', 40.00, '', NULL, 'uploads/products/6afebb8e3c73d5.60107566.jpeg', 1, 0, '2026-11-10 10:55:38'),
(71, 4, 'Menemen', 'menemen', '', 250.00, '', NULL, 'uploads/products/6afd8609425431.10294072.jpeg', 1, 0, '2026-11-10 10:55:49'),
(72, 4, 'Sahanda Yumurta', 'sahanda-yumurta', '', 200.00, '', NULL, 'uploads/products/6afd8646b38470.12037831.jpeg', 1, 0, '2026-11-10 10:56:02'),
(73, 4, 'Sucuklu Yumurta', 'sucuklu-yumurta', '', 250.00, '', NULL, 'uploads/products/6afd866a214e71.86100684.jpeg', 1, 0, '2026-11-10 10:56:15'),
(74, 4, 'Kahvaltı Tabağı', 'kahvalti-tabagi', '', 250.00, '', NULL, 'uploads/products/6afebd17311f62.58611728.png', 1, 0, '2026-11-10 10:56:31'),
(75, 4, 'Söğüş Tabağı', 'sogus-tabagi', '', 100.00, '', NULL, 'uploads/products/6afebc410fca12.56118017.png', 1, 0, '2026-11-10 10:57:02'),
(76, 4, 'Ayvalık Tost', 'ayvalik-tost', '', 250.00, '', NULL, 'uploads/products/6afd869fafbdd7.51376297.jpeg', 1, 0, '2026-11-10 10:57:31'),
(77, 4, 'Bazlama Tost', 'bazlama-tost', '', 0.00, '', NULL, '', 1, 0, '2026-11-10 10:57:43'),
(78, 4, 'Çıtır Tavuk', 'citir-tavuk', '', 0.00, '', NULL, '', 1, 0, '2026-11-10 10:58:01'),
(79, 4, 'Tavuklu Çıtır Makarna', 'tavuklu-citir-makarna', '', 0.00, '', NULL, '', 1, 0, '2026-11-10 10:58:24'),
(80, 4, 'Kıymalı Makarna', 'kiymali-makarna', '', 350.00, '', NULL, 'uploads/products/6afd8f8509d0d8.01748057.jpeg', 1, 0, '2026-11-10 10:58:58'),
(81, 4, 'Patates Kızartması', 'patates-kizartmasi', '', 0.00, '', NULL, 'uploads/products/6afd8901bb2992.11333371.jpeg', 1, 0, '2026-11-10 10:59:34'),
(82, 4, 'Salata', 'salata', '', 0.00, '', NULL, 'uploads/products/6afd92234e5d65.84793651.jpeg', 1, 0, '2026-11-10 10:59:43'),
(84, 4, 'Yaprak Sarma', 'yaprak-sarma', 'Kilo fiyatı', 400.00, '', NULL, 'uploads/products/6afd8f5e41c371.85440357.jpeg', 1, 0, '2026-11-10 11:00:08'),
(85, 4, 'Pizza (Dilim)', 'pizza-dilim', '', 70.00, '', NULL, 'uploads/products/6afd8c5541f401.50984280.jpg', 1, 0, '2026-11-10 11:00:41'),
(86, 4, 'Kumru', 'kumru', '', 70.00, '', NULL, 'uploads/products/6afd8e3a19be30.77118876.jpg', 1, 0, '2026-11-10 11:01:09'),
(87, 4, 'Kanepe Maydonozlu', 'kanepe', '', 35.00, '', NULL, 'uploads/products/6afd8e7870be68.08566923.jpg', 1, 0, '2026-11-10 11:01:22'),
(88, 4, 'Tost', 'tost', '', 70.00, '', NULL, 'uploads/products/6afd906e149ea3.56900555.jpg', 1, 0, '2026-11-10 11:01:31'),
(89, 4, 'Soğuk Sandiviç', 'soguk-sandivic', '', 0.00, '', NULL, '', 1, 0, '2026-11-10 11:02:16'),
(90, 1, 'Büyük Çay', 'buyuk-cay', '', 50.00, '', NULL, 'uploads/products/6afd9165d982f7.23399435.jpeg', 1, 0, '2026-11-10 11:07:39'),
(91, 4, 'Kaşarlı Poğaça', 'kasarli-pogaca', '', 30.00, '', NULL, 'uploads/products/6afd89429a4b76.03033352.jpg', 1, 0, '2026-11-10 11:09:09'),
(92, 4, 'Zeytinli Poğaça', 'zeytinli-pogaca', '', 30.00, '', NULL, 'uploads/products/6afd8e12e65c82.50079838.jpg', 1, 0, '2026-11-10 11:09:21'),
(93, 4, 'Peynirli Poğaça', 'peynirli-pogaca', '', 30.00, '', NULL, 'uploads/products/6afd8d7d41b5b6.42704827.jpg', 1, 0, '2026-11-10 11:09:35'),
(94, 4, 'Sosisli Poğaça', 'sosisli-pogaca', '', 30.00, '', NULL, 'uploads/products/6afd8dab28a2d0.69273891.jpg', 1, 0, '2026-11-10 11:09:52'),
(95, 4, 'Sade Poğaça', 'sade-pogaca', '', 30.00, '', NULL, 'uploads/products/6afd8dede9ed43.04682345.jpg', 1, 0, '2026-11-10 11:10:05'),
(96, 4, 'Gül Böreği', 'gul-boregi', '', 80.00, '', NULL, 'uploads/products/6afd91c506fab8.66420266.jpeg', 1, 0, '2026-11-10 11:10:25'),
(97, 4, 'Dolama Börek', 'dolama-borek', '', 80.00, '', NULL, 'uploads/products/6afd8cd5142cd3.96714343.jpg', 1, 0, '2026-11-10 11:10:55'),
(102, 4, 'Su böreği (kıymalı & peynirli)', 'su-boregi-kiyma-peynirli', '', 0.00, '', NULL, 'uploads/products/6afee6d00808b7.82996081.png', 1, 0, '2026-11-10 11:12:20'),
(103, 4, 'Talaş böreği (Hepsinden)', 'talas-boregi-hepsinden', '', 0.00, '', NULL, 'uploads/products/6afee670e423f1.37133202.jpg', 1, 0, '2026-11-10 11:12:49'),
(105, 4, 'Domates kaşarlı', 'domates-kasarli', '', 35.00, '', NULL, 'uploads/products/6afd8d1a797e63.91201612.jpg', 1, 0, '2026-11-10 11:13:47'),
(106, 5, 'Ekler (Adet)', 'ekler-adet', '', 90.00, '', NULL, 'uploads/products/6b0561572ac9c1.28270950.jpeg', 1, 0, '2026-11-13 13:20:12'),
(107, 3, 'Alaçatı Muhallebisi', 'alacati-muhallebisi', '', 200.00, '', NULL, 'uploads/products/6af990295b1027.54370726.jpg', 1, 0, '2026-11-15 10:54:09'),
(108, 3, 'supangle', 'supangle-2', '', 200.00, '', NULL, 'uploads/products/6af9909b0b6626.55404754.jpg', 1, 0, '2026-11-15 10:58:51'),
(109, 3, 'Makaron', 'makoron', '', 300.00, '', NULL, 'uploads/products/6afee95babc777.22749215.jpg', 1, 0, '2026-11-15 11:00:21'),
(110, 5, 'Sinckers', 'sinckers', '', 200.00, '', NULL, 'uploads/products/6b031d5823c918.25605278.jpg', 1, 0, '2026-11-15 11:01:41'),
(111, 3, 'Mozaik', 'mozaik', '', 200.00, '', NULL, 'uploads/products/6af9913f776ee1.22763912.jpg', 1, 0, '2026-11-15 11:02:02'),
(112, 5, 'Malaga', 'malaga', '', 200.00, '', NULL, 'uploads/products/6b022939875b57.75890229.jpg', 1, 0, '2026-11-15 11:03:09'),
(113, 3, 'Kazandibi', 'kazandibi-2', '', 200.00, '', NULL, 'uploads/products/6af991b7a4fe20.35172797.jpg', 1, 0, '2026-11-15 11:04:23'),
(114, 5, 'Şeker hamuru deniz kızlı pasta', 'seker-hamuru-deniz-kizli-pasta', 'Muz kremalı', 200.00, '', NULL, 'uploads/products/6b02d789e63935.36940564.jpg', 1, 0, '2026-11-15 11:04:51'),
(115, 3, 'Çikolata Topu', 'cikolata-topu', 'Kilo fiyatı', 700.00, '', NULL, 'uploads/products/6b092bbf3e2d16.21035606.jpeg', 1, 0, '2026-11-15 11:08:36'),
(117, 3, 'Elmalı Adet', 'elmali-adet', '', 60.00, '', NULL, 'uploads/products/6af993620bb070.28425296.jpg', 1, 0, '2026-11-15 11:11:30'),
(118, 3, 'Bomba', 'bomba', '', 50.00, '', NULL, 'uploads/products/6afee5c3ef2fa9.06494651.webp', 1, 0, '2026-11-15 11:12:35'),
(119, 3, 'Cheescake', 'cheescake', 'Limonlu- Frambuaz', 200.00, '', NULL, 'uploads/products/6af9944d1316c5.58521683.jpg', 1, 0, '2026-11-15 11:15:25'),
(120, 3, 'Sütlaç', 'sutlac', '', 200.00, '', NULL, 'uploads/products/6af9947fa3cd67.98109774.jpg', 1, 0, '2026-11-15 11:15:56'),
(121, NULL, 'Kuru pasta', 'kuru-pasta', 'Kilo Fiyatı', 700.00, '', NULL, 'uploads/products/6b02298a2d85a8.45591383.jpg', 1, 0, '2026-11-15 11:18:30'),
(122, 3, 'Triliçe', 'trilice', '', 200.00, '', NULL, 'uploads/products/6b031e449e3094.18311524.jpg', 1, 0, '2026-11-15 11:19:37'),
(123, 3, 'Rulo pasta', 'rulo-pasta', '', 200.00, '', NULL, 'uploads/products/6af996eeb8a2a1.06416922.jpeg', 1, 0, '2026-11-15 11:26:01'),
(124, 5, 'Koyun şeker hamurlu pasta', 'koyun-seker-hamur-pasta', '', 350.00, '', NULL, 'uploads/products/6af99736f1d7e8.69979340.jpeg', 1, 0, '2026-11-15 11:27:50'),
(125, 3, 'Deniz kızlı şeker hamurlu pasta', 'deniz-kizli-seker-hamurlu-pasta', '', 350.00, '', NULL, 'uploads/products/6af9977c19b680.96777063.jpeg', 1, 0, '2026-11-15 11:28:40'),
(126, 5, 'Profiterol pasta', 'profiterol-pasta', 'profiterol ve çikolatalı pasta 4-6', 750.00, '', NULL, 'uploads/products/6b031cbe797819.99795207.jpg', 1, 0, '2026-11-15 11:30:51'),
(127, 5, 'Çikolata krokan', 'cikolata-krokan', 'Çikolata ve krokan parçaçıklı 4-6 kişilik', 750.00, '', NULL, 'uploads/products/6af998a3cd4c27.00296567.jpeg', 1, 0, '2026-11-15 11:33:55'),
(128, 5, 'Antep fıstıklı  çilolatalı pasta', 'antep-fistikli-cilolatali-pasta', 'antep fıstık kreması', 750.00, '', NULL, 'uploads/products/6af999323b6dc8.23159375.jpeg', 1, 0, '2026-11-15 11:36:18'),
(129, 5, 'krokanlı', 'krokanli', 'Krokan ve beyaz çikolatalı  4-6', 750.00, '', NULL, 'uploads/products/6af999a86c6087.25871430.jpeg', 1, 0, '2026-11-15 11:38:16'),
(130, 5, 'Adet pasta', 'adet-pasta', '', 250.00, '', NULL, 'uploads/products/6af99ab864e869.93617255.jpeg', 1, 0, '2026-11-15 11:42:48'),
(131, 3, 'lear', 'lear', 'Antep fıstıklı ve frambuaz', 200.00, '', NULL, 'uploads/products/6afd74313c4526.61757623.jpeg', 1, 0, '2026-11-15 11:44:27'),
(132, 3, 'caramio', 'caramio', '', 200.00, '', NULL, 'uploads/products/6afd744beb2fa0.68689439.jpeg', 1, 0, '2026-11-15 11:46:09'),
(133, 3, 'Browni', 'browni', '', 200.00, '', NULL, 'uploads/products/6afd747623ab66.17115414.jpeg', 1, 0, '2026-11-15 11:46:46'),
(134, 1, 'Sade Kahve', 'sade-kahve', '', 120.00, '', NULL, 'uploads/products/6afea6afd22848.91977533.jpg', 1, 0, '2026-11-19 07:35:11'),
(135, 4, 'Sucuk Kaşarlı', 'sucuk-kasarli', '', 150.00, '', NULL, 'uploads/products/6afeba5f6c09a6.41677790.jpeg', 1, 0, '2026-11-19 08:59:11'),
(136, 4, 'Çikolata çilek muz', 'cikolata-cilek-muz', '', 150.00, '', NULL, 'uploads/products/6afebb322fd119.17802454.jpeg', 1, 0, '2026-11-19 09:02:42'),
(138, 2, 'coca cola', 'coca-cola', '', 85.00, '', NULL, 'uploads/products/6afec3fb71ec78.45841791.jpeg', 1, 0, '2026-11-19 09:40:11'),
(139, 2, 'Fanta', 'fanta', '', 85.00, '', NULL, 'uploads/products/6afec463588e75.38921295.jpeg', 1, 0, '2026-11-19 09:41:55'),
(140, 2, 'Sprite', 'sprite', '', 85.00, '', NULL, 'uploads/products/6afec4c78606e1.69620792.jpeg', 1, 0, '2026-11-19 09:43:35'),
(141, 2, 'Fusetea Şeftali', 'fusetea-seftali', '', 85.00, '', NULL, 'uploads/products/6afec5372e5fa5.66375330.jpeg', 1, 0, '2026-11-19 09:44:09'),
(142, 2, 'Fusetea karpuzlu', 'fusetea-karpuzlu', '', 85.00, '', NULL, 'uploads/products/6afec56ae2f9b6.58306869.jpeg', 1, 0, '2026-11-19 09:46:18'),
(143, 2, 'Fusetea Mango', 'fusetea-mango', '', 85.00, '', NULL, 'uploads/products/6afec5a9714fd5.59115282.jpeg', 1, 0, '2026-11-19 09:47:21'),
(144, 2, 'Fusetea karpuz ve çilek', 'fusetea-karpuz-ve-cilek', '', 85.00, '', NULL, 'uploads/products/6afec5dcc64495.81393451.jpeg', 1, 0, '2026-11-19 09:48:12'),
(145, 2, 'Capri-sun Safari', 'capri-sun-safari', '', 40.00, '', NULL, 'uploads/products/6afec7a741fe26.69346942.jpeg', 1, 0, '2026-11-19 09:55:51'),
(146, 2, 'Capri-sun multi vitamin', 'capri-sun-multi-vitamin', '', 40.00, '', NULL, 'uploads/products/6afec7d35fec18.52184772.jpeg', 1, 0, '2026-11-19 09:56:35'),
(147, 2, 'Cappy Şeftali meyve suyu', 'cappy-seftali-meyve-suyu', '', 40.00, '', NULL, 'uploads/products/6afecc4927aa23.21428966.jpeg', 1, 0, '2026-11-19 10:15:37'),
(148, 2, 'Cappy Atom teneke', 'cappy-atom-teneke', '', 85.00, '', NULL, 'uploads/products/6afecc7c3fd959.70213205.jpeg', 1, 0, '2026-11-19 10:16:28'),
(149, 2, 'Cappy Vişne teneke', 'cappy-visne-teneke', '', 85.00, '', NULL, 'uploads/products/6afecca9281b06.89764531.jpeg', 1, 0, '2026-11-19 10:17:13'),
(150, 2, 'Cappy Kayısı meyve suyu', 'cappy-kayisi-meyve-suyu', '', 40.00, '', NULL, 'uploads/products/6afeccddd83b63.21652904.jpeg', 1, 0, '2026-11-19 10:18:05'),
(151, 2, 'Cappy Karışık meyve suyu', 'cappy-karisik-meyve-suyu', '', 40.00, '', NULL, 'uploads/products/6afecd158944a8.46132012.jpeg', 1, 0, '2026-11-19 10:19:01'),
(152, 2, 'Cappy Şeftali teneke', 'cappy-seftali-teneke', '', 85.00, '', NULL, 'uploads/products/6afece23074df7.04218023.jpeg', 1, 0, '2026-11-19 10:23:31'),
(153, 2, 'Cappy atom meyve suyu', 'cappy-atom-meyve-suyu', '', 40.00, '', NULL, 'uploads/products/6afecec8976209.01735080.jpeg', 1, 0, '2026-11-19 10:26:16'),
(154, 5, 'Vişne çikolatalı', 'visne-cikolatali', 'Vişne ve çikolatalı 4-6 kişilik', 750.00, '', NULL, 'uploads/products/6afed2f538bd60.54014668.jpeg', 1, 0, '2026-11-19 10:44:05'),
(155, 5, 'Çikolatalı pasta', 'cikolatali-pasta', '4-6 kişilikleri mevcüt', 750.00, '', NULL, 'uploads/products/6afed3db6e1388.82292943.jpeg', 1, 0, '2026-11-19 10:47:18'),
(156, 5, 'Muz Çikolata', 'muz-cikolata', '4-6 kişilikleri mevcut', 750.00, '', NULL, 'uploads/products/6afed45a56d1c5.08161133.jpeg', 1, 0, '2026-11-19 10:49:34'),
(157, 5, 'Muzlu çikolata', 'muzlu-cikolata', '', 200.00, '', NULL, 'uploads/products/6afed4b60f50b0.82055110.jpeg', 1, 0, '2026-11-19 10:51:34'),
(158, 4, 'Kandil Simiti', 'kandil-simiti', 'Sadece kandil gününde', 10.00, 'Kandil gününe özel', NULL, 'uploads/products/6b0226d426b872.87988731.png', 1, 0, '2026-11-21 23:18:44'),
(159, 4, 'Simit', 'simit', '', 20.00, '', NULL, 'uploads/products/6b0227541aec77.88418702.jpg', 1, 0, '2026-11-21 23:19:11'),
(160, 5, 'Dubai Bombası', 'dubai-bombasi', '', 60.00, '', NULL, 'uploads/products/6b02289a0c7925.53266528.png', 1, 0, '2026-11-21 23:26:18'),
(161, 9, 'Soğuk Baklava', 'soguk-baklava', '', 1500.00, '', NULL, 'uploads/products/6b0234cc417e82.23352708.png', 1, 0, '2026-11-22 00:18:20'),
(162, 9, 'Cevizli Baklava', 'cevizli-baklava', '', 1000.00, '', NULL, 'uploads/products/6b0236c2947365.80639350.png', 1, 0, '2026-11-22 00:26:42'),
(163, 11, 'Ramazan Pidesi', 'ramazan-pidesi', 'Sadece Ramazan Bayramında çıkartılıyor', 0.00, '', NULL, 'uploads/products/6b024997b07fa8.09789940.jpg', 1, 25, '2026-11-22 01:47:03'),
(164, 5, 'Vişneli pasta', 'visneli-pasta', '', 900.00, '', NULL, 'uploads/products/6b02d7e4639c51.96842494.jpg', 1, 0, '2026-11-22 11:54:12'),
(165, 5, 'Meyveli Pasta', 'meyveli-pasta', '', 900.00, '', NULL, 'uploads/products/6b02d8103228b6.99122202.jpg', 1, 0, '2026-11-22 11:54:56'),
(167, 5, 'Lotus Ekler', 'lotus-ekler', '', 95.00, '', NULL, 'uploads/products/6b0561203facc2.20777891.jpeg', 1, 0, '2026-11-24 10:04:16'),
(168, 5, 'Special Pasta', 'special-pasta', '', 0.00, '', NULL, 'uploads/products/6b0561f9150c93.61299687.jpeg', 1, 80, '2026-11-24 10:07:53'),
(169, 3, 'Islak Kek', 'islak-kek', '', 0.00, '', NULL, 'uploads/products/6b0c4da3a56645.73163931.jpeg', 1, 0, '2026-11-29 16:06:59'),
(170, 5, 'TARÇINLI KEK', 'tarcinli-kek', '', 50.00, '', NULL, 'uploads/products/6b0c4dd9116da8.11512949.jpeg', 1, 0, '2026-11-29 16:07:53'),
(171, NULL, 'LİMONLU KEK', 'limonlu-kek', '', 0.00, '', NULL, 'uploads/products/6b0c4ded9d7189.90342534.jpeg', 1, 50, '2026-11-29 16:08:13'),
(172, 5, 'LİMONLU KEK', 'limonlu-kek-2', '', 50.00, '', NULL, 'uploads/products/6b0c4e18c7a6b1.52016479.jpeg', 1, 0, '2026-11-29 16:08:56'),
(173, 4, 'Selanik Gevreği', 'selanik-gevregi', '', 0.00, '', NULL, 'uploads/products/6b0c4e73e7d8f5.15873768.jpeg', 1, 0, '2026-11-29 16:10:27'),
(174, 4, 'Yeşil ve Siyah Zeytin', 'yesil-ve-siyah-zeytin', '', 0.00, '', NULL, 'uploads/products/6b0c5925b5d292.86289359.jpeg', 1, 0, '2026-11-29 16:56:05');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `product_attributes`
--

CREATE TABLE `product_attributes` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `attr_key` varchar(120) NOT NULL,
  `attr_value` text NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `product_attributes`
--

INSERT INTO `product_attributes` (`id`, `product_id`, `attr_key`, `attr_value`, `sort_order`) VALUES
(16, 107, 'muhalebi', '', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `product_order_links`
--

CREATE TABLE `product_order_links` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `url` varchar(500) NOT NULL,
  `color` varchar(20) DEFAULT '#006241',
  `sort_order` int(11) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `product_order_links`
--

INSERT INTO `product_order_links` (`id`, `product_id`, `name`, `logo`, `url`, `color`, `sort_order`, `active`) VALUES
(10, 109, 'Uber Eats', 'uploads/delivery/ol_6afee95bac5265.95319830.svg', 'https://tgoyemek.com/restoranlar/416347#tatlilar', '#006241', 0, 1),
(16, 106, 'Uber Eats Trenyol Go', 'uploads/delivery/ol_6af8c499703d15.06324610.svg', 'https://tgoyemek.com/restoranlar/416347', '#006241', 0, 1),
(17, 106, 'Neyiyelim', 'uploads/delivery/ol_6b02e39397db69.92976416.webp', 'https://www.neyiyelim.com/restaurants/36251', '#c2000a', 1, 1),
(18, 42, 'Shopier', 'uploads/delivery/ol_6af9ecd16a3d30.39896464.svg', 'https://www.shopier.com/milacafepatisserie/52323910', '#0046b8', 0, 1),
(19, 42, 'Resmi Mağaza', 'uploads/delivery/ol_6b0856c1453690.86604298.png', 'https://hesap.milacafe.com.tr/shop/mozai̇k-kek-8', '#050505', 1, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `promo_ribbons`
--

CREATE TABLE `promo_ribbons` (
  `id` int(10) UNSIGNED NOT NULL,
  `left_text` varchar(255) NOT NULL DEFAULT '',
  `link_text` varchar(160) NOT NULL DEFAULT '',
  `link_url` varchar(500) NOT NULL DEFAULT '#',
  `left_bg` varchar(7) NOT NULL DEFAULT '#0B6B4F',
  `left_text_color` varchar(7) NOT NULL DEFAULT '#FFFFFF',
  `link_color` varchar(7) NOT NULL DEFAULT '#F5D76E',
  `right_text` text NOT NULL,
  `right_bg` varchar(7) NOT NULL DEFAULT '#F4F1EC',
  `right_text_color` varchar(7) NOT NULL DEFAULT '#1B1319',
  `show_left` tinyint(1) NOT NULL DEFAULT 1,
  `show_close` tinyint(1) NOT NULL DEFAULT 1,
  `link_new_tab` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `promo_ribbons`
--

INSERT INTO `promo_ribbons` (`id`, `left_text`, `link_text`, `link_url`, `left_bg`, `left_text_color`, `link_color`, `right_text`, `right_bg`, `right_text_color`, `show_left`, `show_close`, `link_new_tab`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Kurumsal hediyeler, kurumlara özel fiyatlarıyla', 'ornek.com\'da', '#', '#1a1919', '#ffffff', '#f5d76e', '1250 TL VE ÜZERİ SİPARİŞLERİNİZDE <strong>KARGO BEDAVA!</strong>', '#f4f1ec', '#1b1319', 0, 0, 1, 1, 0, '2026-12-04 12:47:05', '2026-12-04 14:42:51'),
(2, '', '', '#', '#0b6b4f', '#ffffff', '#f5d76e', '1250 TL VE ÜZERİ SİPARİŞLERİNİZDE <strong>KARGO BEDAVA!</strong>', '#f4f1ec', '#1b1319', 1, 1, 1, 0, 0, '2026-12-04 14:35:55', '2026-12-04 14:36:03');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('about_gallery_sub', ''),
('about_gallery_title', 'Mağazamızdan kareler'),
('about_hero_image', 'uploads/home/6aeb6fb07680c4.68270413.png'),
('about_hero_sub', 'Mila; kahve, tatlı ve keyifli sohbetler için tasarlanmış sıcak bir buluşma noktasıdır.'),
('about_mission_text', ''),
('about_mission_title', 'Misyonumuz'),
('about_promise_text', ''),
('about_promise_title', 'Mila sözü'),
('about_story_kicker', 'Hikâyemiz'),
('about_story_title', 'Her fincanda özen,\r\nher lokmada keyif.'),
('about_text', 'Mila; kahve, tatlı ve keyifli sohbetler için tasarlanmış sıcak bir buluşma noktasıdır.'),
('about_values_sub', 'Üç temel değerimiz'),
('about_values_title', 'Neler sunuyoruz?'),
('about_visit_text', ''),
('about_visit_title', 'Bizi ziyaret edin'),
('address', 'Osmangazi, 617. Sk. No:1A, 35535 Bayraklı/İzmir'),
('app_store_url', ''),
('career_how_text', 'Özgeçmişini merhaba@milacafe.com adresine gönderebilir veya İletişim sayfasından bize yazabilirsin. Uygun adayları en kısa sürede ararız.'),
('career_how_title', 'Nasıl başvururum?'),
('career_intro', 'Mila\'da sadece kahve servis etmiyoruz; misafirlerimize sıcak bir mola sunuyoruz. Ekibimizde güler yüz, özen ve takım ruhu ön planda. Kariyerine bizimle yön vermek istersen açık pozisyonlarımıza göz atabilirsin.'),
('career_subtitle', 'Mila ailesine katıl, kahve ve tatlı tutkunu bir ekibin parçası ol.'),
('career_title', 'Kariyer'),
('delivery_getir', '#'),
('delivery_migros', '#'),
('delivery_trendyol', '#'),
('delivery_yemeksepeti', '#'),
('description', 'Mila Patisserie & Cafe - Kahve, pasta, tatlı ve keyifli anlar.'),
('enabled_languages', '[\"tr\"]'),
('favicon', 'uploads/favicon/6afebb1c6cf755.30790203.png'),
('footer_col1_title', 'Hakkımızda'),
('footer_col2_title', 'Menü'),
('footer_col3_title', 'İletişim'),
('footer_col4_title', 'Mila Delivery'),
('footer_copy', ''),
('footer_credit_brands', '0'),
('header_cta1_text', 'Bize Ulaşın'),
('header_cta1_url', '/contact'),
('header_cta2_text', 'Menüyü Gör'),
('header_cta2_url', '/menu'),
('header_store_text', 'Şubelerimiz'),
('header_store_url', '/contact#subelerimiz'),
('home_blog_sub', 'Kahve kültürü, tatlı rehberi ve haberler.'),
('home_blog_title', 'Mila\'dan yazılar'),
('home_cats_sub', 'Kahve, tatlı ve günün tüm güzel eşlikçileri.'),
('home_cats_title', 'Favori kategorini seç'),
('home_cta_btn', 'Yol Tarifi & İletişim'),
('home_cta_text', ''),
('home_cta_title', 'Bizi ziyaret edin'),
('home_cta_url', '/contact'),
('home_feat_sub', 'Bugün ne alacağınıza karar veremediyseniz buradan başlayın.'),
('home_feat_title', 'Çok sevilenler'),
('home_gallery_sub', 'Sıcak bir mola, taze lezzetler ve samimi bir atmosfer.'),
('home_gallery_title', 'Mağazamızdan kareler'),
('home_promo_btn', 'Menüyü İncele'),
('home_promo_image', 'uploads/home/6aeb7460a15ba0.32904239.png'),
('home_promo_kicker', 'Sezonun lezzeti'),
('home_promo_text', 'İyi kahve, iyi tatlı, iyi sohbet. Günün en güzel molası burada başlar.'),
('home_promo_title', 'Günün en güzel molası burada.'),
('home_promo_url', '/menu'),
('home_story_btn', 'Hikâyemizi Keşfet'),
('home_story_image', 'uploads/home/6aeb72cf349031.40876774.png'),
('home_story_kicker', 'Mila Hikâyesi'),
('home_story_text', 'Mila Cafe & Patisserie, İzmir\'in Bayraklı ilçesinde (Osmangazi Mahallesi, Bayraklı Metro durağı yakınında) uzun süredir hizmet veren, mahalle sakinlerinin ve tatlı severlerin buluşma noktası haline gelmiş yerel bir işletmedir.'),
('home_story_title', 'Her fincanda özen,\r\nher lokmada keyif.'),
('home_story_url', '/sayfa/hikayemiz'),
('home_v1_text', 'Espresso bazlı içeceklerden soğuk kahvelere, dengeli aroma ve tutarlı lezzet. Her fincan özenle hazırlanır.'),
('home_v1_title', 'Özenli Kahve'),
('home_v2_text', 'Günlük hazırlanan pasta, cheesecake, kurabiye ve mevsimlik lezzetler. Tazelik her zaman önceliğimiz.'),
('home_v2_title', 'Taze Tatlılar'),
('home_v3_text', 'Arkadaşlarınla, ailenle veya kendinle güzel bir mola için rahat ve samimi bir alan.'),
('home_v3_title', 'Sıcak Atmosfer'),
('home_values_sub', 'İzmir Bayraklı\'da kahve ve tatlı keyfi için durak noktanız.'),
('home_values_title', 'Neden Mila?'),
('logo', 'uploads/logo/6af9eb7f2b1053.96482406.png'),
('logo_footer', 'uploads/logo_footer/6b04e3b6e27d42.52427616.png'),
('play_store_url', ''),
('site_name', 'Mila Patisserie & Cafe'),
('tagline', 'Günün en güzel lezzetleri, tek menüde.');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `eyebrow` varchar(160) DEFAULT '',
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `button_text` varchar(100) DEFAULT '',
  `button_url` varchar(255) DEFAULT '',
  `image` varchar(500) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `sliders`
--

INSERT INTO `sliders` (`id`, `eyebrow`, `title`, `description`, `button_text`, `button_url`, `image`, `active`, `sort_order`, `created_at`) VALUES
(7, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Menüyü Keşfet', '/menu', 'uploads/sliders/6ac18fcf9f18b6.44822850.png', 1, 1, '2026-10-03 02:04:52'),
(8, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', '', '/menu', 'uploads/sliders/6ac19032ec7e06.73186290.jpg', 1, 2, '2026-10-03 02:12:38'),
(9, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Göz at', '/menu', 'uploads/sliders/6ac645c42c9a87.38036578.jpg', 1, 2, '2026-10-03 02:26:06'),
(10, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Kuyebiyeleri keşfet', '/menu', 'uploads/sliders/6ac639c4ad3b52.36057027.png', 1, 3, '2026-10-07 12:16:43'),
(11, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Explore the Menu', '/menu', 'uploads/sliders/6ac653e363ae50.81203942.png', 1, 4, '2026-10-07 14:14:59'),
(12, 'Mila Patisserie & Cafe', 'Sıcacık boyoz', '', 'Explore the Menu', '/menu', 'uploads/sliders/6ae733229e01f2.44517646.jpg', 1, 5, '2026-11-01 12:40:02'),
(13, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Explore the Menu', '/menu', 'uploads/sliders/6ae74df3e4b334.69763928.png', 1, 6, '2026-11-01 14:34:27'),
(14, 'Mila Patisserie & Cafe', 'Kahve keyfine, tatlı bir mola.', '', 'Menüyü Keşfet', '/menu', 'uploads/sliders/6b023beca225f0.73319591.png', 1, 6, '2026-11-22 00:48:44');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `social_links`
--

CREATE TABLE `social_links` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `icon` varchar(80) DEFAULT 'fa-link',
  `url` varchar(500) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `social_links`
--

INSERT INTO `social_links` (`id`, `name`, `icon`, `url`, `sort_order`) VALUES
(5, 'Instagram', 'fa-instagram', 'https://instagram.com/milacafebayrakli', 0),
(6, 'Facebook', 'fa-facebook-f', 'https://www.facebook.com/p/Mila-Cafe-Patisseries-100067926326476/?locale=tr_TR', 1),
(7, 'X', 'fa-x-twitter', 'https://x.com/milapatisserie', 3),
(9, 'YouTube', 'fa-youtube', 'https://www.youtube.com/@MilaCafePatisserie', 4);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `name` varchar(180) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(120) DEFAULT '',
  `district` varchar(120) DEFAULT '',
  `phone` varchar(60) DEFAULT '',
  `hours` varchar(180) DEFAULT '',
  `map_url` varchar(500) DEFAULT '',
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `stores`
--

INSERT INTO `stores` (`id`, `name`, `address`, `city`, `district`, `phone`, `hours`, `map_url`, `lat`, `lng`, `active`, `sort_order`, `created_at`) VALUES
(1, 'Mila Cafe & Patisserie (Bayraklı)', 'Osmangazi, 617. Sk. No:1A, 35535 Bayraklı/İzmir', 'İzmir', 'Bayraklı', '', '', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3123.927787730867!2d27.1830594!3d38.4662284!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14b97d455435560d%3A0xf45a9a4088742c3!2sMila%20Cafe%20%26%20Patisserie!5e0!3m2!1str!2str!4v1794703502615!5m2!1str!2str', NULL, NULL, 1, 1, '2026-11-15 00:45:35'),
(2, 'Mila Cafe Restaurant (Bayındır)', 'Sadıkpaşa, Menderes Blv. No:20/B, 35840 Bayındır/İzmir', 'İzmir', 'Bayındır', '', '', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3134.688301263288!2d27.637587452183695!3d38.217132699586436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14b9150074cee237%3A0xcef8fe5aad995d29!2zTWlsYSBDYWZlIEJhecSxbmTEsXI!5e0!3m2!1str!2str!4v1794706468423!5m2!1str!2str', NULL, NULL, 1, 2, '2026-11-15 01:34:44');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `slug` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `embed_url` varchar(500) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `videos`
--

INSERT INTO `videos` (`id`, `title`, `slug`, `description`, `embed_url`, `thumbnail`, `active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Kahvaltı keyfi', 'kahvalti-keyfi', '', 'https://www.instagram.com/p/DLKQeFFKE-R/', 'uploads/videos/6b0df6ab9f0cb9.88264531.png', 1, 0, '2026-11-30 22:20:27', '2026-11-30 22:37:43');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Tablo için indeksler `admin_activity`
--
ALTER TABLE `admin_activity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `idx_admin` (`admin_id`);

--
-- Tablo için indeksler `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_announcements_active` (`status`,`sort_order`,`id`);

--
-- Tablo için indeksler `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `business_hours`
--
ALTER TABLE `business_hours`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `career_positions`
--
ALTER TABLE `career_positions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Tablo için indeksler `contact_items`
--
ALTER TABLE `contact_items`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `content_translations`
--
ALTER TABLE `content_translations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_content_translation` (`entity_type`,`entity_id`,`field_name`,`lang`),
  ADD KEY `idx_content_translation_lookup` (`entity_type`,`entity_id`,`lang`);

--
-- Tablo için indeksler `delivery_partners`
--
ALTER TABLE `delivery_partners`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `maps`
--
ALTER TABLE `maps`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `navigation_items`
--
ALTER TABLE `navigation_items`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_token` (`token`),
  ADD KEY `idx_admin` (`admin_id`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Tablo için indeksler `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Tablo için indeksler `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Tablo için indeksler `product_order_links`
--
ALTER TABLE `product_order_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Tablo için indeksler `promo_ribbons`
--
ALTER TABLE `promo_ribbons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_promo_ribbons_active` (`status`,`sort_order`,`id`);

--
-- Tablo için indeksler `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Tablo için indeksler `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `videos_slug` (`slug`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `admin_activity`
--
ALTER TABLE `admin_activity`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Tablo için AUTO_INCREMENT değeri `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `business_hours`
--
ALTER TABLE `business_hours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `career_positions`
--
ALTER TABLE `career_positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Tablo için AUTO_INCREMENT değeri `contact_items`
--
ALTER TABLE `contact_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Tablo için AUTO_INCREMENT değeri `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `content_translations`
--
ALTER TABLE `content_translations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3129;

--
-- Tablo için AUTO_INCREMENT değeri `delivery_partners`
--
ALTER TABLE `delivery_partners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Tablo için AUTO_INCREMENT değeri `maps`
--
ALTER TABLE `maps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `navigation_items`
--
ALTER TABLE `navigation_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Tablo için AUTO_INCREMENT değeri `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- Tablo için AUTO_INCREMENT değeri `product_attributes`
--
ALTER TABLE `product_attributes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Tablo için AUTO_INCREMENT değeri `product_order_links`
--
ALTER TABLE `product_order_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Tablo için AUTO_INCREMENT değeri `promo_ribbons`
--
ALTER TABLE `promo_ribbons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Tablo için AUTO_INCREMENT değeri `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Tablo için AUTO_INCREMENT değeri `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `product_attributes`
--
ALTER TABLE `product_attributes`
  ADD CONSTRAINT `product_attributes_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
