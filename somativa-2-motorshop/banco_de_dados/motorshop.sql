-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/07/2025 às 04:52
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `motorshop`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `estoque`
--

CREATE TABLE `estoque` (
  `id` int(11) NOT NULL,
  `veiculo_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `estoque`
--

INSERT INTO `estoque` (`id`, `veiculo_id`) VALUES
(36, 52),
(37, 53),
(38, 54),
(39, 55),
(40, 56),
(41, 57);

-- --------------------------------------------------------

--
-- Estrutura para tabela `financeiro`
--

CREATE TABLE `financeiro` (
  `id` int(11) NOT NULL,
  `veiculo_id` int(11) NOT NULL,
  `vendedor_id` int(11) NOT NULL,
  `valor_venda` float NOT NULL,
  `data_venda` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `financeiro`
--

INSERT INTO `financeiro` (`id`, `veiculo_id`, `vendedor_id`, `valor_venda`, `data_venda`) VALUES
(36, 58, 2, 500000, '2025-07-07'),
(37, 51, 1, 25000, '2025-07-07');

--
-- Acionadores `financeiro`
--
DELIMITER $$
CREATE TRIGGER `remove_do_estoque` AFTER INSERT ON `financeiro` FOR EACH ROW DELETE FROM estoque WHERE veiculo_id = NEW.veiculo_id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `veiculos`
--

CREATE TABLE `veiculos` (
  `id` int(11) NOT NULL,
  `marca` varchar(255) NOT NULL,
  `modelo` varchar(255) NOT NULL,
  `ano` varchar(10) NOT NULL,
  `combustivel` varchar(255) NOT NULL,
  `valor` float NOT NULL,
  `cidade` varchar(25) NOT NULL,
  `estado` varchar(2) NOT NULL,
  `descricao` text NOT NULL,
  `km` float NOT NULL,
  `motor` varchar(10) DEFAULT NULL,
  `categoria` varchar(255) NOT NULL,
  `imagem_veiculo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `veiculos`
--

INSERT INTO `veiculos` (`id`, `marca`, `modelo`, `ano`, `combustivel`, `valor`, `cidade`, `estado`, `descricao`, `km`, `motor`, `categoria`, `imagem_veiculo`) VALUES
(51, 'Fiat', 'Uno Fire', '2020', 'Flex', 20000, 'Curitiba', 'PR', 'Fiat Uno, 1.0 muito economico', 0, '1.0 Flex', 'hatch', 'veiculo_686b16f5c2cfa1.07074937.jpeg'),
(52, 'Volkswagen', 'Polo', '2024', 'Gasolina ou Flex Turbo', 50000, 'Ponta Grossa', 'PR', 'Carro custo beneficio, economico e anda muito', 0, '1.0 TSI', 'hatch', 'veiculo_686b174ba44d50.05839034.jpeg'),
(53, 'Fiat', 'Uno Vivace', '2022', 'Flex', 25000, 'Mafra', 'SC', 'Carro muito bom e economico', 0, '1.0 Flex', 'hatch', 'veiculo_686b17d908ec23.41924356.jpeg'),
(54, 'Fiat', 'Strada', '2025', 'Gasolina', 45000, 'Sorocaba', 'SP', 'Carro bruto para trabalho pesado', 0, '1.4', 'picape', 'veiculo_686b1816114c26.77976163.jpeg'),
(55, 'Honda', 'Civic', '2025', 'Gasolina', 75000, 'Porto Alegre', 'RS', 'Carro para voce pegar todas que quiser, muito bom, recomendo', 0, '2.0', 'sedan', 'veiculo_686b1897af0d58.57452848.jpeg'),
(56, 'Volkswagen', 'Gol', '2023', 'Flex', 22000, 'Joinville', 'SC', 'Carro para o dia a dia', 0, '1.0 Flex', 'hatch', 'veiculo_686b18d51ff333.55244609.jpeg'),
(57, 'Volkswagen', 'Jetta', '2022', 'Flex', 53000, 'Brasilia', 'DF', 'carro muito bom', 0, '2.0 Flex', 'sedan', 'veiculo_686b192d717869.27096521.jpeg'),
(58, 'BMW', 'M3', '2025', 'Gasolina', 500000, 'Curitiba', 'PR', 'veiculos rapido', 0, '3.0', 'esportivo', 'veiculo_686b308901d049.12155082.jpeg');

--
-- Acionadores `veiculos`
--
DELIMITER $$
CREATE TRIGGER `insert_estoque` AFTER INSERT ON `veiculos` FOR EACH ROW INSERT INTO estoque (veiculo_id) VALUES (NEW.id)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendedores`
--

CREATE TABLE `vendedores` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `termo` tinyint(1) NOT NULL,
  `cargo` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `vendedores`
--

INSERT INTO `vendedores` (`id`, `nome`, `email`, `senha`, `termo`, `cargo`) VALUES
(1, 'Administrador Demo', 'admin@exemplo.com', '$2y$10$Z57hxLQAcG44qeHJOvisteuKsuJ.LxIvSPXrbx36VtugLC9DBS9Qa', 1, 'admin'),
(2, 'Vendedor Demo', 'vendedor@exemplo.com', '$2y$10$Z57hxLQAcG44qeHJOvisteuKsuJ.LxIvSPXrbx36VtugLC9DBS9Qa', 1, 'vendedor'),
(19, 'Vendedora Demo', 'vendedora@exemplo.com', '$2y$10$Z57hxLQAcG44qeHJOvisteuKsuJ.LxIvSPXrbx36VtugLC9DBS9Qa', 0, 'vendedor');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `estoque`
--
ALTER TABLE `estoque`
  ADD PRIMARY KEY (`id`),
  ADD KEY `veiculo_id` (`veiculo_id`);

--
-- Índices de tabela `financeiro`
--
ALTER TABLE `financeiro`
  ADD PRIMARY KEY (`id`),
  ADD KEY `veiculo_id` (`veiculo_id`),
  ADD KEY `vendedor_id` (`vendedor_id`);

--
-- Índices de tabela `veiculos`
--
ALTER TABLE `veiculos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `vendedores`
--
ALTER TABLE `vendedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `estoque`
--
ALTER TABLE `estoque`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de tabela `financeiro`
--
ALTER TABLE `financeiro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT de tabela `veiculos`
--
ALTER TABLE `veiculos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de tabela `vendedores`
--
ALTER TABLE `vendedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `estoque`
--
ALTER TABLE `estoque`
  ADD CONSTRAINT `estoque_ibfk_1` FOREIGN KEY (`veiculo_id`) REFERENCES `veiculos` (`id`);

--
-- Restrições para tabelas `financeiro`
--
ALTER TABLE `financeiro`
  ADD CONSTRAINT `financeiro_ibfk_1` FOREIGN KEY (`veiculo_id`) REFERENCES `veiculos` (`id`),
  ADD CONSTRAINT `financeiro_ibfk_2` FOREIGN KEY (`vendedor_id`) REFERENCES `vendedores` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
