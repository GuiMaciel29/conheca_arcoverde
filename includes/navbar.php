<?php
require_once __DIR__ . '/contexto.php';
require_once __DIR__ . '/../config/database.php';
$linksMenu = $pdo->query('SELECT id, titulo FROM paginas WHERE exibir_menu = 1 ORDER BY titulo, id')
    ->fetchAll(PDO::FETCH_ASSOC);
$idMenu = $arquivoSite === 'pagina.php' ? filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : null;
?>
<header class="portal-topo">
    <nav class="navbar navbar-expand-lg navbar-dark" aria-label="Navegação principal">
        <div class="container">
            <a class="portal-marca" href="<?= e($base) ?>index.php">
                <i class="bi bi-bank" aria-hidden="true"></i>
                <span>Conheça Arcoverde<small>Pernambuco</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuPortal" aria-controls="menuPortal" aria-expanded="false" aria-label="Menu principal">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPortal">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <a class="nav-link" href="<?= e($base) ?>index.php" <?= $homeSite ? 'aria-current="page"' : '' ?>>Início</a>
                    <a class="nav-link" href="<?= e($base) ?>historia.php" <?= $arquivoSite === 'historia.php' ? 'aria-current="page"' : '' ?>>História</a>
                    <div class="dropdown">
                        <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Cidade</button>
                        <ul class="dropdown-menu portal-lista">
                            <?php foreach (['noticias' => 'Notícias', 'eventos' => 'Eventos', 'memorias' => 'Memórias da cidade', 'personalidades' => 'Personalidades', 'tradicoes' => 'Tradições e festas'] as $slugCidade => $nomeCidade): ?>
                                <li><a class="dropdown-item" href="<?= e($base) ?>acervo.php?tipo=<?= $slugCidade ?>"><?= e($nomeCidade) ?></a></li>
                            <?php endforeach; ?>
                            <li>
                                <a class="dropdown-item"
                                    href="<?= e($base) ?>usuario/perfil.php">

                                    <i class="bi bi-person-circle"></i>
                                    Meu perfil

                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="<?= e($base) ?>usuario/favoritos.php">

                                    <i class="bi bi-heart"></i>
                                    Favoritos

                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="<?= e($base) ?>usuario/notificacoes.php">

                                    <i class="bi bi-bell"></i>
                                    Notificações

                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                    href="<?= e($base) ?>usuario/conquistas.php">

                                    <i class="bi bi-trophy"></i>
                                    Conquistas

                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <?php if ($adminSite): ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="<?= e($base) ?>admin/acervo.php">Gerenciar acervo</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <?php if ($linksMenu): ?>
                        <div class="dropdown">
                            <button class="nav-link dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false" <?= $idMenu ? 'data-atual="sim"' : '' ?>>Publicações</button>
                            <ul class="dropdown-menu portal-lista">
                                <?php foreach ($linksMenu as $link): ?>
                                    <li><a class="dropdown-item" href="<?= e($base) ?>pagina.php?id=<?= (int)$link['id'] ?>"
                                            <?= $idMenu === (int)$link['id'] ? 'aria-current="page"' : '' ?>><?= e($link['titulo']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <a class="nav-link" href="<?= e($base) ?>mapa.php" <?= $arquivoSite === 'mapa.php' ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-map"></i> Mapa
                    </a>
                    <?php if ($logadoSite): ?>
                        <div class="dropdown">
                            <button class="portal-conta dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                <span><?= e($_SESSION['usuario_nome'] ?? 'Minha conta') ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if ($adminSite && !$homeSite): ?>
                                    <li><a class="dropdown-item" href="<?= e($base) ?>admin/dashboard.php"><i class="bi bi-speedometer2"></i> Painel</a></li>
                                    <li><a class="dropdown-item" href="<?= e($base) ?>admin/locais.php"><i class="bi bi-geo-alt"></i> Gerenciar locais</a></li>
                                <?php endif; ?>
                                <li>
                                    <form method="post" action="<?= e($base) ?>admin/logout.php">
                                        <input type="hidden" name="csrf" value="<?= csrf() ?>">
                                        <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right"></i> Sair</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="portal-conta" href="<?= e($base) ?>admin/login.php"><i class="bi bi-person"></i> Entrar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>