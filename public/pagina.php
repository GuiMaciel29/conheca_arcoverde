<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/conteudo.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM paginas WHERE id = :id');
$stmt->execute(['id' => $id ?: 0]);
$pagina = $stmt->fetch();
if (!$pagina) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$titulo = $pagina['titulo'];
$base = '';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-5">
    <h1><?= e($titulo) ?></h1>
    <p><?= date('d/m/Y', strtotime($pagina['data_pagina'])) ?></p>
    <?php if (!empty($pagina['imagem'])): ?>
        <img class="img-fluid mb-3" alt="<?= e($titulo) ?>"
             src="admin/uploads/<?= rawurlencode($pagina['imagem']) ?>">
    <?php endif; ?>
    <article class="texto-formatado"><?= limparHtml($pagina['texto']) ?></article>
    <a class="btn btn-outline-secondary mt-4" href="index.php">Voltar ao início</a>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>