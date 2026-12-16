<?php
require __DIR__ . '/conta.php';
$locais = locaisAtivos();
$artigos = consultar('SELECT id, titulo FROM paginas ORDER BY titulo')
    ->fetchAll(PDO::FETCH_KEY_PAIR);
salvar(function () use ($idUsuario, $locais, $artigos) {
    if (isset($_POST['local'])) {
        $id = numero('local');
        conferir(isset($locais[$id]), 'Local indisponível.');
        // O par usuário e local é único. Preservamos nota e visita.
        consultar('INSERT INTO usuario_locais (id_usuario, id_local, favorito)
                   VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE favorito = NOT favorito',
                   [$idUsuario, $id]);
    } else {
        $id = numero('artigo');
        conferir(isset($artigos[$id]), 'Artigo indisponível.');
        $apagado = consultar('DELETE FROM usuario_paginas WHERE id_usuario = ? AND id_pagina = ?',
                             [$idUsuario, $id])->rowCount();
        if (!$apagado) {
            consultar('INSERT INTO usuario_paginas (id_usuario, id_pagina) VALUES (?, ?)',
                      [$idUsuario, $id]);
        }
    }
    return 'Favoritos atualizados.';
});
$salvos = consultar('SELECT id_local FROM usuario_locais WHERE id_usuario = ? AND favorito = 1',
                    [$idUsuario])->fetchAll(PDO::FETCH_COLUMN);
$leituras = consultar('SELECT id_pagina FROM usuario_paginas WHERE id_usuario = ?',
                      [$idUsuario])->fetchAll(PDO::FETCH_COLUMN);
require __DIR__ . '/topo.php';
?>
<h3>Estabelecimentos e pontos turísticos</h3>
<form method="post">
    <?php token(); ?>
    <?php selecionarLocal(array_diff_key($locais, array_flip($salvos))); ?>
    <button class="btn btn-success">Favoritar local</button>
</form>
<?php foreach ($salvos as $id): ?>
    <?php if (!isset($locais[$id])) continue; ?>
    <form method="post">
        <?php token(); ?>
        <?= e($locais[$id]) ?>
        <button name="local" value="<?= (int) $id ?>" class="btn btn-outline-danger">Remover</button>
    </form>
<?php endforeach; ?>
<h3>Artigos</h3>
<form method="post">
    <?php token(); ?>
    <select name="artigo" required aria-label="Artigo">
        <option value="">Escolha um artigo</option>
        <?php foreach (array_diff_key($artigos, array_flip($leituras)) as $id => $tituloArtigo): ?>
            <option value="<?= (int) $id ?>"><?= e($tituloArtigo) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-success">Favoritar artigo</button>
</form>
<?php foreach ($leituras as $id): ?>
    <form method="post">
        <?php token(); ?>
        <a href="../pagina.php?id=<?= (int) $id ?>"><?= e($artigos[$id] ?? '') ?></a>
        <button name="artigo" value="<?= (int) $id ?>" class="btn btn-outline-danger">Remover</button>
    </form>
<?php endforeach; ?>
<?php rodape(); ?>