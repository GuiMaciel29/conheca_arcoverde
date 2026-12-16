<?php
require_once __DIR__ . '/conta.php';
// Os três tipos usam os mesmos nomes de coluna no resultado.
function contribuicoes(string $modo): array
{
    global $idUsuario, $admin;
    $filtro = match ($modo) {
        'historico' => 'autor = ?',
        'moderacao' => $admin ? "situacao = 'pendente'" : '1 = 0',
        'mural' => "situacao = 'aprovada' AND visivel = 1",
        default => '1 = 0'
    };
    $sql = "SELECT * FROM (
        SELECT 'foto' AS tipo, id, id_usuario AS autor, titulo AS assunto,
               descricao AS corpo, status AS situacao, data_envio AS data_item,
               autorizacao AS visivel, credito, NULL AS estrelas
        FROM imagens_usuario
        UNION ALL
        SELECT 'historia', id, id_usuario, titulo, texto, status_contribuicao,
               criado_em, publicado, NULL, NULL
        FROM acervo WHERE tipo = 'memorias' AND id_usuario IS NOT NULL
        AND status_contribuicao IS NOT NULL
        UNION ALL
        SELECT 'avaliacao', ul.id, ul.id_usuario, l.nome, ul.comentario,
               ul.status_avaliacao, ul.data_avaliacao, l.ativo, NULL, ul.nota
        FROM usuario_locais ul JOIN locais l ON l.id = ul.id_local
        WHERE ul.nota IS NOT NULL
    ) AS itens WHERE $filtro ORDER BY data_item DESC";
    return consultar($sql, $modo === 'historico' ? [$idUsuario] : [])->fetchAll();
}
function listarContribuicoes(string $modo): void
{
    $itens = contribuicoes($modo);
    if (!$itens) {
        echo '<p>Nenhuma contribuição nesta seção.</p>';
    }
    foreach ($itens as $item):
        $tipo = $item['tipo'];
        $id = (int) $item['id'];
        $rotulos = ['foto' => 'Fotografia', 'historia' => 'História', 'avaliacao' => 'Avaliação'];
        ?>
        <article>
            <small>
                <?= $rotulos[$tipo] ?> #<?= $id ?> • <?= e($item['situacao']) ?>
                • <?= date('d/m/Y', strtotime($item['data_item'])) ?>
            </small>
            <h3><?= e($item['assunto']) ?></h3>
            <?php if ($tipo === 'foto'): ?>
                <img src="imagem.php?tipo=galeria&amp;id=<?= $id ?>" loading="lazy"
                     alt="<?= e($item['assunto']) ?>">
                <p>Foto de <?= e($item['credito']) ?></p>
            <?php elseif ($tipo === 'avaliacao'): ?>
                <?php $nota = (int) $item['estrelas']; ?>
                <p class="fs-4 text-warning" aria-label="<?= $nota ?> de 5 estrelas">
                    <?= str_repeat('★', $nota) . str_repeat('☆', 5 - $nota) ?>
                </p>
            <?php endif; ?>
            <?php
            $corpo = (string) $item['corpo'];
            if ($tipo === 'historia') {
                $corpo = html_entity_decode(strip_tags($corpo), ENT_QUOTES, 'UTF-8');
            }
            ?>
            <p><?= nl2br(e($corpo)) ?></p>
            <?php if ($modo === 'moderacao'): ?>
                <form method="post">
                    <?php token(); ?>
                    <input type="hidden" name="tipo" value="<?= e($tipo) ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button class="btn btn-success" name="estado" value="aprovada">Aprovar</button>
                    <button class="btn btn-outline-danger" name="estado" value="recusada">Recusar</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach;
}