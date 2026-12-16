<?php

require __DIR__ . '/contexto.php';

if (defined("AREA_CONTA")) {
    $base = "../";
}

?>

<!doctype html>
<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#06482f">

    <title><?= e($titulo ?? 'Início') ?> | Conheça Arcoverde</title>

    <!-- Bootstrap -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Yesteryear&display=swap">

    <?php

    // Estilos globais

    $estilosSite = [
        "style",
        "portal",
        "acessibilidade",
        "texto"
    ];

    // Página inicial

    if ($homeSite) {
        $estilosSite[] = "inicio";
    }

    // Acervo

    if ($arquivoSite === "acervo.php") {
        $estilosSite[] = "acervo";
    }

    // Painel administrativo

    if ($arquivoSite === "dashboard.php") {
        $estilosSite[] = "dashboard";
    }

    // Mapa turístico

    if (isset($paginaMapa)) {
        $estilosSite[] = "mapa";
    }

    // Área do usuário

    if (defined("AREA_CONTA")) {
        $estilosSite[] = "perfil";
    }

    ?>

    <!-- Leaflet -->

    <?php if (isset($paginaMapa) || isset($mapaAdmin)): ?>

        <link rel="stylesheet"
              href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <?php endif; ?>

    <!-- Arquivos CSS -->

    <?php foreach ($estilosSite as $folha): ?>

        <?php

        $caminhoCSS = __DIR__ . "/../public/assets/css/" . $folha . ".css";

        $versao = file_exists($caminhoCSS)
            ? filemtime($caminhoCSS)
            : 1;

        ?>

        <link rel="stylesheet"
              href="<?= e($base) ?>assets/css/<?= e($folha) ?>.css?v=<?= $versao ?>">

    <?php endforeach; ?>

    <!-- JavaScript de acessibilidade -->

    <script src="<?= e($base) ?>assets/js/acessibilidade.js" defer></script>

</head>

<body id="topo-site">