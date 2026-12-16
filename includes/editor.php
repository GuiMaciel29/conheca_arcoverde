<!-- Summernote Lite usa a própria interface e convive com o Bootstrap 5. -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css">
<style>
.note-editor.note-frame {background:white;color:#212529;max-width:100%}
.note-editor .note-toolbar {display:flex;flex-wrap:wrap;gap:3px}
.note-editor .note-editable {overflow-wrap:anywhere}
.note-editor .note-editable:focus {outline:3px solid #1669b2;outline-offset:-3px}
.note-editor .note-editable table {width:100%}
.note-editor .note-editable td {border:1px solid #999;padding:6px}
.note-editor.fullscreen {z-index:1040}
</style>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/lang/summernote-pt-BR.min.js"></script>
<script src="<?= e($base ?? '../') ?>assets/js/editor.js"></script>