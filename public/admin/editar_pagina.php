<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
$base = '../';
require_once __DIR__ . '/../../includes/conteudo.php';
$titulo = 'Editar página';
$stmt = $pdo->prepare('SELECT * FROM paginas WHERE id = ?');
$stmt->execute([filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0]);
$pagina = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pagina) {
    http_response_code(404);
    exit('Página não encontrada.');
}
$pagina['texto'] = limparHtml($pagina['texto']);
$categorias = $pdo->query('SELECT id, nome_categoria FROM categorias
    WHERE nome_categoria IS NOT NULL ORDER BY nome_categoria')->fetchAll(PDO::FETCH_ASSOC);
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jodit@4.20.1/es2018/jodit.min.css">
<main class="container py-5">
  
    <div class="card p-4">
        <h1>Editar página</h1>

        <form action="salvar_pagina.php" method="post"
            enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">
            <input type="hidden" name="id" value="<?= (int)$pagina['id'] ?>">

            <div class="mb-3">
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control"
                    id="titulo" value="<?= e($pagina['titulo']) ?>" name="titulo" maxlength="120" required>
            </div>

            <div class="mb-3">
                <label for="texto" class="form-label">Texto</label>
                <textarea class="form-control" id="texto" name="texto"
                    rows="8" required><?= e($pagina['texto']) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="imagem" class="form-label">Imagem (opcional)</label>
                <input type="file" class="form-control" id="imagem"
                    name="imagem" accept="image/jpeg,image/png,image/webp">
            </div>
            <p>Deixe a imagem em branco para manter a atual.</p>

            <div class="mb-3">
                <label for="categoria_id" class="form-label">Categoria</label>

                <select class="form-select" id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>

                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria['id'] ?>"
                        <?= (int)$pagina['id_categoria'] === (int)$categoria['id'] ? 'selected' : '' ?>
                        
                        >
                            <?= htmlspecialchars($categoria['nome_categoria'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-check mb-4 align-content-end">
                <input class="form-check-input" type="checkbox"
                    id="exibir_menu" name="exibir_menu" value="1"
                    <?= !empty($pagina['exibir_menu']) ? 'checked' : '' ?>
                    
                    >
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

<script src="https://cdn.jsdelivr.net/npm/jodit@4.20.1/es2018/jodit.fat.min.js"></script>
<script>
    function iniciarEditorDeTexto(seletor = '#texto') {
        const campo = document.querySelector(seletor);

        if (!campo) return;

        return Jodit.make(campo, {
            height: 320,
            placeholder: 'Escreva o conteúdo da página...',
            buttons: [
                'undo', 'redo', '|',
                'paragraph', 'bold', 'italic', 'underline', '|',
                'ul', 'ol', 'align', '|',
                'link', 'image', 'table', '|',
                'source', 'fullsize'
            ]
        });
    }

    const editor = iniciarEditorDeTexto();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>