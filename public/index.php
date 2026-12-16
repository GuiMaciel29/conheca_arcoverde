<?php
require_once __DIR__ . '/../includes/conteudo.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';

$titulo = 'Início';
$base = '';
$admin = isset($_SESSION['usuario_id']) && ($_SESSION['usuario_nivel'] ?? '') === 'admin';
require_once __DIR__ . '/../includes/acervo.php';
$categoriasMapa = require __DIR__ . '/../includes/categorias_mapa.php';
$categorias = [];
foreach ($categoriasMapa as $nome => $estilo) $categorias[$nome] = $estilo[1];
$busca = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$tipo = $_GET['tipo'] ?? '';
if (!is_string($tipo) || !isset($categorias[$tipo])) $tipo = '';
$filtro = $busca !== '' || $tipo !== '';
$termo = '%' . strtr($busca, ['!'=>'!!', '%'=>'!%', '_'=>'!_']) . '%';

// As consultas usam parâmetros posicionais para funcionar com PDO nativo.
$sql = 'SELECT id, nome, categoria, descricao, imagem, bairro, endereco, latitude, longitude, destaque
        FROM locais WHERE ativo = 1';
$params = [];
if ($tipo !== '') {
    $sql .= ' AND categoria = ?';
    $params[] = $tipo;
}
if ($busca !== '') {
    $sql .= " AND (nome LIKE ? ESCAPE '!' OR bairro LIKE ? ESCAPE '!' OR endereco LIKE ? ESCAPE '!'
                   OR categoria LIKE ? ESCAPE '!' OR descricao LIKE ? ESCAPE '!')";
    $params = array_merge($params, array_fill(0, 5, $termo));
}
$sql .= ' ORDER BY destaque DESC, nome, id';
if (!$filtro) $sql .= ' LIMIT 6';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$locais = $stmt->fetchAll(PDO::FETCH_ASSOC);

$paginas = [];
if ($tipo === '') {
    $sql = 'SELECT p.id, p.titulo, p.imagem, p.data_pagina, c.nome_categoria
            FROM paginas p LEFT JOIN categorias c ON c.id = p.id_categoria
            WHERE p.exibir_menu = 1';
    if ($busca !== '') $sql .= " AND (p.titulo LIKE ? ESCAPE '!' OR c.nome_categoria LIKE ? ESCAPE '!')";
    $sql .= ' ORDER BY p.data_pagina DESC, p.id DESC';
    if (!$filtro) $sql .= ' LIMIT 3';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($busca === '' ? [] : [$termo, $termo]);
    $paginas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$novidades = [];
if ($tipo === '') {
    $sql = 'SELECT id, tipo, titulo, texto, imagem, descricao_imagem, referencia, inicio, fim, criado_em
            FROM acervo WHERE publicado = 1';
    if ($busca !== '') {
        $sql .= " AND (titulo LIKE ? ESCAPE '!' OR texto LIKE ? ESCAPE '!' OR referencia LIKE ? ESCAPE '!')";
    }
    $sql .= ' ORDER BY criado_em DESC, id DESC';
    if (!$filtro) $sql .= ' LIMIT 6';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($busca === '' ? [] : [$termo,$termo,$termo]);
    $novidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Não repete a foto da cidade nos cartões sem imagem.
function capaInicio($arquivo, $icone, $alt = '') {
    $nome = basename((string)$arquivo);
    if ($nome && is_file(__DIR__ . '/admin/uploads/' . $nome)) {
        echo '<img src="admin/uploads/' . rawurlencode($nome) . '" alt="'.e($alt).'" loading="lazy">';
    } else {
        echo '<i aria-hidden="true" class="bi bi-' . e($icone) . '"></i>';
    }
}
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main id="inicio">
    <?php if ($admin): ?>
    <nav class="gestao" aria-label="Administração da página inicial">
        <div class="container">
            <strong><i class="bi bi-shield-check"></i> <?= e($_SESSION['usuario_nome'] ?? 'Administrador') ?></strong>
            <a href="admin/dashboard.php">Painel</a>
            <a href="admin/criar_pagina.php">+ Nova página</a>
            <a href="admin/criar_local.php">+ Novo local</a>
            <a href="admin/acervo.php?tipo=noticias">Notícias e acervo</a>
            <a href="admin/locais.php">Gerenciar locais</a>
        </div>
    </nav>
    <?php endif; ?>

    <section class="abertura">
        <div class="container">
            <span class="chamada">PORTAL DO SERTÃO &nbsp; / &nbsp; PERNAMBUCO</span>
            <h1>Conheça Arcoverde</h1>
            <p>Conheça a história da cidade e escolha sua próxima parada.</p>
            <form role="search" action="index.php#explorar" method="get">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input name="q" type="search" value="<?= e($busca) ?>" maxlength="120"
                       placeholder="Busque um lugar, bairro ou história" aria-label="Buscar em toda a cidade">
                <button>Buscar</button>
            </form>
            <div class="links">
                <a href="mapa.php"><i class="bi bi-map"></i> Explorar o mapa</a>
                <a href="historia.php"><i class="bi bi-book"></i> História da cidade</a>
            </div>
        </div>
    </section>

    <div class="container" id="explorar">
        <nav class="categorias" aria-label="Filtrar locais por categoria">
            <a href="index.php?<?= e(http_build_query(['q'=>$busca])) ?>#explorar"
               <?= !$tipo ? 'aria-current="true"' : '' ?>>Tudo</a>
            <?php foreach ($categorias as $nome=>$icone): ?>
                <a href="index.php?<?= e(http_build_query(['tipo'=>$nome,'q'=>$busca])) ?>#explorar"
                   <?= $tipo === $nome ? 'aria-current="true"' : '' ?>>
                    <i class="bi bi-<?= e($icone) ?>"></i> <?= e($nome) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if ($filtro): ?>
            <div class="linha">
                <p><?= count($locais)+count($paginas)+count($novidades) ?> resultado(s)
                    <?= $busca !== '' ? 'para “'.e($busca).'”' : '' ?>
                    <?= $tipo !== '' ? 'em '.e($tipo) : '' ?></p>
                <a href="index.php#explorar">Limpar filtros</a>
            </div>
        <?php endif; ?>

        <?php require __DIR__ . '/../includes/novidades.php'; ?>
        <?php if ($locais || !$filtro): ?>
        <section>
            <div class="linha">
                <h2><?= e($tipo ?: ($busca !== '' ? 'Locais encontrados' : 'Lugares para conhecer')) ?></h2>
                <a href="mapa.php?tipo=<?= rawurlencode($tipo) ?>">Ver no mapa →</a>
            </div>
            <div class="grade-inicio">
                <?php foreach ($locais as $l): ?>
                <article>
                    <div class="foto">
                        <?php capaInicio($l['imagem'], $categorias[$l['categoria']] ?? 'geo-alt'); ?>
                        <?php if ($l['destaque']): ?><span>★ Destaque</span><?php endif; ?>
                    </div>
                    <div class="corpo">
                        <small><?= e($l['categoria']) ?></small>
                        <h3><?= e($l['nome']) ?></h3>
                        <?php if ($l['bairro'] || $l['endereco']): ?>
                        <p><i class="bi bi-geo-alt"></i> <?= e(implode(' · ',array_filter([$l['endereco'],$l['bairro']]))) ?></p>
                        <?php endif; ?>
                        <?php if ($l['descricao']): ?>
                        <details><summary>Sobre o local</summary><div class="texto-formatado"><?= conteudoEditor($l['descricao']) ?></div></details>
                        <?php endif; ?>
                        <div class="rodape-card">
                            <a target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=<?= (float)$l['latitude'] ?>&amp;mlon=<?= (float)$l['longitude'] ?>#map=18/<?= (float)$l['latitude'] ?>/<?= (float)$l['longitude'] ?>">Ver localização ↗</a>
                            <?php if ($admin): ?><a href="admin/editar_local.php?id=<?= (int)$l['id'] ?>">Editar</a><?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php if (!$locais): ?>
                <p><?= $admin ? 'Cadastre um local e marque “Exibir no mapa” para publicá-lo aqui.' : 'Ainda não há locais publicados.' ?></p>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ($paginas || (!$filtro && $admin)): ?>
        <section>
            <div class="linha"><h2><?= $busca !== '' ? 'Publicações encontradas' : 'Últimas publicações' ?></h2></div>
            <?php if (!$paginas): ?><p>Marque “Exibir no menu” ao cadastrar uma página para que ela apareça aqui.</p><?php endif; ?>
            <div class="grade-inicio">
                <?php foreach ($paginas as $p): ?>
                <article>
                    <div class="foto"><?php capaInicio($p['imagem'], 'journal-text'); ?></div>
                    <div class="corpo">
                        <small><?= e($p['nome_categoria'] ?: 'Arcoverde') ?> · <?= date('d/m/Y', strtotime($p['data_pagina'])) ?></small>
                        <h3><?= e($p['titulo']) ?></h3>
                        <div class="rodape-card">
                            <a href="pagina.php?id=<?= (int)$p['id'] ?>">Ler publicação →</a>
                            <?php if ($admin): ?><a href="admin/editar_pagina.php?id=<?= (int)$p['id'] ?>">Editar</a><?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
        <?php if ($filtro && !$locais && !$paginas && !$novidades): ?>
            <p>Nenhum resultado. Tente outro nome ou remova o filtro de categoria.</p>
        <?php endif; ?>
        <aside class="memoria">
            <div><small>MEMÓRIA DA CIDADE</small><h2>De Rio Branco a Arcoverde</h2></div>
            <a href="historia.php">Conhecer a história →</a>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>