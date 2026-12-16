(() => {
    const id = nome => document.getElementById(nome);
    const busca = id('busca');
    const categoria = id('categoriaPainel');
    const estado = id('estado');
    const limite = 8;
    const registros = Array.from(document.querySelectorAll('#registros article'), linha => ({
        linha,
        tipo: linha.dataset.tipo,
        status: linha.dataset.status,
        categoria: linha.querySelector('.categoria').textContent,
        texto: normalizar(['strong', 'small', '.categoria'].map(s => linha.querySelector(s).textContent).join(' '))
    }));
    let tipo, pagina;

    function mostrar(inicio = 0) {
        pagina = inicio;
        const termo = normalizar(busca.value);
        let total = 0;
        for (const r of registros) {
            const corresponde = r.tipo === tipo && r.texto.includes(termo)
                && (!estado.value || r.status === estado.value)
                && (!categoria.value || r.categoria === categoria.value);
            r.linha.hidden = !corresponde || total < inicio || total >= inicio + limite;
            if (corresponde) total++;
        }
        id('vazio').hidden = total > 0;
        id('contagem').textContent = total ? (inicio+1)+'–'+Math.min(inicio+limite,total)+' de '+total : '0 resultados';
        id('anterior').disabled = inicio === 0;
        id('proxima').disabled = inicio + limite >= total;
        document.querySelectorAll('#painel [data-aba]').forEach(botao => {
            const ativo = botao.dataset.aba === tipo &&
                (botao.dataset.filtro === undefined || botao.dataset.filtro === estado.value);
            botao.setAttribute('aria-pressed', String(ativo));
        });
    }

    function selecionar(aba, filtro = '') {
        tipo = aba;
        busca.value = '';
        const locais = tipo === 'locais';
        busca.placeholder = locais ? 'Buscar local ou bairro' : 'Buscar título ou autor';
        const nomes = registros.filter(r => r.tipo === tipo).map(r => r.categoria);
        categoria.replaceChildren(new Option('Todas as categorias',''));
        for (const nome of [...new Set(nomes)].sort((a,b) => a.localeCompare(b,'pt-BR'))) {
            categoria.add(new Option(nome,nome));
        }
        estado.replaceChildren(new Option('Todos os status',''),
            new Option(locais ? 'Publicados' : 'No menu','1'),
            new Option(locais ? 'Ocultos' : 'Fora do menu','0'));
        estado.value = filtro;
        mostrar();
    }

    id('painel').onclick = evento => {
        const botao = evento.target.closest('[data-aba]');
        if (botao) selecionar(botao.dataset.aba, botao.dataset.filtro);
    };
    id('registros').onsubmit = evento => {
        const nome = evento.target.closest('article').querySelector('strong').textContent;
        if (!confirm('Excluir “' + nome + '” definitivamente?')) evento.preventDefault();
    };
    busca.oninput = categoria.onchange = estado.onchange = () => mostrar();
    id('limpar').onclick = () => selecionar(tipo);
    id('anterior').onclick = () => mostrar(pagina-limite);
    id('proxima').onclick = () => mostrar(pagina+limite);
    selecionar('paginas');
})();
