<?php
require_once __DIR__ . '/../includes/conteudo.php';
require __DIR__.'/../includes/acervo.php';
$base = '';
$gestor = isset($_SESSION['usuario_id']) && ($_SESSION['usuario_nivel'] ?? '') === 'admin';
$itens = [];
$item = [];
$detalhe = isset($_GET['id']);
$agenda = $tipoAcervo === 'eventos';
$passado = $agenda && ($_GET['arquivo'] ?? '') === '1';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
if ($detalhe) {
    $stmt = $pdo->prepare('SELECT * FROM acervo WHERE publicado=1 AND id=?');
    $stmt->execute([filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT) ?: 0]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) { http_response_code(404); exit('Publicação indisponível.'); }
    $tipoAcervo = $item['tipo'];
    $agenda = $tipoAcervo === 'eventos';
    $passado = $agenda && ($item['fim'] ?: $item['inicio']) < $agoraAcervo;
    $titulo = $item['titulo'];
} else {
    $titulo = $secoes[$tipoAcervo][0];
    $sql = 'SELECT * FROM acervo WHERE publicado=1 AND tipo=?';
    $params = [$tipoAcervo];
    if ($agenda) {
        $sql .= ' AND COALESCE(fim,inicio) '.($passado ? '<' : '>=').' ?';
        $params[] = $agoraAcervo;
    }
    if ($q !== '') {
        $sql .= " AND (titulo LIKE ? ESCAPE '!' OR referencia LIKE ? ESCAPE '!' OR texto LIKE ? ESCAPE '!')";
        $padrao = '%'.strtr($q,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        $params = array_merge($params,[$padrao,$padrao,$padrao]);
    }
    $sql .= $agenda ? ($passado ? ' ORDER BY inicio DESC' : ' ORDER BY inicio ASC') :
        ($tipoAcervo === 'personalidades' ? ' ORDER BY titulo' : ' ORDER BY id DESC');
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
require __DIR__.'/../includes/header.php';
require __DIR__.'/../includes/navbar.php';
?>
<main id="conteudo-principal" class="container acervo py-4">
    <nav class="ac-abas" aria-label="Acervo da cidade">
    <?php foreach ($secoes as $chave=>$secao): ?>
        <a href="acervo.php?tipo=<?= $chave ?>" <?= $chave===$tipoAcervo?'aria-current="page"':'' ?>><i class="bi bi-<?= $secao[1] ?>"></i> <?= e($secao[0]) ?></a>
    <?php endforeach; ?>
    </nav>
    <?php if ($detalhe): ?>
    <article class="ac-leitura">
        <a href="acervo.php?tipo=<?= $tipoAcervo ?><?= $passado?'&amp;arquivo=1':'' ?>">← <?= e($secoes[$tipoAcervo][0]) ?></a>
        <h1><?= e($titulo) ?></h1>
        <?php if ($agenda): ?><p><strong><?= $passado?'Evento encerrado · ':'' ?><?= dataAcervo($item['inicio']) ?> até <?= dataAcervo($item['fim'] ?: $item['inicio']) ?></strong> (horário de Pernambuco)</p><?php endif; ?>
        <p><?= e($item['referencia']) ?></p>
        <?php fotoAcervo($item,''); ?>
        <div class="texto-formatado"><?= conteudoEditor($item['texto']) ?></div>
        <?php if ($item['fonte']): ?><p><strong>Fonte e créditos</strong> · <?= e($item['fonte']) ?></p><?php endif; ?>
        <?php if ($gestor): ?><a class="btn btn-success" href="admin/acervo.php?id=<?= (int)$item['id'] ?>">Editar publicação</a><?php endif; ?>
    </article>
    <?php else: ?>
    <div class="ac-intro">
        <h1><?= e($titulo) ?></h1>
        <p><?= e($secoes[$tipoAcervo][3]) ?></p>
        <?php if ($gestor): ?><a class="btn btn-light" href="admin/acervo.php?tipo=<?= $tipoAcervo ?>">Gerenciar esta seção</a><?php endif; ?>
    </div>
    <form class="d-flex flex-wrap align-items-end gap-2 my-4" method="get">
        <input type="hidden" name="tipo" value="<?= $tipoAcervo ?>">
        <label class="flex-grow-1">Buscar nesta seção<input class="form-control" type="search" name="q" value="<?= e($q) ?>"></label>
        <?php if ($agenda): ?>
        <label>Período<select class="form-select" name="arquivo"><option value="0">Em andamento e próximos</option><option value="1" <?= $passado?'selected':'' ?>>Encerrados</option></select></label>
        <?php endif; ?>
        <button class="btn btn-success">Buscar</button>
        <a class="btn btn-outline-success" href="acervo.php?tipo=<?= $tipoAcervo ?>">Limpar</a>
    </form>
    <?php if (!$itens): ?><p><?= $q!==''?'Nenhum resultado para essa busca.':'Ainda não há publicações nesta seleção.' ?></p><?php endif; ?>
    <div class="ac-grade">
    <?php foreach ($itens as $r): ?>
        <article>
            <?php fotoAcervo($r,''); ?>
            <div class="p-3">
                <?php if ($agenda): ?><strong><?= dataAcervo($r['inicio']) ?> · <?= $passado?'Encerrado':($r['inicio'] <= $agoraAcervo?'Em andamento':'Próximo') ?></strong><?php endif; ?>
                <h2><a href="acervo.php?id=<?= (int)$r['id'] ?>"><?= e($r['titulo']) ?></a></h2>
                <p><?= e($r['referencia']) ?></p>
                <p><?= e(mb_strimwidth(textoVisivel($r['texto']),0,150,'…','UTF-8')) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>