<button id="abrirA11y" type="button" aria-label="Opções de acessibilidade" aria-haspopup="dialog" aria-controls="opcoesA11y" title="Acessibilidade" hidden>
    <svg viewBox="0 0 32 32" width="34" height="34" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round">
        <circle cx="16" cy="5" r="2.3" fill="currentColor"/>
        <path d="M5 10 Q16 13 27 10 M16 12 V19 M10 28 L16 18 L22 28"/>
    </svg>
</button>
<dialog id="opcoesA11y" aria-labelledby="tituloA11y">
    <form method="dialog"><button aria-label="Fechar acessibilidade" autofocus>×</button></form>
    <h2 id="tituloA11y">Acessibilidade</h2>
    <p>Preferências para este navegador</p>
    <div class="tamanho-a11y">
        <button id="menosA11y" aria-label="Diminuir texto">A−</button>
        <output id="nivelA11y" aria-live="polite">100%</output>
        <button id="maisA11y" aria-label="Aumentar texto">A+</button>
    </div>
    <label><input id="contraste" type="checkbox"> Alto contraste</label>
    <label><input id="sublinhar" type="checkbox"> Sublinhar links</label>
    <label><input id="espacar" type="checkbox"> Aumentar espaçamento</label>
    <label><input id="movimento" type="checkbox"> Reduzir movimento</label>
    <label><input id="esquerda" type="checkbox"> Botão à esquerda</label>
    <button id="restaurarA11y">Restaurar padrão</button>
</dialog>