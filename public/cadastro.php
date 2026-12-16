<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
$titulo = 'Cadastro';
$base = '';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if (!$nome || mb_strlen($nome) > 100 || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8 || strlen($senha) > 72) {
        $erro = 'Verifique os dados. A senha deve ter entre 8 e 72 bytes.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome,email,senha) VALUES (:nome,:email,:senha)');
            $stmt->execute(['nome' => $nome, 'email' => $email, 'senha' => password_hash($senha, PASSWORD_DEFAULT)]);
            header('Location: admin/login.php');
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $erro = 'Não foi possível cadastrar este e-mail.';
            } else {
                throw $ex;
            }
        }
    }
}
require_once __DIR__ . '/../includes/header.php';
?>
<main class="container d-flex align-items-center justify-content-center py-5">
    <div class="card card-login shadow p-4">
        <h1>Criar conta</h1>
        <?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
        <form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>"><label for="nome">Nome</label><input id="nome" name="nome" class="form-control mb-3" maxlength="100" required><label for="email">E-mail</label><input id="email" name="email" type="email" class="form-control mb-3" maxlength="150" required><label for="senha">Senha</label>
            <div class="input-group mb-3"><input id="senha" name="senha" type="password" minlength="8" maxlength="72" class="form-control" autocomplete="new-password" required><button type="button" id="mostrarSenha" class="btn btn-outline-secondary" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button></div><button class="btn btn-login w-100">Cadastrar</button>
        </form><a class="mt-3" href="admin/login.php">Voltar ao login</a>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>