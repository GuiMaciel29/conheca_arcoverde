(() => {
    const raiz = document.documentElement;
    const chave = 'arcoverde.acessibilidade.v1';
    const opcoes = ['contraste','sublinhar','espacar','movimento','esquerda'];
    const id = nome => document.getElementById(nome);
    let prefs = {};
    try {
        const gravado = JSON.parse(localStorage.getItem(chave));
        if (gravado && typeof gravado === 'object' && !Array.isArray(gravado)) prefs = gravado;
    } catch {}
    function aplicar() {
        if (!Number.isInteger(prefs.tamanho) || prefs.tamanho < 100 || prefs.tamanho > 200 || prefs.tamanho % 10) prefs.tamanho = 100;
        raiz.style.fontSize = prefs.tamanho === 100 ? '' : prefs.tamanho + '%';
        for (const nome of opcoes) raiz.classList.toggle('ac-'+nome, prefs[nome] === true);
    }
    function iniciar() {
        const botao = id('abrirA11y'), painel = id('opcoesA11y');
        if (!botao || !painel || !painel.showModal) return;
        const main = document.querySelector('main');
        if (main) {
            if (!main.id) main.id = 'conteudo-principal';
            main.tabIndex = -1;
            const pular = document.createElement('a');
            pular.href = '#' + main.id;
            pular.className = 'ac-pular';
            pular.textContent = 'Pular para o conteúdo';
            document.body.prepend(pular);
        }
        botao.hidden = false;
        botao.onclick = () => painel.showModal();
        painel.onclose = () => botao.focus();
        function atualizar() {
            aplicar();
            for (const nome of opcoes) id(nome).checked = prefs[nome] === true;
            id('nivelA11y').textContent = prefs.tamanho + '%';
            id('menosA11y').disabled = prefs.tamanho <= 100;
            id('maisA11y').disabled = prefs.tamanho >= 200;
            try { localStorage.setItem(chave,JSON.stringify(prefs)); } catch {}
        }
        for (const nome of opcoes) id(nome).onchange = () => {
            prefs[nome] = id(nome).checked;
            atualizar();
        };
        id('maisA11y').onclick = () => { prefs.tamanho += 10; atualizar(); };
        id('menosA11y').onclick = () => { prefs.tamanho -= 10; atualizar(); };
        id('restaurarA11y').onclick = () => { prefs = {}; atualizar(); };
        atualizar();
    }
    iniciar(); // Carregado com defer.
})();