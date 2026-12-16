if (window.L) {
    const lat = document.getElementById('latitude');
    const lng = document.getElementById('longitude');
    document.getElementById('seletor').replaceChildren();
    const mapa = iniciarMapa('seletor');
    let marcador;
    function marcar(ponto) {
        const p = ponto.wrap();
        lat.value = p.lat.toFixed(8);
        lng.value = p.lng.toFixed(8);
        if (!marcador) {
            marcador = L.marker(p, {draggable: true}).addTo(mapa);
            marcador.on('dragend', () => marcar(marcador.getLatLng()));
        }
        marcador.setLatLng(p);
    }
    function lerCampos() {
        if (!lat.checkValidity() || !lng.checkValidity()) return;
        const ponto = L.latLng(lat.valueAsNumber, lng.valueAsNumber);
        marcar(ponto);
        mapa.setView(ponto, 17);
    }
    mapa.on('click', evento => marcar(evento.latlng));
    lat.onchange = lng.onchange = lerCampos;
    lerCampos();
}

(() => {
    const arquivo = document.getElementById('imagem');
    const preview = document.getElementById('preview');
    if (!arquivo || !preview) return;
    let URLfoto;
    arquivo.addEventListener('change', () => {
        if (URLfoto) URL.revokeObjectURL(URLfoto);
        preview.hidden = true;
        preview.removeAttribute('src');
        const foto = arquivo.files[0];
        if (!foto) return;
        if (foto.size > 2097152) {
            arquivo.value = '';
            alert('Selecione uma foto de até 2 MB.');
            return;
        }
        URLfoto = URL.createObjectURL(foto);
        preview.src = URLfoto;
        preview.hidden = false;
    });
})();