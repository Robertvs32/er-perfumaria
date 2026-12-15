<?php
// Produtos da loja (dados de exemplo, troque pelos seus).
//
// Cada produto:
//   id          -> numero unico (usado em produto.php?id=1)
//   titulo      -> nome do perfume
//   categoria   -> precisa ser igual a um nome de categorias.php
//   genero      -> 'masculino', 'feminino' ou 'unissex'
//   fotos       -> quantas fotos quiser (o slider acompanha a quantidade)
//   variacoes   -> cada uma com id_variacao, nome_variacao, preco e capa
$PRODUTOS = [
    // ===== IMPORTADOS (1-49) =====
    [
        'id' => 1,
        'titulo' => 'Animale For Men',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/animale/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/1-100.jpg'],
        ],
    ],
    [
        'id' => 2,
        'titulo' => '212 Vip Rose',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/212-vip-rose/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '80 ml', 'preco' => 569.99, 'capa' => 'assets/produtos/2-80.jpg'],
        ],
    ],
    [
        'id' => 3,
        'titulo' => '212 Vip Men',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/212-vip-men/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 549.99, 'capa' => 'assets/produtos/3-100.jpg'],
        ],
    ],
    [
        'id' => 4,
        'titulo' => '212 Vip Black',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/212-vip-black/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 559.99, 'capa' => 'assets/produtos/4-100.jpg'],
        ],
    ],
    [
        'id' => 5,
        'titulo' => '212 Men Heroes',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/212-heroes/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '90 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/5-90.jpg'],
        ],
    ],
    [
        'id' => 6,
        'titulo' => 'La vie Est Belle',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/lavie/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 649.99, 'capa' => 'assets/produtos/6-100.jpg'],
        ],
    ],
    [
        'id' => 7,
        'titulo' => 'Good Girl',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/goodgirl/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '80 ml', 'preco' => 579.99, 'capa' => 'assets/produtos/7-80.jpg'],
        ],
    ],
    [
        'id' => 8,
        'titulo' => 'Lemale',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/lemale/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 559.99, 'capa' => 'assets/produtos/8-125.jpg'],
        ],
    ],
    [
        'id' => 9,
        'titulo' => 'Lemale Le Beau',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/lemale-lebeau/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 579.99, 'capa' => 'assets/produtos/9-125.jpg'],
        ],
    ],
    [
        'id' => 10,
        'titulo' => 'Lemale Elixir',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/lemale-elixir/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/10-125.jpg'],
        ],
    ],
    [
        'id' => 11,
        'titulo' => 'Lemale Ultra',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/lemale-ultra/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/11-125.jpg'],
        ],
    ],
    [
        'id' => 12,
        'titulo' => 'Lemale Le Parfum',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/lemale-leparfum/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/12-125.jpg'],
        ],
    ],
    [
        'id' => 13,
        'titulo' => 'Acqua di Gio',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/acqua-di-gio/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 399.99, 'capa' => 'assets/produtos/13-100.jpg'],
        ],
    ],
    [
        'id' => 14,
        'titulo' => 'Invictus',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/invictus/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 549.99, 'capa' => 'assets/produtos/14-100.jpg'],
        ],
    ],
    [
        'id' => 15,
        'titulo' => 'Light Blue',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/lightblue/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 449.99, 'capa' => 'assets/produtos/15-100.jpg'],
        ],
    ],
    [
        'id' => 16,
        'titulo' => 'Fantasy',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/fantasy/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 319.99, 'capa' => 'assets/produtos/16-100.jpg'],
        ],
    ],
    [
        'id' => 17,
        'titulo' => 'Amor amor',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/amor-amor/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 479.99, 'capa' => 'assets/produtos/17-100.jpg'],
        ],
    ],
    [
        'id' => 18,
        'titulo' => 'Rouge Royal',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/marina-de-bourbon/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 319.99, 'capa' => 'assets/produtos/18-100.jpg'],
        ],
    ],
    [
        'id' => 19,
        'titulo' => 'Bleu Royal',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/bleu-royal-marina-de-bourbon/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 319.99, 'capa' => 'assets/produtos/19-100.jpg'],
        ],
    ],
    [
        'id' => 20,
        'titulo' => 'Classique',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/classique-marina-de-bourbon/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 319.99, 'capa' => 'assets/produtos/20-100.jpg'],
        ],
    ],
    [
        'id' => 21,
        'titulo' => 'Olympea',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/olympea/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '80 ml', 'preco' => 649.99, 'capa' => 'assets/produtos/21-80.jpg'],
        ],
    ],
    [
        'id' => 22,
        'titulo' => 'Scandal',
        'categoria' => 'Importados',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/scandal/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '80 ml', 'preco' => 599.90, 'capa' => 'assets/produtos/22-80.jpg'],
        ],
    ],
    [
        'id' => 23,
        'titulo' => 'The Secret',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/antonio-banderas-secret/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 239.99, 'capa' => 'assets/produtos/23-100.jpg'],
        ],
    ],
    [
        'id' => 24,
        'titulo' => 'The Golden Secret',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/the-golden-secret-antonio-banderas/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 269.99, 'capa' => 'assets/produtos/24-100.jpg'],
        ],
    ],
    [
        'id' => 25,
        'titulo' => 'Eternity',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/eternity/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 419.99, 'capa' => 'assets/produtos/25-100.jpg'],
        ],
    ],
    [
        'id' => 26,
        'titulo' => 'Mercedes-Benz Club',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/mercedes/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 379.99, 'capa' => 'assets/produtos/26-100.jpg'],
        ],
    ],
    [
        'id' => 27,
        'titulo' => 'Mercedes-Benz Club Black',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/mercedes-club-black/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 379.99, 'capa' => 'assets/produtos/27-100.jpg'],
        ],
    ],
    [
        'id' => 28,
        'titulo' => 'Mercedes-Benz For men',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/mercedes-formen/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 449.99, 'capa' => 'assets/produtos/28-100.jpg'],
        ],
    ],
    [
        'id' => 29,
        'titulo' => 'Nautica',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/nautica/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 179.99, 'capa' => 'assets/produtos/29-100.jpg'],
        ],
    ],
    [
        'id' => 30,
        'titulo' => 'Joop Homme',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/joop-homme/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 239.99, 'capa' => 'assets/produtos/30-125.jpg'],
        ],
    ],
    [
        'id' => 31,
        'titulo' => 'Joop Homme',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/joop-homme/imagem(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '200 ml', 'preco' => 319.99, 'capa' => 'assets/produtos/31-200.jpg'],
        ],
    ],
    [
        'id' => 32,
        'titulo' => 'Silver Scent Intense',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/silver-scent/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 259.99, 'capa' => 'assets/produtos/32-100.jpg'],
        ],
    ],
    [
        'id' => 33,
        'titulo' => 'The One',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/theone/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/33-100.jpg'],
        ],
    ],
    [
        'id' => 34,
        'titulo' => 'Phantom',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/phantom/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 599.99, 'capa' => 'assets/produtos/34-100.jpg'],
        ],
    ],
    [
        'id' => 35,
        'titulo' => 'Bad Boy',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/badboy/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 549.99, 'capa' => 'assets/produtos/35-100.jpg'],
        ],
    ],
    [
        'id' => 36,
        'titulo' => 'Explorer',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/montblanc-explorer/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 449.99, 'capa' => 'assets/produtos/36-100.jpg'],
        ],
    ],
    [
        'id' => 37,
        'titulo' => 'Polo Blue',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/poloblue/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 599.90, 'capa' => 'assets/produtos/37-125.jpg'],
        ],
    ],
    [
        'id' => 38,
        'titulo' => 'Eros',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/eros/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 649.99, 'capa' => 'assets/produtos/38-100.jpg'],
        ],
    ],
    [
        'id' => 39,
        'titulo' => '212 Men Nyc',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/212-nyc-men/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 549.99, 'capa' => 'assets/produtos/39-100.jpg'],
        ],
    ],
    [
        'id' => 40,
        'titulo' => 'Ferrari Black',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/ferrari-black/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 249.99, 'capa' => 'assets/produtos/40-125.jpg'],
        ],
    ],
    [
        'id' => 41,
        'titulo' => 'Ferrari Red',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/ferrari-red/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '125 ml', 'preco' => 249.99, 'capa' => 'assets/produtos/41-125.jpg'],
        ],
    ],
    [
        'id' => 42,
        'titulo' => 'Ck One',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/ck-one/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '200 ml', 'preco' => 299.99, 'capa' => 'assets/produtos/42-200.jpg'],
        ],
    ],
    [
        'id' => 43,
        'titulo' => 'Ck Be',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/ck-be/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '200 ml', 'preco' => 299.99, 'capa' => 'assets/produtos/43-200.jpg'],
        ],
    ],
    [
        'id' => 44,
        'titulo' => 'Individuel',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/mont-blanc-individuel/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '75 ml', 'preco' => 349.99, 'capa' => 'assets/produtos/44-75.jpg'],
        ],
    ],
    [
        'id' => 45,
        'titulo' => 'Azzaro - Pour Homme',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/azzaro-pour-homme/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/45-100.jpg'],
        ],
    ],
    [
        'id' => 46,
        'titulo' => 'Cuba Royal For Men',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/cuba-royal/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 119.99, 'capa' => 'assets/produtos/46-100.jpg'],
        ],
    ],
    [
        'id' => 47,
        'titulo' => 'Cuba Black',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/cuba-black/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 119.99, 'capa' => 'assets/produtos/47-100.jpg'],
        ],
    ],
    [
        'id' => 48,
        'titulo' => 'Cuba Royal Gold',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/cuba-gold/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 119.99, 'capa' => 'assets/produtos/48-100.jpg'],
        ],
    ],
    [
        'id' => 49,
        'titulo' => 'Cuba Royal Mini',
        'categoria' => 'Importados',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/cuba-royal-mini/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '35 ml', 'preco' => 49.99, 'capa' => 'assets/produtos/49-35.jpg'],
        ],
    ],

    // ===== ÁRABES (50-55) =====
    [
        'id' => 50,
        'titulo' => 'No.2 Men',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/no2-arabe/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '80 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/50-80.jpg'],
        ],
    ],
    [
        'id' => 51,
        'titulo' => 'Asad',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/asad-lataffa/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/51-100.jpg'],
        ],
    ],
    [
        'id' => 52,
        'titulo' => 'Asad Bourbon',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/asad-bourbon/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/52-100.jpg'],
        ],
    ],
    [
        'id' => 53,
        'titulo' => 'Asad Zanzibar',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/asad-zanzibar/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 279.99, 'capa' => 'assets/produtos/53-100.jpg'],
        ],
    ],
    [
        'id' => 54,
        'titulo' => 'Salvo',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/salvo/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '100 ml', 'preco' => 269.99, 'capa' => 'assets/produtos/54-100.jpg'],
        ],
    ],
    [
        'id' => 55,
        'titulo' => 'Arabic collection - A016',
        'categoria' => 'Árabes',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/serenidade-arabic/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 49.90, 'capa' => 'assets/produtos/55-25.jpg'],
        ],
    ],

    // ===== BRAND COLLECTION (56-93) =====
    [
        'id' => 56,
        'titulo' => 'Brand Collection 005 - Inspirado no One Million',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/005/500x500.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 79.90, 'capa' => 'assets/produtos/56-25.jpg'],
        ],
    ],
    [
        'id' => 57,
        'titulo' => 'Brand Collection 015 - Inspirado no Miss Dior',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/015/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/57-25.jpg'],
        ],
    ],
    [
        'id' => 58,
        'titulo' => 'Brand Collection 026 - Inspirado no Irresistible de Givenchy',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/026/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 69.90, 'capa' => 'assets/produtos/58-25.jpg'],
        ],
    ],
    [
        'id' => 59,
        'titulo' => 'Brand Collection 034 - Inspirado no 212 Vip Rose',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/034/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/59-25.jpg'],
        ],
    ],
    [
        'id' => 60,
        'titulo' => 'Brand Collection 043 - Inspirado no Alien de Mugler',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/043/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 129.90, 'capa' => 'assets/produtos/60-25.jpg'],
        ],
    ],
    [
        'id' => 61,
        'titulo' => 'Brand Collection 049 - Inspirado no CH Sublime',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/049/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 89.90, 'capa' => 'assets/produtos/61-25.jpg'],
        ],
    ],
    [
        'id' => 62,
        'titulo' => 'Brand Collection 055 - Inspirado no Black Opium',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/055/500x500.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 79.90, 'capa' => 'assets/produtos/62-25.jpg'],
        ],
    ],
    [
        'id' => 63,
        'titulo' => 'Brand Collection 135 - Inspirado no L\'Eau d\'Issey Pour Homme',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/135/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/63-25.jpg'],
        ],
    ],
    [
        'id' => 64,
        'titulo' => 'Brand Collection 138 - Inspirado no Amor Amor',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/138/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 79.90, 'capa' => 'assets/produtos/64-25.jpg'],
        ],
    ],
    [
        'id' => 65,
        'titulo' => 'Brand Collection 324 - Inspirado no La Belle Le Parfum',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/324/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/65-25.jpg'],
        ],
    ],
    [
        'id' => 66,
        'titulo' => 'Brand Collection 386 - Inspirado no Azzaro Wanted by Night',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/386/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 89.90, 'capa' => 'assets/produtos/66-25.jpg'],
        ],
    ],
    [
        'id' => 67,
        'titulo' => 'Brand Collection 415 - Inspirado no Fame Parfum',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/415/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 89.90, 'capa' => 'assets/produtos/67-25.jpg'],
        ],
    ],
    [
        'id' => 68,
        'titulo' => 'Brand Collection 391 - Inspirado no Valentino Donna Born In Roma',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/391/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/68-25.jpg'],
        ],
    ],
    [
        'id' => 69,
        'titulo' => 'Brand Collection 402 - Inspirado no Erba Pura',
        'categoria' => 'Brand Collection',
        'genero' => 'unissex',
        'fotos' => ['fotos_produtos/brandCollection/402/500x500(1).png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/69-25.jpg'],
        ],
    ],
    [
        'id' => 70,
        'titulo' => 'Brand Collection 423 - Inspirado no Invictus Parfum',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/423/500x500.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/70-25.jpg'],
        ],
    ],
    [
        'id' => 71,
        'titulo' => 'King Brand Collection 808 - Inspirado no Angel',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/king-808/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/71-25.jpg'],
        ],
    ],
    [
        'id' => 72,
        'titulo' => 'Brand Collection 151 - Inspirado no Delina',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/151/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/72-25.jpg'],
        ],
    ],
    [
        'id' => 73,
        'titulo' => 'Brand Collection 156 - Inspirado no 212 Sexy Men',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/156/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/73-25.jpg'],
        ],
    ],
    [
        'id' => 74,
        'titulo' => 'Brand Collection 060 - Inspirado no Narciso Rodriguez for Her',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/060/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/74-25.jpg'],
        ],
    ],
    [
        'id' => 75,
        'titulo' => 'Brand Collection 344 - Inspirado no Narciso Rodriguez for Her Intense',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/344/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/75-25.jpg'],
        ],
    ],
    [
        'id' => 76,
        'titulo' => 'Brand Collection 285 - Inspirado no Joop Homme',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/285/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/76-25.jpg'],
        ],
    ],
    [
        'id' => 77,
        'titulo' => 'Brand Collection 370 - Inspirado no Dylan Purple',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/370/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/77-25.jpg'],
        ],
    ],
    [
        'id' => 78,
        'titulo' => 'Brand Collection 132 - Inspirado no Fantasy',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/132/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/78-25.jpg'],
        ],
    ],
    [
        'id' => 79,
        'titulo' => 'Brand Collection 321 - Inspirado no Scandal Pour Homme',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/321/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/79-25.jpg'],
        ],
    ],
    [
        'id' => 80,
        'titulo' => 'Brand Collection 376 - Inspirado no Le Beau',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/376/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/80-25.jpg'],
        ],
    ],
    [
        'id' => 81,
        'titulo' => 'Brand Collection 009 - Inspirado no 212 VIP',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/009/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/81-25.jpg'],
        ],
    ],
    [
        'id' => 82,
        'titulo' => 'Brand Collection 440 - Inspirado no Phantom Elixir',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/440/500x500.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/82-25.jpg'],
        ],
    ],
    [
        'id' => 83,
        'titulo' => 'Brand Collection 269 - Inspirado no Chance Eau Fraîche',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/269/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/83-25.jpg'],
        ],
    ],
    [
        'id' => 84,
        'titulo' => 'Brand Collection 062 - Inspirado no Rich Rich',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/062/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/84-25.jpg'],
        ],
    ],
    [
        'id' => 85,
        'titulo' => 'Brand Collection 088 - Inspirado no Dolce & Gabbana Pour Femme Intense',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/088/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/85-25.jpg'],
        ],
    ],
    [
        'id' => 86,
        'titulo' => 'Brand Collection 365 - Inspirado no Fame',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/365/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/86-25.jpg'],
        ],
    ],
    [
        'id' => 87,
        'titulo' => 'Brand Collection 408 - Inspirado no Rose Chérie',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/408/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/87-25.jpg'],
        ],
    ],
    [
        'id' => 88,
        'titulo' => 'Brand Collection 152 - Inspirado no Meliora',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/152/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/88-25.jpg'],
        ],
    ],
    [
        'id' => 89,
        'titulo' => 'Brand Collection 347 - Inspirado no 212 Heroes Men',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/347/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/89-25.jpg'],
        ],
    ],
    [
        'id' => 90,
        'titulo' => 'King Brand Collection 807 - Inspirado no Lady Million',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/king-807/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/90-25.jpg'],
        ],
    ],
    [
        'id' => 91,
        'titulo' => 'Brand Collection 293 - Inspirado no Idôle L\'Intense',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/293/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/91-25.jpg'],
        ],
    ],
    [
        'id' => 92,
        'titulo' => 'Brand Collection 102 - Inspirado no 212 Men',
        'categoria' => 'Brand Collection',
        'genero' => 'masculino',
        'fotos' => ['fotos_produtos/brandCollection/102/imagem.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/92-25.jpg'],
        ],
    ],
    [
        'id' => 93,
        'titulo' => 'Brand Collection 806 - Inspirado no La Vie Est Belle',
        'categoria' => 'Brand Collection',
        'genero' => 'feminino',
        'fotos' => ['fotos_produtos/brandCollection/806/500x500.png'],
        'variacoes' => [
            ['id_variacao' => 1, 'nome_variacao' => '25 ml', 'preco' => 99.90, 'capa' => 'assets/produtos/93-25.jpg'],
        ],
    ],
];