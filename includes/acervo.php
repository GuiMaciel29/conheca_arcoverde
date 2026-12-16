<?php
require_once __DIR__.'/session.php';
require_once __DIR__.'/../config/database.php';
$secoes = [
 'noticias'=>['Notícias','newspaper','Local ou assunto','Acompanhe as notícias de Arcoverde.'],
 'eventos'=>['Eventos','calendar3','Local do evento','Confira a agenda e consulte os eventos que já passaram.'],
 'memorias'=>['Memórias da cidade','images','Época e lugar','Fotografias e relatos de quem viveu as transformações da cidade.'],
 'personalidades'=>['Personalidades','people','Área de atuação','Conheça pessoas que marcaram a história de Arcoverde.'],
 'tradicoes'=>['Tradições e festas','music-note-beamed','Comunidade ou período','Conheça as festas, os ritmos e os costumes de Arcoverde.']
];
$tipoAcervo = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : 'eventos';
if (!isset($secoes[$tipoAcervo])) $tipoAcervo = 'eventos';
$zonaAcervo = new DateTimeZone('America/Recife');
$agoraAcervo = (new DateTimeImmutable('now',$zonaAcervo))->format('Y-m-d H:i:s');
function dataAcervo($valor) {
    return (new DateTimeImmutable($valor,new DateTimeZone('America/Recife')))->format('d/m/Y H:i');
}
function fotoAcervo($registro,$base) {
    if (empty($registro['imagem'])) return;
    echo '<img src="'.e($base).'admin/uploads/'.rawurlencode($registro['imagem']).'" alt="'.e($registro['descricao_imagem']).'" loading="lazy">';
}