<?php
require __DIR__ . '/conta.php';
$locais = locaisAtivos();
salvar(function () use ($idUsuario, $locais) {
    $id = numero('local');
    conferir(isset($locais[$id]), 'Local indisponível.');
    consultar('INSERT INTO usuario_locais (id_usuario, id_local, visitado, data_visita)
               VALUES (?, ?, 1, CURRENT_TIMESTAMP)
               ON DUPLICATE KEY UPDATE
               data_visita = IF(visitado = 1, NULL, CURRENT_TIMESTAMP),
               visitado = NOT visitado', [$idUsuario, $id]);
    return 'Lista de visitas atualizada.';
});
$visitas = consultar('SELECT id_local, data_visita FROM usuario_locais
                      WHERE id_usuario = ? AND visitado = 1 ORDER BY data_visita DESC',
                     [$idUsuario])->fetchAll(PDO::FETCH_KEY_PAIR);
require __DIR__ . '/topo.php';
?>
<form method="post">
    <?php token(); ?>
    <?php selecionarLocal(array_diff_key($locais, $visitas)); ?>
    <button class="btn btn-success">Marcar como visitado</button>
</form>
<h3>Locais visitados</h3>
<?php foreach ($visitas as $id => $data): ?>
    <form method="post">
        <?php token(); ?>
        <?= e($locais[$id] ?? 'Local indisponível') ?>
        <?= $data ? date('d/m/Y', strtotime($data)) : '' ?>
        <?php if (isset($locais[$id])): ?>
            <button class="btn btn-outline-danger" name="local" value="<?= (int) $id ?>">Desmarcar</button>
        <?php endif; ?>
    </form>
<?php endforeach; ?>
<?php rodape(); ?>