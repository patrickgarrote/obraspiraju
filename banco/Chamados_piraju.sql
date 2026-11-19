-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 19, 2026 at 11:33 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chamados_piraju`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `adminid` int NOT NULL,
  `admincpf` varchar(11) DEFAULT NULL,
  `adminnome` varchar(50) DEFAULT NULL,
  `adminemail` varchar(50) DEFAULT NULL,
  `admintipo` varchar(20) DEFAULT NULL,
  `admindatacriacao` datetime DEFAULT CURRENT_TIMESTAMP,
  `adminstatus` varchar(20) DEFAULT NULL,
  `adminsenha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`adminid`, `admincpf`, `adminnome`, `adminemail`, `admintipo`, `admindatacriacao`, `adminstatus`, `adminsenha`) VALUES
(3, '49755522808', 'Patrick', 'Peutrick01@gmail.com', 'Super Admin', '2026-09-05 10:33:03', 'Ativo', '$2y$10$35WXALbpp5dFNCXvSC8Dtez3v3Dpwci0eF6o9TVtx8oBNhxrJwIYW'),
(19, '79638580720', 'Gabriel Gama', 'gamagaga@gmail.com', 'Super Admin', '2026-11-06 12:51:14', 'Ativo', '$2y$10$we5Ko1Nf9EEWSiIi3Urlfu8dpji2GwGhBpa4rwvZOT6GIZFG6Vx9y'),
(20, '94403080952', 'Erick Dariu', 'ErickDariu@gmail.com', 'Super Admin', '2026-11-06 12:51:51', 'Ativo', '$2y$10$DHlaRcT0Ud1YQ.n.rsiCx.vcqM/KIygspV8pxn7HZw1TzbIWvoTeq'),
(21, '53871772186', 'Luiz Vilariço', 'LuizVilarico@gmail.com', 'Super Admin', '2026-11-06 12:53:04', 'Ativo', '$2y$10$XByNnuC4VcOGfX2w9IEkbukshDyxQQ2AUMjoKdrDQDd8hDqYT4HTG'),
(22, '43685276239', 'João Barbosa', 'JoaoBarbosa@gmail.com', 'Super Admin', '2026-11-06 12:53:55', 'Ativo', '$2y$10$VFkaoND4W9jySNJjSsIcG.2B2TqQvvurkJptHB0vYVqQgBK5kDtWC'),
(23, '44638788297', 'João Leite', 'JoaoLeite@gmail.com', 'Super Admin', '2026-11-06 12:54:26', 'Ativo', '$2y$10$AElOIPV0F3sVeHtZpMLc3OEqCjIChtABfM3IMWaWv2xMe7yQGgzcC');

-- --------------------------------------------------------

--
-- Table structure for table `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `avalid` int NOT NULL,
  `avalnota` int NOT NULL,
  `avalcomentario` text,
  `avaldata` datetime DEFAULT CURRENT_TIMESTAMP,
  `recid` int DEFAULT NULL,
  `sugid` int DEFAULT NULL,
  `usuid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reclamacoes`
--

CREATE TABLE `reclamacoes` (
  `recid` int NOT NULL,
  `rectipoproblema` varchar(100) NOT NULL,
  `recdescricaoproblema` text NOT NULL,
  `recrua` varchar(150) NOT NULL,
  `recnumero` varchar(20) NOT NULL,
  `recbairro` varchar(100) NOT NULL,
  `recpontoreferencia` varchar(200) DEFAULT NULL,
  `recprioridade` enum('Baixa','Média','Alta') NOT NULL,
  `recstatusreclamacao` varchar(50) DEFAULT 'Pendente',
  `recdatacriacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `recdataatualizacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `recfoto` varchar(255) DEFAULT NULL,
  `usuid` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recuperacao_senha`
--

CREATE TABLE `recuperacao_senha` (
  `id` int NOT NULL,
  `usuid` int NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expira_em` datetime NOT NULL,
  `usado` tinyint(1) NOT NULL DEFAULT '0',
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sugestoes`
--

CREATE TABLE `sugestoes` (
  `sugid` int NOT NULL,
  `sugtiposugestao` varchar(100) NOT NULL,
  `sugdescricao` text NOT NULL,
  `sugrua` varchar(150) DEFAULT NULL,
  `sugnumero` varchar(20) DEFAULT NULL,
  `sugbairro` varchar(100) DEFAULT NULL,
  `sugpontoreferencia` text,
  `sugstatus` varchar(50) DEFAULT 'Pendente',
  `usuid` int NOT NULL,
  `sugdatacriacao` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `usuid` int NOT NULL,
  `usunome` varchar(150) DEFAULT NULL,
  `usudatanasc` date NOT NULL,
  `usucep` varchar(10) DEFAULT NULL,
  `usurua` varchar(150) DEFAULT NULL,
  `usunumero` varchar(20) DEFAULT NULL,
  `usubairro` varchar(100) DEFAULT NULL,
  `usucidade` varchar(100) DEFAULT NULL,
  `usutipo` varchar(20) DEFAULT NULL,
  `ususenha` varchar(255) NOT NULL,
  `usemail` varchar(255) DEFAULT NULL,
  `usudatacadastro` date NOT NULL DEFAULT (curdate()),
  `usutel` varchar(11) DEFAULT NULL,
  `usucpf` varchar(11) DEFAULT NULL,
  `usemailverificado` tinyint(1) NOT NULL DEFAULT '0',
  `usemailcodigo` varchar(6) DEFAULT NULL,
  `usemailcodigoexpira` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`usuid`, `usunome`, `usudatanasc`, `usucep`, `usurua`, `usunumero`, `usubairro`, `usucidade`, `usutipo`, `ususenha`, `usemail`, `usudatacadastro`, `usutel`, `usucpf`, `usemailverificado`, `usemailcodigo`, `usemailcodigoexpira`) VALUES
(27, 'Patrick Garrote', '2008-12-12', '18840-318', 'Rua José Ribeiro', '111', 'Conjunto Habitacional José Campos de Castro', 'Sarutaiá', 'Usuário', '$2y$10$35WXALbpp5dFNCXvSC8Dtez3v3Dpwci0eF6o9TVtx8oBNhxrJwIYW', 'peutrick01@gmail.com', '2026-11-06', NULL, '49755522808', 1, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`adminid`);

--
-- Indexes for table `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`avalid`),
  ADD KEY `recid` (`recid`),
  ADD KEY `sugid` (`sugid`),
  ADD KEY `usuid` (`usuid`);

--
-- Indexes for table `reclamacoes`
--
ALTER TABLE `reclamacoes`
  ADD PRIMARY KEY (`recid`),
  ADD KEY `reclamacoes_usuario` (`usuid`);

--
-- Indexes for table `recuperacao_senha`
--
ALTER TABLE `recuperacao_senha`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `usuid` (`usuid`);

--
-- Indexes for table `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD PRIMARY KEY (`sugid`),
  ADD KEY `sugestoes_usuario` (`usuid`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `adminid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `avalid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reclamacoes`
--
ALTER TABLE `reclamacoes`
  MODIFY `recid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `recuperacao_senha`
--
ALTER TABLE `recuperacao_senha`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sugestoes`
--
ALTER TABLE `sugestoes`
  MODIFY `sugid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usuid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`recid`) REFERENCES `reclamacoes` (`recid`),
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`sugid`) REFERENCES `sugestoes` (`sugid`),
  ADD CONSTRAINT `avaliacoes_ibfk_3` FOREIGN KEY (`usuid`) REFERENCES `usuarios` (`usuid`);

--
-- Constraints for table `reclamacoes`
--
ALTER TABLE `reclamacoes`
  ADD CONSTRAINT `fk_reclamacoes_usuario` FOREIGN KEY (`usuid`) REFERENCES `usuarios` (`usuid`) ON DELETE CASCADE;

--
-- Constraints for table `sugestoes`
--
ALTER TABLE `sugestoes`
  ADD CONSTRAINT `sugestoes_usuario` FOREIGN KEY (`usuid`) REFERENCES `usuarios` (`usuid`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
