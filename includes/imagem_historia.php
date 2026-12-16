<?php

function imagemHistoria(
    string $imagem,
    string $descricao,
    string $fonte = '',
    string $posicao = 'centro',
    string $alt = ''
): void {

    $posicoes = [
        'esquerda',
        'direita',
        'centro',
        'completa'
    ];

    if (!in_array($posicao, $posicoes, true)) {
        $posicao = 'centro';
    }

    $imagem = basename($imagem);

    $arquivo = __DIR__ . '/../public/assets/img/historia/' . $imagem;

    if (!is_file($arquivo)) {
        return;
    }

    $caminho = 'assets/img/historia/' . rawurlencode($imagem);

    if ($alt === '') {
        $alt = $descricao;
    }

    ?>

    <figure class="historia-imagem <?= e($posicao) ?>">

        <a href="<?= e($caminho) ?>"
           target="_blank"
           rel="noopener"
           title="Clique para ampliar">

            <img src="<?= e($caminho) ?>"
                 alt="<?= e($alt) ?>"
                 loading="lazy">

        </a>

        <figcaption>

            <?= e($descricao) ?>

            <?php if ($fonte !== ''): ?>

                <small>
                    Fonte: <?= e($fonte) ?>
                </small>

            <?php endif; ?>

        </figcaption>

    </figure>

    <?php

}