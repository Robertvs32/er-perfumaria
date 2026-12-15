(function () {
    'use strict';

    var CFG = window.CARRINHO_CONFIG || {};
    var CHAVE = CFG.chave || 'carrinho';
    var WHATSAPP = CFG.whatsapp || '';
    var PRODUTOS = window.PRODUTOS || [];

    var elLista = document.getElementById('carrinho-lista');
    var elVazio = document.getElementById('carrinho-vazio');
    var elConteudo = document.getElementById('carrinho-conteudo');
    var elQtd = document.getElementById('resumo-qtd');
    var elTotal = document.getElementById('resumo-total');
    var elWhats = document.getElementById('btn-whatsapp');
    var elLimpar = document.getElementById('btn-limpar');
    var elBadge = document.getElementById('carrinho-qtd');
    if (!elLista) return;

    /* ---------- Carrinho no localStorage ---------- */
    function ler() {
        try {
            var dados = JSON.parse(localStorage.getItem(CHAVE) || '[]');
            return Array.isArray(dados) ? dados : [];
        } catch (e) {
            return [];
        }
    }

    function salvar(itens) {
        try { localStorage.setItem(CHAVE, JSON.stringify(itens)); } catch (e) { /* ignora */ }
    }

    /* ---------- Helpers ---------- */
    function preco(valor) {
        return 'R$ ' + Number(valor).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function el(tag, classe, texto) {
        var n = document.createElement(tag);
        if (classe) n.className = classe;
        if (texto !== undefined) n.textContent = texto;
        return n;
    }

    // Junta cada item salvo com os dados do produto e da variacao
    function montarLinhas(itens) {
        var linhas = [];
        itens.forEach(function (item) {
            var produto = PRODUTOS.find(function (p) { return String(p.id) === String(item.id); });
            if (!produto) return;
            var variacao = (produto.variacoes || []).find(function (v) {
                return String(v.id_variacao) === String(item.id_variacao);
            });
            if (!variacao) return;
            var qtd = Math.max(1, parseInt(item.qtd, 10) || 1);
            linhas.push({
                produto: produto,
                variacao: variacao,
                qtd: qtd,
                subtotal: Number(variacao.preco) * qtd
            });
        });
        return linhas;
    }

    /* ---------- Mensagem do WhatsApp ---------- */
    function montarMensagem(linhas, total) {
        var txt = '*Novo pedido*\n\n';
        linhas.forEach(function (l, i) {
            txt += (i + 1) + ') ' + (l.produto.titulo) + ' - ' + l.variacao.nome_variacao + '\n';
            txt += '    ' + l.qtd + ' x ' + preco(l.variacao.preco) + ' = ' + preco(l.subtotal) + '\n';
        });
        txt += '\n*Total: ' + preco(total) + '*';
        return txt;
    }

    /* ---------- Tela ---------- */
    function atualizarBadge(itens) {
        if (!elBadge) return;
        var n = itens.reduce(function (soma, i) { return soma + (parseInt(i.qtd, 10) || 0); }, 0);
        elBadge.textContent = n;
        elBadge.hidden = n === 0;
    }

    function criarItem(l) {
        var li = el('li', 'item');
        li.setAttribute('data-id', l.produto.id);
        li.setAttribute('data-var', l.variacao.id_variacao);

        var figura = el('div', 'item__img');
        var foto = (l.produto.fotos || [])[0];
        if (foto) {
            var img = document.createElement('img');
            img.src = foto;
            img.alt = l.produto.titulo;
            img.draggable = false;
            figura.appendChild(img);
        }
        li.appendChild(figura);

        var info = el('div', 'item__info');
        info.appendChild(el('h2', 'item__nome', (`${l.produto.titulo} - ${l.variacao.nome_variacao}`)));
        info.appendChild(el('p', 'item__unit', preco(l.variacao.preco)));

        var qtdBox = el('div', 'item__qtd');
        var menos = el('button', '', '−');
        menos.type = 'button';
        menos.setAttribute('data-acao', 'menos');
        menos.setAttribute('aria-label', 'Diminuir quantidade');
        var valor = el('span', '', String(l.qtd));
        var mais = el('button', '', '+');
        mais.type = 'button';
        mais.setAttribute('data-acao', 'mais');
        mais.setAttribute('aria-label', 'Aumentar quantidade');
        qtdBox.appendChild(menos);
        qtdBox.appendChild(valor);
        qtdBox.appendChild(mais);
        info.appendChild(qtdBox);
        li.appendChild(info);

        var lado = el('div', 'item__lado');
        lado.appendChild(el('p', 'item__subtotal', preco(l.subtotal)));
        var remover = el('button', 'item__remover', 'Remover');
        remover.type = 'button';
        remover.setAttribute('data-acao', 'remover');
        lado.appendChild(remover);
        li.appendChild(lado);

        return li;
    }

    function render() {
        var itens = ler();
        var linhas = montarLinhas(itens);
        atualizarBadge(itens);

        elLista.textContent = '';

        if (!linhas.length) {
            elVazio.hidden = false;
            elConteudo.hidden = true;
            return;
        }

        elVazio.hidden = true;
        elConteudo.hidden = false;

        var total = 0;
        var qtdTotal = 0;
        linhas.forEach(function (l) {
            total += l.subtotal;
            qtdTotal += l.qtd;
            elLista.appendChild(criarItem(l));
        });

        elQtd.textContent = qtdTotal;
        elTotal.textContent = preco(total);
        elWhats.href = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(montarMensagem(linhas, total));
    }

    /* ---------- Acoes ---------- */
    elLista.addEventListener('click', function (e) {
        var botao = e.target.closest('[data-acao]');
        if (!botao) return;
        var li = botao.closest('.item');
        if (!li) return;

        var id = li.getAttribute('data-id');
        var idVar = li.getAttribute('data-var');
        var acao = botao.getAttribute('data-acao');
        var itens = ler();

        itens = itens.filter(function (i) {
            if (String(i.id) !== id || String(i.id_variacao) !== idVar) return true;
            if (acao === 'remover') return false;
            i.qtd = (parseInt(i.qtd, 10) || 1) + (acao === 'mais' ? 1 : -1);
            return i.qtd > 0;
        });

        salvar(itens);
        render();
    });

    elLimpar.addEventListener('click', function () {
        if (!window.confirm('Esvaziar o carrinho?')) return;
        salvar([]);
        render();
    });

    elWhats.addEventListener('click', function (e) {
        if (!WHATSAPP) {
            e.preventDefault();
            window.alert('Número de WhatsApp não configurado.');
        }
    });

    render();
})();