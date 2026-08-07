-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/08/2026 às 14:41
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
-- Banco de dados: `mercadoaeroporto`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedores`
--

CREATE TABLE `fornecedores` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `cnpj` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `fornecedores`
--

INSERT INTO `fornecedores` (`id`, `nome`, `telefone`, `cnpj`, `email`) VALUES
(1, 'Hortifruti Vale Verde', '(11) 3456-1201', '12.345.678/0001-01', 'contato@valeverde.com.br'),
(2, 'Padaria Dourada', '(11) 3456-1202', '12.345.678/0001-02', 'vendas@padariadourada.com.br'),
(3, 'Laticínios Serra Azul', '(11) 3456-1203', '12.345.678/0001-03', 'contato@serraazul.com.br'),
(4, 'Açougue Boi Nobre', '(11) 3456-1204', '12.345.678/0001-04', 'compras@boinobre.com.br'),
(5, 'Bebidas Cristal', '(11) 3456-1205', '12.345.678/0001-05', 'pedidos@bebidascristal.com.br'),
(6, 'Mercearia Bom Preço', '(11) 3456-1206', '12.345.678/0001-06', 'contato@bompreco.com.br'),
(7, 'Doces & Cia', '(11) 3456-1207', '12.345.678/0001-07', 'contato@docesecia.com.br'),
(8, 'Peixaria Mar Azul', '(11) 3456-1208', '12.345.678/0001-08', 'vendas@marazul.com.br'),
(9, 'Distribuidora Santa Clara', '(11) 3456-1209', '12.345.678/0001-09', 'contato@santaclara.com.br'),
(10, 'Granja Ouro', '(11) 3456-1210', '12.345.678/0001-10', 'contato@granjaouro.com.br'),
(11, 'Empório Mineiro', '(11) 3456-1211', '12.345.678/0001-11', 'contato@emporiomineiro.com.br'),
(12, 'Distribuidora Limpax', '(11) 3456-1212', '12.345.678/0001-12', 'comercial@limpax.com.br'),
(13, 'Cereais do Vale', '(11) 3456-1213', '12.345.678/0001-13', 'contato@cereaisdovale.com.br'),
(14, 'Snacks Aero', '(11) 3456-1214', '12.345.678/0001-14', 'vendas@snacksaero.com.br'),
(15, 'Bebidas Alvorada', '(11) 3456-1215', '12.345.678/0001-15', 'contato@bebidasalvorada.com.br');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `img` text NOT NULL,
  `fornecedor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `categoria`, `preco`, `img`, `fornecedor_id`) VALUES
(1, 'Maçã Gala 1kg', 'Maçãs vermelhas e suculentas selecionadas', 'Hortifruti', 6.99, 'https://imgs.search.brave.com/_q5b2aDv3IOVCOoiLDglEC-XNmF5M8AEjK4nhSKGAeM/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wNDMv/NTc3Lzg0NC9zbWFs/bC9yZWQtYXBwbGUt/b24tdHJhbnNwYXJl/bnQtYmFja2dyb3Vu/ZC1wbmcucG5n', 1),
(2, 'Banana Prata 1kg', 'Banana madura e rica em potássio', 'Hortifruti', 5.49, 'https://prezunic.vtexassets.com/arquivos/ids/179634-1200-auto?v=638368810175100000&width=1200&height=auto&aspect=true', 1),
(3, 'Tomate Italiano 1kg', 'Tomates frescos para saladas e molhos', 'Hortifruti', 7.89, 'https://imgs.search.brave.com/-L6NW0UceatqzAI2i_t7_icsGO2CgrRMzEw17_Ascos/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/cmFpenMuY29tLmJy/L19uZXh0L2ltYWdl/P3VybD1odHRwczov/L3N0YXRpYy5yYWl6/cy5jb20uYnIvcHJv/ZHVjdHMvdG9tYXRl/LWl0YWxpYW5vLW9y/Z2FuaWNvLmpwZWcm/dz0xOTIwJnE9NzU', 1),
(4, 'Pão Francês (un)', 'Pão crocante assado diariamente', 'Padaria', 0.85, 'https://hortifrutibr.vtexassets.com/arquivos/ids/165219-768-auto/Pao-Frances.webp?v=639092883885770000&format=webp&quality=8', 2),
(5, 'Pão Integral 500g', 'Pão integral com grãos selecionados', 'Padaria', 9.90, 'https://imgs.search.brave.com/tlQFSNIDEZqDBJT0cJCLry_CgRMuFoyScnMKw2sJUsQ/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWcu/ZnJlZXBpay5jb20v/Zm90b3MtZ3JhdGlz/L3Bhby1pbnRlZ3Jh/bC1mcmVzY28tZmF0/aWFkby1jb20tZ3Jh/b3MtZGUtYXZlaWEt/bm8tZnVuZG8tYnJh/bmNvLWZvdG8tZGUt/YWx0YS1xdWFsaWRh/ZGVfMTE0NTc5LTE4/MzQ5LmpwZz9zZW10/PWFpc19oeWJyaWQ', 2),
(6, 'Bolo de Chocolate', 'Bolo caseiro com cobertura de chocolate', 'Padaria', 24.90, 'https://i.panelinha.com.br/i1/64-bk-7664-bolo-de-chocolate-com-ganache.webp', 2),
(7, 'Leite Integral 1L', 'Leite integral de alta qualidade', 'Laticínios', 5.60, 'https://imgs.search.brave.com/orMcr7i2jv-I4ARvKkzpt4P_ABgRxdfLQY7bql93rYM/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/bGVpdGJvbS5jb20u/YnIvY29udGVudC9w/cm9kdXRvcy9jYXRh/bG9nby9sZWl0ZS1p/bnRlZ3JhbC1pbnRl/cm5hLnBuZw', 3),
(8, 'Queijo Mussarela 500g', 'Queijo mussarela fatiado', 'Laticínios', 22.90, 'https://imgs.search.brave.com/urywsfKirNEBsCNx0h3ehA6FqTPjqLrATKCy0m_qQnE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9odHRw/Mi5tbHN0YXRpYy5j/b20vRF9RX05QXzJY/XzY4MDkyNC1NTEE5/NDk4MTA4NDM1MV8x/MDIwMjUtVi53ZWJw', 3),
(9, 'Iogurte Natural 170g', 'Iogurte natural sem açúcar', 'Laticínios', 3.80, 'https://imgs.search.brave.com/z_M1AJo2XoZeDNNaclPniqMpxFFSjdk08UYKa9tLtB8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9kMm5n/NDhxMTdwd2Q4Zi5j/bG91ZGZyb250Lm5l/dC9DdXN0b20vQ29u/dGVudC9Qcm9kdWN0/cy8xMC8xMi8xMDEy/ODk3X2lvZy1uZXN0/bGUtbmF0dXJhbC0x/NzBnLTM1ODhfbTFf/NjM3NDg2Mjk0Njky/OTczMDY0LndlYnA', 3),
(10, 'Picanha Bovina 1kg', 'Corte nobre para churrasco', 'Açougue', 89.90, 'https://imgs.search.brave.com/NBogvHuLvshxov5DNoczBP8OECddASGcSPXrIrIoztY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/c29uZGFkZWxpdmVy/eS5jb20uYnIvaW1n/LmFzcHgvc2t1LzEw/MDAwMzY2NTEvNTMw/LzQ0MTU0LnBuZw', 4),
(11, 'Filé de Frango 1kg', 'Peito de frango congelado', 'Açougue', 21.90, 'https://imgs.search.brave.com/SitqvdD30TnKzRtPg0itezWtZg_5eluJlDgZcBjzats/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jb21w/ZXIudnRleGltZy5j/b20uYnIvYXJxdWl2/b3MvaWRzLzE3ODU4/MS0yOTItMjkyL0Zp/bGUtZGUtUGVpdG8t/ZGUtRnJhbmdvLUNv/bmdlbGFkby1zZW0t/UGVsZS1zZW0tT3Nz/by1TYWRpYS0xa2cu/anBnP3Y9NjM3MzYy/ODc5NjgwNzcwMDAw', 10),
(12, 'Carne Moída 500g', 'Carne moída de primeira', 'Açougue', 19.90, 'https://imgs.search.brave.com/CLcLWnokibVJZYPQHEl31dEJuuBsf6jqDKQV5ynIr_0/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9naWFz/c2kudnRleGFzc2V0/cy5jb20vYXJxdWl2/b3MvaWRzLzE1NTQ3/NDUyLTMwMC0zMDA_/dj02MzkwNjM1MTE4/MDY5MzAwMDAmd2lk/dGg9MzAwJmhlaWdo/dD0zMDAmYXNwZWN0/PXRydWU', 4),
(13, 'Refrigerante Cola 2L', 'Refrigerante sabor cola', 'Bebidas', 9.99, 'https://imgs.search.brave.com/7jTP2CcA2GlHVC-1SK4og-rw0r5FUUplinJwmYsVM9w/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9hc3Nl/dHMuaWJlY29tLmNv/bS5ici9pYi5pdGVt/LmltYWdlLmxhcmdl/L2wtY2NiZDU1NTk4/NWEzNDMyZDg5NTYx/NzMzZGMwZWEyNWYu/anBlZw', 5),
(14, 'Água Mineral 500ml', 'Água mineral sem gás', 'Bebidas', 2.50, 'https://imgs.search.brave.com/rIy58leYPDzNtQrqYLX90eS1U-BdYAgq976W8oK5Tbg/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/ZGlzdHJpYnVpZG9y/YWNhdWUuY29tL2lt/YWdlbnMvaW5mb3Jt/YWNvZXMvZGlzdHJp/YnVpZG9yYS1hZ3Vh/LW1pbmVyYWwtNTAw/bWwtMDQud2VicA', 15),
(15, 'Suco de Laranja 1L', 'Suco integral de laranja', 'Bebidas', 8.90, 'https://imgs.search.brave.com/skuGZzr3kAsiUzT1K9dqWJa12bTk_MUWoYYQfGGq5BI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9kaWF3/aW5lLmFnaWxlY2Ru/LmNvbS5ici8xOTY5/MF8xLmpwZz92PTgy/LTEyODQ1OTU4NjY', 5),
(16, 'Cerveja Lokal 350ml', 'Cerveja lokal gelada', 'Bebidas', 4.99, 'https://imgs.search.brave.com/UVnduNyP8DUdg-tNOE1-xRM5Yw5TEelFKEtgjLIqWnc/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9hc3Nl/dHMuaWJlY29tLmNv/bS5ici9pYi5pdGVt/LmltYWdlLmxhcmdl/L2wtMTkwZWFkYjI5/ZTJjNGU2NDg4MGUx/YTAzM2RiMDVmNTUu/anBlZw', 15),
(17, 'Arroz Tipo 1 5kg', 'Arroz Parboilizado tipo 1', 'Mercearia', 28.90, 'https://imgs.search.brave.com/J1hFmp-zv0fn_BBfaeoJVVU3k0tPi4y9ivSX77YG9eo/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9odHRw/Mi5tbHN0YXRpYy5j/b20vRF9RX05QXzJY/XzY2NTA3MS1NTEI1/MjI1MTEyOTMxOV8x/MTIwMjItVi53ZWJw', 13),
(18, 'Feijão Carioca 1kg', 'Feijão carioca selecionado', 'Mercearia', 7.99, 'https://imgs.search.brave.com/-bG9eyMF43Peb7uitG4Mu9YLHm70l8iEpownnCDdKa4/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jYWxk/b2JvbS52dGV4aW1n/LmNvbS5ici9hcnF1/aXZvcy9pZHMvMTU2/NzYyLTQ1Ni00NTYv/RmVpamFvLUNhcmlv/Y2EtRi5qcGc_dj02/Mzc0Mzg4Nzk4NjI1/MDAwMDA', 13),
(19, 'Macarrão Espaguete 500g', 'Massa de sêmola', 'Mercearia', 5.60, 'https://imgs.search.brave.com/fFZOz4PCmMln3PX9p9RIUQeJiLNtTJyKl60TMhKhGBo/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWdz/LmNhc2FzYmFoaWEu/Y29tLmJyLzE1NzY2/NzI0MjYvMXhnLmpw/Zw', 9),
(20, 'Óleo de Soja 900ml', 'Óleo vegetal refinado', 'Mercearia', 6.90, 'https://imgs.search.brave.com/gt1-epAskbJhpPsJ9G2zvt09siN2z6TdQ10-yWT34tY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tLm1l/ZGlhLWFtYXpvbi5j/b20vaW1hZ2VzL0kv/NTEyY3g4RkhESEwu/anBn', 9),
(21, 'Café Torrado 500g', 'Café torrado e moído', 'Mercearia', 15.90, 'https://imgs.search.brave.com/5rSJ4e7RlTMjKfGPRpHRz2RMF2v4fLXgKhdPYwyQv-E/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9odHRw/Mi5tbHN0YXRpYy5j/b20vRF9OUV9OUF82/Mjg1NDQtTUxVNzQy/MjYzNzIxODVfMDEy/MDI0LU8ud2VicA', 11),
(22, 'Chocolate ao Leite 90g', 'Barra de chocolate ao leite', 'Doces', 6.50, 'https://imgs.search.brave.com/imwTHF80esHgC0pd9fzgcsh87oISCrOkihmz28PXWg4/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tLm1l/ZGlhLWFtYXpvbi5j/b20vaW1hZ2VzL0kv/NTFEYVZNR2FuU0wu/anBn', 7),
(23, 'Bala de Caramelo 250g', 'Balas sortidas de caramelo', 'Doces', 4.20, 'https://imgs.search.brave.com/vWyQBBxXxsLg6BSUse4Xb1lQuhuCjEIBtmuMqLe217w/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/bW9rYWNsdWJlLmNv/bS5ici9jZG4vc2hv/cC9maWxlcy90aHVt/Yi1iYWxhLWNhcmFt/ZWxvLmpwZz92PTE3/NzA2NjU2Mzkmd2lk/dGg9MTIwMA', 7),
(24, 'Salmão Fresco 500g', 'Posta de salmão fresco', 'Peixes', 64.90, 'https://imgs.search.brave.com/TETL9_YvhBuw7rRuY5i6HEA3zq65xD54-PV5jlpoBrE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pbWFn/ZXMucmFwcGkuY29t/LmJyL3Byb2R1Y3Rz/LzIwOTUxMzEzMjQt/MTU3MDA0NzEzNzU3/Mi5qcGc_ZD0zMDB4/MzAwJmU9d2VicCZx/PTEw', 8),
(25, 'Tilápia 500g', 'Filé de tilápia congelado', 'Peixes', 29.90, 'https://imgs.search.brave.com/ckGHtM9tKyyaNwU28oJ5bTQE9vJxYIguHKyyxXQ9-qo/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/YnJhemlsaWFuZmlz/aC5jb20uYnIvaW1h/Z2VzL3Byb2R1dG9z/L2ZpbGUtdGlsYXBp/YS1hdHAtNTAwZy53/ZWJw', 8),
(26, 'Detergente Neutro 500ml', 'Detergente para louças', 'Limpeza', 2.80, 'https://imgs.search.brave.com/wSE4TTylf5XPBOWXLYsMTbISZdN-relgoX4idYXmvhA/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jZG4u/YXdzbGkuY29tLmJy/LzYwMHg0NTAvMjcz/Mi8yNzMyNzgyL3By/b2R1dG8vMjYzMzcy/MjcwL2RldGVyZ2Vu/dGUtcGFyYS1sb3Ut/YXMtbGltcG9sLWJp/b2RlZ3JhZC12ZWwt/bGltcG9sLTUwMC1t/bC01bjd4dGQxNDdj/LmpwZw', 12),
(27, 'Sabão em Pó 1kg', 'Sabão em pó concentrado', 'Limpeza', 12.90, 'https://imgs.search.brave.com/qHvmYsbEU0kDuVflRu7Tn5C1J7RQy95sPDNWwE5tRf8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pLnpz/dC5jb20uYnIvdGh1/bWJzLzUxLzYvMTIv/LTE2MDM4Nzc1NjAu/anBn', 12),
(28, 'Batata Chips 100g', 'Salgadinho crocante', 'Snacks', 6.99, 'https://imgs.search.brave.com/v_hASBcFuG46C43sVrU0aLL0TbBv22HH1KgdmnlKml4/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9odHRw/Mi5tbHN0YXRpYy5j/b20vRF9RX05QXzJY/Xzk0ODc5MC1NTFU3/NTQzNjM3NTc1Ml8w/NDIwMjQtVi53ZWJw', 14),
(29, 'Amendoim Torrado 200g', 'Amendoim torrado e salgado', 'Snacks', 5.50, 'https://imgs.search.brave.com/Y5K8HfyylBDmP3CoiFzCJMSRPrOb85X57GPd01gsJRE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jZG4u/YXdzbGkuY29tLmJy/LzYwMHg3MDAvMjU0/Ny8yNTQ3MDA1L3By/b2R1dG8vMjU0MjM0/NDk1L2FtZW5kb2lt/LXRvcnJhZG8tMjAw/Zy0xMTRmY2l3OHpr/LnBuZw', 14);

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendas`
--

CREATE TABLE `vendas` (
  `id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `pedido_id` varchar(255) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `horario` datetime NOT NULL,
  `endereco` varchar(255) NOT NULL,
  `total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `vendas`
--

INSERT INTO `vendas` (`id`, `produto_id`, `pedido_id`, `nome`, `quantidade`, `horario`, `endereco`, `total`) VALUES
(1, 10, '66a1b2c3d4e5f6', 'Picanha Bovina 1kg', 2, '2026-08-07 08:15:00', 'Av. Santos Dumont, 1500 - Terminal 1', 180),
(2, 4, '77a1b2c3d4e5f6', 'Pão Francês (un)', 12, '2026-08-07 09:02:00', 'Rua das Acácias, 123 - Centro', 10),
(3, 17, '88a1b2c3d4e5f6', 'Arroz Tipo 1 5kg', 1, '2026-08-07 09:47:00', 'Av. Brigadeiro Faria Lima, 2000', 29),
(4, 7, '99a1b2c3d4e5f6', 'Leite Integral 1L', 3, '2026-08-07 10:30:00', 'Rua do Aeroporto, 450 - Jardim Paulista', 17),
(5, 13, '11b2c3d4e5f6a7', 'Refrigerante Cola 2L', 2, '2026-08-07 11:12:00', 'Rua dos Pinheiros, 87 - Vila Madalena', 20),
(6, 1, '22b2c3d4e5f6a7', 'Maçã Gala 1kg', 2, '2026-08-06 14:20:00', 'Alameda Santos, 700 - Paraíso', 14),
(7, 24, '33b2c3d4e5f6a7', 'Salmão Fresco 500g', 1, '2026-08-06 15:05:00', 'Rua Augusta, 2500 - Consolação', 65),
(8, 21, '44b2c3d4e5f6a7', 'Café Torrado 500g', 2, '2026-08-06 16:40:00', 'Av. Paulista, 1000 - Bela Vista', 32),
(9, 15, '55b2c3d4e5f6a7', 'Suco de Laranja 1L', 4, '2026-08-05 08:55:00', 'Rua Harmonia, 300 - Vila Madalena', 36),
(10, 18, '66b2c3d4e5f6a7', 'Feijão Carioca 1kg', 3, '2026-08-05 13:30:00', 'Av. Rebouças, 1200 - Pinheiros', 24),
(11, 5, '77b2c3d4e5f6a7', 'Pão Integral 500g', 2, '2026-08-04 07:45:00', 'Rua Oscar Freire, 900 - Jardins', 20),
(12, 11, '88b2c3d4e5f6a7', 'Filé de Frango 1kg', 3, '2026-08-04 18:10:00', 'Rua Teodoro Sampaio, 1500 - Pinheiros', 66),
(13, 22, '99b2c3d4e5f6a7', 'Chocolate ao Leite 90g', 5, '2026-08-03 10:25:00', 'Av. Europa, 350 - Jardim Europa', 33),
(14, 28, '11c2d3e4f5a6b7', 'Batata Chips 100g', 4, '2026-08-02 16:00:00', 'Rua dos Três Irmãos, 77 - Tatuapé', 28),
(15, 27, '6a75c9ac11ab7', 'Sabão em Pó 1kg', 2, '2026-08-07 14:03:56', 'Rua Francisco Benício, 109 - Jardim Panambi sim', 26);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fornecedor_produtos` (`fornecedor_id`);

--
-- Índices de tabela `vendas`
--
ALTER TABLE `vendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_produtos_vendas` (`produto_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `fornecedores`
--
ALTER TABLE `fornecedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de tabela `vendas`
--
ALTER TABLE `vendas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `produtos`
--
ALTER TABLE `produtos`
  ADD CONSTRAINT `fk_fornecedor_produtos` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Restrições para tabelas `vendas`
--
ALTER TABLE `vendas`
  ADD CONSTRAINT `fk_produtos_vendas` FOREIGN KEY (`produto_id`) REFERENCES `produtos` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
