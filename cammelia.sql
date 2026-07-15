-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2024 at 04:05 PM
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
-- Database: `cammelia`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidate_result`
--

CREATE TABLE `candidate_result` (
  `candidateid` int(123) NOT NULL,
  `fname` varchar(23) NOT NULL,
  `lname` varchar(45) NOT NULL,
  `gender` varchar(64) NOT NULL,
  `dob` date NOT NULL,
  `postid` int(34) NOT NULL,
  `exam_date` int(65) NOT NULL,
  `phone` varchar(45) NOT NULL,
  `marks` int(23) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidate_result`
--

INSERT INTO `candidate_result` (`candidateid`, `fname`, `lname`, `gender`, `dob`, `postid`, `exam_date`, `phone`, `marks`) VALUES
(1, 'daltonfabiolah', 'uwimana', 'm', '2024-06-05', 1, 2024, '0792007225', 80),
(4, 'daltonfabiolah', 'uwimana', 'm', '2024-06-04', 1, 2024, '0792007225', 80);

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `postid` int(11) NOT NULL,
  `postname` varchar(23) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`postid`, `postname`) VALUES
(1, 'paccy'),
(2, 'woe');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userid` int(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `username`, `password`) VALUES
(1, 'paccy', '123'),
(2, 'paccy', '1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidate_result`
--
ALTER TABLE `candidate_result`
  ADD PRIMARY KEY (`candidateid`),
  ADD KEY `postid` (`postid`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`postid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidate_result`
--
ALTER TABLE `candidate_result`
  MODIFY `candidateid` int(123) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `postid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidate_result`
--
ALTER TABLE `candidate_result`
  ADD CONSTRAINT `candidate_result_ibfk_1` FOREIGN KEY (`postid`) REFERENCES `post` (`postid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
