<?php
require_once __DIR__ . '/../includes/conteudo.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/database.php';
$locais = $pdo->query('SELECT * FROM locais WHERE ativo = 1 ORDER BY destaque DESC, nome')->fetchAll(PDO::FETCH_ASSOC);
foreach ($locais as &$registro) {
    foreach (['descricao', 'horario'] as $campo) {
        $registro[$campo] = conteudoEditor($registro[$campo] ?? '');
    }
    $registro['resumo'] = mb_strimwidth(textoVisivel($registro['descricao']), 0, 120, '…', 'UTF-8');
}
unset($registro);
$titulo = 'Mapa de Arcoverde';
$paginaMapa = true;
$estilosMapa = require __DIR__ . '/../includes/categorias_mapa.php';
$tipoMapa = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : '';
$base = '';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-4 guia">

    <small class="fw-bold">PERNAMBUCO • SERTÃO DO MOXOTÓ</small>

    <h1>Explore Arcoverde</h1>

    <div class="d-flex gap-2 flex-wrap mb-3">

        <input class="form-control" id="buscaLocal" type="search" placeholder="Busque por nome ou endereço" aria-label="Buscar local">

        <select id="categoria" class="form-select" aria-label="Categoria">

            <option value="">Todas as categorias</option>

            <?php foreach ($estilosMapa as $nome => $visual): ?>
                <option value="<?= e($nome) ?>" <?= $nome === $tipoMapa ? 'selected' : '' ?>><?= e($nome) ?></option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-success" id="localizar"><i class="bi bi-crosshair"></i> Minha localização</button>
        <button class="btn btn-outline-success" id="limpar">Ver todos</button>
    </div>

    <div class="grade">
        <section aria-label="Resultados">
            <strong id="total" aria-live="polite"></strong>
            <div id="lista"><?php require __DIR__ . '/../includes/resultado_mapa.php'; ?></div>
        </section>
        <div id="mapa" aria-label="Mapa interativo de Arcoverde"></div>
    </div>

    <p id="aviso" role="status" class="mt-2 mb-1"></p>

    <!-- Legenda do Mapa -->


    <div class="legenda-mapa mt4">

        <button class="btn btn-success w-100 d-flex justify-content-between align-items-center"
            type="button" data-bs-toggle="collapse" data-bs-target="#legendaMapa"
            arial-expanded="false" arial-controls="legendaMapa">
            <span>
                <i class="bi bi-map"></i>
                Legenda do Mapa
                <span class="badge bg-ligth text-sucess ms-2">
                    <?= count($estilosMapa) ?>
                </span>
            </span>
            <i class="bi bi-chevron-down seta-legenda"></i>
        </button>

        <div class="collapse" id="legendaMapa">

            <div class="p-3">

                <div class="row g-3">
                    <?php foreach ($estilosMapa as $nome =>[$cor, $icone]): ?>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="item-legenda">
                                <span class="icone-legenda" style="background-color: <?= e($cor) ?>">
                                    <i class="bi bi-<?= e($icone) ?>"></i>
                                </span>
                                <span><?= e($nome) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>    
                </div>

                <hr>

                <!-- Informações Adicionais -->

                <h5><i class="bi bi-info-circle"></i>
                        Informações Adicionais
                </h5>

                <p><i class="bi bi-star-fill text-warning"></i>
                        Local em Destaque
                </p>
                <p> <i class="bi bi-circle-fill text-primary"></i>
                        Sua localização atual aproximada
                </p>
                <p> <i class="bi bi-sign-turn-right-fill text-success"></i>
                        Como chegar ao destino pelo Google Maps
                </p>
                <p><i class="bi bi-whatsapp text-success"></i>
                        Entrar em contato pelo Whatsapp
                </p>
                <p><i class="bi bi-instagram text-danger"></i>
                        Acessar o Instagram do estabelecimento
                </p>

                <hr>

                <!-- Instruções de Utilização -->

                <h5><i class="bi bi-question-circle"></i>
                        Como utilizar o mapa
                </h5>

                <p>
                    <i class="bi bi-search"></i>
                    Utilize a barra de pesquisa para encontrar locais
                    pelo nome, endereço ou bairro.
                </p>
                <p>
                    <i class="bi bi-funnel"></i>
                    Selecione uma categoria para filtrar os locais.
                </p>
                <p>
                    <i class="bi bi-geo-alt-fill text-danger"></i>
                    Clique nos marcadores para vizualizar as informações
                    de cada local.
                </p>
                <p>
                    <i class="bi bi-crosshair"></i>
                    Clique em Minha localização para identificar
                    sua posição no mapa.
                </p>
                <p>
                    <i class="bi bi-zoom-in"></i>
                    Utilize os botões de zoom para aproximar
                    ou afastar o mapa.
                </p>
                <p>
                    <i class="bi bi-arrows-move"></i>
                    Clique e  arraste o mapa para explorar outras regiões.
                </p>
                <p>
                    <i class="bi bi-arrow-clockwise"></i>
                    Clique em Ver todos para remover os filtros
                    e visualizar todos os locais cadastrados.
                </p>

            </div>

        </div>

    </div>

    <!-- Créditos do mapa -->

    <small>Dados de <a href="https://www.openstreetmap.org/copyright">© colaboradores do OpenStreetMap</a> e seleção local. Confirme horários antes de sair.</small>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>