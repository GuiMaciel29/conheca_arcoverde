<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/locais.php';
$local = $local ?? [];
$edicao = isset($local['id']);
$titulo = $edicao ? 'Editar local' : 'Novo local';
$valores = $local;
$erro = $_SESSION['erroLocal'] ?? null;
unset($_SESSION['erroLocal']);
if ($erro && (int)$erro[2] === (int)($local['id'] ?? 0)) {
    $valores = $erro[1];
    $mensagem = $erro[0];
}
$mapaAdmin = true;
require __DIR__ . '/header.php';
require __DIR__ . '/navbar.php';
?>
<main class="container py-4">
    <a href="locais.php">← Voltar aos locais</a>
    <h1 class="my-3"><?= e($titulo) ?></h1>
    <?php if (isset($mensagem)): ?><p class="alert alert-danger"><?= e($mensagem) ?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="row g-4"
        action="<?= $edicao ? 'atualizar_local.php' : 'salvar_local.php' ?>">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <?php if ($edicao): ?><input type="hidden" name="id" value="<?= (int)$local['id'] ?>"><?php endif; ?>
        <section class="col-lg-6">
            <div class="bg-white rounded-4 p-4 shadow-sm">
                <h2 class="h4">Informações do local</h2>
                <label for="categoria" class="mt-2">Categoria</label>
                <select name="categoria" id="categoria" class="form-select" required>
                    <option value="">Escolha uma categoria</option>
                    <?php foreach ($categoriasMapa as $tipo): ?>
                        <option <?= ($valores['categoria'] ?? '') === $tipo ? 'selected' : '' ?>><?= e($tipo) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php foreach ($campos as $campo => [$rotulo, $limite]): ?>

                    <label class="mt-2" for="<?= $campo ?>">
                        <?= e($rotulo) ?>
                    </label>

                    <?php if ($campo === 'horario'): ?>

                        <textarea class="form-control"
                            id="<?= $campo ?>"
                            name="<?= $campo ?>"
                            rows="3"
                            maxlength="<?= $limite ?>"
                            placeholder="Segunda a sexta das 08h às 18h"><?= e(strip_tags($valores[$campo] ?? '')) ?></textarea>

                    <?php elseif ($campo === 'descricao'): ?>

                        <textarea class="form-control editor-site"
                            id="<?= $campo ?>"
                            name="<?= $campo ?>"><?= e(conteudoEditor($valores[$campo] ?? '')) ?></textarea>

                    <?php else: ?>

                        <input class="form-control"
                            id="<?= $campo ?>"
                            name="<?= $campo ?>"
                            maxlength="<?= $limite ?>"
                            value="<?= e($valores[$campo] ?? '') ?>"
                            <?= $campo === 'nome' ? 'required' : '' ?>>

                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
        </section>
        <section class="col-lg-6">
            <div class="bg-white rounded-4 p-4 shadow-sm">
                <h2 class="h4">Localização</h2>
                <p>Clique no mapa ou arraste o marcador até a entrada do local.</p>
                <div id="seletor" class="rounded" style="height:360px">Se o mapa não carregar, digite as coordenadas abaixo.</div>
                <div class="row my-3">
                    <?php foreach (['latitude' => 90, 'longitude' => 180] as $campo => $max): ?>
                        <label class="col-sm-6"><?= ucfirst($campo) ?>
                            <input class="form-control" type="number" name="<?= $campo ?>" id="<?= $campo ?>"
                                min="-<?= $max ?>" max="<?= $max ?>" step="0.00000001" required value="<?= e($valores[$campo] ?? '') ?>">
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($local['imagem'])): ?>
                    <img class="d-block rounded mb-2" width="140" src="uploads/<?= rawurlencode($local['imagem']) ?>" alt="Foto atual">
                    <label><input type="checkbox" name="remover"> Remover foto atual</label>
                <?php endif; ?>
                <label class="d-block my-3">Foto JPG, PNG ou WebP de até 2 MB
                    <input class="form-control" id="imagem" type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
                    <img id="preview" class="img-fluid rounded mt-2" hidden alt="Prévia da nova imagem">
                </label>
                <label class="d-block"><input type="checkbox" name="ativo" <?= !empty($valores['ativo']) ? 'checked' : '' ?>> Publicar no mapa</label>
                <label class="d-block"><input type="checkbox" name="destaque" <?= !empty($valores['destaque']) ? 'checked' : '' ?>> Destacar na lista</label>
                <button class="btn btn-success mt-3">Salvar local</button>
                <a href="locais.php" class="btn btn-outline-secondary mt-3">Cancelar</a>
            </div>
        </section>
    </form>
</main>

<?php require __DIR__ . '/editor.php'; ?>
<?php require __DIR__ . '/footer.php'; ?>