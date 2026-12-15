<?php
// ---------------------------------------------------------------
// index.php  (depende de produtos.php e categorias.php)
//   produtos.php   -> define $PRODUTOS   (array de produtos)
//   categorias.php -> define $CATEGORIAS (array de strings)
// ---------------------------------------------------------------
require_once __DIR__ . '/produtos.php';
require_once __DIR__ . '/categorias.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function preco_minimo($produto) {
    $precos = array_column($produto['variacoes'] ?? [], 'preco');
    return $precos ? min($precos) : 0;
}

function formata_preco($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Logos das marcas (troque pelas suas imagens)
$MARCAS = [
    ['nome' => 'Marca 1', 'logo' => './marcas/1.png'],
    ['nome' => 'Marca 2', 'logo' => './marcas/2.png'],
    ['nome' => 'Marca 3', 'logo' => './marcas/3.png'],
    ['nome' => 'Marca 4', 'logo' => './marcas/4.png'],
    ['nome' => 'Marca 5', 'logo' => './marcas/5.png'],
    ['nome' => 'Marca 5', 'logo' => './marcas/6.png'],
    ['nome' => 'Marca 5', 'logo' => './marcas/7.png'],
    ['nome' => 'Marca 5', 'logo' => './marcas/8.png'],
];

// 5 primeiras categorias, cada uma com ate 10 produtos
$SECOES = [];
foreach (array_slice($CATEGORIAS, 0, 6) as $categoria) {
    $itens = array_filter($PRODUTOS, fn($p) => ($p['categoria'] ?? '') === $categoria);
    if ($itens) {
        $SECOES[$categoria] = array_slice(array_values($itens), 0, 10);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>ER Perfumaria</title>
    <link rel="stylesheet" href="home.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Barra de aviso -->
    <div class="aviso">Entregas grátis em Guarulhos em até 24h</div>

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

    <main>

        <!-- BANNER -->
        <section class="banner">
        </section>

        <!-- Marcas: arrastavel, infinito e continuo -->
        <section class="marcas">
            <!-- <h2>Marcas</h2> -->
            <div class="marcas__janela" data-marquee>
                <div class="marcas__trilho">
                    <?php foreach ($MARCAS as $m): ?>
                        <div class="marcas__item">
                            <img src="<?= e($m['logo']) ?>" alt="<?= e($m['nome']) ?>" draggable="false">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Secoes por categoria -->
        <?php foreach ($SECOES as $categoria => $itens): ?>
            <section class="categoria">
                <div class="categoria__topo">
                    <h2><?= e($categoria) ?></h2>
                    <a href="catalogo.php?categoria=<?= urlencode($categoria) ?>">ver catálogo &rarr;</a>
                </div>

                <div class="carrossel" data-carrossel>
                    <?php foreach ($itens as $p):
                        $foto = $p['fotos'][0] ?? '';
                    ?>
                        <button type="button" class="card" data-produto="<?= (int)$p['id'] ?>" aria-haspopup="dialog">
                            <span class="card__img">
                                <?php if ($foto): ?>
                                    <img src="<?= e($foto) ?>" alt="<?= e($p['titulo']) ?>" loading="lazy" draggable="false">
                                <?php endif; ?>
                            </span>
                            <span class="card__nome"><?= e($p['titulo']) ?></span>
                            <span class="card__preco">
                                <?= count($p['variacoes'] ?? []) > 1 ? 'a partir de ' : '' ?><?= formata_preco(preco_minimo($p)) ?>
                            </span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>2026 - ER Perfumaria - Todos os direitos reservados.</p>
    </footer>

    <!-- Modal do produto: escolher variacao e adicionar ao carrinho -->
    <div class="modal" id="modal-produto" role="dialog" aria-modal="true" aria-labelledby="modal-titulo" hidden>
        <div class="modal__fundo" data-fechar-modal></div>
        <div class="modal__caixa">
            <button type="button" class="modal__fechar" data-fechar-modal aria-label="Fechar">&times;</button>

            <div class="modal__img">
                <img id="modal-img" src="" alt="" draggable="false">
            </div>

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

    <!-- Produtos para o JavaScript (usados pelo modal) -->
    <script>
        window.PRODUTOS = <?= json_encode($PRODUTOS, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="home.js"></script>
</body>
</html>