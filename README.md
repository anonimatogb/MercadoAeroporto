# 🛒 MercadoAeroporto

Projeto web de um **mercado aeroportuário** desenvolvido em **PHP (MVC)** com **MySQL**, contendo vitrine de produtos, carrinho de compras, página institucional (Sobre), página de contato e um **painel administrativo** com Dashboard, produtos, fornecedores e compras.

## 🚀 Tecnologias Utilizadas

- **PHP** — lógica de backend (padrão MVC)
- **MySQL** — banco de dados relacional
- **HTML5 + CSS3** — estrutura e estilização das páginas
- **Font Awesome 6** — ícones
- **Unsplash + Google Maps** — imagens e mapa embutido

## 📁 Estrutura do Projeto

```
MercadoAeroporto/
├── admin/                            # Painel administrativo
│   ├── Login.php                     # Tela de login do admin
│   ├── Logout.php                    # Encerra a sessão do admin
│   ├── Dashboard.php                 # Indicadores, últimos pedidos e mais vendidos
│   ├── Produtos.php                  # CRUD de produtos (cadastro, edição, exclusão, busca)
│   ├── Fornecedores.php              # CRUD de fornecedores (cadastro, edição, exclusão, busca)
│   ├── Pedidos.php                   # CRUD de compras/pedidos (cadastro, edição, exclusão, busca)
│   └── backup_vendas.php             # Exporta backup das vendas (.txt)
├── config/
│   └── Admin.php                     # Credenciais de acesso do administrador
├── controller/
│   ├── ProdutosController.php        # Controlador de produtos
│   ├── VendasController.php          # Controlador de vendas
│   └── FornecedoresController.php    # Controlador de fornecedores
├── css/
│   ├── global.css                    # Estilos globais (navbar, cores, base)
│   ├── index.css                     # Página inicial (vitrine de produtos)
│   ├── carrinho.css                  # Carrinho de compras
│   ├── finalizar.css                 # Finalização da compra
│   ├── sobre.css                     # Página "Sobre Nós"
│   ├── contato.css                   # Página "Contato"
│   ├── dashboard.css                 # Painel administrativo (layout geral)
│   ├── admin-login.css               # Tela de login do admin
│   ├── admin-produtos.css            # CRUD de produtos
│   ├── admin-pedidos.css             # CRUD de compras
│   └── admin-fornecedores.css        # CRUD de fornecedores
├── db/
│   └── Database.php                  # Conexão com o banco de dados
├── db_backup/                        # Backup do banco (.sql)
├── funcao/
│   ├── Adicionar_Carrinho.php        # Adiciona item ao carrinho
│   ├── Aumentar_Carrinho.php         # Aumenta quantidade de um item
│   └── Diminuir_Carrinho.php         # Diminui quantidade ou remove o item (qtd = 0)
├── model/
│   ├── ProdutosModel.php             # Modelo de produtos
│   ├── VendasModel.php               # Modelo de vendas
│   └── FornecedoresModel.php         # Modelo de fornecedores
├── view/
│   ├── Index.php                     # Página inicial — vitrine de produtos
│   ├── Carrinho.php                  # Carrinho de compras
│   ├── Finalizar.php                 # Finalização da compra
│   ├── Sobre.php                     # Página "Sobre Nós"
│   └── Contato.php                   # Página "Contato"
├── README.md
└── situacao.txt                      # Enunciado da demanda (requisitos)
```

## ✨ Páginas do Site

| Página        | Arquivo           | Descrição                                                                 |
|---------------|-------------------|---------------------------------------------------------------------------|
| **Início**    | `view/Index.php`  | Vitrine de produtos com filtro por categoria, busca e botão "Adicionar ao carrinho" |
| **Carrinho**  | `view/Carrinho.php` | Itens adicionados, com opções de aumentar, diminuir e remover quantidade, e envio de endereço |
| **Finalizar** | `view/Finalizar.php` | Confirmação do pedido com número do pedido e endereço de entrega            |
| **Sobre**     | `view/Sobre.php`  | História da empresa, missão, visão, valores e diferenciais                  |
| **Contato**   | `view/Contato.php` | Formulário de contato, informações, redes sociais e mapa                    |

## 🔐 Painel Administrativo (`admin/`)

Área restrita para gerenciar o sistema, acessível em `http://localhost/MercadoAeroporto/admin/Login.php`.

- **Login** — acesso protegido por sessão; credenciais definidas em `config/Admin.php`
- **Dashboard** — indicadores do dia: itens vendidos, total de pedidos, faturamento, últimos 10 pedidos e produtos mais vendidos
- **Produtos** — cadastrar, editar, excluir e listar produtos (com fornecedor vinculado) e busca por palavra-chave
- **Fornecedores** — cadastrar, editar, excluir e listar fornecedores e busca por palavra-chave
- **Pedidos / Compras** — cadastrar, editar, excluir e listar compras e busca por palavra-chave
- **Backup** — exportação das vendas em arquivo de texto (`.txt`)

## 🗺️ Página Sobre (`view/Sobre.php`)

Conta a história fictícia do Mercado Aeroporto — fundado em 2018 por dois empreendedores no terminal de embarque de um aeroporto internacional. A página inclui:

- 📖 História da empresa (como tudo começou)
- 🎯 Missão, Visão e Valores em cards
- 🏆 Diferenciais do mercado (24h, produtos regionais, entrega expressa etc.)
- 🖼️ Imagens ilustrativas (Unsplash)

## 📞 Página Contato (`view/Contato.php`)

Página de contato com:

- 📝 Formulário completo (nome, e-mail, assunto e mensagem)
- 🏢 Informações fictícias: endereço, telefone, e-mail e horário de funcionamento
- 🌐 Redes sociais (Instagram, Facebook, WhatsApp e TikTok)
- 📍 Mapa do Google Maps embutido

## 🛠️ Como Executar

1. Instale o **XAMPP** (ou similar) e inicie os serviços **Apache** e **MySQL**.
2. Copie a pasta `MercadoAeroporto` para o diretório `htdocs` do XAMPP.
3. Importe o banco de dados (disponível em `db_backup/mercadoaeroporto.sql`) no phpMyAdmin.
4. Configure a conexão em `db/Database.php` (host, banco, usuário e senha).
5. Acesse no navegador:

```
http://localhost/MercadoAeroporto/view/Index.php
```

6. Acesse o painel administrativo:

```
http://localhost/MercadoAeroporto/admin/Login.php
```

## 🔗 Navegação

A navbar está presente em todas as páginas públicas com os links:

- **Início** → `view/Index.php`
- **Sobre** → `view/Sobre.php`
- **Contato** → `view/Contato.php`
- **Carrinho** → `view/Carrinho.php` (com badge indicando a quantidade de itens)

## 📝 Licença

Projeto acadêmico — uso livre para fins de estudo.

