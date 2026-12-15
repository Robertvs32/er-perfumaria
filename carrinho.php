<?php
// ---------------------------------------------------------------
// carrinho.php  (depende de produtos.php e categorias.php)
//
// O carrinho fica no navegador (localStorage), entao o PHP so entrega
// a lista de produtos; quem monta a tela e a mensagem do WhatsApp e o
// carrinho.js.
// ---------------------------------------------------------------
require_once __DIR__ . '/produtos.php';
require_once __DIR__ . '/categorias.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// >>> TROQUE PELO SEU NUMERO: so digitos, com codigo do pais + DDD (ex.: 5511999999999)
$WHATSAPP = '5511948963161';

// >>> Nome da chave do localStorage que o home.js usa para guardar o carrinho.
//     Procure por localStorage.getItem / setItem dentro de lerCarrinho/salvarCarrinho.
$CHAVE_CARRINHO = 'carrinho';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>Carrinho</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="carrinho.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Barra de aviso -->
    <div class="aviso">Entregas grátis em Guarulhos em ate 24h</div>

    <!-- Header -->
    <header class="header">
        <button class="header__btn" id="btn-buscar" aria-label="Buscar" aria-expanded="false">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        </button>

        <a href="index.php" class="header__logo">E.R Perfumaria</a>

        <div class="header__acoes">
            <button class="header__btn" id="btn-menu" aria-label="Abrir menu" aria-expanded="false">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
            <a href="carrinho.php" class="header__btn header__carrinho" aria-label="Carrinho">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><path d="M6 6 5 3H2"/><circle cx="9" cy="20" r="1.2"/><circle cx="18" cy="20" r="1.2"/></svg>
                <span class="header__badge" id="carrinho-qtd" hidden>0</span>
            </a>
        </div>
    </header>

    <!-- Busca: vai para catalogo.php?busca=... -->
    <form class="busca" id="busca" action="catalogo.php" method="get" hidden>
        <input type="search" name="busca" placeholder="Buscar perfume" aria-label="Buscar perfume" required>
        <button type="submit">Buscar</button>
    </form>

    <!-- Menu lateral (hamburguer) -->
    <div class="overlay" id="overlay" hidden></div>
    <nav class="menu" id="menu" aria-label="Menu" aria-hidden="true">
        <button class="menu__fechar" id="btn-fechar-menu" aria-label="Fechar menu">&times;</button>
        <a href="index.php">Início</a>
        <a href="catalogo.php">Catálogo</a>
        <?php foreach ($CATEGORIAS as $cat): ?>
            <a href="catalogo.php?categoria=<?= urlencode($cat) ?>"><?= e($cat) ?></a>
        <?php endforeach; ?>
    </nav>

    <main class="carrinho">

        <h1>Carrinho</h1>

        <!-- Vazio -->
        <div class="carrinho__vazio" id="carrinho-vazio" hidden>
            <p>Seu carrinho está vazio.</p>
            <a href="catalogo.php">Ver catálogo</a>
        </div>

        <!-- Com itens -->
        <div class="carrinho__conteudo" id="carrinho-conteudo" hidden>
            <ul class="carrinho__lista" id="carrinho-lista"></ul>

            <aside class="resumo" aria-label="Resumo do pedido">
                <h2>Resumo</h2>
                <p class="resumo__linha"><span>Itens</span> <span id="resumo-qtd">0</span></p>
                <p class="resumo__linha resumo__linha--total"><span>Total</span> <strong id="resumo-total">R$ 0,00</strong></p>

                <a class="resumo__whats" id="btn-whatsapp" href="#" target="_blank" rel="noopener">
                    Enviar pedido pelo WhatsApp
                </a>
                <button type="button" class="resumo__limpar" id="btn-limpar">Esvaziar carrinho</button>
                <a class="resumo__continuar" href="catalogo.php">Continuar comprando</a>
            </aside>
        </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>Todos os direitos reservados 2026</p>
    </footer>

    <!-- Modal vazio: so existe para o home.js nao reclamar de elementos faltando -->
    <div class="modal" id="modal-produto" role="dialog" aria-modal="true" aria-labelledby="modal-titulo" hidden>
        <div class="modal__fundo" data-fechar-modal></div>
        <div class="modal__caixa">
            <button type="button" class="modal__fechar" data-fechar-modal aria-label="Fechar">&times;</button>
            <div class="modal__img"><img id="modal-img" src="" alt="" draggable="false"></div>
            <div class="modal__corpo">
                <h2 class="modal__titulo" id="modal-titulo"></h2>
                <p class="modal__rotulo">Escolha uma variação</p>
                <div class="modal__variacoes" id="modal-variacoes" role="radiogroup" aria-label="Variações"></div>
                <p class="modal__preco" id="modal-preco"></p>
                <p class="modal__erro" id="modal-erro" role="alert" hidden>Escolha uma variação para continuar.</p>
                <button type="button" class="modal__add" id="modal-add">Adicionar ao carrinho</button>
            </div>
        </div>
    </div>

    <script>
        window.PRODUTOS = <?= json_encode($PRODUTOS, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        window.CARRINHO_CONFIG = <?= json_encode(['whatsapp' => preg_replace('/\D/', '', $WHATSAPP), 'chave' => $CHAVE_CARRINHO], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="home.js"></script>
    <script src="carrinho.js"></script>
</body>
</html>