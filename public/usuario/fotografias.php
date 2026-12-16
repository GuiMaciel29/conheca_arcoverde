<?php
require __DIR__ . '/conta.php';
require __DIR__ . '/fotos.php';
salvar(function () use ($idUsuario, $nome) {
    conferir(isset($_POST['autorizo']), 'Confirme a autorização.');
    $tituloFoto = texto('titulo', 150);
    $foto = receberFoto('foto');
    conferir($foto !== null, 'Selecione a fotografia.');
    consultar('INSERT INTO imagens_usuario
               (id_usuario, titulo, imagem, descricao, credito, autorizacao)
               VALUES (?, ?, ?, ?, ?, 1)',
              [$idUsuario, $tituloFoto, $foto, texto('descricao', 1500, false), $nome]);
    avisar($idUsuario, 'Foto recebida', $tituloFoto . ' • Aguardando moderação.');
    return 'Fotografia enviada.';
});
require __DIR__ . '/topo.php';
?>
<form method="post" enctype="multipart/form-data">
    <?php token(); ?>
    <label>Título<input name="titulo" maxlength="150" required></label>
    <label>Fotografia de até 2 MB
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
    </label>
    <label>Legenda<textarea name="descricao" rows="4" maxlength="1500"></textarea></label>
    <label>
        <input type="checkbox" name="autorizo" required>
        Tenho direito de compartilhar esta fotografia e autorizo a publicação com meu nome de exibição.
    </label>
    <button class="btn btn-success">Enviar fotografia</button>
</form>
<?php rodape(); ?>