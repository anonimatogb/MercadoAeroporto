<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$quantidade = 0;

foreach ($_SESSION['carrinho'] as $produto) {
    $quantidade += $produto['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós - Mercado Aeroporto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/sobre.css">
</head>

<body>
    <nav>
        <a href="index.php">Início</a>
        <a href="sobre.php">Sobre</a>
        <a href="contato.php">Contato</a>
        <a href="carrinho.php" class="carrinho">
            <i class="fa-solid fa-cart-shopping"></i>
            <?php if ($quantidade > 0): ?>
                <span class="badge"><?= $quantidade ?></span>
            <?php endif; ?>
        </a>
    </nav>

    <div class="sobre-container">
        <div class="sobre-header">
            <h1><i class="fa-solid fa-store"></i> Nossa História</h1>
            <p class="subtitulo">Conheça a trajetória do Mercado Aeroporto</p>
        </div>

        <div class="sobre-banner">
            <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=900&h=400&fit=crop" alt="Mercado Aeroporto - Fachada">
        </div>

        <section class="sobre-section">
            <h2><i class="fa-solid fa-book-open"></i> Como Tudo Começou</h2>
            <p>
                Em 2018, João e Maria, dois empreendedores apaixonados por gastronomia e viagens, perceberam uma oportunidade 
                única no terminal de embarque do Aeroporto Internacional. Viajantes reclamavam da falta de opções de qualidade 
                para comprar mantimentos, lanches típicos e artigos regionais antes de embarcar.
            </p>
            <p>
                Foi assim que nasceu o <strong>Mercado Aeroporto</strong>: uma mercearia moderna que reúne o melhor da 
                culinária local, produtos artesanais e itens essenciais para quem está de partida — ou chegando em casa.
            </p>
            <p>
                Hoje, somos referência em atendimento rápido e produtos selecionados, servindo milhares de passageiros 
                todos os meses. Nosso compromisso é oferecer praticidade sem abrir mão da qualidade.
            </p>
        </section>

        <div class="sobre-imagem-dupla">
            <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?w=430&h=280&fit=crop" alt="Produtos frescos">
            <img src="https://images.unsplash.com/photo-1578911373434-0cb395d2cbfb?w=430&h=280&fit=crop" alt="Clientes no mercado">
        </div>

        <section class="sobre-section">
            <h2><i class="fa-solid fa-heart"></i> Missão, Visão e Valores</h2>

            <div class="valores-grid">
                <div class="valor-card">
                    <i class="fa-solid fa-bullseye"></i>
                    <h3>Missão</h3>
                    <p>Oferecer produtos de qualidade e praticidade para viajantes e comunidades aeroportuárias, 
                    transformando cada visita em uma experiência acolhedora.</p>
                </div>

                <div class="valor-card">
                    <i class="fa-solid fa-eye"></i>
                    <h3>Visão</h3>
                    <p>Ser o mercado referência em aeroportos do Brasil, reconhecido pela curadoria de produtos 
                    regionais e excelência no atendimento.</p>
                </div>

                <div class="valor-card">
                    <i class="fa-solid fa-star"></i>
                    <h3>Valores</h3>
                    <ul>
                        <li>Qualidade acima de tudo</li>
                        <li>Atendimento ágil e cordial</li>
                        <li>Valorização do produtor local</li>
                        <li>Sustentabilidade e responsabilidade</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="sobre-section">
            <h2><i class="fa-solid fa-trophy"></i> Por Que Escolher o Mercado Aeroporto?</h2>
            <div class="diferenciais">
                <div class="diferencial-item">
                    <i class="fa-solid fa-clock"></i>
                    <span>Aberto 24 horas, todos os dias</span>
                </div>
                <div class="diferencial-item">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span>Mais de 500 produtos em estoque</span>
                </div>
                <div class="diferencial-item">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <span>Produtos artesanais e regionais</span>
                </div>
                <div class="diferencial-item">
                    <i class="fa-solid fa-truck"></i>
                    <span>Entrega expressa para o terminal</span>
                </div>
                <div class="diferencial-item">
                    <i class="fa-solid fa-shield"></i>
                    <span>Compra segura e garantida</span>
                </div>
                <div class="diferencial-item">
                    <i class="fa-solid fa-face-smile"></i>
                    <span>Atendimento personalizado</span>
                </div>
            </div>
        </section>

        <div class="sobre-footer">
            <p><i class="fa-solid fa-quote-left"></i> Desde 2018, levando o melhor do Brasil até você, onde quer que você vá. <i class="fa-solid fa-quote-right"></i></p>
        </div>
    </div>
</body>
</html>
