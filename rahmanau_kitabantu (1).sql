-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 14 Mar 2026 pada 21.39
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rahmanau_kitabantu`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bantuans`
--

CREATE TABLE `bantuans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `target_dana` decimal(15,2) NOT NULL,
  `deskripsi` text NOT NULL,
  `status` enum('pending','disetujui','ditolak') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bantuans`
--

INSERT INTO `bantuans` (`id`, `user_id`, `judul`, `gambar`, `target_dana`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'tes', 'bantuans/1.png', 10000000.00, 'qwertyuiop[asdfghjkl;zxcvbnm,ukjtygfvkujy', 'disetujui', '2025-10-21 21:36:27', '2025-10-21 21:38:36'),
(3, 1, 'Bantuan Dana makan', 'bantuans/R4kIKHvWHMV2u9yKPSCRVWKza0u0caE19EycIRt6.jpg', 10000000.00, 'membutuhkan dana tambahan untuk biaya makan dikarenakan banyaknya anak anak', 'disetujui', '2025-11-09 23:47:26', '2025-11-09 23:48:19'),
(4, 1, 'tes', NULL, 10000000.00, 'ujyhgk,jumynhfgvku,jmy', 'disetujui', '2025-12-12 22:21:43', '2025-12-13 02:37:43'),
(5, 8, 'Bantuan Bencana Alam', NULL, 3000000000.00, 'Untuk membantu Korban terdampak bencana alam', 'disetujui', '2025-12-14 20:28:51', '2025-12-14 20:40:53'),
(6, 11, 'bantuan bencana aceh', NULL, 100000000.00, 'butuh dana untuk kebutuhan ,seperti makan minum dll', 'disetujui', '2025-12-14 20:40:24', '2025-12-14 20:40:55'),
(7, 15, 'Bantuan Bencana Alam 2', 'bantuans/eWFGWI5P7N6qe3m7lmwui7eWecxLFU6l7vmgblUe.jpg', 1000000000.00, 'Untuk membantu korban terdampak bencana', 'disetujui', '2025-12-14 22:58:33', '2025-12-14 23:04:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `donasis`
--

CREATE TABLE `donasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bantuan_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `metode` varchar(255) NOT NULL DEFAULT 'transfer',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `donasis`
--

INSERT INTO `donasis` (`id`, `user_id`, `bantuan_id`, `jumlah`, `metode`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 50000.00, 'ewallet', 'sukses', '2025-10-22 13:57:20', '2025-10-22 14:12:41'),
(2, 3, 1, 50000.00, 'ewallet', 'sukses', '2025-10-26 15:18:49', '2025-10-27 00:34:50'),
(3, 3, 3, 1000000.00, 'ewallet', 'sukses', '2025-11-09 23:54:23', '2025-11-09 23:55:25'),
(4, 3, 3, 1000000.00, 'transfer', 'sukses', '2025-12-13 01:15:27', '2025-12-13 01:36:15'),
(5, 3, 3, 100000.00, 'transfer', 'sukses', '2025-12-13 01:15:53', '2025-12-13 01:36:12'),
(6, 3, 1, 10000.00, 'transfer', 'sukses', '2025-12-13 01:16:18', '2025-12-13 01:54:23'),
(7, 3, 3, 100000.00, 'transfer', 'sukses', '2025-12-13 01:17:30', '2025-12-13 01:35:51'),
(8, 3, 3, 50000.00, 'transfer', 'sukses', '2025-12-13 01:25:33', '2025-12-13 01:30:40'),
(9, 3, 3, 50000.00, 'transfer', 'sukses', '2025-12-13 01:45:40', '2025-12-13 01:45:40'),
(10, 3, 3, 200000.00, 'transfer_bank', 'sukses', '2025-12-13 01:52:33', '2025-12-13 01:52:33'),
(11, 4, 4, 5000000.00, 'transfer_bank', 'sukses', '2025-12-13 02:38:23', '2025-12-13 02:38:23'),
(12, 7, 3, 1000.00, 'transfer_bank', 'sukses', '2025-12-14 17:45:35', '2025-12-14 17:45:35'),
(13, 8, 3, 800000.00, 'transfer_bank', 'sukses', '2025-12-14 17:48:58', '2025-12-14 17:48:58'),
(14, 11, 3, 25000.00, 'transfer_bank', 'sukses', '2025-12-14 19:42:39', '2025-12-14 19:42:39'),
(15, 11, 3, 1000000.00, 'transfer_bank', 'sukses', '2025-12-14 20:17:23', '2025-12-14 20:17:23'),
(16, 11, 3, 2000000.00, 'transfer_bank', 'sukses', '2025-12-14 20:17:59', '2025-12-14 20:17:59'),
(17, 12, 5, 2500000.00, 'transfer_bank', 'sukses', '2025-12-14 20:46:33', '2025-12-14 20:46:33'),
(18, 12, 5, 2500000.00, 'transfer_bank', 'sukses', '2025-12-14 20:57:25', '2025-12-14 20:57:25'),
(19, 12, 6, 50000000.00, 'transfer_bank', 'sukses', '2025-12-14 20:57:42', '2025-12-14 20:57:42'),
(20, 13, 6, 10000000.00, 'transfer_bank', 'sukses', '2025-12-14 21:18:53', '2025-12-14 21:18:53'),
(21, 15, 6, 10000.00, 'transfer_bank', 'sukses', '2025-12-14 22:50:06', '2025-12-14 22:50:06'),
(22, 16, 6, 2000000.00, 'transfer_bank', 'sukses', '2025-12-14 22:50:28', '2025-12-14 22:50:28'),
(23, 17, 7, 9000000.00, 'transfer_bank', 'sukses', '2025-12-21 19:04:01', '2025-12-21 19:04:01'),
(24, 17, 7, 5000000.00, 'transfer_bank', 'sukses', '2025-12-21 19:30:30', '2025-12-21 19:30:40'),
(25, 17, 7, 10000000.00, 'transfer_bank', 'sukses', '2025-12-21 19:31:48', '2025-12-21 19:32:21'),
(26, 17, 7, 5000000.00, 'transfer_bank', 'sukses', '2025-12-21 19:33:02', '2025-12-21 19:33:07'),
(27, 18, 7, 10000000000.00, 'transfer_bank', 'gagal', '2026-01-15 04:55:34', '2026-01-31 09:59:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_10_22_035501_add_role_to_users_table', 2),
(6, '2025_10_22_041202_create_bantuans_table', 3),
(7, '2025_10_22_044749_create_donasis_table', 4),
(8, '2025_10_22_211720_create_notifications_table', 5),
(9, '2025_12_13_085726_add_is_verified_to_users_table', 6),
(10, '2025_12_13_092126_create_penerima_requests_table', 7),
(11, '2025_12_28_044811_create_penyaluran_danas_table', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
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

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('1c7cc270-c03b-427c-b406-1107aa565977', 'App\\Notifications\\DonasiStatusNotification', 'App\\Models\\User', 18, '{\"judul\":\"Update Donasi\",\"pesan\":\"Donasi kamu telah gagal.\",\"donasi_id\":27,\"bantuan_id\":\"7\",\"jumlah\":\"10000000000.00\",\"status\":\"gagal\",\"waktu\":\"2026-01-31 17:59:13\"}', NULL, '2026-01-31 09:59:13', '2026-01-31 09:59:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('rahmanadihidayat1210@gmail.com', '$2y$12$INzjq.52fZ7OEBVVYThBru7MnAcE0uwtNstVlb2vMh4j2PE08Lsx6', '2025-12-21 18:54:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerima_requests`
--

CREATE TABLE `penerima_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `alasan` text NOT NULL,
  `dokumen` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penerima_requests`
--

INSERT INTO `penerima_requests` (`id`, `user_id`, `no_hp`, `alamat`, `alasan`, `dokumen`, `status`, `created_at`, `updated_at`) VALUES
(2, 3, '89647834567834786', 'fvyhujbgtnfkujtgbdfjuyhtgdyjhm', 'ujyhtgfkujythbgnfujnk', NULL, 'approved', '2025-12-13 02:34:44', '2025-12-13 02:34:51'),
(3, 5, '081234567788', 'Karanglewas, Banyumas', 'Membuka bantuan donasi untuk trman-trman terdampak musibah', NULL, 'approved', '2025-12-13 02:43:39', '2025-12-14 17:45:43'),
(4, 7, '089872266574', 'amikom purwokwrro', 'butuh bantuan bang dan saya igin bantuan', NULL, 'approved', '2025-12-14 17:46:49', '2025-12-14 17:47:06'),
(5, 8, '089912341234', 'Banyumas, jawa Tengah', 'Untuk Membantu Korban Terdampak bencana', NULL, 'approved', '2025-12-14 19:45:52', '2025-12-14 20:27:08'),
(6, 11, '083861636912', 'Tegal, Jawa Tengah', 'uyt6frbgdxcvjmyhrfvsxdjbntghy', NULL, 'approved', '2025-12-14 20:39:16', '2025-12-14 20:39:31'),
(7, 15, '872873872387238', 'gsgdshagshdghd', 'sdassfsfasdshgwagsdghdgshgdhaasdfsdsdsdasdsdadadadad', 'verifikasi/O5oDmuJEQjxNCqiNCBox3j68F02T2i9AUbIgVHTk.pdf', 'approved', '2025-12-14 22:53:07', '2025-12-14 22:55:32'),
(9, 17, '083861636923', 'trxsdjtrdyjtdkytdyktgdkytfgkufyukufgu', 'uyjfuktyfkutgfkuytfgujgyiugoihoijpojjli', 'verifikasi/y6FzOpCmav3Lo4NeVrXvM2sVlv1WFj2icqTyV5IM.png', 'pending', '2025-12-21 21:24:54', '2025-12-21 21:24:54'),
(10, 18, '0814561578562', 'kene bae aja bada reang', 'butuh dana untuk main crypto', NULL, 'rejected', '2026-01-15 04:54:57', '2026-01-31 09:59:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyaluran_danas`
--

CREATE TABLE `penyaluran_danas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bantuan_id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jumlah` bigint(20) NOT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penyaluran_danas`
--

INSERT INTO `penyaluran_danas` (`id`, `bantuan_id`, `admin_id`, `tanggal`, `jumlah`, `bukti`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2025-12-28', 50000, 'penyaluran/klsCACf443S0ywf8B6DMSCtNbw1hp6ACT2lgE6ac.jpg', 'dana sudah kami salurkan', '2025-12-27 22:01:04', '2025-12-27 22:01:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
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
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'donatur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_verified`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Rahman', 'rahman@example.com', NULL, '$2y$12$C.JojoN9CCDj29PNLvzBPu74LUtxJfkXYrNnZiaq90/L8DRFfE7mW', 1, 'PF5YIRx68S5ENOQMW5GdiVIJ5NxWKh6iaUaW8H2DH5XAHBu2HVSnnGTT0Yyy', '2025-10-21 20:53:45', '2025-10-21 21:24:48', 'penerima'),
(2, 'admin', 'admin@example.com', NULL, '$2y$12$vBBaFcx1tA9e9zkvWdXHguE9L9wEBetObvQt.Vtm7CJ8fdx4oTryq', 0, NULL, '2025-10-21 21:37:24', '2025-10-21 21:37:24', 'admin'),
(3, 'donat', 'donat@example.com', NULL, '$2y$12$fPrCIrGHj83.P5FC1C5cQuI574a0f.m9phTO5lCJAYj9IOLzg/ZEW', 1, NULL, '2025-10-21 21:41:23', '2025-12-13 02:34:51', 'penerima'),
(4, 'testing123', 'testing123@gmail.com', NULL, '$2y$12$ffODC67xCgZWo7uNabUyhejqu0ahvBTMynrSj34gDpEXp4PO/zwg6', 0, NULL, '2025-12-13 02:36:46', '2025-12-13 02:36:46', 'donatur'),
(5, 'Dika', 'handika@gmail.com', NULL, '$2y$12$TlA3S5SgkkzyHCirRwINbONrThxtgzLNY7qONMrU2b02RKzaXnPrq', 1, NULL, '2025-12-13 02:17:36', '2025-12-14 17:45:43', 'penerima'),
(6, 'tesman', 'tesman@gmail.com', NULL, '$2y$12$dkKMB/ViTSRmh8IPUngUNuJ2wZUOxuocp6oSHDvpiQ0b6M2OSq99q', 0, NULL, '2025-12-13 04:47:13', '2025-12-13 04:47:13', 'donatur'),
(7, 'youma', 'youma@gmail.com', NULL, '$2y$12$Jr/AnxUX7DWjF32Zb4Z8LOP1SXzlK6atAe7J2Iu4kGqfcX7CJ8Mou', 1, NULL, '2025-12-14 17:45:15', '2025-12-14 17:47:06', 'penerima'),
(8, 'dika2', 'handika2@gmail.com', NULL, '$2y$12$o/ZvjQmvPhRyb9Bt3KwiMOTmsIcqRvg6Y0ilKaRl62IkxCMElQv9K', 1, NULL, '2025-12-14 17:48:12', '2025-12-14 20:27:08', 'penerima'),
(9, 'rahman adi hidayat', 'rahmanadihidayat1210@gmail.com', NULL, '$2y$12$f1b1IpgENLydLAif9a1o/ug6vJs8SSe/bEVzVswbFTsYMJRENpS.a', 0, NULL, '2025-12-14 17:51:49', '2025-12-14 17:51:49', 'donatur'),
(10, 'rahman adi hidayat', 'rahmanadihidayat@gmail.com', NULL, '$2y$12$yEPfUl0UspFSL8ZOOiorNe9yRfK.iypkGhUOGf80GRlWt5jkVg.8a', 0, NULL, '2025-12-14 17:53:35', '2025-12-14 17:53:35', 'donatur'),
(11, 'penerima', 'penerima@gmail.com', NULL, '$2y$12$nrpCWypDkAiUeWTx1I8E7uASpA7IOfwo2HSjdCwVNdtymxSRpCV9m', 1, NULL, '2025-12-14 19:42:21', '2025-12-14 20:39:31', 'penerima'),
(12, 'donatur', 'donatur@gmail.com', NULL, '$2y$12$DOGxqos3BhW7bX6ZjuOk3.V0LGfbJtUl2TNvQu2Ct8/RSneMawEuC', 0, NULL, '2025-12-14 20:36:29', '2025-12-14 20:36:29', 'donatur'),
(13, 'bobob', 'bobob@gmail.com', NULL, '$2y$12$9h3tJn8up.j/STFdFMbt6uA3JSXpZcBXmDQ2Hi8JwZGMMMe1UmqBS', 0, NULL, '2025-12-14 21:16:05', '2025-12-14 21:16:05', 'donatur'),
(14, 'hai', 'hai@gmail.com', NULL, '$2y$12$MJ7U/l8Y1rGSEXiE/6aUGeC3Mh7Zuqmx7EM45vlwW2.TcI93Klksy', 0, NULL, '2025-12-14 22:11:31', '2025-12-14 22:11:31', 'donatur'),
(15, 'yusuf', 'yusuf@gmail.com', NULL, '$2y$12$p4ifmG7KijNR9l5sZM6d/esXsV2A.SbbHF94WngPMuTTXjjCKRdOG', 1, NULL, '2025-12-14 22:49:32', '2025-12-14 22:55:32', 'penerima'),
(16, 'Ali', 'alibaba@gmail.com', NULL, '$2y$12$5yi5U/92sw2oxALW9p1ZA./DiSar.ZUU17WlQcf1UUG.T8.UPxBdW', 0, NULL, '2025-12-14 22:49:45', '2025-12-14 22:49:45', 'donatur'),
(17, 'donatur25', 'donatur25@example.com', NULL, '$2y$12$N08zKj18FqyxKs2i4Xf9n.xW5vFKvIoLPAD/UWL0wu.T5qiImi00.', 0, NULL, '2025-12-21 18:56:01', '2025-12-21 18:56:01', 'donatur'),
(18, 'asulah', 'asu@gmail.com', NULL, '$2y$12$vZL2hGcao8zMTMy4bVEFIO41FtUMb4Q6M4eUVcocyV9EMMYslP/DG', 0, NULL, '2026-01-15 04:52:34', '2026-01-15 04:52:34', 'donatur');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bantuans`
--
ALTER TABLE `bantuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bantuans_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `donasis`
--
ALTER TABLE `donasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donasis_user_id_foreign` (`user_id`),
  ADD KEY `donasis_bantuan_id_foreign` (`bantuan_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penerima_requests`
--
ALTER TABLE `penerima_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penerima_requests_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `penyaluran_danas`
--
ALTER TABLE `penyaluran_danas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penyaluran_danas_bantuan_id_foreign` (`bantuan_id`),
  ADD KEY `penyaluran_danas_admin_id_foreign` (`admin_id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bantuans`
--
ALTER TABLE `bantuans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `donasis`
--
ALTER TABLE `donasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `penerima_requests`
--
ALTER TABLE `penerima_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `penyaluran_danas`
--
ALTER TABLE `penyaluran_danas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bantuans`
--
ALTER TABLE `bantuans`
  ADD CONSTRAINT `bantuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `donasis`
--
ALTER TABLE `donasis`
  ADD CONSTRAINT `donasis_bantuan_id_foreign` FOREIGN KEY (`bantuan_id`) REFERENCES `bantuans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `donasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penerima_requests`
--
ALTER TABLE `penerima_requests`
  ADD CONSTRAINT `penerima_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyaluran_danas`
--
ALTER TABLE `penyaluran_danas`
  ADD CONSTRAINT `penyaluran_danas_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penyaluran_danas_bantuan_id_foreign` FOREIGN KEY (`bantuan_id`) REFERENCES `bantuans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
