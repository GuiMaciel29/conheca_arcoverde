<?php
require __DIR__ . '/conta.php';
$consultas = [
    'visitas' => 'SELECT COUNT(*) FROM usuario_locais WHERE visitado = 1',
    'favoritos' => 'SELECT COUNT(*) FROM usuario_locais WHERE favorito = 1',
    'artigos' => 'SELECT COUNT(*) FROM usuario_paginas WHERE 1 = 1',
    'roteiros' => 'SELECT COUNT(*) FROM roteiros WHERE 1 = 1',
    'fotografias' => "SELECT COUNT(*) FROM imagens_usuario WHERE status = 'aprovada'",
    'historias' => "SELECT COUNT(*) FROM acervo WHERE tipo = 'memorias'
                    AND publicado = 1 AND status_contribuicao = 'aprovada'",
    'avaliacoes' => "SELECT COUNT(*) FROM usuario_locais WHERE status_avaliacao = 'aprovada'"
];
$totais = [];
foreach ($consultas as $tipo => $sql) {
    $totais[$tipo] = (int) consultar($sql . ' AND id_usuario = ?', [$idUsuario])->fetchColumn();
}
$metas = consultar('SELECT c.*, uc.data_conquista FROM conquistas c
                    LEFT JOIN usuario_conquistas uc ON uc.id_conquista = c.id AND uc.id_usuario = ?
                    WHERE c.ativo = 1 ORDER BY c.id', [$idUsuario])->fetchAll();
salvar(function () use ($metas, $totais, $idUsuario) {
    $novas = 0;
    foreach ($metas as $meta) {
        $valor = $totais[$meta['tipo']] ?? 0;
        if ($meta['data_conquista'] || $valor < $meta['quantidade_necessaria']) {
            continue;
        }
        consultar('INSERT INTO usuario_conquistas (id_usuario, id_conquista) VALUES (?, ?)',
                  [$idUsuario, $meta['id']]);
        avisar($idUsuario, 'Conquista desbloqueada', $meta['nome']);
        $novas++;
    }
    return "Novas conquistas registradas: $novas.";
});
require __DIR__ . '/topo.php';
?>
<p>Ao atingir uma meta, clique abaixo para registrar sua conquista e somar os pontos.</p>
<form method="post">
    <?php token(); ?>
    <button class="btn btn-success">Resgatar conquistas</button>
</form>
<?php foreach ($metas as $meta): ?>
    <article>
        <h3><i class="bi <?= e($meta['icone']) ?>"></i> <?= e($meta['nome']) ?></h3>
        <p><?= e($meta['descricao']) ?> • <?= (int) $meta['pontos'] ?> pontos</p>
        <?php if ($meta['data_conquista']): ?>
            <strong>Conquistada em <?= date('d/m/Y', strtotime($meta['data_conquista'])) ?></strong>
        <?php elseif (isset($totais[$meta['tipo']])): ?>
            <?php
            $alvo = (int) $meta['quantidade_necessaria'];
            $atual = min($totais[$meta['tipo']], $alvo);
            ?>
            <progress value="<?= $atual ?>" max="<?= $alvo ?>"></progress>
            <?= $atual ?> de <?= $alvo ?>
        <?php else: ?>
            <small>Esta meta ainda não tem contagem disponível.</small>
        <?php endif; ?>
    </article>
<?php endforeach; ?>
<?php rodape(); ?>