<?php
require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';
$titulo = 'Login';
$base = '../';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_nivel'] = $usuario['nivel'];
        if ($usuario["nivel"] === "admin") {

            header("Location: dashboard.php");
        } else {

            header("Location: ../usuario/perfil.php");
        }

        exit;
    }
    $erro = 'E-mail ou senha incorretos.';
}
require_once __DIR__ . '/../../includes/header.php';
?>
<main class="container d-flex align-items-center justify-content-center py-5">
    <div class="card card-login shadow p-4">
        <div class="text-center mb-4"><i class="bi bi-bank icone-login"></i>
            <h2>Conheça Arcoverde</h2>
            <p>Acesse sua conta</p>
        </div>
        <?php if ($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
        <form method="post"><input type="hidden" name="csrf" value="<?= csrf() ?>">
            <label for="email" class="form-label">E-mail</label><input id="email" name="email" type="email" class="form-control mb-3" autocomplete="email" required>
            <label for="senha" class="form-label">Senha</label>
            <div class="input-group mb-3"><input id="senha" name="senha" type="password" class="form-control" autocomplete="current-password" required><button type="button" id="mostrarSenha" class="btn btn-outline-secondary" aria-label="Mostrar senha"><i class="bi bi-eye"></i></button></div>
            <button class="btn btn-login w-100">Entrar</button>
        </form>
        <div class="text-center mt-3"><a href="../cadastro.php">Criar conta</a>
            <hr><a href="../index.php">Voltar ao início</a>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>