<?php
require __DIR__ . '/conta.php';
$locais = locaisAtivos();
salvar(function () use ($idUsuario, $locais) {
    $id = numero('local');
    $nota = numero('nota');
    $comentario = texto('comentario', 1500, false);
    conferir(isset($locais[$id]), 'Local indisponível.');
    conferir($nota <= 5, 'Escolha de 1 a 5 estrelas.');
    consultar("INSERT INTO usuario_locais
               (id_usuario, id_local, nota, comentario, data_avaliacao, status_avaliacao)
               VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, 'pendente')
               ON DUPLICATE KEY UPDATE nota = ?, comentario = ?,
               data_avaliacao = CURRENT_TIMESTAMP, status_avaliacao = 'pendente'",
               [$idUsuario, $id, $nota, $comentario, $nota, $comentario]);
    avisar($idUsuario, 'Avaliação recebida', $locais[$id] . ' • Aguardando moderação.');
    return 'Avaliação enviada para análise.';
});
require __DIR__ . '/topo.php';
?>
<p>Avaliar o mesmo local novamente substitui a nota e o comentário anteriores.</p>
<form method="post">
    <?php token(); ?>
    <?php selecionarLocal($locais); ?>
    <fieldset>
        <legend>Sua nota</legend>
        <div class="estrelas">
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" name="nota" value="<?= $i ?>" id="nota<?= $i ?>"
                       aria-label="<?= $i ?> de 5 estrelas" required>
                <label for="nota<?= $i ?>">★</label>
            <?php endfor; ?>
        </div>
    </fieldset>
    <label>Comentário
        <textarea name="comentario" rows="4" maxlength="1500"></textarea>
    </label>
    <button class="btn btn-success">Enviar avaliação</button>
</form>
<p><a href="historico.php">Ver minhas avaliações</a></p>
<?php rodape(); ?>