# 🛒 MercadoAeroporto

Projeto web de um **mercado aeroportuário** desenvolvido em **PHP (MVC)** com **MySQL**, contendo vitrine de produtos, carrinho de compras, página institucional (Sobre) e página de contato.

## 🚀 Tecnologias Utilizadas

- **PHP** — lógica de backend (padrão MVC)
- **MySQL** — banco de dados relacional
- **HTML5 + CSS3** — estrutura e estilização das páginas
- **Font Awesome 6** — ícones
- **Unsplash + Google Maps** — imagens e mapa embutido

## 📁 Estrutura do Projeto

```
MercadoAeroporto/
├── controller/
│   ├── ProdutosController.php   # Controlador de produtos
│   ├── VendasController.php     # Controlador de vendas
│   └── FornecedoresController.php # Controlador de fornecedores
├── css/
│   ├── global.css               # Estilos globais (navbar, cores, base)
│   ├── index.css                # Página inicial (vitrine de produtos)
│   ├── carrinho.css             # Carrinho de compras
│   ├── finalizar.css            # Finalização da compra
│   ├── sobre.css                # Página "Sobre Nós"
│   └── contato.css              # Página "Contato"
├── db/
│   └── Database.php             # Conexão com o banco de dados
├── db_backup/                   # Backup do banco
├── funcao/
│   ├── Adicionar_Carrinho.php   # Adiciona item ao carrinho
│   ├── Aumentar_Carrinho.php    # Aumenta quantidade de um item
│   ├── Diminuir_Carrinho.php    # Diminui quantidade de um item
│   └── Remover_Produto.php      # Remove item do carrinho
├── model/
│   ├── ProdutosModel.php        # Modelo de produtos
│   ├── VendasModel.php          # Modelo de vendas
│   └── FornecedoresModel.php    # Modelo de fornecedores
├── view/
│   ├── Index.php                # Página inicial — vitrine de produtos
│   ├── Carrinho.php             # Carrinho de compras
│   ├── Finalizar.php            # Finalização da compra
│   ├── sobre.php                # 📄 Página "Sobre Nós"
│   └── contato.php              # 📄 Página "Contato"
└── README.md
```

## ✨ Páginas do Site

| Página        | Arquivo           | Descrição                                                                 |
|---------------|-------------------|---------------------------------------------------------------------------|
| **Início**    | `view/Index.php`  | Vitrine de produtos com filtro por categoria e botão "Adicionar ao carrinho" |
| **Carrinho**  | `view/Carrinho.php` | Itens adicionados, com opções de aumentar, diminuir e remover quantidade    |
| **Finalizar** | `view/Finalizar.php` | Finalização do pedido                                                      |
| **Sobre**     | `view/sobre.php`  | História da empresa, missão, visão, valores e diferenciais                  |
| **Contato**   | `view/contato.php` | Formulário de contato, informações, redes sociais e mapa                    |

## 🗺️ Página Sobre (`view/sobre.php`)

Conta a história fictícia do Mercado Aeroporto — fundado em 2018 por dois empreendedores no terminal de embarque de um aeroporto internacional. A página inclui:

- 📖 História da empresa (como tudo começou)
- 🎯 Missão, Visão e Valores em cards
- 🏆 Diferenciais do mercado (24h, produtos regionais, entrega expressa etc.)
- 🖼️ Imagens ilustrativas (Unsplash)

## 📞 Página Contato (`view/contato.php`)

Página de contato com:

- 📝 Formulário completo (nome, e-mail, assunto e mensagem)
- 🏢 Informações fictícias: endereço, telefone, e-mail e horário de funcionamento
- 🌐 Redes sociais (Instagram, Facebook, WhatsApp e TikTok)
- 📍 Mapa do Google Maps embutido

## 🛠️ Como Executar

1. Instale o **XAMPP** (ou similar) e inicie os serviços **Apache** e **MySQL**.
2. Copie a pasta `MercadoAeroporto` para o diretório `htdocs` do XAMPP.
3. Importe o banco de dados (disponível em `db_backup/`) no phpMyAdmin.
4. Configure a conexão em `db/Database.php`.
5. Acesse no navegador:

```
http://localhost/MercadoAeroporto/view/Index.php
```

## 🔗 Navegação

A navbar está presente em todas as páginas com os links:

- **Início** → `view/Index.php`
- **Sobre** → `view/sobre.php`
- **Contato** → `view/contato.php`
- **Carrinho** → `view/Carrinho.php` (com badge indicando a quantidade de itens)

## 📝 Licença

Projeto acadêmico — uso livre para fins de estudo.

