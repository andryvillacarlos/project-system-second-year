-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2025 at 11:50 PM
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
-- Database: `library_management_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_account_table`
--

CREATE TABLE `admin_account_table` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_account_table`
--

INSERT INTO `admin_account_table` (`id`, `username`, `password`) VALUES
(1, 'admin123', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_book_btl`
--

CREATE TABLE `borrow_book_btl` (
  `transaction_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `book_id` int(11) NOT NULL,
  `book_title` varchar(200) NOT NULL,
  `borrow_date` varchar(255) DEFAULT NULL,
  `due_date` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_book_btl`
--

INSERT INTO `borrow_book_btl` (`transaction_id`, `member_id`, `member_name`, `book_id`, `book_title`, `borrow_date`, `due_date`) VALUES
(21, 21, 'Andry Villacarlos', 26, 'The Secrets of Time', 'April 22, 2025', 'April 25, 2025');

-- --------------------------------------------------------

--
-- Table structure for table `manage_book_tbl`
--

CREATE TABLE `manage_book_tbl` (
  `book_id` int(11) NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `book_author` varchar(255) NOT NULL,
  `book_isbn` varchar(255) NOT NULL,
  `book_publisher` varchar(255) NOT NULL,
  `book_quantity` int(11) NOT NULL,
  `book_date_add` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manage_book_tbl`
--

INSERT INTO `manage_book_tbl` (`book_id`, `book_title`, `book_author`, `book_isbn`, `book_publisher`, `book_quantity`, `book_date_add`) VALUES
(26, 'The Secrets of Time', 'Jane Holloway', 'Horizon Press', '978-1-4028-9462-6', 7, 'April 19, 2025'),
(27, 'To Kill a Mockingbird', ' Harper Lee', 'Harper Perennial Modern Classics', '978-0-06-112008-4', 9, 'April 19, 2025');

-- --------------------------------------------------------

--
-- Table structure for table `members_tbl`
--

CREATE TABLE `members_tbl` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `date_of_birth` varchar(50) DEFAULT NULL,
  `date_added` varchar(50) DEFAULT NULL,
  `member_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members_tbl`
--

INSERT INTO `members_tbl` (`id`, `name`, `contact`, `address`, `date_of_birth`, `date_added`, `member_type`) VALUES
(21, 'Andry Villacarlos', 'andry@gmail.com', 'Naalad,City of Naga, Cebu', '2004-09-03', 'April 18, 2025', 'Student'),
(23, 'JineWick Hernal', 'jine@gmail.com', 'Sanfernando, Cebu', '2005-09-07', 'April 19, 2025', 'Teacher'),
(24, 'Luna Redoble', 'luna@gmail.com', 'Sanfernado, Cebu', '2025-04-09', 'April 22, 2025', 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `overdue_books_tbl`
--

CREATE TABLE `overdue_books_tbl` (
  `overdue_id` int(11) NOT NULL,
  `member_id` int(200) NOT NULL,
  `member_name` varchar(255) NOT NULL,
  `book_id` int(200) NOT NULL,
  `book_title` varchar(200) NOT NULL,
  `issue_date` varchar(200) NOT NULL,
  `due_date` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_books_tbl`
--

CREATE TABLE `return_books_tbl` (
  `return_id` int(11) NOT NULL,
  `book_title` varchar(255) NOT NULL,
  `member_name` varchar(255) NOT NULL,
  `issued_date` varchar(255) NOT NULL,
  `due_date` varchar(255) NOT NULL,
  `return_date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `return_books_tbl`
--

INSERT INTO `return_books_tbl` (`return_id`, `book_title`, `member_name`, `issued_date`, `due_date`, `return_date`) VALUES
(1, 'The Secrets of Time', 'Andry Villacarlos', 'April 22, 2025', 'April 25, 2025', 'April 22, 2025');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_account_table`
--
ALTER TABLE `admin_account_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrow_book_btl`
--
ALTER TABLE `borrow_book_btl`
  ADD PRIMARY KEY (`transaction_id`);

--
-- Indexes for table `manage_book_tbl`
--
ALTER TABLE `manage_book_tbl`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `members_tbl`
--
ALTER TABLE `members_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `overdue_books_tbl`
--
ALTER TABLE `overdue_books_tbl`
  ADD PRIMARY KEY (`overdue_id`);

--
-- Indexes for table `return_books_tbl`
--
ALTER TABLE `return_books_tbl`
  ADD PRIMARY KEY (`return_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_account_table`
--
ALTER TABLE `admin_account_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `borrow_book_btl`
--
ALTER TABLE `borrow_book_btl`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `manage_book_tbl`
--
ALTER TABLE `manage_book_tbl`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `members_tbl`
--
ALTER TABLE `members_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `overdue_books_tbl`
--
ALTER TABLE `overdue_books_tbl`
  MODIFY `overdue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `return_books_tbl`
--
ALTER TABLE `return_books_tbl`
  MODIFY `return_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
