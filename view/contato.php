c<?php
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
    <title>Contato - Mercado Aeroporto</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/contato.css">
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

    <div class="contato-wrapper">
        <div class="contato-header">
            <h1><i class="fa-solid fa-headset"></i> Fale Conosco</h1>
            <p class="subtitulo">Estamos prontos para atender você</p>
        </div>

        <div class="contato-grid">
            <!-- Coluna da esquerda: Informações -->
            <div class="contato-info">
                <div class="contato-banner">
                    <img src="https://images.unsplash.com/photo-1488459716781-31db52582fe9?w=500&h=350&fit=crop" alt="Mercado Aeroporto - Equipe">
                </div>

                <div class="info-card">
                    <h3><i class="fa-solid fa-circle-info"></i> Informações</h3>

                    <div class="info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <strong>Endereço</strong>
                            <p>Av. Santos Dumont, 1500 - Sala 12<br>Aeroporto Internacional<br>CEP: 07100-000 - Guarulhos, SP</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <strong>Telefone</strong>
                            <p>(11) 99999-8888</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <strong>E-mail</strong>
                            <p>contato@mercadoaeroporto.com.br</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <strong>Horário de Funcionamento</strong>
                            <p>Segunda a Domingo: 24 horas</p>
                            <p class="destaque">Aberto todos os dias, inclusive feriados!</p>
                        </div>
                    </div>
                </div>

                <div class="redes-sociais">
                    <h3><i class="fa-solid fa-share-nodes"></i> Redes Sociais</h3>
                    <div class="redes-icons">
                        <a href="#" class="rede-icon" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="rede-icon" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="rede-icon" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="rede-icon" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
            </div>

            <!-- Coluna da direita: Formulário -->
            <div class="contato-form-container">
                <h3><i class="fa-solid fa-paper-plane"></i> Envie sua Mensagem</h3>
                <p class="form-desc">Tem dúvidas, sugestões ou quer falar com a gente? Preencha o formulário abaixo:</p>

                <form action="#" method="POST" class="contato-form">
                    <div class="form-group">
                        <label for="nome"><i class="fa-solid fa-user"></i> Nome completo</label>
                        <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
                    </div>

                    <div class="form-group">
                        <label for="email"><i class="fa-solid fa-envelope"></i> E-mail</label>
                        <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="assunto"><i class="fa-solid fa-tag"></i> Assunto</label>
                        <select id="assunto" name="assunto" required>
                            <option value="">Selecione um assunto</option>
                            <option value="duvida">Dúvida sobre produtos</option>
                            <option value="pedido">Problemas com pedido</option>
                            <option value="sugestao">Sugestão</option>
                            <option value="elogio">Elogio</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mensagem"><i class="fa-solid fa-comment"></i> Mensagem</label>
                        <textarea id="mensagem" name="mensagem" rows="5" placeholder="Escreva sua mensagem..." required></textarea>
                    </div>

                    <button type="submit" class="btn-enviar">
                        <i class="fa-solid fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>

        <div class="contato-mapa">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3658.124!2d-46.473!3d-23.432!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjPCsDI1JzU1LjIiUyA0NsKwMjgnMjIuOCJX!5e0!3m2!1spt-BR!2sbr!4v1" 
                width="100%" 
                height="300" 
                style="border:0; border-radius: 12px;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</body>
</html>
