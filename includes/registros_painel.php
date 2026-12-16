<?php foreach (['paginas'=>$paginas,'locais'=>$locais] as $tipo=>$linhas):
    $local = $tipo === 'locais';
    foreach ($linhas as $r):
        $id = (int)$r['id'];
        $status = $local ? ($r['visivel'] ? 'Publicado' : 'Oculto') : ($r['visivel'] ? 'No menu' : 'Fora do menu');
        $descricao = $local
            ? [$r['bairro'], $r['destaque'] ? '★ Destaque' : '']
            : [$r['autor'], date('d/m/Y', strtotime($r['data']))];
?>
<article data-tipo="<?= $tipo ?>" data-status="<?= (int)$r['visivel'] ?>">
    <div><strong><?= e($r['nome']) ?></strong><small><?= e(implode(' · ',array_filter($descricao))) ?></small></div>
    <span class="categoria"><?= e($r['categoria'] ?: 'Sem categoria') ?></span>
    <span class="<?= $r['visivel'] ? 'sim' : 'nao' ?>"><?= $status ?></span>
    <div class="acoes">
        <?php if (!$local): ?><a href="../pagina.php?id=<?= $id ?>">Ver</a><?php endif; ?>
        <a href="<?= $local ? 'editar_local' : 'editar_pagina' ?>.php?id=<?= $id ?>">Editar</a>
        <form method="post" action="<?= $local ? 'excluir_local' : 'excluir_pagina' ?>.php">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">
            <button type="submit">Excluir</button>
        </form>
    </div>
</article>
<?php endforeach; endforeach; ?>
