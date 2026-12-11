-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 03:34 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250099`
--

-- --------------------------------------------------------

--
-- Table structure for table `Category`
--

CREATE TABLE `Category` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Category`
--

INSERT INTO `Category` (`CategoryID`, `CategoryName`) VALUES
(1, 'Notes'),
(2, 'Past Papers'),
(3, 'Video'),
(4, 'Study Guide'),
(5, 'Quiz'),
(6, 'Templates');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `Image` varchar(255) NOT NULL,
  `AltText` varchar(255) NOT NULL,
  `Level` varchar(50) NOT NULL,
  `LengthWeeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CategoryID`, `Title`, `Description`, `Image`, `AltText`, `Level`, `LengthWeeks`) VALUES
(1, 1, 'Algebra Essentials', 'Notes and worked examples.', 'image/algebra.jpg', 'Algebra equations on a notebook', 'Beginner', 4),
(2, 2, 'Computer Science Papers', 'Past papers with marking schemes.', 'image/computer.jpg', 'Laptop showing program code', 'Intermediate', 6),
(3, 3, 'Motion and Forces', 'A short video lesson series.', 'image/force.jpg', 'Physics equipment on a desk', 'Beginner', 3),
(4, 4, 'Essay Writing Guide', 'Plan, write and edit a strong essay.', 'image/essay.jpg', 'Person writing an essay', 'Beginner', 2),
(5, 5, 'Cell Biology Quizzes', 'Timed practice quizzes with answers.', 'image/cell.jpg', 'Microscope in a biology lab', 'Intermediate', 5),
(6, 6, 'Report Templates', 'Ready-made layouts for reports.', 'image/report.jpg', 'Team planning on a whiteboard', 'Beginner', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseTitle` varchar(255)
,`Level` varchar(50)
,`ResourceTitle` varchar(255)
,`ResourceType` varchar(50)
,`Link` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `PhoneNumber` bigint(100) NOT NULL,
  `CustomerID` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`PhoneNumber`, `CustomerID`) VALUES
(9841000001, 201),
(9841000009, 201),
(9862000002, 203);

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` int(10) NOT NULL,
  `CustomerName` varchar(255) NOT NULL,
  `CustomerCity` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
(201, 'Sunita Rai', 'Kathmandu'),
(203, 'Rajan Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(2, 'USB-C Cable', 300.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'Mobile', 54000.00, NULL),
(17, 'yghyu', 100.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `ResourceType` varchar(50) NOT NULL,
  `Link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `Link`) VALUES
(1, 1, 'Algebra Formula Sheet', 'PDF', 'resources/algebra-formulas.pdf'),
(2, 1, 'Algebra Worked Examples', 'PDF', 'resources/algebra-examples.pdf'),
(3, 2, 'CS Past Paper 2025', 'PDF', 'resources/cs-past-paper-2025.pdf'),
(4, 2, 'CS Marking Scheme 2025', 'PDF', 'resources/cs-marking-scheme-2025.pdf'),
(5, 3, 'Newton\'s Laws Video', 'Video', 'videos/newtons-laws.mp4'),
(6, 5, 'Cell Structure Quiz', 'Quiz', 'resources/cell-structure-quiz.pdf');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_CustomerOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_CustomerOrders` (
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Category`
--
ALTER TABLE `Category`
  ADD PRIMARY KEY (`CategoryID`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `CategoryID` (`CategoryID`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`PhoneNumber`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Category`
--
ALTER TABLE `Category`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250099`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`Title` AS `CourseTitle`, `c`.`Level` AS `Level`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceType` AS `ResourceType`, `r`.`Link` AS `Link` FROM (`Course` `c` join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_CustomerOrders`
--
DROP TABLE IF EXISTS `vw_CustomerOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250099`@`localhost` SQL SECURITY DEFINER VIEW `vw_CustomerOrders`  AS SELECT `c`.`CustomerName` AS `Customer`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName` FROM ((`Customers` `c` join `Orders` `o` on(`c`.`CustomerID` = `o`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `Category` (`CategoryID`);

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
