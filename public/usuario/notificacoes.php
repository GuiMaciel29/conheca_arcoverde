<?php
require __DIR__ . '/conta.php';
salvar(function () use ($idUsuario) {
    consultar('UPDATE notificacoes SET lida = 1, data_leitura = CURRENT_TIMESTAMP
               WHERE id_usuario = ? AND lida = 0', [$idUsuario]);
    return 'Notificações marcadas como lidas.';
});
$avisos = consultar('SELECT * FROM notificacoes WHERE id_usuario = ? ORDER BY id DESC',
                    [$idUsuario])->fetchAll();
require __DIR__ . '/topo.php';
?>
<?php if ($naoLidas): ?>
    <form method="post">
        <?php token(); ?>
        <button class="btn btn-success">Marcar todas como lidas</button>
    </form>
<?php endif; ?>
<?php if (!$avisos) echo '<p>Você ainda não recebeu notificações.</p>'; ?>
<?php foreach ($avisos as $aviso): ?>
    <article>
        <small>
            <?= $aviso['lida'] ? 'Lida' : 'Nova' ?>
            • <?= date('d/m/Y H:i', strtotime($aviso['criado_em'])) ?>
        </small>
        <h3><?= e($aviso['titulo']) ?></h3>
        <p><?= e($aviso['mensagem']) ?></p>
    </article>
<?php endforeach; ?>
<?php rodape(); ?>