-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jul 2026 pada 06.00
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bank_accounts`
--

CREATE TABLE `bank_accounts` (
  `id` int(11) NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `account_holder` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bank_accounts`
--

INSERT INTO `bank_accounts` (`id`, `bank_name`, `account_number`, `account_holder`, `is_active`, `sort_order`, `created_at`) VALUES
(1, 'Bank BCA', '123-456-7890', 'Rental Mobil Tangsel', 1, 1, '2026-06-22 07:34:49'),
(2, 'Bank Mandiri', '987-654-3210', 'Rental Mobil Tangsel', 1, 2, '2026-06-22 07:34:49'),
(4, 'BRI', '0342-01-000000-30-1', 'Rental Mobil Tangsel', 1, 0, '2026-07-07 06:17:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `plate_number` varchar(20) NOT NULL,
  `status` enum('available','rented') NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cars`
--

INSERT INTO `cars` (`id`, `model_id`, `plate_number`, `status`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`) VALUES
(1, 1, 'B 2345 ABC', 'available', '2025-12-19 02:13:15', NULL, NULL, NULL, NULL, NULL),
(2, 2, 'B 2344 AB', 'available', '2025-12-18 10:14:09', NULL, NULL, NULL, NULL, NULL),
(3, 3, 'B 1957 PWD', 'available', '2025-12-19 02:39:11', NULL, NULL, NULL, NULL, NULL),
(4, 4, 'B 1956 KDS', 'available', '2025-12-18 10:30:05', NULL, NULL, NULL, NULL, NULL),
(5, 5, 'B 1955 BYD', 'available', '2025-12-18 10:19:09', NULL, NULL, NULL, NULL, NULL),
(6, 6, 'B 1954 JPR', 'available', '2025-12-18 10:34:03', NULL, NULL, NULL, NULL, NULL),
(7, 7, 'B 1953 ABC', 'available', '2025-12-18 10:25:12', NULL, NULL, NULL, NULL, NULL),
(8, 8, 'B 1952 BC', 'available', '2025-12-18 10:24:04', NULL, NULL, NULL, NULL, NULL),
(9, 9, 'B 1933 DMK', 'available', '2025-12-18 10:16:18', NULL, NULL, NULL, NULL, NULL),
(10, 10, 'B 1932 SMG', 'available', '2025-12-18 10:27:51', NULL, NULL, NULL, NULL, NULL),
(11, 11, 'B 1927 SBY', 'available', '2025-12-18 10:21:17', NULL, NULL, NULL, NULL, NULL),
(12, 12, 'B 1234 XXX', 'available', '2025-12-19 02:26:26', NULL, NULL, NULL, NULL, NULL),
(13, 11, 'K 1954 JAP', 'rented', '2026-07-09 02:41:21', '2026-07-09 02:41:32', '2026-07-09 02:41:32', 1, NULL, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `car_models`
--

CREATE TABLE `car_models` (
  `id` int(11) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `model_name` varchar(50) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `transmission` enum('manual','automatic') NOT NULL DEFAULT 'manual',
  `seats` int(11) NOT NULL DEFAULT 5,
  `fuel_type` varchar(50) NOT NULL DEFAULT 'Bensin',
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `car_models`
--

INSERT INTO `car_models` (`id`, `brand`, `model_name`, `price_per_day`, `transmission`, `seats`, `fuel_type`, `image`, `created_at`) VALUES
(1, 'Honda', 'Brio 2025', 510000.00, 'automatic', 5, 'Bensin', 'car_6944b4bb38134.jpg', '2025-12-19 02:13:15'),
(2, 'Honda', 'Brio 2019', 400000.00, 'manual', 5, 'Bensin', 'car_6943d3f16aa4d.jpg', '2025-12-18 10:14:09'),
(3, 'Toyota', 'Innova Reborn', 670000.00, 'manual', 7, 'Diesel', 'car_6944bacf8aee3.jpg', '2025-12-19 02:39:11'),
(4, 'Toyota', 'Vios', 470000.00, 'manual', 5, 'Bensin', 'car_6943d7adf195a.jpg', '2025-12-18 10:30:05'),
(5, 'Toyota', 'Innova Zenix G 2024', 900000.00, 'automatic', 7, 'Hybrid', 'car_6943d51d6ec9e.jpg', '2025-12-18 10:19:09'),
(6, 'Toyota', 'All New Avanza G 2023', 500000.00, 'manual', 7, 'Bensin', 'car_6943d89b33dce.jpg', '2025-12-18 10:34:03'),
(7, 'Toyota', 'Calya 2023', 430000.00, 'manual', 7, 'Bensin', 'car_6943d6b766768.jpg', '2025-12-18 10:25:12'),
(8, 'Toyota', 'Agya 2024', 430000.00, 'manual', 5, 'Bensin', 'car_6943d644bf1d5.jpg', '2025-12-18 10:24:04'),
(9, 'Suzuki', 'XL7 Hybrid 2023', 550000.00, 'automatic', 7, 'Hybrid', 'car_6943d472aa3ba.jpg', '2025-12-18 10:16:18'),
(10, 'Suzuki', 'Ertiga 2018', 450000.00, 'manual', 7, 'Bensin', 'car_6943d72733b81.jpg', '2025-12-18 10:27:51'),
(11, 'Daihatsu', 'Sigra X 2024', 420000.00, 'manual', 7, 'Bensin', 'car_6943d59de2dbb.jpg', '2025-12-18 10:21:17'),
(12, 'Mitsubishi', 'Xpander Sport 2018', 570000.00, 'manual', 7, 'Bensin', 'car_6944b7d2de200.jpg', '2025-12-19 02:26:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `daily_rate` decimal(10,2) NOT NULL,
  `status` enum('available','on_trip','off_duty','cuti') NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `maintenances`
--

CREATE TABLE `maintenances` (
  `id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `maintenance_date` date NOT NULL,
  `type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(3, 'sandi@gmail.com', 'ea26ed356a9fba8cc70f215cc07ccebc78f75d414090cafe39ca219cac2c6b87', '2026-07-06 09:41:10', '2026-07-06 06:41:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_transaction` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `with_driver` tinyint(1) NOT NULL DEFAULT 0,
  `driver_id` int(11) DEFAULT NULL,
  `driver_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `promo_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_proof` varchar(255) DEFAULT NULL,
  `payment_status` enum('unpaid','pending','paid') NOT NULL DEFAULT 'unpaid',
  `status` enum('pending','approved','ongoing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `actual_return_date` date NOT NULL,
  `end_mileage` int(11) NOT NULL,
  `fuel_level` int(11) NOT NULL,
  `condition_desc` text NOT NULL,
  `late_days` int(11) NOT NULL DEFAULT 0,
  `late_fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `damage_fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fuel_fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fine_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `rental_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5 COMMENT '1-5 stars',
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `ktp_file` varchar(255) DEFAULT NULL,
  `sim_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `ktp_file`, `sim_file`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`, `deleted_by`, `profile_photo`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2y$10$EUCPHgeYkswEjCBWsmgLD.Iw/RJd0u0zrhm5N15EcCm7excoCm.DK', 'admin', NULL, NULL, NULL, NULL, '2025-12-13 15:50:30', '2026-07-06 04:13:47', NULL, NULL, NULL, NULL, NULL),
(2, 'Staff User', 'staff@gmail.com', '$2y$10$j3nLWJRwEBCLG8Z9ftIHXe1uU2lK3Ffukvk6c1kzgY88tdYGnctX.', 'staff', NULL, NULL, NULL, NULL, '2025-12-13 15:50:30', '2026-07-06 04:13:47', NULL, NULL, NULL, NULL, NULL),
(3, 'sandi', 'sandi@gmail.com', '$2y$10$oJsA8XkezmF6ilIqiQpQCOx3iOUHvUSqBpXw0JoLT04ID6DQVrqoO', 'customer', NULL, NULL, NULL, NULL, '2026-07-06 06:20:55', NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'Test Customer', 'testcustomer_darkmode@example.com', '$2y$10$pC70zU9mrpKmPP0KZTU/UO5ru4VEd50QVokBLews2lUJQysmV3dMW', 'customer', NULL, NULL, NULL, NULL, '2026-07-07 05:02:06', '2026-07-07 05:14:49', '2026-07-07 05:14:49', NULL, NULL, 1, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bank_accounts`
--
ALTER TABLE `bank_accounts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plate_number` (`plate_number`),
  ADD KEY `model_id` (`model_id`),
  ADD KEY `fk_cars_created_by` (`created_by`),
  ADD KEY `fk_cars_updated_by` (`updated_by`),
  ADD KEY `fk_cars_deleted_by` (`deleted_by`);

--
-- Indeks untuk tabel `car_models`
--
ALTER TABLE `car_models`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_drivers_created_by` (`created_by`),
  ADD KEY `fk_drivers_updated_by` (`updated_by`),
  ADD KEY `fk_drivers_deleted_by` (`deleted_by`);

--
-- Indeks untuk tabel `maintenances`
--
ALTER TABLE `maintenances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_maintenances_car` (`car_id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `email` (`email`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indeks untuk tabel `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`),
  ADD KEY `fk_rentals_driver` (`driver_id`),
  ADD KEY `fk_rentals_created_by` (`created_by`),
  ADD KEY `fk_rentals_updated_by` (`updated_by`),
  ADD KEY `fk_rentals_deleted_by` (`deleted_by`);

--
-- Indeks untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rental_id` (`rental_id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rental_review` (`rental_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_created_by` (`created_by`),
  ADD KEY `fk_users_updated_by` (`updated_by`),
  ADD KEY `fk_users_deleted_by` (`deleted_by`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bank_accounts`
--
ALTER TABLE `bank_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `car_models`
--
ALTER TABLE `car_models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `maintenances`
--
ALTER TABLE `maintenances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_ibfk_model` FOREIGN KEY (`model_id`) REFERENCES `car_models` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cars_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_cars_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_cars_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `fk_drivers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_drivers_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_drivers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `maintenances`
--
ALTER TABLE `maintenances`
  ADD CONSTRAINT `fk_maintenances_car` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `fk_rentals_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_rentals_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_rentals_driver` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_rentals_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `fk_returns_rental` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_car` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_rental` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_users_deleted_by` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_users_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
