<?php
// Mantém os links antigos apontando para o único formulário de login.
header('Location: admin/login.php', true, 303);
exit;
