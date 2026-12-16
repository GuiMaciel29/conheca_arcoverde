<?php
require_once __DIR__ . '/session.php';
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
if (($_SESSION['usuario_nivel'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}
