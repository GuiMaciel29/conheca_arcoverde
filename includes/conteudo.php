<?php
// Saída para o corpo HTML. Em atributos e textareas continue usando e().
function limparHtml(string $html): string
{
    $html = trim($html);
    if ($html === '') return '';

    $escapar = static fn(string $s): string =>
        htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');

    if (!class_exists(DOMDocument::class)) {
        throw new RuntimeException('Ative a extensão DOM do PHP para processar conteúdo formatado.');
    }

    $doc = new DOMDocument('1.0', 'UTF-8');
    $ok = $doc->loadHTML(
        '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body>' .
        $html . '</body></html>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
    );
    $body = $doc->getElementsByTagName('body')->item(0);
    if (!$ok || !$body) return $escapar(textoVisivel($html));

    // Reconstrói o conteúdo sem copiar atributos, estilos ou HTML bruto.
    $permitidas = [
        'p','div','span','strong','b','em','i','u','h1','h2','h3','h4','h5','h6',
        'ul','ol','li','blockquote','a','table','thead','tbody','tfoot','tr','th','td'
    ];
    $excluir = ['script','style','iframe','object','embed','svg','math','template','noscript','form','textarea','title'];
    $renderizar = static function (DOMNode $no) use (&$renderizar, $permitidas, $excluir, $escapar): string {
        if ($no instanceof DOMText) return $escapar($no->nodeValue ?? '');
        if (!($no instanceof DOMElement)) return '';
        $tag = strtolower($no->tagName);
        if (in_array($tag, $excluir, true)) return '';
        if ($tag === 'img') {
            $src = trim($no->getAttribute('src'));
            $externa = preg_match('~^https?://~i', $src) && filter_var($src, FILTER_VALIDATE_URL);
            $local = preg_match('~^(?:\.\./)?(?:admin/)?(?:uploads|assets/img)/[a-z0-9_.-]+\.(?:png|jpe?g|webp|gif)$~iD', $src);
            if (!$externa && !$local) return '';
            if (str_starts_with($src, 'uploads/')) $src = 'admin/' . $src;
            if (str_starts_with($src, '../')) $src = substr($src, 3);
            return '<img src="' . $escapar($src) . '" alt="' . $escapar($no->getAttribute('alt')) . '">';
        }
        if ($tag === 'br') return '<br>';

        $miolo = '';
        foreach ($no->childNodes as $filho) $miolo .= $renderizar($filho);
        if (!in_array($tag, $permitidas, true)) return $miolo;

        $atributos = '';
        if (in_array($tag, ['div','p','h1','h2','h3','h4','h5','h6','td','th','li'], true)
            && preg_match('/(?:^|;)\s*text-align\s*:\s*(left|right|center|justify)\s*(?:;|$)/i', $no->getAttribute('style'), $m)) {
            $atributos = ' style="text-align:' . strtolower($m[1]) . '"';
        }
        if ($tag === 'a') {
            $href = trim($no->getAttribute('href'));
            $interno = preg_match('~^(?:[a-z0-9_-]+/)*[a-z0-9_-]+\.php(?:[?#][a-z0-9_.%=&-]*)?$~iD', $href);
            $web = preg_match('~^https?://~i', $href) && filter_var($href, FILTER_VALIDATE_URL);
            $email = strncasecmp($href, 'mailto:', 7) === 0 &&
                filter_var(substr($href, 7), FILTER_VALIDATE_EMAIL);
            $tel = preg_match('~^tel:[+]?[0-9() .-]{3,30}$~iD', $href);
            if (!$interno && !$web && !$email && !$tel) return $miolo;
            $atributos = ' href="' . $escapar($href) . '"';
            if ($no->hasAttribute('title')) {
                $atributos .= ' title="' . $escapar($no->getAttribute('title')) . '"';
            }
        }
        if ($tag === 'td' || $tag === 'th') {
            foreach (['colspan','rowspan'] as $nome) {
                $valor = $no->getAttribute($nome);
                if (preg_match('/^[1-9][0-9]{0,2}$/D', $valor)) {
                    $atributos .= ' ' . $nome . '="' . $valor . '"';
                }
            }
        }
        return '<' . $tag . $atributos . '>' . $miolo . '</' . $tag . '>';
    };

    $saida = '';
    foreach ($body->childNodes as $filho) $saida .= $renderizar($filho);
    return $saida;
}

// Resumos em texto simples. Escape com e() ao inserir no HTML.
function textoVisivel(string $html): string
{
    $separado = preg_replace('~<br\s*/?>|</(?:p|div|li|blockquote|h[1-6]|td|th|tr)>~i', ' ', $html);
    $texto = html_entity_decode(strip_tags($separado), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/[\s\x{00A0}\x{200B}]+/u', ' ', $texto) ?? '');
}

function conteudoEditor(?string $texto): string
{
    $texto = trim($texto ?? '');
    if ($texto === '') return '';
    if (!preg_match('~</?(?:p|div|br|span|strong|b|em|i|u|h[1-6]|ol|ul|li|blockquote|a|table)\b[^>]*>~i', $texto)) {
        $texto = nl2br(htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false));
    }
    $html = limparHtml($texto);
    return textoVisivel($html) === '' ? '' : $html;
}
