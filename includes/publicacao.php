<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Envie o formulário.');
}
validarCsrf();

function buscarPublicacao(PDO $pdo): array
{
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare('SELECT * FROM paginas WHERE id = :id');
    $stmt->execute(['id' => $id ?: 0]);
    $pagina = $stmt->fetch();

    if (!$pagina) {
        http_response_code(404);
        exit('Página não encontrada.');
    }
    return $pagina;
}

function receberDados(PDO $pdo): array
{
    require_once __DIR__ . '/conteudo.php';
    $titulo = is_string($_POST['titulo'] ?? null) ? trim($_POST['titulo']) : '';
    $texto = limparHtml(is_string($_POST['texto'] ?? null) ? $_POST['texto'] : '');
    $categoria = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);

    if ($titulo === '' || mb_strlen($titulo, 'UTF-8') > 120) {
        exit('Informe um título de até 120 caracteres.');
    }
    if (textoVisivel($texto) === '') {
        exit('Escreva o conteúdo da página.');
    }

    $stmt = $pdo->prepare('SELECT id FROM categorias WHERE id = :id');
    $stmt->execute(['id' => $categoria ?: 0]);
    if (!$stmt->fetchColumn()) {
        exit('Escolha uma categoria válida.');
    }

    return [
        'titulo' => $titulo,
        'texto' => $texto,
        'id_categoria' => $categoria,
        'exibir_menu' => isset($_POST['exibir_menu']) ? 1 : 0
    ];
}

function receberImagem(?string $anterior = null): ?string
{
    $arquivo = $_FILES['imagem'] ?? null;
    if (!$arquivo || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return $anterior;
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK || $arquivo['size'] > 5242880) {
        exit('Falha no envio. Confira o limite de 5 MB e a configuração do PHP.');
    }

    $formatos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipo = $finfo->file($arquivo['tmp_name']);
    if (!isset($formatos[$tipo]) || !@getimagesize($arquivo['tmp_name'])) {
        exit('Envie uma imagem JPEG, PNG ou WebP.');
    }

    $pasta = __DIR__ . '/../public/admin/uploads/';
    if (!is_dir($pasta) && !mkdir($pasta, 0755, true)) {
        exit('Não foi possível criar a pasta uploads.');
    }

    $nome = bin2hex(random_bytes(16)) . '.' . $formatos[$tipo];
    if (!move_uploaded_file($arquivo['tmp_name'], $pasta . $nome)) {
        exit('Não foi possível salvar a imagem.');
    }
    return $nome;
}
