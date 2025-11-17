-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14-Nov-2025 às 08:13
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `sistemafazenda`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `animal`
--

CREATE TABLE `animal` (
  `IdAnimal` int(11) NOT NULL,
  `IdLote` int(11) NOT NULL,
  `NumBrinco` int(11) NOT NULL,
  `Tipo` varchar(99) NOT NULL,
  `idPeso` int(11) DEFAULT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `animal`
--

INSERT INTO `animal` (`IdAnimal`, `IdLote`, `NumBrinco`, `Tipo`, `idPeso`, `Status`) VALUES
(1, 1, 23, '1', 0, ''),
(2, 1, 2, 'Bezerro', 0, ''),
(3, 1, 2, 'Matriz', 0, ''),
(4, 1, 23, 'Bezerro', 0, ''),
(5, 1, 23, 'Bezerro', 0, ''),
(6, 1, 23, 'Bezerro', 0, ''),
(7, 1, 2, 'Bezerro', 0, ''),
(8, 2, 2, '2', 0, ''),
(9, 1, 777, 'Bezerro', NULL, ''),
(10, 1, 12, 'Matriz', NULL, ''),
(11, 1, 124, 'Novilho(a)', NULL, ''),
(12, 7, 1, 'Matriz', NULL, 'Ativo');

-- --------------------------------------------------------

--
-- Estrutura da tabela `animal_medicamento`
--

CREATE TABLE `animal_medicamento` (
  `idAnimal` int(11) NOT NULL,
  `idMedicamento` int(11) NOT NULL,
  `data` date NOT NULL,
  `dose` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `gastos`
--

CREATE TABLE `gastos` (
  `IdGasto` int(11) NOT NULL,
  `IdPropriedade` int(11) NOT NULL,
  `TipoGasto` varchar(99) NOT NULL,
  `Valor` double NOT NULL,
  `Data` date NOT NULL,
  `Descricao` varchar(99) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `lote`
--

CREATE TABLE `lote` (
  `IdLote` int(11) NOT NULL,
  `IdPropriedade` int(11) NOT NULL,
  `Nome` varchar(100) NOT NULL,
  `Status` varchar(50) NOT NULL DEFAULT 'Ativo',
  `DataCadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `lote`
--

INSERT INTO `lote` (`IdLote`, `IdPropriedade`, `Nome`, `Status`, `DataCadastro`) VALUES
(1, 2, 'P1', 'Ativo', '2025-11-08 04:50:44'),
(2, 1, 'P1', 'Vendido', '2025-11-11 04:53:37'),
(7, 1, 'Lote Teste 2', 'Ativo', '2025-11-14 07:11:50');

-- --------------------------------------------------------

--
-- Estrutura da tabela `lote_medicamento`
--

CREATE TABLE `lote_medicamento` (
  `IdLoteMedicamento` int(11) NOT NULL,
  `IdLote` int(11) NOT NULL,
  `IdMedicamento` int(11) NOT NULL,
  `Dose` varchar(50) DEFAULT NULL,
  `DataCadastro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `lote_medicamento`
--

INSERT INTO `lote_medicamento` (`IdLoteMedicamento`, `IdLote`, `IdMedicamento`, `Dose`, `DataCadastro`) VALUES
(5, 7, 50, '1', '2025-11-14 07:11:50'),
(6, 7, 57, '1', '2025-11-14 07:11:50');

-- --------------------------------------------------------

--
-- Estrutura da tabela `medicamento`
--

CREATE TABLE `medicamento` (
  `IdMedicamento` int(11) NOT NULL,
  `Tipo` varchar(40) NOT NULL,
  `Nome` varchar(40) NOT NULL,
  `DosePadrao` decimal(10,2) NOT NULL,
  `Unidade` varchar(20) NOT NULL,
  `ReferenciaPeso` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `medicamento`
--

INSERT INTO `medicamento` (`IdMedicamento`, `Tipo`, `Nome`, `DosePadrao`, `Unidade`, `ReferenciaPeso`) VALUES
(47, 'Vermífugo', 'Albendazol 10%', 10.00, 'mg/kg', NULL),
(48, 'Repositor Mineral', 'Cálcio Injetável 20%', 100.00, 'ml', 500.00),
(49, 'Analgésico', 'Dipirona Sódica 50%', 25.00, 'mg/kg', NULL),
(50, 'Antiparasitário', 'Doramectina 1%', 0.20, 'ml/10kg', NULL),
(51, 'Antibiótico', 'Enrofloxacina 10%', 5.00, 'mg/kg', NULL),
(52, 'Antiparasitário', 'Eprinomectina 0,5%', 1.00, 'ml/20kg', NULL),
(53, 'Vermífugo', 'Fenbendazol 10%', 5.00, 'mg/kg', NULL),
(54, 'Anti-inflamatório', 'Flunixin Meglumine', 2.20, 'mg/kg', NULL),
(55, 'Hormônio', 'GnRH (Gonadorelina)', 100.00, 'mcg', NULL),
(56, 'Antisséptico', 'Iodopovidona 10%', 0.00, 'uso externo', NULL),
(57, 'Antiparasitário', 'Ivermectina 1%', 1.00, 'ml/50kg', NULL),
(58, 'Vermífugo', 'Levamisol 7,5%', 8.00, 'mg/kg', NULL),
(59, 'Teste', 'Med Teste', 0.00, '', NULL),
(60, 'Antibiótico', 'Oxitetraciclina 20%', 10.00, 'mg/kg', NULL),
(61, 'Hormônio', 'PGF2 Alfa (Cloprostenol)', 0.50, 'mg', NULL),
(62, 'Vitaminas', 'Vitamina ADE Injetável', 10.00, 'ml', 500.00);

-- --------------------------------------------------------

--
-- Estrutura da tabela `pesagem`
--

CREATE TABLE `pesagem` (
  `IdPesagem` int(11) NOT NULL,
  `IdAnimal` int(11) NOT NULL,
  `data` int(11) NOT NULL,
  `peso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `propriedade`
--

CREATE TABLE `propriedade` (
  `IdPropriedade` int(11) NOT NULL,
  `IdUsuario` int(11) NOT NULL,
  `Estado` text NOT NULL,
  `Cidade` text NOT NULL,
  `Localidade` varchar(99) NOT NULL,
  `Nome` varchar(99) NOT NULL,
  `Tamanho` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `propriedade`
--

INSERT INTO `propriedade` (`IdPropriedade`, `IdUsuario`, `Estado`, `Cidade`, `Localidade`, `Nome`, `Tamanho`) VALUES
(1, 1, 'Rio Grande do Sul', 'Bagé', 'Fazenda Santa Luzia', 'Estância Esperança', 350.75),
(2, 2, 'Paraná', 'Cascavel', 'Linha São José', 'Fazenda Boa Vista', 220.4),
(3, 3, 'Mato Grosso do Sul', 'Dourados', 'Região Central', 'Sítio São Miguel', 125),
(4, 4, 'Minas Gerais', 'Uberaba', 'Zona Rural Norte', 'Fazenda Horizonte Azul', 480.6),
(5, 5, 'Santa Catarina', 'Chapecó', 'Linha Faxinal', 'Chácara Bela Vista', 75.3),
(6, 6, 'São Paulo', 'Ribeirão Preto', 'Distrito de Bonfim Paulista', 'Fazenda Santo Antônio', 560);

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

CREATE TABLE `usuario` (
  `IdUsuario` int(11) NOT NULL,
  `Usuario` varchar(99) NOT NULL,
  `Senha` varchar(99) NOT NULL,
  `Nome` varchar(99) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `usuario`
--

INSERT INTO `usuario` (`IdUsuario`, `Usuario`, `Senha`, `Nome`) VALUES
(1, 'a', 'a', 'a'),
(2, 'teste', 'teste', 'teste');

-- --------------------------------------------------------

--
-- Estrutura da tabela `receitas`
--

CREATE TABLE `receitas` (
  `IdReceita` int(11) NOT NULL,
  `IdPropriedade` int(11) NOT NULL,
  `TipoReceita` varchar(99) NOT NULL,
  `Valor` double NOT NULL,
  `Data` date NOT NULL,
  `Descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `animal`
--
ALTER TABLE `animal`
  ADD PRIMARY KEY (`IdAnimal`);

--
-- Índices para tabela `animal_medicamento`
--
ALTER TABLE `animal_medicamento`
  ADD KEY `idAnimal` (`idAnimal`),
  ADD KEY `idMedicamento` (`idMedicamento`);

--
-- Índices para tabela `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`IdGasto`);

--
-- Índices para tabela `lote`
--
ALTER TABLE `lote`
  ADD PRIMARY KEY (`IdLote`);

--
-- Índices para tabela `lote_medicamento`
--
ALTER TABLE `lote_medicamento`
  ADD PRIMARY KEY (`IdLoteMedicamento`),
  ADD KEY `FK_lote_medicamento_lote` (`IdLote`),
  ADD KEY `FK_lote_medicamento_medicamento` (`IdMedicamento`);

--
-- Índices para tabela `medicamento`
--
ALTER TABLE `medicamento`
  ADD PRIMARY KEY (`IdMedicamento`);

--
-- Índices para tabela `pesagem`
--
ALTER TABLE `pesagem`
  ADD PRIMARY KEY (`IdPesagem`);

--
-- Índices para tabela `propriedade`
--
ALTER TABLE `propriedade`
  ADD PRIMARY KEY (`IdPropriedade`);

--
-- Índices para tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`IdUsuario`),
  ADD UNIQUE KEY `Usuario` (`Usuario`);

--
-- Índices para tabela `receitas`
--
ALTER TABLE `receitas`
  ADD PRIMARY KEY (`IdReceita`),
  ADD KEY `FK_receitas_propriedade` (`IdPropriedade`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `animal`
--
ALTER TABLE `animal`
  MODIFY `IdAnimal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `gastos`
--
ALTER TABLE `gastos`
  MODIFY `IdGasto` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `lote`
--
ALTER TABLE `lote`
  MODIFY `IdLote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `lote_medicamento`
--
ALTER TABLE `lote_medicamento`
  MODIFY `IdLoteMedicamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `medicamento`
--
ALTER TABLE `medicamento`
  MODIFY `IdMedicamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT de tabela `pesagem`
--
ALTER TABLE `pesagem`
  MODIFY `IdPesagem` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `propriedade`
--
ALTER TABLE `propriedade`
  MODIFY `IdPropriedade` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `receitas`
--
ALTER TABLE `receitas`
  MODIFY `IdReceita` int(11) NOT NULL AUTO_INCREMENT;

--
-- Limitadores para despejos de tabelas
--

--
-- Limitadores para a tabela `animal_medicamento`
--
ALTER TABLE `animal_medicamento`
  ADD CONSTRAINT `idAnimal` FOREIGN KEY (`idAnimal`) REFERENCES `animal` (`IdAnimal`),
  ADD CONSTRAINT `idMedicamento` FOREIGN KEY (`idMedicamento`) REFERENCES `medicamento` (`IdMedicamento`);

--
-- Limitadores para a tabela `lote_medicamento`
--
ALTER TABLE `lote_medicamento`
  ADD CONSTRAINT `FK_lote_medicamento_lote` FOREIGN KEY (`IdLote`) REFERENCES `lote` (`IdLote`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_lote_medicamento_medicamento` FOREIGN KEY (`IdMedicamento`) REFERENCES `medicamento` (`IdMedicamento`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `receitas`
--
ALTER TABLE `receitas`
  ADD CONSTRAINT `FK_receitas_propriedade` FOREIGN KEY (`IdPropriedade`) REFERENCES `propriedade` (`IdPropriedade`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


