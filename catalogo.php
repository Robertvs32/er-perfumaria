<?php
// ---------------------------------------------------------------
// catalogo.php  (depende de produtos.php e categorias.php)
//
// Parametros aceitos na URL:
//   busca=texto            -> filtro de busca (titulo e categoria)
//   categoria[]=Florais    -> uma ou mais categorias
//   genero[]=feminino      -> um ou mais generos
//   preco_min=50           -> preco minimo (de qualquer variacao)
//   preco_max=100          -> preco maximo (de qualquer variacao)
//   pagina=2               -> pagina atual (20 produtos por pagina)
//
// Vindo da home chega so com "busca" (ou so com "categoria").
// Ao buscar dentro do catalogo, os filtros ativos sao mantidos.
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

// Le um parametro que pode vir como texto unico ou como lista
function param_lista($nome) {
    $v = $_GET[$nome] ?? [];
    if (!is_array($v)) $v = [$v];
    $v = array_filter($v, 'is_scalar');
    return array_values(array_filter(array_map('strval', $v), fn($x) => $x !== ''));
}

// Le um preco (aceita "59,90" ou "59.90"); devolve null se vazio/invalido
function param_preco($nome) {
    $v = $_GET[$nome] ?? '';
    if (!is_string($v) || trim($v) === '') return null;
    $v = str_replace(',', '.', trim($v));
    return is_numeric($v) ? max(0, (float)$v) : null;
}

$GENEROS = [
    'masculino' => 'Masculino',
    'feminino'  => 'Feminino',
    'unissex'   => 'Unissex',
];

// ---------- Filtros ativos ----------
$busca    = (isset($_GET['busca']) && is_string($_GET['busca'])) ? trim($_GET['busca']) : '';
$catSel   = array_values(array_intersect(param_lista('categoria'), $CATEGORIAS));
$genSel   = array_values(array_intersect(param_lista('genero'), array_keys($GENEROS)));
$precoMin = param_preco('preco_min');
$precoMax = param_preco('preco_max');

$qtdFiltros = count($catSel) + count($genSel)
    + ($precoMin !== null ? 1 : 0)
    + ($precoMax !== null ? 1 : 0);

// ---------- Aplica os filtros ----------
$FILTRADOS = array_values(array_filter($PRODUTOS, function ($p) use ($busca, $catSel, $genSel, $precoMin, $precoMax) {
    if ($busca !== '') {
        $texto = ($p['titulo'] ?? '') . ' ' . ($p['categoria'] ?? '');
        if (mb_stripos($texto, $busca) === false) return false;
    }

    if ($catSel && !in_array($p['categoria'] ?? '', $catSel, true)) return false;
    if ($genSel && !in_array($p['genero'] ?? '', $genSel, true)) return false;

    if ($precoMin !== null || $precoMax !== null) {
        $dentro = false;
        foreach ($p['variacoes'] ?? [] as $v) {
            $okMin = $precoMin === null || $v['preco'] >= $precoMin;
            $okMax = $precoMax === null || $v['preco'] <= $precoMax;
            if ($okMin && $okMax) { $dentro = true; break; }
        }
        if (!$dentro) return false;
    }

    return true;
}));

$total = count($FILTRADOS);

// ---------- Paginação ----------
$POR_PAGINA   = 20;
$totalPaginas = max(1, (int)ceil($total / $POR_PAGINA));

$pagina = (int)(is_scalar($_GET['pagina'] ?? null) ? $_GET['pagina'] : 1);
$pagina = max(1, min($pagina, $totalPaginas));

$PAGINA = array_slice($FILTRADOS, ($pagina - 1) * $POR_PAGINA, $POR_PAGINA);
$inicio = $total ? ($pagina - 1) * $POR_PAGINA + 1 : 0;
$fim    = $total ? $inicio + count($PAGINA) - 1 : 0;

// Monta a URL de uma página mantendo os filtros ativos
function url_pagina($n, $busca, $catSel, $genSel, $precoMin, $precoMax) {
    $q = [];
    if ($busca !== '')      $q['busca'] = $busca;
    if ($catSel)            $q['categoria'] = $catSel;
    if ($genSel)            $q['genero'] = $genSel;
    if ($precoMin !== null) $q['preco_min'] = $precoMin;
    if ($precoMax !== null) $q['preco_max'] = $precoMax;
    if ($n > 1)             $q['pagina'] = $n;
    return 'catalogo.php' . ($q ? '?' . http_build_query($q) : '');
}

// Páginas exibidas: primeira, última e a atual com vizinhas
$numerosPagina = [];
for ($i = 1; $i <= $totalPaginas; $i++) {
    if ($i === 1 || $i === $totalPaginas || abs($i - $pagina) <= 1) $numerosPagina[] = $i;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <title>Catálogo</title>
    <!-- home.css traz o que as duas paginas dividem (header, menu, modal, footer) -->
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="catalogo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Barra de aviso -->
    <div class="aviso">Entregas grátis em Guarulhos em ate 24h </div>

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

    <!-- Busca: mantem os filtros que ja estao ativos -->
    <form class="busca" id="busca" action="catalogo.php" method="get" hidden>
        <input type="search" name="busca" value="<?= e($busca) ?>" placeholder="Buscar perfume" aria-label="Buscar perfume">
        <?php foreach ($catSel as $c): ?>
            <input type="hidden" name="categoria[]" value="<?= e($c) ?>">
        <?php endforeach; ?>
        <?php foreach ($genSel as $g): ?>
            <input type="hidden" name="genero[]" value="<?= e($g) ?>">
        <?php endforeach; ?>
        <?php if ($precoMin !== null): ?>
            <input type="hidden" name="preco_min" value="<?= e($precoMin) ?>">
        <?php endif; ?>
        <?php if ($precoMax !== null): ?>
            <input type="hidden" name="preco_max" value="<?= e($precoMax) ?>">
        <?php endif; ?>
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

        <!-- Titulo -->
        <section class="catalogo__topo">
            <h1>Catálogo</h1>
            <?php if ($busca !== ''): ?>
                <p class="catalogo__busca">Resultados para “<?= e($busca) ?>”</p>
            <?php endif; ?>
        </section>

        <div class="catalogo">

            <!-- Barra com o botao de filtros (no PC os filtros ficam fixos a esquerda) -->
            <div class="catalogo__barra">
                <button type="button" class="catalogo__btn-filtros" id="btn-filtros" aria-controls="filtros" aria-expanded="false">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                    Filtros<?= $qtdFiltros ? ' (' . $qtdFiltros . ')' : '' ?>
                </button>
                <p class="catalogo__contagem">
                    <?php if ($total > $POR_PAGINA): ?>
                        <?= $inicio ?>–<?= $fim ?> de <?= $total ?> produtos
                    <?php else: ?>
                        <?= $total ?> <?= $total === 1 ? 'produto' : 'produtos' ?>
                    <?php endif; ?>
                </p>
            </div>

            <!-- Painel de filtros: no mobile desce da esquerda -->
            <div class="overlay" id="overlay-filtros" hidden></div>
            <aside class="filtros" id="filtros" aria-label="Filtros">
                <form action="catalogo.php" method="get">
                    <div class="filtros__topo">
                        <h2>Filtros</h2>
                        <button type="button" class="filtros__fechar" id="btn-fechar-filtros" aria-label="Fechar filtros">&times;</button>
                    </div>

                    <?php if ($busca !== ''): ?>
                        <input type="hidden" name="busca" value="<?= e($busca) ?>">
                    <?php endif; ?>

                    <fieldset class="filtros__grupo">
                        <legend>Categoria</legend>
                        <?php foreach ($CATEGORIAS as $cat): ?>
                            <label class="filtros__opcao">
                                <input type="checkbox" name="categoria[]" value="<?= e($cat) ?>" <?= in_array($cat, $catSel, true) ? 'checked' : '' ?>>
                                <span><?= e($cat) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="filtros__grupo">
                        <legend>Gênero</legend>
                        <?php foreach ($GENEROS as $valor => $rotulo): ?>
                            <label class="filtros__opcao">
                                <input type="checkbox" name="genero[]" value="<?= e($valor) ?>" <?= in_array($valor, $genSel, true) ? 'checked' : '' ?>>
                                <span><?= e($rotulo) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </fieldset>

                    <fieldset class="filtros__grupo">
                        <legend>Faixa de preço</legend>
                        <div class="filtros__preco">
                            <input type="number" name="preco_min" min="0" step="0.01" inputmode="decimal" placeholder="min" aria-label="Preço mínimo" value="<?= $precoMin !== null ? e($precoMin) : '' ?>">
                            <input type="number" name="preco_max" min="0" step="0.01" inputmode="decimal" placeholder="max" aria-label="Preço máximo" value="<?= $precoMax !== null ? e($precoMax) : '' ?>">
                        </div>
                    </fieldset>

                    <div class="filtros__acoes">
                        <button type="submit" class="filtros__aplicar">Aplicar filtros</button>
                        <?php if ($qtdFiltros): ?>
                            <a class="filtros__limpar" href="catalogo.php<?= $busca !== '' ? '?busca=' . urlencode($busca) : '' ?>">Limpar filtros</a>
                        <?php endif; ?>
                    </div>
                </form>
            </aside>

            <!-- Grade de produtos -->
            <section class="grade" aria-label="Produtos">
                <?php if (!$FILTRADOS): ?>
                    <div class="grade__vazio">
                        <p>Nenhum perfume encontrado com esses filtros.</p>
                        <a href="catalogo.php">Ver todo o catálogo</a>
                    </div>
                <?php endif; ?>

                <?php foreach ($PAGINA as $p):
                    $fotos = $p['fotos'] ?? [];
                    $varias = count($fotos) > 1;
                ?>
                    <article class="produto">
                        <!-- Slider de fotos: acompanha a quantidade de fotos do produto -->
                        <div class="produto__fotos" data-fotos>
                            <div class="produto__trilho">
                                <?php foreach ($fotos as $i => $foto): ?>
                                    <img src="<?= e($foto) ?>" alt="<?= e($p['titulo']) ?> (foto <?= $i + 1 ?> de <?= count($fotos) ?>)"
                                         <?= $i > 0 ? 'loading="lazy"' : '' ?> draggable="false">
                                <?php endforeach; ?>
                            </div>

                            <?php if ($varias): ?>
                                <button type="button" class="produto__seta produto__seta--ant" data-dir="-1" aria-label="Foto anterior">&lt;</button>
                                <button type="button" class="produto__seta produto__seta--prox" data-dir="1" aria-label="Próxima foto">&gt;</button>
                            <?php endif; ?>
                        </div>

                        <h2 class="produto__nome"><?= e($p['titulo']) ?></h2>
                        <p class="produto__preco">
                            <?= count($p['variacoes'] ?? []) > 1 ? 'a partir de ' : '' ?><?= formata_preco(preco_minimo($p)) ?>
                        </p>

                        <!-- Abre o modal para escolher a variacao -->
                        <button type="button" class="produto__add" data-produto="<?= (int)$p['id'] ?>" aria-haspopup="dialog">
                            Adicionar ao carrinho
                        </button>
                    </article>
                <?php endforeach; ?>

                <!-- Paginação -->
                <?php if ($totalPaginas > 1): ?>
                    <nav class="paginacao" aria-label="Paginação">
                        <?php if ($pagina > 1): ?>
                            <a class="paginacao__item paginacao__item--seta" href="<?= e(url_pagina($pagina - 1, $busca, $catSel, $genSel, $precoMin, $precoMax)) ?>" rel="prev" aria-label="Página anterior">&lt;</a>
                        <?php else: ?>
                            <span class="paginacao__item paginacao__item--seta is-desativado" aria-hidden="true">&lt;</span>
                        <?php endif; ?>

                        <?php $anterior = 0; foreach ($numerosPagina as $n): ?>
                            <?php if ($n - $anterior > 1): ?>
                                <span class="paginacao__reticencias" aria-hidden="true">…</span>
                            <?php endif; ?>

                            <?php if ($n === $pagina): ?>
                                <span class="paginacao__item is-atual" aria-current="page"><?= $n ?></span>
                            <?php else: ?>
                                <a class="paginacao__item" href="<?= e(url_pagina($n, $busca, $catSel, $genSel, $precoMin, $precoMax)) ?>" aria-label="Página <?= $n ?>"><?= $n ?></a>
                            <?php endif; ?>
                        <?php $anterior = $n; endforeach; ?>

                        <?php if ($pagina < $totalPaginas): ?>
                            <a class="paginacao__item paginacao__item--seta" href="<?= e(url_pagina($pagina + 1, $busca, $catSel, $genSel, $precoMin, $precoMax)) ?>" rel="next" aria-label="Próxima página">&gt;</a>
                        <?php else: ?>
                            <span class="paginacao__item paginacao__item--seta is-desativado" aria-hidden="true">&gt;</span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>Todos os direitos reservados 2026</p>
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

    <!-- Produtos da página atual para o JavaScript (usados pelo modal) -->
    <script>
        window.PRODUTOS = <?= json_encode($PAGINA, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <!-- home.js traz busca, menu e modal; catalogo.js traz filtros e sliders de fotos -->
    <script src="home.js"></script>
    <script src="catalogo.js"></script>
</body>
</html>