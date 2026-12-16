<?php
require_once __DIR__ . '/../../includes/publicacao.php';

$anterior = isset($_POST['id']) ? buscarPublicacao($pdo) : null;
$dados = receberDados($pdo);
$dados['imagem'] = receberImagem($anterior['imagem'] ?? null);
if ($anterior) {
    $dados['id'] = $anterior['id'];
    $sql = 'UPDATE paginas SET titulo=:titulo, texto=:texto, imagem=:imagem,
            id_categoria=:id_categoria, exibir_menu=:exibir_menu WHERE id=:id';
} else {
    $dados['id_usuario'] = $_SESSION['usuario_id'];
    $dados['data_pagina'] = (new DateTimeImmutable('now', new DateTimeZone('America/Recife')))->format('Y-m-d');
    $sql = 'INSERT INTO paginas (titulo,texto,imagem,id_categoria,exibir_menu,id_usuario,data_pagina)
            VALUES (:titulo,:texto,:imagem,:id_categoria,:exibir_menu,:id_usuario,:data_pagina)';
}
try {
    $pdo->prepare($sql)->execute($dados);
} catch (PDOException $erro) {
    if ($dados['imagem'] && $dados['imagem'] !== ($anterior['imagem'] ?? null)) {
        $nova = __DIR__ . '/uploads/' . $dados['imagem'];
        if (is_file($nova)) unlink($nova);
    }
    error_log($erro->getMessage());
    http_response_code(500);
    exit('Não foi possível gravar a página. Confira o banco de dados.');
}
header('Location: dashboard.php?r=' . ($anterior ? 2 : 1), true, 303);
exit;
