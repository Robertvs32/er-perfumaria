(function () {
    'use strict';

    var reduzMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------
       Painel de filtros
       Mobile: desce da esquerda. Desktop: fica fixo (o CSS cuida).
    ------------------------------------------------------------ */
    (function iniciarFiltros() {
        var btnAbrir = document.getElementById('btn-filtros');
        var btnFechar = document.getElementById('btn-fechar-filtros');
        var painel = document.getElementById('filtros');
        var overlay = document.getElementById('overlay-filtros');
        if (!btnAbrir || !painel || !overlay) return;

        var form = painel.querySelector('form');
        var desktop = window.matchMedia('(min-width: 1024px)');
        var timer = null;

        function aberto() {
            return painel.classList.contains('is-aberto');
        }

        function abrir() {
            clearTimeout(timer);
            overlay.hidden = false;
            // espera um frame para a transicao rodar
            requestAnimationFrame(function () {
                overlay.classList.add('is-aberto');
                painel.classList.add('is-aberto');
            });
            btnAbrir.setAttribute('aria-expanded', 'true');
            document.body.classList.add('sem-scroll');
            if (btnFechar) btnFechar.focus();
        }

        function fechar(devolverFoco) {
            overlay.classList.remove('is-aberto');
            painel.classList.remove('is-aberto');
            btnAbrir.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('sem-scroll');
            timer = setTimeout(function () { overlay.hidden = true; }, 300);
            if (devolverFoco !== false) btnAbrir.focus();
        }

        btnAbrir.addEventListener('click', abrir);
        if (btnFechar) btnFechar.addEventListener('click', function () { fechar(); });
        overlay.addEventListener('click', function () { fechar(); });

        document.addEventListener('keydown', function (e) {
            if (!aberto()) return;

            if (e.key === 'Escape') {
                fechar();
                return;
            }

            // mantem o foco do teclado dentro do painel
            if (e.key === 'Tab') {
                var itens = painel.querySelectorAll('button, a[href], input');
                if (!itens.length) return;
                var primeiro = itens[0];
                var ultimo = itens[itens.length - 1];

                if (e.shiftKey && document.activeElement === primeiro) {
                    e.preventDefault();
                    ultimo.focus();
                } else if (!e.shiftKey && document.activeElement === ultimo) {
                    e.preventDefault();
                    primeiro.focus();
                }
            }
        });

        // se a tela virar desktop com o painel aberto, fecha a gaveta
        var aoMudarTela = function (e) {
            if (e.matches && aberto()) fechar(false);
        };
        if (desktop.addEventListener) desktop.addEventListener('change', aoMudarTela);
        else desktop.addListener(aoMudarTela);

        // se min > max, troca os dois antes de enviar
        if (form) {
            form.addEventListener('submit', function () {
                var min = form.elements['preco_min'];
                var max = form.elements['preco_max'];
                if (!min || !max || min.value === '' || max.value === '') return;

                if (parseFloat(min.value) > parseFloat(max.value)) {
                    var tmp = min.value;
                    min.value = max.value;
                    max.value = tmp;
                }
            });
        }
    })();

    /* ------------------------------------------------------------
       Slider de fotos de cada produto
       No toque desliza com o dedo (scroll-snap); com mouse usa as setas.
       O numero de slides acompanha a quantidade de fotos.
    ------------------------------------------------------------ */
    (function iniciarSlidersDeFotos() {
        var sliders = document.querySelectorAll('[data-fotos]');

        sliders.forEach(function (slider) {
            var trilho = slider.querySelector('.produto__trilho');
            var setas = slider.querySelectorAll('[data-dir]');
            if (!trilho || !setas.length) return;

            var ant = slider.querySelector('[data-dir="-1"]');
            var prox = slider.querySelector('[data-dir="1"]');
            var aguardando = false;

            function total() {
                return trilho.children.length;
            }

            function indiceAtual() {
                var largura = trilho.clientWidth;
                return largura ? Math.round(trilho.scrollLeft / largura) : 0;
            }

            function atualizarSetas() {
                var i = indiceAtual();
                if (ant) ant.setAttribute('aria-disabled', i <= 0 ? 'true' : 'false');
                if (prox) prox.setAttribute('aria-disabled', i >= total() - 1 ? 'true' : 'false');
            }

            function irPara(n) {
                var alvo = Math.max(0, Math.min(total() - 1, n));
                trilho.scrollTo({
                    left: alvo * trilho.clientWidth,
                    behavior: reduzMovimento ? 'auto' : 'smooth'
                });
            }

            setas.forEach(function (seta) {
                seta.addEventListener('click', function () {
                    if (seta.getAttribute('aria-disabled') === 'true') return;
                    irPara(indiceAtual() + Number(seta.getAttribute('data-dir')));
                });
            });

            // atualiza as setas enquanto desliza (no maximo 1 vez por frame)
            trilho.addEventListener('scroll', function () {
                if (aguardando) return;
                aguardando = true;
                requestAnimationFrame(function () {
                    aguardando = false;
                    atualizarSetas();
                });
            }, { passive: true });

            window.addEventListener('resize', function () {
                // mantem a foto atual alinhada quando a largura muda
                trilho.scrollLeft = indiceAtual() * trilho.clientWidth;
                atualizarSetas();
            });

            atualizarSetas();
        });
    })();

})();