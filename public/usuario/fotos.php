<?php
require_once __DIR__ . '/conta.php';
// No Laragon padrão, a pasta fica ao lado de www.
$pastaFotos = dirname(__DIR__, 4) . '/arcoverde-fotos';
function receberFoto(string $campo): ?string
{
    global $pastaFotos, $arquivosNovos;
    $foto = $_FILES[$campo] ?? null;
    if (!$foto || $foto['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    conferir($foto['error'] === UPLOAD_ERR_OK && $foto['size'] <= 2097152,
        'Escolha uma imagem de até 2 MB.');
    conferir(function_exists('imagecreatefromstring'), 'Ative a extensão GD.');
    $tmp = $foto['tmp_name'];
    conferir(is_uploaded_file($tmp), 'Envio inválido.');
    $info = @getimagesize($tmp);
    conferir($info && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
        && $info[0] * $info[1] <= 12000000, 'Use JPG, PNG ou WebP de até 12 MP.');
    $imagem = @imagecreatefromstring(file_get_contents($tmp));
    conferir($imagem !== false, 'Não foi possível abrir esta foto.');
    $maior = max($info[0], $info[1]);
    if ($maior > 1600) {
        $largura = max(1, (int) round(1600 * $info[0] / $maior));
        $imagem = imagescale($imagem, $largura);
    }
    if (!is_dir($pastaFotos)) {
        conferir(mkdir($pastaFotos, 0750, true), 'Confira as permissões da pasta de fotos.');
    }
    $nomeArquivo = bin2hex(random_bytes(16)) . '.jpg';
    $destino = $pastaFotos . '/' . $nomeArquivo;
    $arquivosNovos[] = $destino;
    conferir(imagejpeg($imagem, $destino, 85), 'Erro ao gravar a foto.');
    return $nomeArquivo;
}