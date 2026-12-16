<?php
require_once __DIR__ . '/session.php';
$base = $base ?? '';
$arquivoSite = basename($_SERVER['SCRIPT_NAME'] ?? '');
$homeSite = !empty($paginaInicial) || ($arquivoSite === 'index.php' && $base === '');
$logadoSite = isset($_SESSION['usuario_id']);
$adminSite = $logadoSite && ($_SESSION['usuario_nivel'] ?? '') === 'admin';
