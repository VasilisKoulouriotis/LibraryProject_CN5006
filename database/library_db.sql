-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 09:57 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library`
--

CREATE DATABASE IF NOT EXISTS `library` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(17) NOT NULL,
  `category` varchar(50) NOT NULL,
  `published_year` smallint(5) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('available','reserved','on_loan') NOT NULL DEFAULT 'available',
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `isbn`, `category`, `published_year`, `created_at`, `status`, `is_active`) VALUES
(1, 'The Hobbit', 'J.R.R. Tolkien', '978-0-261-10221-7', 'Φαντασία', 1937, '2026-12-01 08:56:53', 'available', 1),
(2, 'The Fellowship of the Ring', 'J.R.R. Tolkien', '978-0-261-10357-3', 'Φαντασία', 1954, '2026-12-01 08:56:53', 'available', 1),
(3, 'The Two Towers', 'J.R.R. Tolkien', '978-0-261-10358-0', 'Φαντασία', 1954, '2026-12-01 08:56:53', 'available', 1),
(4, 'The Return of the King', 'J.R.R. Tolkien', '978-0-261-10359-7', 'Φαντασία', 1955, '2026-12-01 08:56:53', 'available', 1),
(5, 'Harry Potter and the Philosopher\'s Stone', 'J.K. Rowling', '978-0-7475-3269-9', 'Φαντασία', 1997, '2026-12-01 08:56:53', 'available', 1),
(6, 'Άλγεβρα Α΄ Γενικού Λυκείου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0001-1', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(7, 'Φυσική Α΄ Γενικού Λυκείου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0003-5', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(8, 'Χημεία Α΄ Γενικού Λυκείου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0004-2', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(9, 'Νεοελληνική Γλώσσα Α΄ Γυμνασίου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0005-9', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(10, 'Ιστορία Γ΄ Γυμνασίου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0006-6', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(11, 'Βιολογία Β΄ Γυμνασίου', 'Συλλογικό έργο (ΙΤΥΕ «Διόφαντος»)', '978-960-06-0007-3', 'Σχολικά', NULL, '2026-12-01 08:56:53', 'available', 1),
(12, 'Βίος και Πολιτεία του Αλέξη Ζορμπά', 'Νίκος Καζαντζάκης', '978-960-7948-01-2', 'Ελληνική Λογοτεχνία', 1946, '2026-12-01 08:56:53', 'available', 1),
(13, 'Ο Καπετάν Μιχάλης', 'Νίκος Καζαντζάκης', '978-960-7948-02-9', 'Ελληνική Λογοτεχνία', 1953, '2026-12-01 08:56:53', 'available', 1),
(14, 'Η Φόνισσα', 'Αλέξανδρος Παπαδιαμάντης', '978-960-03-0001-6', 'Ελληνική Λογοτεχνία', 1903, '2026-12-01 08:56:53', 'available', 1),
(15, 'Λουκής Λάρας', 'Δημήτριος Βικέλας', '978-960-03-0002-3', 'Ελληνική Λογοτεχνία', 1879, '2026-12-01 08:56:53', 'available', 1),
(16, 'Το Λάθος', 'Αντώνης Σαμαράκης', '978-960-03-0003-0', 'Ελληνική Λογοτεχνία', 1965, '2026-12-01 08:56:53', 'available', 1),
(17, '1984', 'George Orwell', '978-0-452-28423-4', 'Κλασική Λογοτεχνία', 1949, '2026-12-01 08:56:53', 'available', 1),
(18, '1984', 'George Orwell', '978-0-452-28423-4', 'Κλασική Λογοτεχνία', 1949, '2026-12-01 08:56:53', 'available', 1),
(19, 'Animal Farm', 'George Orwell', '978-0-452-28424-1', 'Κλασική Λογοτεχνία', 1945, '2026-12-01 08:56:53', 'available', 1),
(20, 'Ο Μικρός Πρίγκιπας', 'Antoine de Saint-Exupéry', '978-960-04-0001-3', 'Παιδικά', 1943, '2026-12-01 08:56:53', 'available', 1),
(21, 'A Brief History of Time', 'Stephen Hawking', '978-0-553-38016-3', 'Επιστήμη', 1988, '2026-12-01 08:56:53', 'available', 1),
(22, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '978-0-09-959008-8', 'Επιστήμη', 2011, '2026-12-01 08:56:53', 'available', 1),
(23, 'Clean Code', 'Robert C. Martin', '978-0-13-235088-4', 'Πληροφορική', 2008, '2026-12-01 08:56:53', 'available', 1),
(24, 'The Pragmatic Programmer', 'Andrew Hunt, David Thomas', '978-0-201-61622-4', 'Πληροφορική', 1999, '2026-12-01 08:56:53', 'available', 1),
(25, 'PHP & MySQL: Server-side Web Development', 'Jon Duckett', '978-1-119-14921-7', 'Πληροφορική', 2022, '2026-12-01 08:56:53', 'available', 1);

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `loan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_id` int(11) DEFAULT NULL,
  `loaned_at` date NOT NULL,
  `due_date` date NOT NULL,
  `returned_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reserved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','cancelled','fulfilled','expired') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `name`) VALUES
(2, 'librarian'),
(1, 'member');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
-- Λογαριασμοί επίδειξης (κωδικός και για τους δύο: Demo#2026)
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role_id`) VALUES
(1, 'member', 'member@example.com', '$2y$10$sAPu1F3aEDNz8qtF7f2RQOFGoF/l53zm1ln4jnPPqtgIN/2ERJFfi', 1),
(2, 'librarian', 'librarian@example.com', '$2y$10$WNSoNmuntlOOHwsZYKCD0udnZd/7JMkYABPsyh7b1aR.JrTN7iR1K', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_author` (`author`),
  ADD KEY `idx_books_isbn` (`isbn`),
  ADD KEY `idx_books_category` (`category`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`loan_id`),
  ADD UNIQUE KEY `uq_loans_reservation` (`reservation_id`),
  ADD KEY `idx_loans_user` (`user_id`),
  ADD KEY `idx_loans_book` (`book_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `idx_res_user` (`user_id`),
  ADD KEY `idx_res_book` (`book_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `uq_roles_name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `loan_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_loans_res` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_loans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
