<?php

require_once __DIR__ . '/../../includes/locais.php';

exigirPost();

$local = obterLocal(
    $pdo,
    $_POST['id'] ?? null
);

$sql = "DELETE FROM locais WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $local['id']
]);

voltarLista(3);