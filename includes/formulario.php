<?php
$base = "../";
$categorias = $pdo->query(
    'SELECT id, nome_categoria
     FROM categorias
     WHERE nome_categoria IS NOT NULL
     ORDER BY nome_categoria'
)->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/header.php';
require __DIR__ . '/navbar.php';
?>
<main class="container py-5">

    <div class="card p-4">
        <h1><?= e($titulo) ?></h1>

        <form action="<?= e($destino) ?>" method="post"
            enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">
            <?php if (isset($pagina['id'])): ?>
                <input type="hidden" name="id" value="<?= (int) $pagina['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control"
                    id="titulo"  name="titulo" maxlength="120"
                    value="<?= e($pagina['titulo'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label for="texto" class="form-label">Texto</label>
                <textarea class="form-control editor-site" id="texto" name="texto"
                    rows="8" required><?= e($pagina['texto'] ?? '') ?></textarea>
            </div>

            <div class="mb-4">
                <label for="imagem" class="form-label">Imagem opcional. Deixe em branco para manter a atual.</label>
                <input type="file" class="form-control" id="imagem"
                    name="imagem" accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoria</label>

                <select class="form-select" id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria['id'] ?>"
                            <?= ($pagina['id_categoria'] ?? null) == $categoria['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categoria['nome_categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-check mb-4 align-content-end">
                <input class="form-check-input" type="checkbox"
                    id="exibir_menu" name="exibir_menu" value="1"
                    <?= !empty($pagina['exibir_menu']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="exibir_menu">
                    Exibir no menu
                </label>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    Salvar página
                </button>
            </div>

        </form>
    </div>
</main>

<?php require __DIR__ . '/editor.php'; ?>
<?php require_once __DIR__ . '/footer.php'; ?>