(() => {
    const $ = window.jQuery;
    if (!$ || !$.fn.summernote) return;
    const barra = [
        ['historico', ['undo', 'redo']],
        ['estilos', ['style']],
        ['fonte', ['bold', 'italic', 'underline', 'clear']],
        ['listas', ['ul', 'ol']],
        ['inserir', ['link', 'table']],
        ['visualizar', ['fullscreen', 'codeview']]
    ];
    document.querySelectorAll('textarea.editor-site').forEach(campo => {
        const editor = $(campo);
        const obrigatorio = campo.required;
        const nome = campo.labels?.[0]?.textContent.trim() || campo.name;
        const aviso = document.createElement('div');
        aviso.className = 'text-danger small mb-1';
        aviso.setAttribute('role', 'alert');
        campo.before(aviso);
        editor.summernote({
            lang: 'pt-BR',
            height: campo.name === 'horario' ? 150 : 300,
            toolbar: barra,
            styleTags: ['p', 'blockquote', 'h2', 'h3', 'h4'],
            dialogsInBody: true,
            disableDragAndDrop: true,
            popover: {image: [], link: [], air: []},
            callbacks: {
                onImageUpload() { aviso.textContent = 'Use o campo de foto do formulário.'; },
                onChange() { aviso.textContent = ''; }
            }
        });
        const area = editor.next('.note-editor').find('.note-editable');
        area.attr({'role':'textbox', 'aria-label':nome, 'aria-multiline':'true', 'aria-required':String(obrigatorio)});
        campo.required = false;
        campo.removeAttribute('maxlength');
        campo.form.addEventListener('submit', evento => {
            const codigo = editor.summernote('code');
            const doc = document.createElement('template');
            doc.innerHTML = codigo;
            const vazio = !doc.content.textContent.replace(/[\s\u200B]/g, '');
            campo.value = vazio ? '' : codigo;
            if (obrigatorio && vazio) {
                evento.preventDefault();
                aviso.textContent = 'Preencha o campo ' + nome + '.';
                editor.summernote('focus');
            }
        });
    });
})();