<?php

require_once __DIR__ . "/conta.php";
require __DIR__ . "/fotos.php";

$arquivo = match ($_GET["tipo"] ?? "") {

    "perfil" => $usuario["foto_perfil"],

    "capa" => $usuario["foto_capa"],

    "galeria" => consultar(
        "SELECT imagem FROM imagens_usuario
        WHERE id = ? AND (
            id_usuario = ?
            OR ? = 1
            OR (status = 'aprovada' AND autorizacao = 1)
        )",
        [
            (int) ($_GET["id"] ?? 0),
            $idUsuario,
            (int) $admin
        ]
    )->fetchColumn(),

    default => null
};

if (!$arquivo || !preg_match('/^[a-f0-9]{32}\.jpg$/D', $arquivo)
    || !is_file($pastaFotos . "/" . $arquivo)) {

    http_response_code(404);
    exit;
}

header("Content-Type: image/jpeg");
header("Cache-Control: private, no-store");
header("X-Content-Type-Options: nosniff");

readfile($pastaFotos . "/" . $arquivo);