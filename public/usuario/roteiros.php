<?php
require __DIR__ . '/conta.php';
$locais = locaisAtivos();
salvar(function () use ($idUsuario, $locais) {
    if (isset($_POST['excluir'])) {
        consultar('DELETE FROM roteiros WHERE id = ? AND id_usuario = ?',
                  [numero('excluir'), $idUsuario]);
        return 'Roteiro removido.';
    }
    $pontos = [numero('primeiro'), numero('segundo')];
    if (!empty($_POST['terceiro'])) {
        $pontos[] = numero('terceiro');
    }
    conferir(count($pontos) === count(array_unique($pontos)), 'Escolha locais diferentes.');
    consultar('INSERT INTO roteiros (id_usuario, nome) VALUES (?, ?)',
              [$idUsuario, texto('nome', 150)]);
    global $pdo;
    $rota = $pdo->lastInsertId();
    foreach ($pontos as $i => $id) {
        conferir(isset($locais[$id]), 'Local indisponível.');
        consultar('INSERT INTO roteiro_locais (id_roteiro, id_local, ordem) VALUES (?, ?, ?)',
                  [$rota, $id, $i + 1]);
    }
    return 'Roteiro criado.';
});
$roteiros = consultar('SELECT id, nome FROM roteiros WHERE id_usuario = ? ORDER BY id DESC',
                      [$idUsuario])->fetchAll();
require __DIR__ . '/topo.php';
?>
<form method="post">
    <?php token(); ?>
    <label>Nome do roteiro<input name="nome" maxlength="150" required></label>
    <label>Primeira parada <?php selecionarLocal($locais, 'primeiro'); ?></label>
    <label>Segunda parada <?php selecionarLocal($locais, 'segundo'); ?></label>
    <label>Terceira parada
        <select name="terceiro">
            <option value="">Opcional</option>
            <?php foreach ($locais as $id => $local): ?>
                <option value="<?= (int) $id ?>"><?= e($local) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="btn btn-success">Criar roteiro</button>
</form>
<?php foreach ($roteiros as $rota): ?>
    <article>
        <h3><?= e($rota['nome']) ?></h3>
        <?php
        $paradas = consultar('SELECT l.nome FROM roteiro_locais r JOIN locais l ON l.id = r.id_local
                              WHERE r.id_roteiro = ? AND l.ativo = 1 ORDER BY r.dia, r.ordem',
                             [$rota['id']]);
        ?>
        <ol>
            <?php foreach ($paradas as $local): ?>
                <li><?= e($local['nome']) ?></li>
            <?php endforeach; ?>
        </ol>
        <form method="post">
            <?php token(); ?>
            <button class="btn btn-outline-danger" name="excluir" value="<?= (int) $rota['id'] ?>">
                Excluir roteiro
            </button>
        </form>
    </article>
<?php endforeach; ?>
<?php rodape(); ?>