(() => {
    const busca = document.querySelector('#buscaLocal');
    const categoria = document.querySelector('#categoria');
    const aviso = document.querySelector('#aviso');
    const localizar = document.querySelector('#localizar');
    const mapa = iniciarMapa('mapa');
    const grupo = mapa && L.layerGroup().addTo(mapa);
    let usuario;

    function preparar(card) {
        const ponto = card.dataset.ponto.split(',').map(Number);
        const texto = normalizar(card.textContent + " " + card.querySelector("template").content.textContent);
        const tipo = card.dataset.tipo;
        if (!mapa) return {card, texto, tipo};

        const nome = card.querySelector('button');
        const modelo = card.querySelector('template').content;
        const icon = L.divIcon({
            className: '', iconSize: [36, 36], html: modelo.querySelector('i').cloneNode(true)
        });
        const pin = L.marker(ponto, {icon, title: nome.textContent});
        pin.bindPopup(() => {
            const ficha = modelo.querySelector('.ficha-mapa').cloneNode(true);
            ficha.append(card.querySelector('a').cloneNode(true));
            return ficha;
        }, {maxHeight: 240});
        nome.disabled = false;
        nome.onclick = () => {
            mapa.getContainer().scrollIntoView({block: 'nearest'});
            mapa.setView(ponto, 17, {animate: false});
            pin.openPopup();
        };
        return {card, texto, tipo, pin, ponto};
    }

    const locais = Array.from(document.querySelectorAll('#lista article'), preparar);

    function filtrar() {
        const termo = normalizar(busca.value);
        const pontos = [];
        let total = 0;
        grupo?.clearLayers();
        for (const local of locais) {
            local.card.hidden = (categoria.value && local.tipo !== categoria.value) || !local.texto.includes(termo);
            if (local.card.hidden) continue;
            total++;
            if (!mapa) continue;
            local.pin.addTo(grupo);
            pontos.push(local.ponto);
        }
        document.querySelector('#total').textContent = total
            ? total + ' na lista • ' + pontos.length + ' no mapa' : 'Nenhum local encontrado';
        if (pontos.length) mapa.fitBounds(pontos, {padding: [35, 35], maxZoom: 16});
    }

    busca.oninput = categoria.onchange = filtrar;
    document.querySelector('#limpar').onclick = () => {
        busca.value = categoria.value = '';
        filtrar();
    };
    localizar.disabled = !mapa || !navigator.geolocation;
    if (!mapa) aviso.textContent = 'Mapa indisponível. Os links de rota continuam disponíveis.';
    localizar.onclick = () => {
        aviso.textContent = 'Buscando sua localização…';
        navigator.geolocation.getCurrentPosition(({coords}) => {
            const ponto = [coords.latitude, coords.longitude];
            usuario?.remove();
            usuario = L.circleMarker(ponto).addTo(mapa).bindPopup('Você está aqui');
            mapa.setView(ponto, 16);
            usuario.openPopup();
            aviso.textContent = '';
        }, () => aviso.textContent = 'Confira a permissão de localização do navegador.', {timeout: 12000});
    };
    filtrar();
})();
