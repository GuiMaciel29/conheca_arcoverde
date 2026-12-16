<?php
require_once __DIR__ . '/../../includes/session.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarCsrf();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    session_destroy();
}
header('Location: login.php');
exit;
