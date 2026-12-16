<?php

require_once __DIR__ . '/conta.php';

$estatisticas = [
    'Locais favoritos' => 'SELECT COUNT(*) FROM usuario_locais WHERE favorito = 1',
    'Visitas' => 'SELECT COUNT(*) FROM usuario_locais WHERE visitado = 1',
    'Roteiros' => 'SELECT COUNT(*) FROM roteiros WHERE 1 = 1',
    'Pontos' => 'SELECT COALESCE(SUM(c.pontos), 0) FROM usuario_conquistas uc
                 JOIN conquistas c ON uc.id_conquista = c.id WHERE c.ativo = 1'
];

$endereco = implode(' • ', array_filter([$usuario['cidade'], $usuario['estado']]));
require __DIR__ . '/topo.php';
?>
<p><?= nl2br(e($usuario['biografia'] ?: 'Escreva uma biografia em Editar perfil.')) ?></p>
<p><i class="bi bi-geo-alt"></i> <?= e($endereco ?: 'Cidade não informada') ?></p>
<a class="btn btn-success" href="editar_perfil.php">Editar perfil</a>
<div class="numeros">
    <?php foreach ($estatisticas as $rotulo => $sql): ?>
        <div>
            <strong><?= (int) consultar($sql . ' AND id_usuario = ?', [$idUsuario])->fetchColumn() ?></strong>
            <?= e($rotulo) ?>
        </div>
    <?php endforeach; ?>
</div>
<h3>Últimas atividades</h3>
<?php
$atividades = consultar(
    'SELECT titulo, criado_em FROM notificacoes WHERE id_usuario = ?
     ORDER BY id DESC LIMIT 5',
    [$idUsuario]
)->fetchAll();
?>
<?php if (!$atividades): ?>
    <p>Suas notificações mais recentes aparecerão aqui.</p>
<?php endif; ?>
<?php foreach ($atividades as $item): ?>
    <p><?= date('d/m', strtotime($item['criado_em'])) ?> • <?= e($item['titulo']) ?></p>
<?php endforeach; ?>
<?php rodape(); ?>