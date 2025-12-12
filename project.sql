-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2024 at 11:56 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(55) NOT NULL,
  `name` varchar(255) NOT NULL,
  `surname` varchar(255) NOT NULL,
  `party` varchar(255) NOT NULL,
  `bio` varchar(1000) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `surname`, `party`, `bio`, `img`) VALUES
(1, 'Albin', 'Kurti', 'LVV', 'Albin Kurti është një politikan dhe aktivist kosovar, aktualisht duke shërbyer si Kryeministër i Kosovës. Si lider i lëvizjes Vetëvendosje, Kurti është një avokat i shquar për drejtësinë sociale, reformat ekonomike dhe sovranitetin kombëtar. I njohur për politikat e tij progresive dhe qasjen nga baza, ai ka luajtur një rol thelbësor në formësimin e peizazhit politik të Kosovës. Udhëheqja e Kurtit thekson transparencën, masat kundër korrupsionit dhe nxitjen e bashkëpunimit rajonal.', 'albini.jpg'),
(2, 'Lumir', 'Abdixhiku', 'LDK', 'Lumir Abdixhiku është lider i Lidhjes Demokratike të Kosovës (LDK) dhe një ekonomist i shquar. I njohur për vizionin e tij për reforma ekonomike dhe integrim euro-atlantik, Abdixhiku ka dalë si një figurë kyçe opozitare duke promovuar transparencën në qeverisje dhe zhvillimin. Nën drejtimin e tij, LDK-ja thekson modernizimin dhe kohezionin shoqëror.', 'lumiri.jpg'),
(3, 'Bedri', 'Hamza', 'PDK', 'Bedri Hamza është kandidati i Partisë Demokratike të Kosovës (PDK) dhe një ekspert i shquar financiar dhe ekonomik. Si ish-ministër i Financave, Hamza është i përkushtuar për rikthimin e stabilitetit dhe nxitjen e rritjes ekonomike në Kosovë. Fushata e tij thekson përmirësimin e shërbimeve publike, infrastrukturës dhe bashkëpunimit rajonal.', 'bedri.jpg'),
(4, 'Ramush', 'Haradinaj', 'AAK', 'Ramush Haradinaj, lider i Aleancës për Ardhmërinë e Kosovës (AAK), është një politikan me përvojë dhe ish-kryeministër. I njohur për udhëheqjen e tij vendimtare, Haradinaj prioritizon integrimin e Kosovës në NATO dhe forcimin e sigurisë kombëtare. Fushata e tij fokusohet në rritjen e prezencës globale të Kosovës dhe zhvillimin e brendshëm​.', 'ramushi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(55) NOT NULL,
  `name` varchar(255) NOT NULL,
  `surname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `confirm` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `email`, `password`, `confirm`) VALUES
(1, 'Lis', 'Kastrati', 'liskastrati@gmail.com', '$2y$10$E36Nk3mX7udpbe2WWmmBCOpr.zYdkAwMYCjjZOMSODfmADx2NgkAC', '$2y$10$gg6qD3SqEs7a9ITyzdWyNeUPrESl9JOhzb/mspUvNe93KU4HWRYjS'),
(2, 'Adi', 'Këpuska', 'adi@gmail.com', '$2y$10$3OJBz50nUyoD8xeM93lZaONRuL.72zfZV617OnySZlm5fneQR/JQS', '$2y$10$LghSX04ezvxR2/2Van6KneAruKHDv078EM5e6mlCyO5OLbkPR4r1y'),
(3, 'Gert', 'Jakupi', 'gert@gmail.com', '$2y$10$7gSTGbEEbw3wYqU1zagT7ORq/edXa0pdWiOzIKEw/EqdXFuCUye9K', '$2y$10$K9LlYycV/C1eP/T.3OHSZ.nNjdENpFFayCv.7lA0EnQV4YLlvm89y'),
(4, 'Riga', 'Kastrati', 'rigakastrati@gmail.com', '$2y$10$ehcKrmh5FbjsZyq2fuixDe4KPjtworGQMt6Os3xPFK4sNTevSvtqO', '$2y$10$pzmjQRDPbl1YVxlnsStRrezbopbO7utTHre0WedMwAi7/G2jdfHiG'),
(5, 'Mal', 'Salihu', 'mal@gmail.com', '$2y$10$9FYxz7YWMBiwFziBQPnzSe5gRCYDOTrCO6.EOxwM3dxAqvaGGMlXK', '$2y$10$BlQWlSaXjVr0O/ZQSstZAO71jAgW9xit5mrxINkxrz78md7fbzZLC'),
(6, 'Edri', 'Emini', 'edri@gmail.com', '$2y$10$zfwnkYg4FeV0ADxjWuhfJuG4pApdXEFtAEDXSGYS1e2.z0ZNyiK2.', '$2y$10$9fTNzq6F.rXpqv4muVUegO9M572xLaxGD00vIs42hHG0RV7ZBGAhq'),
(7, 'Laureta', 'Haxhidauti-Kastrati', 'laureta@gmail.com', '$2y$10$ooXk8jduK8xvxEr00eRNpeoNNaHXJiGWQzFhkN34wICRX32uqGQya', '$2y$10$N3QZ7F768QlQHLZyL4OKGe7bHJ3TA7w86E5i/p8SBWtEuRBRluJPi'),
(8, 'Ardian', 'Kastrati', 'ardian@gmail.com', '$2y$10$SOy5xTCOE8Vy.2ero3xEWubQ.dW.xO0o9TIZVpUiFm3h3CHEdeYMi', '$2y$10$rY27Iv/8oX4ZOZxQY0otH.zaNLAFPFj9QMQyWn5Scef8cfMBC53BO'),
(9, 'Blerta', 'Këpuska', 'blerta@gmail.com', '$2y$10$8vxxG8N5IFQhlMZW03sf2.3AJbcaZ02M2mpOprIXad3Ewc8i270/C', '$2y$10$jpDKM.E3Zw/X4yBfRRPWyewJGiexUmAe.L7IOT4HqA1d0d5CQquEK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(55) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
