(function () {
    'use strict';

    var reduzMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------
       Busca: abre/fecha o campo. O submit vai para catalogo.php?busca=...
    ------------------------------------------------------------ */
    (function iniciarBusca() {
        var btn = document.getElementById('btn-buscar');
        var form = document.getElementById('busca');
        if (!btn || !form) return;

        function abrir() {
            form.hidden = false;
            btn.setAttribute('aria-expanded', 'true');
            var campo = form.querySelector('input');
            if (campo) campo.focus();
        }

        function fechar() {
            form.hidden = true;
            btn.setAttribute('aria-expanded', 'false');
        }

        btn.addEventListener('click', function () {
            form.hidden ? abrir() : fechar();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !form.hidden) {
                fechar();
                btn.focus();
            }
        });
    })();

    /* ------------------------------------------------------------
       Menu lateral (hamburguer)
    ------------------------------------------------------------ */
    (function iniciarMenu() {
        var btnAbrir = document.getElementById('btn-menu');
        var btnFechar = document.getElementById('btn-fechar-menu');
        var menu = document.getElementById('menu');
        var overlay = document.getElementById('overlay');
        if (!btnAbrir || !menu || !overlay) return;

        var timer = null;

        function abrir() {
            clearTimeout(timer);
            overlay.hidden = false;
            // espera um frame para a transicao de opacidade rodar
            requestAnimationFrame(function () {
                overlay.classList.add('is-aberto');
                menu.classList.add('is-aberto');
            });
            menu.setAttribute('aria-hidden', 'false');
            btnAbrir.setAttribute('aria-expanded', 'true');
            document.body.classList.add('sem-scroll');
            if (btnFechar) btnFechar.focus();
        }

        function fechar() {
            overlay.classList.remove('is-aberto');
            menu.classList.remove('is-aberto');
            menu.setAttribute('aria-hidden', 'true');
            btnAbrir.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('sem-scroll');
            timer = setTimeout(function () { overlay.hidden = true; }, 300);
            btnAbrir.focus();
        }

        btnAbrir.addEventListener('click', abrir);
        if (btnFechar) btnFechar.addEventListener('click', fechar);
        overlay.addEventListener('click', fechar);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && menu.classList.contains('is-aberto')) fechar();
        });
    })();

    /* ------------------------------------------------------------
       Banner arrastavel
    ------------------------------------------------------------ */
    (function iniciarBanner() {
        var banner = document.querySelector('[data-slider="banner"]');
        if (!banner) return;

        var trilho = banner.querySelector('.banner__trilho');
        var slides = banner.querySelectorAll('.banner__slide');
        var areaPontos = banner.querySelector('.banner__pontos');
        var total = slides.length;
        if (!trilho || total === 0) return;

        var indice = 0;
        var largura = banner.clientWidth;
        var arrastando = false;
        var inicioX = 0;
        var deslocamento = 0;
        var pontos = [];

        // pontos de navegacao
        if (areaPontos && total > 1) {
            for (var i = 0; i < total; i++) {
                (function (n) {
                    var p = document.createElement('button');
                    p.type = 'button';
                    p.className = 'banner__ponto';
                    p.setAttribute('aria-label', 'Ir para o banner ' + (n + 1));
                    p.addEventListener('click', function () { irPara(n); });
                    areaPontos.appendChild(p);
                    pontos.push(p);
                })(i);
            }
        }

        function atualizarPontos() {
            pontos.forEach(function (p, n) {
                p.classList.toggle('is-ativo', n === indice);
            });
        }

        function posicionar(px) {
            trilho.style.transform = 'translate3d(' + px + 'px,0,0)';
        }

        function irPara(n) {
            indice = Math.max(0, Math.min(total - 1, n));
            posicionar(-indice * largura);
            atualizarPontos();
        }

        banner.addEventListener('pointerdown', function (e) {
            if (total < 2 || (e.pointerType === 'mouse' && e.button !== 0)) return;
            arrastando = true;
            inicioX = e.clientX;
            deslocamento = 0;
            banner.classList.add('is-arrastando');
            banner.setPointerCapture(e.pointerId);
        });

        banner.addEventListener('pointermove', function (e) {
            if (!arrastando) return;
            deslocamento = e.clientX - inicioX;

            // resistencia nas pontas
            var naPrimeira = indice === 0 && deslocamento > 0;
            var naUltima = indice === total - 1 && deslocamento < 0;
            var d = (naPrimeira || naUltima) ? deslocamento / 3 : deslocamento;

            posicionar(-indice * largura + d);
        });

        function soltar() {
            if (!arrastando) return;
            arrastando = false;
            banner.classList.remove('is-arrastando');

            var limite = largura * 0.2;
            if (deslocamento < -limite) indice++;
            else if (deslocamento > limite) indice--;
            irPara(indice);
        }

        banner.addEventListener('pointerup', soltar);
        banner.addEventListener('pointercancel', soltar);

        window.addEventListener('resize', function () {
            largura = banner.clientWidth;
            trilho.style.transition = 'none';
            posicionar(-indice * largura);
            // reativa a transicao no proximo frame
            requestAnimationFrame(function () { trilho.style.transition = ''; });
        });

        irPara(0);
    })();

    /* ------------------------------------------------------------
       Carrosseis de cards: no toque rola nativamente,
       com mouse da para arrastar.
    ------------------------------------------------------------ */
    (function iniciarCarrosseis() {
        var carrosseis = document.querySelectorAll('[data-carrossel]');

        carrosseis.forEach(function (el) {
            var apertado = false;
            var moveu = false;
            var inicioX = 0;
            var inicioScroll = 0;

            el.addEventListener('pointerdown', function (e) {
                if (e.pointerType !== 'mouse' || e.button !== 0) return;
                apertado = true;
                moveu = false;
                inicioX = e.clientX;
                inicioScroll = el.scrollLeft;
            });

            el.addEventListener('pointermove', function (e) {
                if (!apertado) return;
                var dx = e.clientX - inicioX;

                if (!moveu && Math.abs(dx) > 5) {
                    moveu = true;
                    el.classList.add('is-arrastando');
                    el.setPointerCapture(e.pointerId);
                }
                if (moveu) el.scrollLeft = inicioScroll - dx;
            });

            function soltar() {
                if (!apertado) return;
                apertado = false;
                el.classList.remove('is-arrastando');
                // mantem "moveu" ate o click acontecer, para cancelar o link
                setTimeout(function () { moveu = false; }, 0);
            }

            el.addEventListener('pointerup', soltar);
            el.addEventListener('pointercancel', soltar);

            // se arrastou, nao deixa o clique abrir o produto
            el.addEventListener('click', function (e) {
                if (moveu) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);
        });
    })();

    /* ------------------------------------------------------------
       Marcas: movimento continuo, infinito e arrastavel
    ------------------------------------------------------------ */
    (function iniciarMarcas() {
        var janela = document.querySelector('[data-marquee]');
        if (!janela) return;

        var trilho = janela.querySelector('.marcas__trilho');
        if (!trilho || trilho.children.length === 0) return;

        var originais = Array.prototype.slice.call(trilho.children);
        var VELOCIDADE = 40; // pixels por segundo

        var larguraConjunto = 0;
        var posicao = 0;
        var arrastando = false;
        var inicioX = 0;
        var inicioPosicao = 0;
        var ultimoTempo = null;

        function montar() {
            // remove clones anteriores
            trilho.querySelectorAll('[data-clone]').forEach(function (n) { n.remove(); });

            larguraConjunto = trilho.scrollWidth;
            if (larguraConjunto === 0) return;

            // clona o conjunto ate cobrir a janela + 1 conjunto (loop sem buracos)
            var copias = Math.ceil(janela.clientWidth / larguraConjunto) + 1;
            for (var c = 0; c < copias; c++) {
                originais.forEach(function (item) {
                    var clone = item.cloneNode(true);
                    clone.setAttribute('data-clone', '');
                    clone.setAttribute('aria-hidden', 'true');
                    trilho.appendChild(clone);
                });
            }
        }

        function normalizar() {
            if (larguraConjunto <= 0) return;
            posicao = ((posicao % larguraConjunto) + larguraConjunto) % larguraConjunto;
        }

        function desenhar() {
            trilho.style.transform = 'translate3d(' + (-posicao) + 'px,0,0)';
        }

        function quadro(agora) {
            if (ultimoTempo !== null && !arrastando && !reduzMovimento) {
                var dt = Math.min((agora - ultimoTempo) / 1000, 0.1);
                posicao += VELOCIDADE * dt;
                normalizar();
                desenhar();
            }
            ultimoTempo = agora;
            requestAnimationFrame(quadro);
        }

        janela.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            arrastando = true;
            inicioX = e.clientX;
            inicioPosicao = posicao;
            janela.classList.add('is-arrastando');
            janela.setPointerCapture(e.pointerId);
        });

        janela.addEventListener('pointermove', function (e) {
            if (!arrastando) return;
            posicao = inicioPosicao - (e.clientX - inicioX);
            normalizar();
            desenhar();
        });

        function soltar() {
            if (!arrastando) return;
            arrastando = false;
            janela.classList.remove('is-arrastando');
        }

        janela.addEventListener('pointerup', soltar);
        janela.addEventListener('pointercancel', soltar);

        var timerResize = null;
        window.addEventListener('resize', function () {
            clearTimeout(timerResize);
            timerResize = setTimeout(function () {
                montar();
                normalizar();
                desenhar();
            }, 150);
        });

        // espera as imagens carregarem para medir a largura certa
        window.addEventListener('load', function () {
            montar();
            normalizar();
            desenhar();
        });

        montar();
        requestAnimationFrame(quadro);
    })();

    /* ------------------------------------------------------------
       Modal do produto: escolher variacao e adicionar ao carrinho
       (o carrinho fica salvo no localStorage, chave "carrinho")
    ------------------------------------------------------------ */
    (function iniciarModal() {
        var modal = document.getElementById('modal-produto');
        if (!modal) return;

        var caixa = modal.querySelector('.modal__caixa');
        var img = document.getElementById('modal-img'); 
        var tituloEl = document.getElementById('modal-titulo');
        var boxVariacoes = document.getElementById('modal-variacoes');
        var precoEl = document.getElementById('modal-preco');
        var erroEl = document.getElementById('modal-erro');
        var btnAdd = document.getElementById('modal-add');
        var badge = document.getElementById('carrinho-qtd');

        var porId = {};
        (window.PRODUTOS || []).forEach(function (p) { porId[p.id] = p; });

        var produto = null;
        var variacao = null;
        var botoes = [];
        var ultimoFoco = null;
        var timerFechar = null;

        function moeda(valor) {
            return 'R$ ' + Number(valor).toLocaleString('pt-BR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function menorPreco(p) {
            var precos = (p.variacoes || []).map(function (v) { return v.preco; });
            return precos.length ? Math.min.apply(null, precos) : 0;
        }

        function mostrarImagem(src, reserva) {
            img.onerror = function () {
                img.onerror = null;
                if (reserva && img.getAttribute('src') !== reserva) img.src = reserva;
            };
            var alvo = src || reserva;
            if (alvo) img.src = alvo; else img.removeAttribute('src');
            img.alt = produto ? produto.titulo : '';
        }

        function atualizarPreco() {
            if (variacao) {
                precoEl.textContent = moeda(variacao.preco);
            } else {
                var varios = (produto.variacoes || []).length > 1;
                precoEl.textContent = (varios ? 'a partir de ' : '') + moeda(menorPreco(produto));
            }
        }

        function selecionar(v) {
            variacao = v;
            var lista = produto.variacoes || [];
            botoes.forEach(function (b, i) {
                var ativa = lista[i] === v;
                b.classList.toggle('is-ativa', ativa);
                b.setAttribute('aria-checked', ativa ? 'true' : 'false');
            });
            // cada variacao tem a sua propria capa
            mostrarImagem(v.capa, (produto.fotos || [])[0]);
            atualizarPreco();
            erroEl.hidden = true;
        }

        function abrir(id) {
            produto = porId[id];
            if (!produto) return;

            clearTimeout(timerFechar);
            variacao = null;
            botoes = [];
            ultimoFoco = document.activeElement;

            tituloEl.textContent = produto.titulo;
            boxVariacoes.innerHTML = '';
            erroEl.hidden = true;
            btnAdd.disabled = false;
            btnAdd.textContent = 'Adicionar ao carrinho';

            (produto.variacoes || []).forEach(function (v) {
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'modal__variacao';
                b.setAttribute('role', 'radio');
                b.setAttribute('aria-checked', 'false');
                b.textContent = v.nome_variacao;
                b.addEventListener('click', function () { selecionar(v); });
                boxVariacoes.appendChild(b);
                botoes.push(b);
            });

            mostrarImagem((produto.fotos || [])[0]);
            atualizarPreco();

            modal.hidden = false;
            document.body.classList.add('sem-scroll');

            // com uma unica variacao ja deixa escolhida
            if (produto.variacoes && produto.variacoes.length === 1) selecionar(produto.variacoes[0]);

            var fechar = modal.querySelector('.modal__fechar');
            if (fechar) fechar.focus();
        }

        function fechar() {
            clearTimeout(timerFechar);
            modal.hidden = true;
            document.body.classList.remove('sem-scroll');
            if (ultimoFoco && ultimoFoco.focus) ultimoFoco.focus();
        }

        /* carrinho */
        function lerCarrinho() {
            try {
                var dados = JSON.parse(localStorage.getItem('carrinho') || '[]');
                return Array.isArray(dados) ? dados : [];
            } catch (e) {
                return [];
            }
        }

        function salvarCarrinho(itens) {
            try {
                localStorage.setItem('carrinho', JSON.stringify(itens));
            } catch (e) { /* sem armazenamento disponivel */ }
        }

        function atualizarBadge() {
            if (!badge) return;
            var total = lerCarrinho().reduce(function (soma, i) { return soma + (i.qtd || 0); }, 0);
            badge.textContent = total;
            badge.hidden = total === 0;
        }

        function adicionarAoCarrinho() {
            var itens = lerCarrinho();
            var existente = null;
            itens.forEach(function (i) {
                if (i.id === produto.id && i.id_variacao === variacao.id_variacao) existente = i;
            });

            if (existente) existente.qtd += 1;
            else itens.push({ id: produto.id, id_variacao: variacao.id_variacao, qtd: 1 });

            salvarCarrinho(itens);
            atualizarBadge();
        }

        btnAdd.addEventListener('click', function () {
            if (!variacao) {
                // obrigatorio escolher uma variacao
                erroEl.hidden = false;
                if (botoes[0]) botoes[0].focus();
                return;
            }
            adicionarAoCarrinho();
            btnAdd.disabled = true;
            btnAdd.textContent = 'Adicionado ao carrinho';
            timerFechar = setTimeout(fechar, 900);
        });

        /* abrir ao clicar em um card (delegacao de eventos) */
        document.addEventListener('click', function (e) {
            var card = e.target.closest('[data-produto]');
            if (card) abrir(Number(card.getAttribute('data-produto')));
        });

        /* fechar */
        modal.querySelectorAll('[data-fechar-modal]').forEach(function (el) {
            el.addEventListener('click', fechar);
        });

        document.addEventListener('keydown', function (e) {
            if (modal.hidden) return;

            if (e.key === 'Escape') {
                fechar();
                return;
            }

            // mantem o foco do teclado dentro do modal
            if (e.key === 'Tab') {
                var foco = caixa.querySelectorAll('button:not([disabled])');
                if (!foco.length) return;
                var primeiro = foco[0];
                var ultimo = foco[foco.length - 1];

                if (e.shiftKey && document.activeElement === primeiro) {
                    e.preventDefault();
                    ultimo.focus();
                } else if (!e.shiftKey && document.activeElement === ultimo) {
                    e.preventDefault();
                    primeiro.focus();
                }
            }
        });

        atualizarBadge();
    })();

})();