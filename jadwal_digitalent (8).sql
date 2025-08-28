-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 28, 2025 at 11:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jadwal_digitalent`
--

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `notif_id` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `pengirim` varchar(255) NOT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`notif_id`, `pesan`, `pengirim`, `tanggal`) VALUES
(116, 'Pelatihan Vocational School Graduation Academy dengan tema adsadasdas telah berhasil dipublish.', 'Sistem', '2025-02-07 14:20:59'),
(117, 'Pelatihan Fresh Graduate Academy dengan tema sdsadsaadsds telah berhasil dipublish.', 'hel.audreyds@gmail.com', '2025-02-07 14:24:36'),
(118, 'Pelatihan Digital Entrepreneurship Academy dengan tema Pemasaran Digital Dasar telah berhasil dipublish.', 'Sistem', '2025-02-13 19:50:21'),
(119, 'Pelatihan Digital Entrepreneurship Academy dengan tema Pemasaran Digital Dasar telah berhasil dipublish.', 'hel.audreyds@gmail.com', '2025-02-13 19:50:28'),
(120, 'PelatihanDigital Entrepreneurship Academydengan temaPemasaran Digital Dasar telah berhasil dilakukan.', 'Sistem', '2025-02-19 23:43:59'),
(121, 'Pelatihan Vocational School Graduation Academy dengan tema Junior Web Developer telah berhasil dipublish.', 'Sistem', '2025-02-19 23:45:19'),
(122, 'Pelatihan Fresh Graduate Academy dengan tema Finding A Passionate Job telah berhasil dibatalkan.', 'hel.audreyds@gmail.com', '2025-02-20 01:01:27'),
(123, 'PelatihanVocational School Graduation Academydengan temaJunior Web Developer telah berhasil dilakukan.', 'Sistem', '2025-03-05 00:03:11'),
(124, 'Pelatihan Vocational School Graduation Academy dengan tema Junior Mobile Developer telah berhasil dipublish.', 'Sistem', '2025-03-05 00:03:11'),
(125, 'PelatihanVocational School Graduation Academydengan temaJunior Mobile Developer telah berhasil dilakukan.', 'Sistem', '2025-03-05 00:03:23'),
(126, 'Pelatihan Digital Entrepreneurship Academy dengan tema Pemasaran Digital Dasar telah berhasil dipublish.', 'Sistem', '2025-03-05 00:06:00');

-- --------------------------------------------------------

--
-- Table structure for table `pelatihan`
--

CREATE TABLE `pelatihan` (
  `pelatihan_id` int(11) NOT NULL,
  `tanggal_jadwal` datetime NOT NULL,
  `tanggal_publish` datetime NOT NULL,
  `akademi` varchar(100) NOT NULL,
  `tema` varchar(200) NOT NULL,
  `lokasi` varchar(200) NOT NULL,
  `nama_pelatih` varchar(100) NOT NULL,
  `kuota_peserta` int(11) NOT NULL,
  `status_pelatihan` enum('Done','Declined','Publish','On Going') NOT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelatihan`
--

INSERT INTO `pelatihan` (`pelatihan_id`, `tanggal_jadwal`, `tanggal_publish`, `akademi`, `tema`, `lokasi`, `nama_pelatih`, `kuota_peserta`, `status_pelatihan`, `created_by`) VALUES
(37, '2025-02-16 20:00:00', '2025-02-13 19:50:28', 'Digital Entrepreneurship Academy', 'Pemasaran Digital Dasar', 'Medan', 'Fachri Auliansyah S.Kom', 300, 'Done', 1),
(38, '2025-02-22 23:45:00', '2025-02-19 23:44:00', 'Vocational School Graduation Academy', 'Junior Web Developer', 'jakarta', 'Helvira', 100, 'Done', 1),
(39, '2025-02-28 01:01:00', '2025-02-25 01:01:00', 'Fresh Graduate Academy', 'Finding A Passionate Job', 'Online', 'Dinda', 200, 'Declined', 1),
(40, '2025-02-28 22:54:00', '2025-02-25 22:54:00', 'Vocational School Graduation Academy', 'Junior Mobile Developer', 'Jakarta', 'Fachri Auliansyah S.Kom', 250, 'Done', 1),
(41, '2025-03-08 00:07:00', '2025-03-05 00:06:00', 'Digital Entrepreneurship Academy', 'Pemasaran Digital Dasar', 'Medan', 'Helvira', 100, 'Publish', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `email`, `password`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 'Helvira Audrey', 'hel.audreyds@gmail.com', '123123', 1, '2025-01-14 03:23:54', '2025-02-04 17:53:51'),
(3, 'Arif Aryaguna Nauli', 'arif@gmail.com', 'arif123', 2, '2025-01-22 16:16:59', '2025-02-13 19:56:12'),
(4, 'Helvira Audrey Dwisastri', 'helvira@gmail.com', 'vira123', 2, '2025-02-03 09:53:01', '2025-02-13 19:56:57'),
(7, 'Deo Pramudya', 'deo@gmail.com', 'deo123', 3, '2025-02-05 17:52:49', '2025-02-13 19:57:30'),
(8, 'Friska Purba', 'friskapurba@gmail.com', 'friska123', 3, '2025-02-21 15:51:19', '2025-02-21 22:51:19'),
(9, 'Doni Ganda', 'doni@gmail.com', 'doni123', 3, '2025-02-21 15:52:29', '2025-02-21 22:52:29');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`role_id`, `role_name`) VALUES
(1, 'super admin'),
(2, 'admin'),
(3, 'user biasa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`notif_id`);

--
-- Indexes for table `pelatihan`
--
ALTER TABLE `pelatihan`
  ADD PRIMARY KEY (`pelatihan_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `idx_users_email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `pelatihan`
--
ALTER TABLE `pelatihan`
  MODIFY `pelatihan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pelatihan`
--
ALTER TABLE `pelatihan`
  ADD CONSTRAINT `pelatihan_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `user_roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
