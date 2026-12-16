<?php
require_once __DIR__ . "/conta.php";
require __DIR__ . '/fotos.php';
salvar(function () use ($usuario, $idUsuario) {
    $foto = receberFoto('perfil') ?? $usuario['foto_perfil'];
    $capa = receberFoto('capa') ?? $usuario['foto_capa'];
    if (!$usuario['id_usuario']) {
        consultar('INSERT INTO perfil_usuario (id_usuario) VALUES (?)', [$idUsuario]);
    }
    consultar('UPDATE perfil_usuario SET nome_exibicao = ?, biografia = ?,
               cidade = ?, estado = ?, foto_perfil = ?, foto_capa = ?
               WHERE id_usuario = ?', [
        texto('nome', 100), texto('biografia', 500, false),
        texto('cidade', 100, false), texto('estado', 100, false),
        $foto, $capa, $idUsuario
    ]);
    return 'Perfil atualizado.';
});
require __DIR__ . '/topo.php';
?>
<form method="post" enctype="multipart/form-data">
    <?php token(); ?>
    <label>Nome de exibição
        <input name="nome" maxlength="100" value="<?= e($nome) ?>" required>
    </label>
    <label>Biografia
        <textarea name="biografia" rows="5" maxlength="500"><?= e($usuario['biografia']) ?></textarea>
    </label>
    <label>Cidade
        <input name="cidade" maxlength="100" value="<?= e($usuario['cidade']) ?>">
    </label>
    <label>Estado
        <input name="estado" maxlength="100" value="<?= e($usuario['estado']) ?>">
    </label>
    <p>Até 2 MB por imagem. Deixe em branco para manter a foto atual.</p>
    <label>Foto de perfil
        <input type="file" name="perfil" accept="image/jpeg,image/png,image/webp">
    </label>
    <label>Foto de capa
        <input type="file" name="capa" accept="image/jpeg,image/png,image/webp">
    </label>
    <button class="btn btn-success">Salvar alterações</button>
</form>
<?php rodape(); ?>