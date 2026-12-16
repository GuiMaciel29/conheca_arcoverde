<?php
define("AREA_CONTA", "true");

require_once __DIR__ . '/../../includes/session.php';
require_once __DIR__ . '/../../config/database.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$base = '';
$idUsuario = (int) $_SESSION['usuario_id'];
$paginaAtual = basename($_SERVER['SCRIPT_NAME']);
$arquivosNovos = [];

// Executa consultas preparadas com parâmetros posicionais.

function consultar(string $sql, array $dados = []): PDOStatement
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt -> execute($dados);
    return $stmt;
}

$usuario = consultar(
    'SELECT p.*, u.nome, u.email, u.nivel, u.criado_em AS cadastro
     FROM usuarios u LEFT JOIN perfil_usuario p ON p.id_usuario = u.id
     WHERE u.id = ?',
    [$idUsuario]
)->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    session_unset();
    header('Location: ../login.php');
    exit;
}

$admin = $usuario['nivel'] === 'admin';
$nome = $usuario['nome_exibicao'] ?: $usuario['nome'];

function conferir(bool $ok, string $mensagem): void {
    if ($ok) {
        throw new DomainException($mensagem);
    }
}

function texto(string $campo, int $max, bool $obrigatorio = true): string
{
    $valor = $_POST[$campo] ?? '';
    conferir(is_string($valor), 'Campo inválido.');
    $valor = trim($valor);
    $n = preg_match_all('/./us', $valor);
    conferir($n !== false && $n <= $max, "Limite de $max caracteres em $campo.");
    conferir(!$obrigatorio || $valor !== '', "Preencha o campo $campo.");
    return $valor;
}

function numero(string $campo): int {
    $n = filter_var($_POST[$campo] ?? '', FILTER_VALIDATE_INT);
    conferir($n !== false && $n > 0, "Confira o campo $campo");
    return $n;
}

// Cada página define a ação que será executada ao enviar o formulário.

function salvar(callable $acao): void {
    global $pdo, $paginaAtual, $arquivosNovos;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    validarCsrf();
    try {
        $pdo->beginTransaction();
        $_SESSION['retorno'] = $acao();
        $pdo->commit();
    } catch (Throwable $erro) {
        if ($pdo->inTransaction()){
            $pdo->rollBack();
        }
        foreach ($arquivosNovos as $arquivo) {
            if (is_file($arquivo)) {
                unlink($arquivo);
            }
        }
        if ($erro instanceof DomainException) {
            $_SESSION['retorno'] = $erro->getMessage();
        } else {
            error_log($erro->getMessage());
            $_SESSION['retorno'] = 'Erro ao salvar. Confira o registro de erros do PHP.';
        }
    }
    header("Location: $paginaAtual", true, 303);
    exit;
}

function token(): void
{
    echo '<input type="hidden" name="csrf" value="' . csrf() . '">';
}
function avisar(int $destino, string $titulo, string $mensagem): void
{
    consultar('INSERT INTO notificacoes (id_usuario, titulo, mensagem)
               VALUES (?, ?, ?)', [$destino, $titulo, $mensagem]);
}
function locaisAtivos(): array
{
    return consultar('SELECT id, nome FROM locais WHERE ativo = 1 ORDER BY nome')
        ->fetchAll(PDO::FETCH_KEY_PAIR);
}
function selecionarLocal(array $locais, string $campo = 'local'): void
{
    echo '<select name="' . e($campo) . '" aria-label="Local" required>';
    echo '<option value="">Escolha um local</option>';
    foreach ($locais as $id => $local) {
        echo '<option value="' . (int) $id . '">' . e($local) . '</option>';
    }
    echo '</select>';
}
function rodape(): void
{
    global $base, $pdo, $arquivoSite;
    echo '</section></div></main>';
    require __DIR__ . '/../../includes/footer.php';
}