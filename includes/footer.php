<?php

require_once __DIR__ . '/contexto.php';
require __DIR__ . '/acessibilidade.php';

// Categorias para planejar a visita

$visitas = [
    'Turismo',
    'Cultura',
    'Gastronomia',
    'Hospedagem',
    'Lazer'
];

// Categorias de serviços

$servicos = [
    'Hospitais',
    'Farmácias',
    'Bancos',
    'Supermercados'
];

?>

<!-- Rodapé -->

<footer class="portal-rodape mt-auto">

    <div class="container">

        <div class="portal-colunas">

            <!-- Identidade do site -->

            <div class="portal-identidade">

                <a class="portal-marca" href="<?= e($base) ?>index.php">

                    <i class="bi bi-bank" aria-hidden="true"></i>

                    <span>
                        Conheça Arcoverde
                        <small>Pernambuco</small>
                    </span>

                </a>

                <p>
                    Preservando o passado,
                    conectando gerações.
                </p>

                <p>
                    <i class="bi bi-geo-alt-fill"></i>
                    Arcoverde, Pernambuco
                </p>

            </div>

            <!-- Explore a cidade -->

            <nav aria-label="Conheça a cidade">

                <h2>Explore a cidade</h2>

                <a href="<?= e($base) ?>index.php">
                    <i class="bi bi-house"></i>
                    Início
                </a>

                <a href="<?= e($base) ?>historia.php">
                    <i class="bi bi-book"></i>
                    Nossa história
                </a>

                <a href="<?= e($base) ?>mapa.php">
                    <i class="bi bi-map"></i>
                    Mapa turístico
                </a>

                <a href="<?= e($base) ?>index.php#explorar">
                    <i class="bi bi-compass"></i>
                    Locais e publicações
                </a>

            </nav>

            <!-- Planeje sua visita -->

            <nav aria-label="Planeje sua visita">

                <h2>Planeje sua visita</h2>

                <?php foreach ($visitas as $visita): ?>

                    <a href="<?= e($base) ?>index.php?tipo=<?= rawurlencode($visita) ?>#explorar">

                        <?= e($visita) ?>

                    </a>

                <?php endforeach; ?>

            </nav>

            <!-- Serviços -->

            <nav aria-label="Serviços">

                <h2>Serviços</h2>

                <?php foreach ($servicos as $servico): ?>

                    <a href="<?= e($base) ?>index.php?tipo=<?= rawurlencode($servico) ?>#explorar">

                        <?= e($servico) ?>

                    </a>

                <?php endforeach; ?>

                <a class="portal-ver-todos"
                   href="<?= e($base) ?>mapa.php">

                    Ver todos
                    <i class="bi bi-arrow-right"></i>

                </a>

            </nav>

        </div>

        <!-- Parte inferior do rodapé -->

        <div class="portal-fim">

            <small>
                © <?= date('Y') ?> Conheça Arcoverde.
                Todos os direitos reservados.
            </small>

            <a href="#topo-site">

                Voltar ao topo
                <i class="bi bi-arrow-up"></i>

            </a>

        </div>

    </div>

</footer>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript principal -->

<script src="<?= e($base) ?>assets/js/script.js?v=7"></script>

<!-- Scripts do mapa -->

<?php if (isset($paginaMapa) || isset($mapaAdmin)): ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="<?= e($base) ?>assets/js/leaflet-base.js"></script>

    <script src="<?= e($base) ?>assets/js/<?= isset($mapaAdmin) ? 'seletor' : 'mapa' ?>.js?v=7"></script>

<!-- Scripts do dashboard -->

<?php elseif ($arquivoSite === 'dashboard.php'): ?>

    <script src="<?= e($base) ?>assets/js/dashboard.js?v=7"></script>

<?php endif; ?>

</body>

</html>