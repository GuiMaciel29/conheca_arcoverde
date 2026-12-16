<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/conteudo.php';
$base = '../';
$categoriasMapa = array_keys(require __DIR__ . '/categorias_mapa.php');
$campos = [
    'nome' => ['Nome', 150], 'endereco' => ['Endereço', 255],
    'bairro' => ['Bairro', 100], 'telefone' => ['Telefone', 20],
    'whatsapp' => ['WhatsApp com DDD', 20], 'instagram' => ['Instagram (@perfil)', 150],
    'horario' => ['Horário de funcionamento', 5000], 'descricao' => ['Descrição', 10000]
];

function exigirPost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }
    validarCsrf();
}

function obterLocal(PDO $pdo, $id) {
    if (!filter_var($id, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]])) {
        http_response_code(400);
        exit('ID inválido.');
    }
    $stmt = $pdo->prepare('SELECT * FROM locais WHERE id = ?');
    $stmt->execute([$id]);
    $local = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$local) {
        http_response_code(404);
        exit('Local não encontrado.');
    }
    return $local;
}

function voltarLista($resultado) {
    header('Location: locais.php?r=' . $resultado, true, 303);
    exit;
}

function gravarLocal(PDO $pdo, array $anterior = []) {
    global $campos, $categoriasMapa;
    $dados = [];
    $erro = function ($mensagem) use ($anterior) {
        $_SESSION['erroLocal'] = [$mensagem, $_POST, $anterior['id'] ?? 0];
        $url = $anterior ? 'editar_local.php?id=' . (int)$anterior['id'] : 'criar_local.php';
        header('Location: ' . $url, true, 303);
        exit;
    };
    foreach ($_POST as $valor) {
        if (!is_string($valor)) exit('Dados inválidos.');
    }
    foreach ($campos as $chave => [$rotulo, $limite]) {
        $dados[$chave] = trim($_POST[$chave] ?? '');
        $formatado = in_array($chave, ['descricao','horario'], true);
        if ($formatado) $dados[$chave] = conteudoEditor($dados[$chave]);
        $visivel = $formatado ? textoVisivel($dados[$chave]) : $dados[$chave];
        if (strlen($dados[$chave]) > 65535 || mb_strlen($visivel, 'UTF-8') > $limite) $erro("Revise o campo $rotulo.");
    }
    if ($dados['nome'] === '') $erro('Informe o nome.');
    $dados['categoria'] = $_POST['categoria'] ?? '';
    if (!in_array($dados['categoria'], $categoriasMapa, true)) $erro('Escolha uma categoria.');
    foreach (['latitude'=>90, 'longitude'=>180] as $campo => $max) {
        $valor = str_replace(',', '.', trim($_POST[$campo] ?? ''));
        if (!preg_match('/^-?[0-9]{1,3}(\.[0-9]{1,8})?$/D', $valor) || abs((float)$valor) > $max) {
            $erro("Confira a $campo e use até oito casas decimais.");
        }
        $dados[$campo] = $valor;
    }
    foreach (['ativo','destaque'] as $campo) $dados[$campo] = isset($_POST[$campo]) ? 1 : 0;
    $dados['imagem'] = isset($_POST['remover']) ? null : ($anterior['imagem'] ?? null);
    $foto = $_FILES['imagem'] ?? [];
    $destino = null;
    if (($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ($foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > 2097152) $erro('Escolha uma foto de até 2 MB.');
        $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
        $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$tipo] ?? null;
        if (!$ext || !@getimagesize($foto['tmp_name'])) $erro('Use uma imagem JPG, PNG ou WebP.');
        $dados['imagem'] = bin2hex(random_bytes(16)) . '.' . $ext;
        $pasta = __DIR__ . '/../public/admin/uploads/';
        if (!is_dir($pasta) && !mkdir($pasta, 0755, true)) $erro('Confira a pasta uploads.');
        $destino = $pasta . $dados['imagem'];
        if (!move_uploaded_file($foto['tmp_name'], $destino)) $erro('Não foi possível salvar a foto.');
    }
    // Os nomes das colunas vêm apenas das chaves definidas no servidor.
    $partes = [];
    foreach (array_keys($dados) as $coluna) $partes[] = "$coluna = :$coluna";
    $sql = ($anterior ? 'UPDATE locais SET ' : 'INSERT INTO locais SET ') . implode(', ', $partes);
    if ($anterior) {
        $sql .= ' WHERE id = :id';
        $dados['id'] = $anterior['id'];
    }
    try {
        $pdo->prepare($sql)->execute($dados);
    } catch (PDOException $ex) {
        if ($destino) unlink($destino);
        error_log($ex->getMessage());
        $erro('Falha ao gravar. Confira a tabela locais e selecione a foto novamente.');
    }
    voltarLista($anterior ? 2 : 1);
}