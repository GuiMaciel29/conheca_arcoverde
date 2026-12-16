<?php
require_once __DIR__ . '/acervo.php';
require_once __DIR__ . '/conteudo.php';
$admin = isset($_SESSION['usuario_id']) && ($_SESSION['usuario_nivel'] ?? '') === 'admin';
$novidades = $novidades ?? [];
$filtro = $filtro ?? false;
?>
<?php if ($novidades || (!$filtro && $admin)): ?>
<section class="novidades" aria-labelledby="tituloNovidades">
    <div class="linha">
        <h2 id="tituloNovidades"><?= $filtro ? 'Resultados do acervo' : 'Novidades de Arcoverde' ?></h2>
        <div class="d-flex gap-3 flex-wrap">
            <a href="acervo.php?tipo=noticias">Todas as notícias →</a>
            <a href="acervo.php?tipo=eventos">Agenda →</a>
            <?php if ($admin): ?><a href="admin/acervo.php?tipo=noticias">+ Nova notícia</a><?php endif; ?>
        </div>
    </div>
    <?php if (!$novidades): ?><p>Cadastre uma notícia ou um evento e marque “Publicar no site”.</p><?php endif; ?>
    <div class="grade-inicio">
        <?php foreach ($novidades as $n): ?>
        <article>
            <div class="foto">
                <?php capaInicio($n['imagem'], $secoes[$n['tipo']][1], $n['descricao_imagem'] ?? ''); ?>
                <span><?= e($secoes[$n['tipo']][0]) ?></span>
            </div>
            <div class="corpo">
                <small>Cadastro em <?= date('d/m/Y',strtotime($n['criado_em'])) ?></small>
                <h3><?= e($n['titulo']) ?></h3>
                <?php if ($n['tipo'] === 'eventos' && $n['inicio']): ?>
                    <p><strong><?= ($n['fim'] ?: $n['inicio']) < $agoraAcervo ? 'Encerrado' : ($n['inicio'] <= $agoraAcervo ? 'Em andamento' : 'Próximo evento') ?></strong><br>
                    <?= dataAcervo($n['inicio']) ?> · <?= e($n['referencia']) ?></p>
                <?php endif; ?>
                <p><?= e(mb_strimwidth(textoVisivel($n['texto']),0,145,'…','UTF-8')) ?></p>
                <div class="rodape-card">
                    <a href="acervo.php?id=<?= (int)$n['id'] ?>">Ler mais <span class="visually-hidden"><?= e($n['titulo']) ?></span>→</a>
                    <?php if ($admin): ?><a href="admin/acervo.php?id=<?= (int)$n['id'] ?>">Editar</a><?php endif; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>