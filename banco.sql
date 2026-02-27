-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 26/02/2026 às 21:37
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `plano814_painel`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `contratos_pf`
--

CREATE TABLE `contratos_pf` (
  `id` int(11) NOT NULL,
  `numero` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `data_contrato` date NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `parcelas` int(11) NOT NULL,
  `plano` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_nascimento` date DEFAULT NULL,
  `sexo` enum('masculino','feminino','indeterminado') COLLATE utf8_unicode_ci DEFAULT NULL,
  `estado_civil` enum('solteiro','casado','viuvo','divorciado','separado','outros') COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_residencial` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_comercial` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `tel_celular` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nome_pai` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nome_mae` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cep` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
  `logradouro` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `endereco_numero` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
  `complemento` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `bairro` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cidade` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `estado` char(2) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `contratos_pf`
--

INSERT INTO `contratos_pf` (`id`, `numero`, `data_contrato`, `valor`, `parcelas`, `plano`, `criado_em`, `data_nascimento`, `sexo`, `estado_civil`, `email`, `tel_residencial`, `tel_comercial`, `tel_celular`, `nome_pai`, `nome_mae`, `cep`, `logradouro`, `endereco_numero`, `complemento`, `bairro`, `cidade`, `estado`) VALUES
(1, '208', '2026-02-26', 10000.00, 35, 'basico', '2026-02-26 23:59:52', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, '208', '2026-02-26', 10.00, 12, 'avancado', '2026-02-27 00:28:01', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, '15', '2026-02-26', 200000.00, 12, 'basico', '2026-02-27 00:31:14', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `senha` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `senha`) VALUES
(1, 'taniagomes@segurarsaude.com.br', '$2y$10$tj0jzLW/2uFnmV0CieKHge7XahW2hSPdQ5FdHR/OdJpre.Upxr7lS');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `contratos_pf`
--
ALTER TABLE `contratos_pf`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `contratos_pf`
--
ALTER TABLE `contratos_pf`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
