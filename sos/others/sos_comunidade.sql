_--
-- Estrutura do banco de dados para o projeto SOS Comunidade
--

--
-- Estrutura da tabela `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Inserindo um administrador padrão
--

INSERT INTO `administradores` (`usuario`, `senha`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- a senha é 'password'

--
-- Estrutura da tabela `familias`
--

CREATE TABLE `familias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_familia` varchar(255) NOT NULL,
  `endereco` text NOT NULL,
  `contato` varchar(255) NOT NULL,
  `tipo_doacao` varchar(100) NOT NULL,
  `quantidade_descricao` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Estrutura da tabela `doadores`
--

CREATE TABLE `doadores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_completo` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `endereco` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE doadores ADD COLUMN endereco VARCHAR(255);
ALTER TABLE doadores ADD COLUMN cidade VARCHAR(100);
ALTER TABLE doadores ADD COLUMN estado CHAR(2);

--
-- Estrutura da tabela `doacoes`
--

CREATE TABLE `doacoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_doacao` varchar(100) NOT NULL,
  `descricao_quantidade` text NOT NULL,
  `preferencia_contato` varchar(50) NOT NULL,
  `id_doador` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_doador` (`id_doador`),
  CONSTRAINT `doacoes_ibfk_1` FOREIGN KEY (`id_doador`) REFERENCES `doadores` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
