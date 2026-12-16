<?php
require_once __DIR__ . '/../../includes/publicacao.php';
$pagina = buscarPublicacao($pdo);
$pdo->prepare('DELETE FROM paginas WHERE id = ?')->execute([$pagina['id']]);
header('Location: dashboard.php?r=3', true, 303);
exit;
