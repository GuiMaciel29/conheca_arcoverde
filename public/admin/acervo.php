<?php
require_once __DIR__.'/../../includes/auth.php';
require __DIR__.'/../../includes/acervo.php';
require_once __DIR__.'/../../includes/conteudo.php';
$base = '../';
$titulo = 'Gerenciar acervo';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post) validarCsrf();
$id = filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$atual = [];
if (isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT * FROM acervo WHERE id=?');
    $st->execute([$id ?: 0]);
    $atual = $st->fetch(PDO::FETCH_ASSOC);
    if (!$atual) {http_response_code(404); exit('Registro não encontrado.');}
    $tipoAcervo = $atual['tipo'];
}
$evento = $tipoAcervo === 'eventos';
$url = 'acervo.php?tipo='.$tipoAcervo;
$val = $atual;
$erros = [];
$pasta = __DIR__ . '/uploads/';
function dataValidaAcervo($s,$zona) {
    $d = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$s,$zona);
    if (!$d || $d->format('Y-m-d\TH:i') !== $s || (int)$d->format('Y') < 1000) return null;
    return $d->format('Y-m-d H:i:s');
}
if ($post) {
    if (($_POST['acao'] ?? '') === 'excluir' && $atual) {
        $pdo->prepare('DELETE FROM acervo WHERE id=?')->execute([$id]);
        header('Location: '.$url.'&ok=2',true,303);exit;
    }
    if (($_POST['acao'] ?? '') !== 'salvar') {http_response_code(400);exit('Ação inválida.');}
    foreach (['titulo'=>160,'referencia'=>200,'texto'=>15000,'fonte'=>255,'descricao_imagem'=>250] as $campo=>$max) {
        $val[$campo] = is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
        if ($campo === 'texto') $val[$campo] = conteudoEditor($val[$campo]);
        $visivel = $campo === 'texto' ? textoVisivel($val[$campo]) : $val[$campo];
        if (strlen($val[$campo]) > 65535 || mb_strlen($visivel,'UTF-8')>$max) $erros[] = "Campo muito longo ($campo).";
    }
    if ($val['titulo']==='' || $val['texto']==='') $erros[]='Preencha título e texto.';
    $val['publicado'] = isset($_POST['publicado']) ? 1 : 0;
    $val['inicio']=$val['fim']=null;
    if ($evento) {
        foreach (['inicio','fim'] as $campo) $val[$campo]=dataValidaAcervo(is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '',$zonaAcervo);
        if (!$val['inicio'] || !$val['fim'] || $val['fim'] <= $val['inicio']) $erros[]='Informe início e término em ordem cronológica.';
        if ($val['referencia']==='') $erros[]='Informe o local do evento.';
    }
    $foto=$_FILES['foto'] ?? [];
    $nova=($foto['error'] ?? UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE;
    $imagem=isset($_POST['remover']) ? null : ($atual['imagem'] ?? null);
    if (($nova || $imagem) && $val['descricao_imagem']==='') $erros[]='Descreva a imagem para quem usa leitor de tela.';
    if ($nova && !$erros) {
        if ($foto['error']!==UPLOAD_ERR_OK || $foto['size']>2097152) {
            $erros[]='Envie uma imagem de até 2 MB.';
        } else {
            $info=@getimagesize($foto['tmp_name']);
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$info['mime'] ?? ''] ?? null;
            if (!$ext) $erros[]='Use JPG, PNG ou WebP.';
            else {
                $imagem='acervo-'.bin2hex(random_bytes(16)).'.'.$ext;
                
                if ((!is_dir($pasta) && !mkdir($pasta,0755,true)) || !move_uploaded_file($foto['tmp_name'],$pasta.$imagem)) $erros[]='Não foi possível guardar a imagem.';
            }
        }
    }
    if (!$erros) {
        $dados=[$val['titulo'],$val['referencia'],$val['texto'],$val['inicio'],$val['fim'],$val['fonte'],$imagem,$val['descricao_imagem'],$val['publicado']];
        $campos='titulo=?, referencia=?, texto=?, inicio=?, fim=?, fonte=?, imagem=?, descricao_imagem=?, publicado=?';
        $sql=$atual ? "UPDATE acervo SET $campos WHERE id=?" : "INSERT INTO acervo SET $campos, tipo=?";
        $dados[]=$atual ? $id : $tipoAcervo;
        try {
            $pdo->prepare($sql)->execute($dados);
            header('Location: '.$url.'&ok=1',true,303);exit;
        } catch (PDOException $erro) {
            if ($nova && $imagem && is_file($pasta.$imagem)) unlink($pasta.$imagem);
            error_log($erro->getMessage());
            $erros[]='Falha ao salvar. Confira o banco e selecione a foto novamente.';
        }
    }
}
$st=$pdo->prepare('SELECT id,titulo,publicado FROM acervo WHERE tipo=? ORDER BY id DESC');
$st->execute([$tipoAcervo]);
$lista=$st->fetchAll(PDO::FETCH_ASSOC);
require __DIR__.'/../../includes/header.php';
require __DIR__.'/../../includes/navbar.php';
?>
<main id="conteudo-principal" class="container acervo py-4">
<a href="dashboard.php">← Painel</a>
<h1 class="my-3">Gerenciar acervo</h1>
<nav class="ac-abas" aria-label="Seção para editar">
<?php foreach ($secoes as $k=>$s): ?>
<a href="acervo.php?tipo=<?= $k ?>" <?= $k===$tipoAcervo?'aria-current="page"':'' ?>><?= e($s[0]) ?></a>
<?php endforeach; ?>
</nav>
<?php if (!$post && isset($_GET['ok'])): ?><p role="status" class="alert alert-success"><?= $_GET['ok']==='2'?'Registro excluído.':'Registro salvo.' ?></p><?php endif; ?>
<?php if ($erros): ?><p class="alert alert-danger" role="alert"><?= e(implode(' ',$erros)) ?> Se enviou uma imagem, selecione-a novamente.</p><?php endif; ?>
<div class="row g-4">
<section class="col-lg-7">
<form class="bg-white p-4 rounded-4" method="post" enctype="multipart/form-data" action="<?= e($url.($atual?'&id='.$id:'')) ?>">
    <h2 class="h4"><?= $atual?'Editar registro':'Novo registro' ?> · <?= e($secoes[$tipoAcervo][0]) ?></h2>
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <input type="hidden" name="acao" value="salvar">
    <label class="d-block mt-3">Título ou nome (obrigatório)
        <input name="titulo" class="form-control" required maxlength="160" value="<?= e($val['titulo'] ?? '') ?>">
    </label>
    <label class="d-block mt-3"><?= e($secoes[$tipoAcervo][2]) ?> <?= $evento?'(obrigatório)':'' ?>
        <input name="referencia" class="form-control" maxlength="200" <?= $evento?'required':'' ?> value="<?= e($val['referencia'] ?? '') ?>">
    </label>
    <?php if ($evento): ?>
    <fieldset class="mt-3"><legend class="fs-6">Horário de Pernambuco</legend>
    <?php foreach (['inicio'=>'Início','fim'=>'Término'] as $campo=>$nome): ?>
        <label class="d-block mb-2"><?= $nome ?> (obrigatório)
            <input type="datetime-local" name="<?= $campo ?>" class="form-control" required value="<?= e(str_replace(' ','T',substr($val[$campo] ?? '',0,16))) ?>">
        </label>
    <?php endforeach; ?>
    </fieldset>
    <?php endif; ?>
    <label for="textoAcervo" class="d-block mt-3">Texto (obrigatório)</label>
    <textarea id="textoAcervo" name="texto" class="form-control editor-site" rows="7" required><?= e(conteudoEditor($val['texto'] ?? '')) ?></textarea>
    <label class="d-block mt-3">Fonte e créditos
        <input name="fonte" class="form-control" maxlength="255" value="<?= e($val['fonte'] ?? '') ?>">
    </label>
    <?php if (!empty($atual['imagem'])): ?>
        <div style="max-width:180px" class="ac-leitura p-0 mt-3"><?php fotoAcervo($atual,'../'); ?></div>
        <label><input type="checkbox" name="remover"> Remover imagem atual</label>
    <?php endif; ?>
    <label class="d-block my-3">Foto opcional · JPG, PNG ou WebP de até 2 MB
        <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
    </label>
    <label class="d-block">Descrição da imagem (obrigatória se houver foto)
        <input name="descricao_imagem" class="form-control" maxlength="250" value="<?= e($val['descricao_imagem'] ?? '') ?>">
    </label>
    <label class="d-block my-3"><input type="checkbox" name="publicado" <?= !empty($val['publicado'])?'checked':'' ?>> Publicar no site</label>
    <button class="btn btn-success">Salvar</button>
    <a class="btn btn-outline-secondary" href="<?= e($url) ?>">Cancelar</a>
</form>
</section>
<section class="col-lg-5">
<h2 class="h4">Registros desta seção</h2>
<a href="../<?= e($url) ?>">Ver página pública ↗</a>
<?php if (!$lista): ?><p class="mt-3">Nenhum registro cadastrado.</p><?php endif; ?>
<?php foreach ($lista as $r): ?>
<article class="bg-white rounded-3 p-3 my-2">
    <h3 class="h5"><?= e($r['titulo']) ?></h3>
    <p><?= $r['publicado']?'Publicado':'Rascunho' ?></p>
    <a class="btn btn-outline-success" href="acervo.php?id=<?= (int)$r['id'] ?>">Editar</a>
    <details class="mt-2"><summary>Excluir registro</summary>
        <form method="post" action="acervo.php?id=<?= (int)$r['id'] ?>">
            <input type="hidden" name="csrf" value="<?= csrf() ?>">
            <input type="hidden" name="acao" value="excluir">
            <button class="btn btn-danger mt-2">Excluir definitivamente</button>
        </form>
    </details>
</article>
<?php endforeach; ?>
</section>
</div>
</main>
<?php require __DIR__.'/../../includes/editor.php'; ?>
<?php require __DIR__.'/../../includes/footer.php'; ?>