<?php

require_once __DIR__ . '/../../includes/locais.php';

exigirPost();

$local = obterLocal(
    $pdo,
    $_POST['id'] ?? null
);

gravarLocal($pdo, $local);