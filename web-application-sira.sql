-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 13 Agu 2026 pada 01.55
-- Versi server: 8.0.30
-- Versi PHP: 8.3.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web-application-sira`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','process','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_response` text COLLATE utf8mb4_unicode_ci,
  `status_updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `complaints`
--

INSERT INTO `complaints` (`id`, `user_id`, `title`, `description`, `photo`, `status`, `admin_response`, `status_updated_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Lampu Jalan Blok C Padam', 'Lampu penerangan jalan umum di depan rumah No. 12 padam sejak 2 hari lalu, kondisi jalan sangat gelap saat malam.', NULL, 'resolved', 'Lampu Bohlam LED sudah diganti oleh tim seksi sarpras RT pada tanggal 11 Agustus 2026.', '2026-08-11 18:14:16', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(2, 3, 'Penumpukan Sampah di Depan Lapangan RT', 'Bak sampah umum mengalami penumpukan karena armada kebersihan terlambat mengambil selama 3 hari.', NULL, 'process', 'Pengurus RT sudah mengontak dinas kebersihan kecamatan, armada tambahan dikirim sore ini.', '2026-08-12 13:14:16', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(3, 4, 'Saluran Air/Got Tersumbat', 'Drainase di sekitar gang 3 meluap saat hujan deras karena terdapat endapan lumpur dan sampah plastik.', NULL, 'pending', NULL, NULL, '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(4, 6, 'Ada orang gila di tengah gang', 'Ya gitu sih', 'complaints/YoLR5wsceZsTrQUuYetcKOic2AIIk0xjrxFCCG48.jpg', 'pending', NULL, NULL, '2026-08-12 18:32:09', '2026-08-12 18:32:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `dues`
--

CREATE TABLE `dues` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `month_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '50000.00',
  `status` enum('unpaid','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `payment_date` timestamp NULL DEFAULT NULL,
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dues`
--

INSERT INTO `dues` (`id`, `user_id`, `month_year`, `amount`, `status`, `payment_date`, `payment_proof`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'Juni 2026', 50000.00, 'paid', '2026-07-13 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(2, 2, 'Juli 2026', 50000.00, 'paid', '2026-07-23 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(3, 2, 'Agustus 2026', 50000.00, 'paid', '2026-08-02 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(4, 3, 'Juni 2026', 50000.00, 'paid', '2026-07-13 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(5, 3, 'Juli 2026', 50000.00, 'paid', '2026-07-23 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(6, 3, 'Agustus 2026', 50000.00, 'unpaid', NULL, NULL, 'Belum dibayar', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(7, 4, 'Juni 2026', 50000.00, 'paid', '2026-07-13 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(8, 4, 'Juli 2026', 50000.00, 'paid', '2026-07-23 18:14:16', NULL, 'Transfer Bank BCA', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(9, 4, 'Agustus 2026', 50000.00, 'unpaid', NULL, NULL, 'Belum dibayar', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(10, 6, 'Agustus 2026', 50000.00, 'paid', '2026-08-12 18:24:51', 'payments/XmBXNOmykVjSJdvFWj9RpCsDjUlXCtqlzN5tFKW8.jpg', 'Bukti transfer diunggah warga (Menunggu konfirmasi RT)', '2026-08-12 18:23:32', '2026-08-12 18:24:51'),
(11, 2, 'November 2026', 50000.00, 'unpaid', NULL, NULL, NULL, '2026-08-12 18:24:25', '2026-08-12 18:24:25'),
(12, 3, 'November 2026', 50000.00, 'unpaid', NULL, NULL, NULL, '2026-08-12 18:24:25', '2026-08-12 18:24:25'),
(13, 4, 'November 2026', 50000.00, 'unpaid', NULL, NULL, NULL, '2026-08-12 18:24:25', '2026-08-12 18:24:25'),
(14, 6, 'November 2026', 50000.00, 'unpaid', NULL, NULL, NULL, '2026-08-12 18:24:25', '2026-08-12 18:24:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `letter_requests`
--

CREATE TABLE `letter_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `letter_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `letter_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `letter_requests`
--

INSERT INTO `letter_requests` (`id`, `user_id`, `letter_number`, `letter_type`, `purpose`, `status`, `admin_note`, `processed_at`, `created_at`, `updated_at`) VALUES
(1, 2, '470/015/RT05/VIII/2026', 'Pengantar SKCK', 'Persyaratan melamar pekerjaan di PT Teknologi Nusantara', 'approved', 'Dokumen lengkap. Surat pengantar telah ditandatangani Ketua RT.', '2026-08-10 18:14:16', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(2, 3, '470/002/RT05/RW02/VIII/2026', 'Pengantar KTP', 'Pengurusan pergantian KTP elektronik yang rusak', 'approved', 'Pengajuan disetujui. Surat pengantar telah diterbitkan.', '2026-08-12 18:26:08', '2026-08-12 18:14:16', '2026-08-12 18:26:08'),
(3, 4, NULL, 'Surat Keterangan Kelahiran', 'Pengurusan akta kelahiran anak pertama', 'rejected', 'Mohon melengkapi fotokopi Kartu Keluarga terbaru terlebih dahulu.', '2026-08-11 18:14:16', '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(4, 6, '470/004/RT05/RW02/VIII/2026', 'Pengantar Izin Keramaian', 'saya mau nikah sama hanni newjeans', 'approved', 'Pengajuan disetujui. Surat pengantar telah diterbitkan.', '2026-08-12 18:33:33', '2026-08-12 18:33:16', '2026-08-12 18:33:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_08_13_000001_create_letter_requests_table', 1),
(5, '2026_08_13_000002_create_complaints_table', 1),
(6, '2026_08_13_000003_create_dues_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('esAlmeaCIWcJSie2MkLyk0GwGsE77Spm6wmSI2vy', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ1dlI2RFFkVDZIQWx4Umd2UHlXNmt2dkFsdWR2ckZZYk9OZlVtMHg3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvbGV0dGVyc1wvNFwvcHJpbnQiLCJyb3V0ZSI6ImFkbWluLmxldHRlcnMucHJpbnQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1786584817),
('POMu1elO1pkIXYtM3TXDUzvSTZIrDnilrBtweueR', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJvdFM4NlNEMTBMblNsejJlaEpJR2VTZEQ5a0N1bWRGeDc1WnRFVEtiIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL3dhcmdhXC9kYXNoYm9hcmQiLCJyb3V0ZSI6IndhcmdhLmRhc2hib2FyZCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6Nn0=', 1786584842);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `role` enum('admin','warga') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'warga',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nik`, `name`, `email`, `phone`, `address`, `role`, `is_verified`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '3171010101010001', 'Bapak Handoko (Ketua RT 05)', 'admin@rt05.id', '081299887766', 'Jl. Mawar Indah No. 01, RT 05 / RW 02', 'admin', 1, NULL, '$2y$12$NnNMlKlnuPmIH3aBV6GP1urhu0OsYL7F5EWzIS0KqXKcYNJxjd/52', NULL, '2026-08-12 18:14:12', '2026-08-12 18:14:12'),
(2, '3171010202020002', 'Budi Santoso', 'budi@gmail.com', '081311223344', 'Jl. Mawar Indah No. 12, RT 05 / RW 02', 'warga', 1, NULL, '$2y$12$n0eRjJEvknnBRijfY7O0a.BL4slT3Ehp1VEdt8Uv5reKB1WKQYLF2', NULL, '2026-08-12 18:14:13', '2026-08-12 18:14:13'),
(3, '3171010303030003', 'Siti Rahmawati', 'siti@gmail.com', '081544556677', 'Jl. Melati Utama No. 08, RT 05 / RW 02', 'warga', 1, NULL, '$2y$12$ELQis6141GTRt58DF.noxuflMgZyt/Eu0Z2s8Zz4V59QgfVxhB8QS', NULL, '2026-08-12 18:14:14', '2026-08-12 18:14:14'),
(4, '3171010404040004', 'Agus Setiawan', 'agus@gmail.com', '081788990011', 'Jl. Anggrek Blok B No. 05, RT 05 / RW 02', 'warga', 1, NULL, '$2y$12$cVsWxd9q92lD0nBFB3/UWePM3SGVCP9R44QymfbSFOPpCDFBHzTMi', NULL, '2026-08-12 18:14:15', '2026-08-12 18:14:15'),
(5, '3171010505050005', 'Rina Melati', 'rina@gmail.com', '081922334455', 'Jl. Mawar Indah No. 20, RT 05 / RW 02', 'warga', 0, NULL, '$2y$12$IItIg/T594.muicmIM0LFuGLUAM41BHKfD34457dVCa8irLq/ps/.', NULL, '2026-08-12 18:14:16', '2026-08-12 18:14:16'),
(6, '3302250110090001', 'Gemintang Shyam', 'gemintang@gmail.com', '08123456789', 'Planet Pluto, Blok N-67, RT 27/RW20, Hogwarts', 'warga', 1, NULL, '$2y$12$8xPR4egx0J.orfE9qQTx5OzbBn1fXBkEn0KfP6649K7wPhypaP6gK', NULL, '2026-08-12 18:21:59', '2026-08-12 18:23:32');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaints_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `dues`
--
ALTER TABLE `dues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dues_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `letter_requests`
--
ALTER TABLE `letter_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `letter_requests_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `dues`
--
ALTER TABLE `dues`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `letter_requests`
--
ALTER TABLE `letter_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `dues`
--
ALTER TABLE `dues`
  ADD CONSTRAINT `dues_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `letter_requests`
--
ALTER TABLE `letter_requests`
  ADD CONSTRAINT `letter_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
