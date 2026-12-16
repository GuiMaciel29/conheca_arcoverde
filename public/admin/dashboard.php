<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

$paginas = $pdo->query("SELECT p.id, p.titulo AS nome, p.data_pagina AS data,
    p.exibir_menu AS visivel, c.nome_categoria AS categoria, u.nome AS autor
    FROM paginas p LEFT JOIN categorias c ON c.id=p.id_categoria
    LEFT JOIN usuarios u ON u.id=p.id_usuario ORDER BY p.id DESC")->fetchAll(PDO::FETCH_ASSOC);
$locais = $pdo->query("SELECT id, nome, categoria, bairro, destaque, ativo AS visivel
    FROM locais ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$mensagens = [1=>'Página criada.',2=>'Página atualizada.',3=>'Página excluída.'];
$resultado = filter_input(INPUT_GET, 'r', FILTER_VALIDATE_INT);
$titulo = 'Painel administrativo';
$base = '../';
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<main id="painel" class="container">
    <div class="topo">
        <div><small>CONHEÇA ARCOVERDE / ADMINISTRAÇÃO</small>
        <h1>Visão geral</h1>
        <p>Olá, <?= e($_SESSION['usuario_nome'] ?? 'administrador') ?>!</p></div>
        <div class="atalhos"><a href="acervo.php?tipo=noticias">Notícias e acervo</a><a href="acervo.php?tipo=eventos">Eventos</a><a href="criar_pagina.php">+ Nova página</a>
        <a href="criar_local.php">+ Novo local</a></div>
    </div>
    <?php if (isset($mensagens[$resultado])): ?>
        <p role="status" class="alert alert-success"><?= e($mensagens[$resultado]) ?></p>
    <?php endif; ?>
    <div id="resumo">
        <?php foreach ([
            ['paginas','','Páginas','file-earmark-text',count($paginas)],
            ['paginas','1','No menu','list-ul',array_sum(array_column($paginas,'visivel'))],
            ['locais','','Locais','geo-alt',count($locais)],
            ['locais','1','No mapa','map',array_sum(array_column($locais,'visivel'))]
        ] as [$tipo,$filtro,$nome,$icone,$total]): ?>
            <button data-aba="<?= $tipo ?>" data-filtro="<?= $filtro ?>">
                <span><?= $nome ?></span><b><?= $total ?></b><i class="bi bi-<?= $icone ?>"></i>
            </button>
        <?php endforeach; ?>
    </div>
    <section class="quadro">
        <div class="abas">
            <button data-aba="paginas">Páginas</button><button data-aba="locais">Locais</button>
            <a href="../mapa.php">Ver mapa ↗</a>
        </div>
        <div class="filtros">
            <input id="busca" type="search" aria-label="Pesquisar">
            <select id="categoriaPainel" aria-label="Categoria"></select>
            <select id="estado" aria-label="Visibilidade"></select>
            <button id="limpar">Limpar</button>
        </div>
        <div id="registros"><?php require __DIR__ . '/../../includes/registros_painel.php'; ?></div>
        <p id="vazio" class="vazio" hidden>Nenhum registro encontrado.</p>
        <div class="navega"><span id="contagem" aria-live="polite"></span>
            <button id="anterior">Anterior</button><button id="proxima">Próxima</button>
        </div>
    </section>
    <a class="gerenciar" href="locais.php">Gerenciar locais →</a>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>