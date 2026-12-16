<?php
require __DIR__ . '/conta.php';
require __DIR__ . '/contribuicoes.php';
if (!$admin) {
    http_response_code(403);
    exit('Acesso restrito à administração.');
}
salvar(function () {
    $tipo = texto('tipo', 15);
    $id = numero('id');
    $estado = texto('estado', 15);
    conferir(in_array($estado, ['aprovada', 'recusada'], true), 'Decisão inválida.');
    // Os nomes de tabela e coluna vêm somente desta lista fixa.
    $mapa = [
        'foto' => ['imagens_usuario', 'status', ' AND autorizacao = 1'],
        'historia' => ['acervo', 'status_contribuicao', " AND tipo = 'memorias'"],
        'avaliacao' => ['usuario_locais', 'status_avaliacao', ' AND nota IS NOT NULL']
    ];
    conferir(isset($mapa[$tipo]), 'Tipo inválido.');
    [$tabela, $coluna, $extra] = $mapa[$tipo];
    $sql = "SELECT id_usuario FROM $tabela WHERE id = ? AND $coluna = 'pendente'
            $extra FOR UPDATE";
    $autor = consultar($sql, [$id])->fetchColumn();
    conferir((bool) $autor, 'Contribuição indisponível ou já analisada.');
    if ($tipo === 'historia') {
        consultar('UPDATE acervo SET status_contribuicao = ?, publicado = ? WHERE id = ?',
                  [$estado, (int) ($estado === 'aprovada'), $id]);
    } else {
        consultar("UPDATE $tabela SET $coluna = ? WHERE id = ?", [$estado, $id]);
    }
    avisar((int) $autor, "Contribuição $estado", "Confira o item $tipo #$id em Minhas contribuições.");
    return 'Decisão registrada.';
});
require __DIR__ . '/topo.php';
listarContribuicoes('moderacao');
rodape();