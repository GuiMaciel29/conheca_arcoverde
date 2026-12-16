<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/imagem_historia.php';

$titulo = 'História de Arcoverde';
$base = '';

// Linha do tempo
$acontecimentos = [
    '1812' => 'Chegada de Leonardo Pacheco Couto à Fazenda Santa Rita, segundo a história municipal.',
    '1843' => 'Primeiros registros de batizados mencionados pela Prefeitura.',
    '1865' => 'Marco da formação do povoado segundo o histórico do IBGE.',
    '1867' => 'Reconstrução da antiga capela.',
    '1912' => 'Chegada da estrada de ferro.',
    '1917' => 'Inauguração do Cinema Rio Branco.',
    '1928' => 'Emancipação política de Rio Branco.',
    '1943' => 'O município recebe o nome de Arcoverde.',
    '1986' => 'Inauguração do CECORA.'
];

// Arquivos, legendas e créditos
$fotosHistoria = [
    'banner' => [
        'arquivo' => 'banner.jpg',
        'legenda' => 'Vista de Arcoverde com a cruz em primeiro plano.',
        'fonte' => 'Jamildo',
        'url' => 'https://jamildo.com/media/_versions/2025/12/arcoverde_widelg.jpg',
    ],
    'origens' => [
        'arquivo' => 'origens.jpg',
        'legenda' => 'Paisagem da Serra do Jacaré.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Mirante%20-%20Serra%20do%20Jacare.jpg',
    ],
    'capela' => [
        'arquivo' => 'capela.jpg',
        'legenda' => 'Igreja Matriz de Nossa Senhora do Livramento, em registro posterior à capela original.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Foto%20-%20Igreja%20Matriz.jpg',
    ],
    'povoado' => [
        'arquivo' => 'povoado.jpg',
        'legenda' => 'Fazenda Fundão, associada à história do Cardeal Arcoverde. Registro posterior.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Casa%20Cardeal%20Arcoverde.jpg',
    ],
    'estacao' => [
        'arquivo' => 'estacao.jpg',
        'legenda' => 'Movimento no pátio ferroviário de Arcoverde. A fonte indica 1928.',
        'fonte' => 'AGU, autor desconhecido',
        'url' => 'https://www.gov.br/agu/pt-br/comunicacao/noticias/patio-ferroviario-de-arcoverde-so-pode-receber-obras-com-autorizacao-do-iphan/arcoverde1928_autordesconhecido.jpg',
    ],
    'cinema' => [
        'arquivo' => 'cinema.jpg',
        'legenda' => 'Fachada do Cinema Rio Branco.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Foto%20-%20Cinema%20Rio%20Branco.jpg',
    ],
    'emancipacao' => [
        'arquivo' => 'emancipacao.jpg',
        'legenda' => 'Praça dos Bandeirantes em 8 de maio de 1945, em registro posterior à emancipação de 1928.',
        'fonte' => 'Álbum de Tatianne',
        'url' => 'https://2.bp.blogspot.com/-_4GrnUyrf2g/Uu-kWUGTPiI/AAAAAAAABpM/dBfpKRw_YlE/s1600/Bandeirante%2BAnos%2B40.jpg',
    ],
    'cardeal' => [
        'arquivo' => 'cardeal.jpg',
        'legenda' => 'Dom Joaquim Arcoverde de Albuquerque Cavalcanti.',
        'fonte' => 'Jornal de Brasília',
        'url' => 'https://cdn.jornaldebrasilia.com.br/wp-content/uploads/2025/05/08104818/o-cardeal-Joaquim-Arcoverde-de-Albuquerque-Cavalcanti-620x468.jpg',
    ],
    'cecora' => [
        'arquivo' => 'cecora.jpg',
        'legenda' => 'Entrada do CECORA.',
        'fonte' => 'Prefeitura de Arcoverde / Israel Leão',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/2019/Dezembro/Cecora%20-%20Israel%20Leao.jpeg',
    ],
    'samba-coco' => [
        'arquivo' => 'samba-coco.jpg',
        'legenda' => 'Samba de Coco Raízes de Arcoverde no Alto do Cruzeiro.',
        'fonte' => 'Evaldo Pereira / Eyes on Recife',
        'url' => 'https://eyesonrecife.wordpress.com/wp-content/uploads/2013/10/coco-rac3adzes-de-arcoverde-no-alto-do-cruzeiro-evaldo-pereira.jpeg',
    ],
    'sao-joao' => [
        'arquivo' => 'sao-joao.jpg',
        'legenda' => 'Vista noturna dos festejos juninos em Arcoverde.',
        'fonte' => 'Folha de Pernambuco',
        'url' => 'https://cdn.folhape.com.br/img/c/1200/900/dn_arquivo/2019/06/arcoverde-910.jpg',
    ],
    'arcoverde-atual' => [
        'arquivo' => 'arcoverde-atual.jpg',
        'legenda' => 'Vista aérea da área urbana de Arcoverde.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/WhatsApp%20Image%202025-06-12%20at%2015.18.10.jpeg',
    ],
    'alto-cruzeiro' => [
        'arquivo' => 'alto-cruzeiro.jpg',
        'legenda' => 'Alto do Cruzeiro.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Foto%20-%20Alto%20do%20Cruzeiro.jpg',
    ],
    'estacao-atual' => [
        'arquivo' => 'estacao-atual.jpg',
        'legenda' => 'Antiga estação ferroviária, hoje Estação da Cultura.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Foto%20-%20Estacao%20da%20Cultura.jpg',
    ],
    'coco-palco' => [
        'arquivo' => 'coco-palco.jpg',
        'legenda' => 'Apresentação do Coco Raízes.',
        'fonte' => 'Prefeitura de Arcoverde',
        'url' => 'https://www.arcoverde.pe.gov.br/zaap/kcfinder/upload/images/img_site/Turismo/Atrativos%20-%20Foto%2002.jpg',
    ],
];

// Para mover uma foto, mova a chamada $mostrarFoto para outro parágrafo.

$mostrarFoto = static function (string $chave, string $posicao = 'centro') use ($fotosHistoria): void {
    $foto = $fotosHistoria[$chave];
    imagemHistoria($foto['arquivo'], $foto['legenda'], $foto['fonte'], $posicao);
};

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="pagina-historia">

    <!-- Banner principal -->
    <section class="historia-banner">
        <div class="container">
            <span class="historia-etiqueta">MEMÓRIA E PATRIMÔNIO</span>
            <h1>História de Arcoverde</h1>

            <p>
                Das primeiras povoações ao Portal do Sertão, conheça os acontecimentos, as pessoas
                e as tradições que construíram nossa cidade.
            </p>
        </div>
    </section>
    <div class="container py-5">
        <div class="row g-5">

            <!-- Índice lateral -->
            <aside class="col-lg-3">
                <nav class="historia-indice" aria-label="Índice da história">
                    <h2>
                        <i class="bi bi-list-ul"></i>
                        Nesta página
                    </h2>
                    <a href="#origens">01. Primeiros habitantes</a>
                    <a href="#povoado">02. Olho d'Água dos Bredos</a>
                    <a href="#desenvolvimento">03. Formação do povoado</a>
                    <a href="#ferrovia">04. Chegada da ferrovia</a>
                    <a href="#cinema">05. Cinema Rio Branco</a>
                    <a href="#emancipacao">06. Emancipação política</a>
                    <a href="#cardeal">07. Origem do nome Arcoverde</a>
                    <a href="#comercio">08. Desenvolvimento comercial</a>
                    <a href="#cultura">09. Cultura e tradições</a>
                    <a href="#atualidade">10. Arcoverde na atualidade</a>
                    <a href="#linha-tempo">Linha do tempo</a>
                    <a href="#referencias">Referências</a>
                </nav>
            </aside>

            <!-- Conteúdo histórico -->
            <article class="col-lg-9 historia-conteudo">

                <!-- Capítulo 1 -->
                <section id="origens" class="historia-capitulo">
                    <span class="historia-periodo">ANTES DO SÉCULO XIX</span>
                    <h2>Os primeiros habitantes</h2>

                    <p>
                        Muito antes da formação do município de Arcoverde, a região já era habitada por
                        povos indígenas ligados ao território de Ararobá, entre eles os Xukuru.
                    </p>

                    <?php $mostrarFoto('origens', 'direita'); ?>

                    <p>
                        A paisagem era marcada pela vegetação da Caatinga, pelas serras e pelos pequenos
                        cursos de água que influenciavam a ocupação do território.
                    </p>

                    <p>
                        Entre a Serra da Aldeia Velha e Caiçara, começaram a se desenvolver propriedades
                        rurais dedicadas principalmente à criação de gado.
                    </p>

                    <p>
                        A expansão das atividades pecuárias transformou a região e contribuiu para o
                        surgimento dos primeiros núcleos de povoamento que deram origem à cidade.
                    </p>
                </section>

                <!-- Capítulo 2 -->
                <section id="povoado" class="historia-capitulo">
                    <span class="historia-periodo">SÉCULO XIX</span>
                    <h2>Olho d'Água dos Bredos</h2>

                    <?php $mostrarFoto('capela', 'esquerda'); ?>

                    <p>
                        A origem do povoado está relacionada às antigas fazendas Bredos e Olho d'Água,
                        pertencentes a João Nepomuceno de Siqueira Melo e Manoel Pacheco do Couto.
                    </p>

                    <p>
                        Segundo a história registrada pela Prefeitura de Arcoverde, em 1812, Leonardo
                        Pacheco Couto chegou à região para administrar a Fazenda Santa Rita e providenciou
                        a construção de uma pequena igreja dedicada a Nossa Senhora do Livramento.
                    </p>

                    <p>
                        Em 1843, já existiam registros de batizados realizados na localidade, demonstrando
                        a presença de uma comunidade organizada em torno da atividade religiosa.
                    </p>

                    <p>
                        O histórico municipal do IBGE destaca o ano de 1865 como marco da formação do
                        povoado, relacionando-o à doação de terras e à construção da capela por Leonardo
                        Couto.
                    </p>
                    <div class="historia-destaque">
                        <i class="bi bi-lightbulb"></i>
                        <div>

                            <h3>Você sabia?</h3>

                            <p>
                                Antes de receber o nome de Arcoverde, a cidade era conhecida como Olho d'Água dos
                                Bredos.
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Capítulo 3 -->
                <section id="desenvolvimento" class="historia-capitulo">
                    <span class="historia-periodo">1850 – 1912</span>
                    <h2>O crescimento do povoado</h2>

                    <p>
                        Durante a segunda metade do século XIX, a abertura de caminhos utilizados pelas
                        boiadas favoreceu a comunicação entre o povoado e outras localidades do interior
                        pernambucano.
                    </p>

                    <p>
                        A estrada que ligava a região à vila de Pesqueira contribuiu para a circulação de
                        pessoas, animais e mercadorias, fortalecendo as relações comerciais.
                    </p>

                    <?php $mostrarFoto('povoado', 'centro'); ?>

                    <p>
                        Em 1867, a capela passou por uma reconstrução. Os documentos religiosos daquele
                        período já identificavam a localidade como Olho d'Água dos Bredos.
                    </p>

                    <p>
                        No início do século XX, a localidade passou a ser conhecida como Rio Branco. Em
                        1912, foi formalizada a criação do distrito de Rio Branco.
                    </p>
                </section>

                <!-- Capítulo 4 -->
                <section id="ferrovia" class="historia-capitulo">
                    <span class="historia-periodo">1912</span>
                    <h2>A chegada da estrada de ferro</h2>

                    <?php $mostrarFoto('estacao', 'completa'); ?>

                    <p>
                        A chegada da estrada de ferro, em 1912, representou uma das maiores transformações
                        da história econômica e urbana da cidade.
                    </p>

                    <p>
                        A ligação ferroviária com Recife facilitou o transporte de passageiros e
                        mercadorias, aproximando o interior pernambucano da capital do estado.
                    </p>

                    <p>
                        O movimento de viajantes e comerciantes contribuiu para o surgimento de novos
                        estabelecimentos comerciais, hospedagens e atividades voltadas ao atendimento da
                        população.
                    </p>

                    <p>
                        A estação tornou-se um importante ponto de chegada e partida, influenciando
                        diretamente o crescimento da área urbana.
                    </p>

                    <?php $mostrarFoto('estacao-atual', 'direita'); ?>

                    <p>
                        Atualmente, o patrimônio ferroviário representa uma parte importante da memória
                        coletiva de Arcoverde.
                    </p>
                </section>

                <!-- Capítulo 5 -->
                <section id="cinema" class="historia-capitulo">
                    <span class="historia-periodo">1917</span>
                    <h2>O nascimento do Cinema Rio Branco</h2>

                    <?php $mostrarFoto('cinema', 'direita'); ?>

                    <p>
                        Em 20 de maio de 1917, foi inaugurado o Cinema Rio Branco, um dos principais
                        símbolos da história cultural de Arcoverde.
                    </p>

                    <p>
                        Sua criação está ligada ao empresário Augusto Cavalcanti, que também participou do
                        processo de modernização da cidade e da implantação da energia elétrica.
                    </p>

                    <p>
                        Durante gerações, o cinema foi um espaço de entretenimento, convivência e contato
                        com diferentes manifestações artísticas.
                    </p>

                    <p>
                        O edifício permanece como uma referência da memória cinematográfica pernambucana e
                        da vida cultural do município.
                    </p>
                </section>

                <!-- Capítulo 6 -->
                <section id="emancipacao" class="historia-capitulo">
                    <span class="historia-periodo">11 DE SETEMBRO DE 1928</span>
                    <h2>A emancipação política</h2>

                    <p>
                        Com o crescimento populacional e econômico, Rio Branco conquistou sua autonomia
                        municipal em 1928, desligando-se administrativamente de Pesqueira.
                    </p>

                    <?php $mostrarFoto('emancipacao', 'centro'); ?>

                    <p>
                        A emancipação permitiu a organização de uma administração municipal própria,
                        responsável pela condução dos interesses locais e pelo desenvolvimento da cidade.
                    </p>

                    <p>
                        O dia 11 de setembro tornou-se uma das datas mais importantes do calendário
                        municipal, sendo celebrado anualmente como aniversário de emancipação política de
                        Arcoverde.
                    </p>
                </section>

                <!-- Capítulo 7 -->
                <section id="cardeal" class="historia-capitulo">
                    <span class="historia-periodo">1943</span>
                    <h2>De Rio Branco a Arcoverde</h2>

                    <?php $mostrarFoto('cardeal', 'esquerda'); ?>

                    <p>
                        Em 1943, o município de Rio Branco passou a receber oficialmente o nome de
                        Arcoverde.
                    </p>

                    <p>
                        A mudança foi uma homenagem a Dom Joaquim Arcoverde de Albuquerque Cavalcanti,
                        nascido na região em 1850 e reconhecido como o primeiro cardeal da América Latina.
                    </p>

                    <p>
                        Sua trajetória religiosa alcançou reconhecimento nacional e internacional,
                        tornando seu nome uma referência na história da Igreja Católica brasileira.
                    </p>

                    <p>
                        Desde então, o nome Arcoverde passou a identificar o município e seus habitantes
                        passaram a ser conhecidos como arcoverdenses.
                    </p>
                </section>

                <!-- Capítulo 8 -->
                <section id="comercio" class="historia-capitulo">
                    <span class="historia-periodo">SÉCULO XX</span>
                    <h2>O desenvolvimento comercial</h2>

                    <p>
                        Ao longo do século XX, Arcoverde consolidou sua importância comercial no interior
                        de Pernambuco.
                    </p>

                    <p>
                        A movimentação de mercadorias, as feiras populares e a instalação de
                        estabelecimentos comerciais fortaleceram as relações econômicas com os municípios
                        vizinhos.
                    </p>

                    <?php $mostrarFoto('cecora', 'direita'); ?>

                    <h3>O surgimento do CECORA</h3>

                    <p>
                        Em 1986, foi inaugurado o Centro Comercial de Arcoverde, conhecido popularmente
                        como CECORA.
                    </p>

                    <p>
                        O espaço foi instalado na antiga estrutura da SANBRA, empresa que realizava o
                        beneficiamento do algodão.
                    </p>

                    <p>
                        O CECORA tornou-se um importante ponto de encontro entre comerciantes, produtores
                        rurais e consumidores, preservando tradições do comércio popular sertanejo.
                    </p>
                </section>

                <!-- Capítulo 9 -->
                <section id="cultura" class="historia-capitulo">
                    <span class="historia-periodo">IDENTIDADE CULTURAL</span>
                    <h2>Cultura e tradições populares</h2>

                    <p>
                        A identidade cultural de Arcoverde está presente nas manifestações populares, na
                        música, na religiosidade, na literatura e nas celebrações realizadas ao longo do
                        ano.
                    </p>

                    <h3>O Samba de Coco</h3>

                    <?php $mostrarFoto('samba-coco', 'esquerda'); ?>

                    <p>
                        Entre as expressões culturais mais conhecidas da cidade está o Samba de Coco,
                        tradição marcada pela percussão, pelo canto coletivo e pelo ritmo dos pés.
                    </p>

                    <p>
                        Lula Calixto desempenhou um papel fundamental na valorização dessa manifestação,
                        sendo fundador do grupo Samba de Coco Raízes de Arcoverde.
                    </p>

                    <p>
                        O Alto do Cruzeiro tornou-se uma referência para a preservação e divulgação dessa
                        tradição.
                    </p>
                    <div class="row g-3 clearfix" style="clear: both">
                        <div class="col-md-6">

                            <?php $mostrarFoto('alto-cruzeiro', 'completa'); ?>
                        </div>
                        <div class="col-md-6">

                            <?php $mostrarFoto('coco-palco', 'completa'); ?>
                        </div>
                    </div>

                    <h3>O Cordel do Fogo Encantado</h3>

                    <p>
                        Arcoverde também ganhou projeção nacional por meio do grupo Cordel do Fogo
                        Encantado, que reúne elementos da poesia popular, da música e da expressão
                        teatral.
                    </p>

                    <p>
                        Entre seus integrantes está José Paes de Lira, conhecido como Lirinha, artista
                        natural de Arcoverde.
                    </p>

                    <h3>As festividades juninas</h3>

                    <?php $mostrarFoto('sao-joao', 'completa'); ?>

                    <p>
                        O São João ocupa um espaço importante no calendário cultural do município,
                        reunindo moradores e visitantes em apresentações musicais, quadrilhas,
                        manifestações populares e celebrações das tradições nordestinas.
                    </p>
                </section>

                <!-- Capítulo 10 -->
                <section id="atualidade" class="historia-capitulo">
                    <span class="historia-periodo">SÉCULO XXI</span>
                    <h2>Arcoverde na atualidade</h2>

                    <?php $mostrarFoto('arcoverde-atual', 'completa'); ?>

                    <p>
                        Conhecida como Portal do Sertão, Arcoverde exerce importante influência regional
                        por meio do comércio, da educação, da saúde, dos serviços e das atividades
                        culturais.
                    </p>

                    <p>
                        A cidade reúne construções históricas, espaços de convivência, instituições de
                        ensino e manifestações artísticas que fazem parte da identidade de sua população.
                    </p>

                    <p>
                        Preservar a história de Arcoverde significa reconhecer as contribuições dos povos
                        indígenas, trabalhadores rurais, ferroviários, comerciantes, artistas e famílias
                        que participaram de sua formação.
                    </p>
                </section>

                <!-- Linha do tempo -->
                <section id="linha-tempo" class="historia-capitulo">
                    <h2>
                        <i class="bi bi-clock-history"></i>
                        Linha do tempo
                    </h2>
                    <div class="historia-timeline">
                        <?php foreach ($acontecimentos as $ano => $evento): ?>
                            <div class="historia-evento">
                                <strong><?= e((string) $ano) ?></strong>

                                <p><?= e($evento) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Referências -->
                <section id="referencias" class="historia-capitulo">
                    <h2>
                        <i class="bi bi-journal-bookmark"></i>
                        Referências históricas
                    </h2>
                    <ul>
                        <li>
                            <a href="https://www.arcoverde.pe.gov.br/pag/institucional/historia"
                                target="_blank"
                                rel="noopener">Prefeitura de Arcoverde — História do município</a>
                        </li>
                        <li>
                            <a href="https://biblioteca.ibge.gov.br/visualizacao/dtb/pernambuco/arcoverde.pdf"
                                target="_blank"
                                rel="noopener">IBGE — Histórico de Arcoverde</a>
                        </li>
                        <li>
                            <a href="https://www.arcoverde.pe.gov.br/pag/onde-ir-e-o-que-fazer"
                                target="_blank"
                                rel="noopener">Prefeitura de Arcoverde — Patrimônio e turismo</a>
                        </li>
                        <li>
                            <a href="https://www.cultura.pe.gov.br/canal/leipaulogustavo/festival-lula-calixto-movimenta-arcoverde-com-programacao-gratuita/"
                                target="_blank"
                                rel="noopener">Secretaria de Cultura de Pernambuco — Lula Calixto</a>
                        </li>
                    </ul>

                    <details class="mt-4">
                        <summary class="fw-bold">Créditos das fotografias e do banner</summary>
                        <ol class="mt-3">
                            <?php foreach ($fotosHistoria as $foto): ?>
                                <li>
                                    <?= e($foto['legenda']) ?>
                                    <a href="<?= e($foto['url']) ?>" target="_blank" rel="noopener noreferrer">
                                        <?= e($foto['fonte']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </details>
                </section>
            </article>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
