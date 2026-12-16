<?php
require __DIR__ . '/../../includes/locais.php';
$titulo = 'Locais do mapa';
$sql = "SELECT id, nome, categoria, ativo, destaque
        FROM locais
        ORDER BY destaque DESC, nome ASC";
$lista = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
$msg = [
    1 => 'Local cadastrado.',
    2 => 'Local atualizado.',
    3 => 'Local excluído.'
];
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>
<main class="container py-4">
    <a href="dashboard.php">
        <i class="bi bi-arrow-left"></i>
        Painel
    </a>
    <h1 class="my-3">
        <i class="bi bi-geo-alt-fill"></i>
        Locais do mapa
    </h1>
    <?php if (isset($msg[(int) ($_GET['r'] ?? 0)])): ?>
        <div class="alert alert-success">
            <?= $msg[(int) $_GET['r']] ?>
        </div>
    <?php endif; ?>
    <a class="btn btn-success"
        href="criar_local.php">
        <i class="bi bi-plus-circle"></i>
        Novo local
    </a>
    <a class="btn btn-outline-success"
        href="../mapa.php">
        <i class="bi bi-map"></i>
        Ver mapa
    </a>
    <div class="table-responsive mt-3">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Destaque</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lista as $item): ?>
                    <tr>
                        <td>
                            <?= $item['id'] ?>
                        </td>
                        <td>
                            <?= e($item['nome']) ?>
                        </td>
                        <td>
                            <?= e($item['categoria']) ?>
                        </td>
                        <td>
                            <?php if ($item['destaque']): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php else: ?>
                                <i class="bi bi-star"></i>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($item['ativo']): ?>
                                <span class="badge bg-success">
                                    Ativo
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary">
                                    Inativo
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn btn-warning btn-sm"
                                href="editar_local.php?id=<?= $item['id'] ?>">
                                <i class="bi bi-pencil-square"></i>
                                Editar
                            </a>
                            <form class="d-inline"
                                action="excluir_local.php"
                                method="post"
                                onsubmit="return confirm('Deseja excluir este local?')">
                                <input type="hidden"
                                    name="id"
                                    value="<?= $item['id'] ?>">
                                <input type="hidden"
                                    name="csrf"
                                    value="<?= csrf() ?>">
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$lista): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Nenhum local cadastrado.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<?php
require __DIR__ . '/../../includes/footer.php';
?>