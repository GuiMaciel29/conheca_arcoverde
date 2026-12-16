<?php

require_once __DIR__ . '/../../includes/locais.php';

$local = obterLocal(
    $pdo,
    $_GET['id'] ?? null
);

require __DIR__ . '/../../includes/form_local.php';