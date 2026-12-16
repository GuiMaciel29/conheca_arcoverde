<?php
require __DIR__ . '/conta.php';
salvar(function () use ($idUsuario) {
    $tituloHistoria = texto('titulo', 160);
    $relato = texto('relato', 5000);
    // O acervo existente aceita HTML. O usuário comum envia apenas texto.
    consultar("INSERT INTO acervo (id_usuario, tipo, titulo, texto, publicado, status_contribuicao)
               VALUES (?, 'memorias', ?, ?, 0, 'pendente')",
              [$idUsuario, $tituloHistoria, nl2br(e($relato))]);
    avisar($idUsuario, 'História recebida', $tituloHistoria . ' • Aguardando moderação.');
    return 'História enviada.';
});
require __DIR__ . '/topo.php';
?>
<p>Após aprovação, sua história também poderá ser lida no acervo público de memórias.</p>
<form method="post">
    <?php token(); ?>
    <label>Título<input name="titulo" maxlength="160" required></label>
    <label>Sua memória de Arcoverde
        <textarea name="relato" rows="10" maxlength="5000" required></textarea>
    </label>
    <button class="btn btn-success">Enviar para análise</button>
</form>
<?php rodape(); ?>