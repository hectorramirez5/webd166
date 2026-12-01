-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 08:37 AM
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
-- Database: `myblog`
--

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `entry` text NOT NULL,
  `date_entered` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`id`, `title`, `entry`, `date_entered`) VALUES
(2, 'Coffee Connoisseur', 'I\'m an avid coffee drinker as it\'s become a staple not only in my home but also just in my life. Hot or cold coffee, a mocha or caramel frappuccino it doesn\'t matter. I\'m willing to drink most coffee\'s I\'ve tried out of pure enjoyment for the beverage.', '2026-12-01 06:56:39'),
(3, 'Ancient Greek Colonies', 'Ancient Greek civilization managed to spread across in the Mediterranean sea. Lesser known facts about this expansion was that they had colonies in France, Spain and even in present day Russia.', '2026-12-01 07:03:54'),
(4, 'Jazz Fusion Trivia', 'A lot of the people who worked with Miles Davis\' first two fusion albums went on to start their own fusion bands. Most of these band later became staples of the genre. They also composed music that would later be recognized as jazz standards.', '2026-12-01 07:14:28'),
(5, 'Aesthetics and Coding', 'Aesthetics has played a massive role in the way a web programmer approaches how a website functions. For example, take a look at the design of websites from the early 2000\'s and see how functionality has been lost or gained throughout the years since then. You have cases of form over function and function over form.', '2026-12-01 07:22:18'),
(7, 'Creating Modal Windows with HTML', 'It\'s now possible to create modal window by just using HTML. This is possible thanks to the command property which is used with the button element. Add some CSS to style it and now you have a modal window without having to rely on JavaScript to get it created.', '2026-12-01 07:33:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
