<?php
require __DIR__ . '/conta.php';
salvar(function () use ($idUsuario) {
    $id = numero('evento');
    $item = consultar("SELECT id FROM acervo WHERE id = ? AND tipo = 'eventos'
                       AND publicado = 1", [$id])->fetchColumn();
    conferir((bool) $item, 'Evento indisponível.');
    $removido = consultar('DELETE FROM usuario_eventos WHERE id_usuario = ? AND id_evento = ?',
                          [$idUsuario, $id])->rowCount();
    if ($removido) {
        return 'Evento removido.';
    }
    consultar('INSERT INTO usuario_eventos (id_usuario, id_evento) VALUES (?, ?)',
              [$idUsuario, $id]);
    return 'Evento salvo.';
});
$eventos = consultar(
    "SELECT a.id, a.titulo, a.inicio, ue.id AS salvo
     FROM acervo a LEFT JOIN usuario_eventos ue
     ON ue.id_evento = a.id AND ue.id_usuario = ?
     WHERE a.tipo = 'eventos' AND a.publicado = 1
     ORDER BY (ue.id IS NOT NULL) DESC, a.inicio DESC", [$idUsuario]
)->fetchAll();
require __DIR__ . '/topo.php';
?>
<p>Os eventos salvos aparecem primeiro.</p>
<?php foreach ($eventos as $evento): ?>
    <article>
        <a href="../acervo.php?tipo=eventos&amp;id=<?= (int) $evento['id'] ?>">
            <?= e($evento['titulo']) ?>
        </a>
        <p><?= $evento['inicio'] ? date('d/m/Y H:i', strtotime($evento['inicio'])) : 'A definir' ?></p>
        <form method="post">
            <?php token(); ?>
            <button name="evento" value="<?= (int) $evento['id'] ?>" class="btn btn-success">
                <?= $evento['salvo'] ? 'Remover dos salvos' : 'Salvar evento' ?>
            </button>
        </form>
    </article>
<?php endforeach; ?>
<?php if (!$eventos) echo '<p>Nenhum evento publicado.</p>'; ?>
<?php rodape(); ?>