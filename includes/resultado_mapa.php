<?php foreach ($locais as $local):
    $tipo = $local['categoria'];
    [$cor, $icone] = $estilosMapa[$tipo] ?? $estilosMapa['Turismo'];
    $endereco = implode(' · ', array_filter([$local['endereco'], $local['bairro']]));
    $destino = $local['latitude'] . ',' . $local['longitude'];
    $numero = preg_replace('/[^0-9]/', '', $local['whatsapp'] ?? '');
    if (in_array(strlen($numero), [10, 11], true)) $numero = '55' . $numero;
?>
<article data-tipo="<?= e($tipo) ?>" data-ponto="<?= e($destino) ?>">
    <span style="color:<?= e($cor) ?>"><?= $local['destaque'] ? '★ ' : '' ?><?= e($tipo) ?></span>
    <button type="button" disabled><?= e($local['nome']) ?></button>
    <div><?= e($local['resumo']) ?></div>
    <div><?= e($endereco) ?></div>
    <a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode($destino) ?>"
       target="_blank" rel="noopener">Como chegar ↗</a>
    <template>
        <i class="pin bi bi-<?= e($icone) ?>" style="background-color:<?= e($cor) ?>"></i>
        <div class="ficha-mapa">
            <?php if ($local['imagem']): ?>
                <img src="admin/uploads/<?= rawurlencode($local['imagem']) ?>" alt="<?= e($local['nome']) ?>">
            <?php endif; ?>
            <strong><?= e($local['nome']) ?></strong>
            <div class="texto-formatado"><?= $local['descricao'] ?></div>
            <div><?= e($endereco) ?></div>
            <div class="texto-formatado"><?= $local['horario'] ?></div>
            <div><?= e($local['telefone']) ?></div>
            <?php if ($numero): ?><a href="https://wa.me/<?= $numero ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
            <?php if ($local['instagram']): ?>
                <a href="https://www.instagram.com/<?= rawurlencode(ltrim($local['instagram'], '@')) ?>/" target="_blank" rel="noopener">Instagram</a>
            <?php endif; ?>
        </div>
    </template>
</article>
<?php endforeach; ?>
