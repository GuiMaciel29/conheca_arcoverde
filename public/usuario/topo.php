<?php
require_once __DIR__ . '/conta.php';
$menu = [
    'perfil.php' => 'Meu perfil',
    'editar_perfil.php' => 'Editar perfil',
    'favoritos.php' => 'Favoritos',
    'eventos.php' => 'Eventos',
    'roteiros.php' => 'Roteiros',
    'visitas.php' => 'Visitas',
    'avaliacoes.php' => 'Avaliações',
    'fotografias.php' => 'Fotografias',
    'historias.php' => 'Histórias',
    'historico.php' => 'Minhas contribuições',
    'notificacoes.php' => 'Notificações',
    'conquistas.php' => 'Conquistas',
    'mural.php' => 'Mural da comunidade'
];
if ($admin) {
    $menu['moderacao.php'] = 'Moderação';
}
$titulo = $menu[$paginaAtual] ?? 'Minha conta';
$naoLidas = consultar(
    'SELECT COUNT(*) FROM notificacoes WHERE id_usuario = ? AND lida = 0',
    [$idUsuario]
)->fetchColumn();
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<main class="container conta py-4" id="conteudo-principal">
    <div class="capa-conta">
        <?php if ($usuario['foto_capa']): ?>
            <img src="imagem.php?tipo=capa" alt="">
        <?php endif; ?>
    </div>
    <header class="identidade">
        <?php if ($usuario['foto_perfil']): ?>
            <img class="avatar" src="imagem.php?tipo=perfil" alt="Foto de perfil">
        <?php else: ?>
            <i class="bi bi-person-fill avatar" aria-hidden="true"></i>
        <?php endif; ?>
        <div>
            <h1><?= e($nome) ?></h1>
            <small>Membro desde <?= date('d/m/Y', strtotime($usuario['cadastro'])) ?></small>
        </div>
        <a class="btn btn-warning" href="notificacoes.php">
            <i class="bi bi-bell"></i> <?= (int) $naoLidas ?> não lidas
        </a>
    </header>
    <div class="grade-conta">
        <nav aria-label="Minha conta">
            <?php foreach ($menu as $arquivo => $rotulo): ?>
                <a href="<?= e($arquivo) ?>"
                   <?= $arquivo === $paginaAtual ? 'aria-current="page"' : '' ?>>
                    <?= e($rotulo) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <section>
            <h2><?= e($titulo) ?></h2>
            <?php if (isset($_SESSION['retorno'])): ?>
                <p role="status" class="alert alert-info"><?= e($_SESSION['retorno']) ?></p>
                <?php unset($_SESSION['retorno']); ?>
            <?php endif; ?>