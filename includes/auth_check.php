<?php
$dossiers_enfants = ['users', 'produits', 'categories', 'decharges', 'demandes'];
$segments         = explode('/', trim($_SERVER['SCRIPT_NAME'], '/'));
$dossier_parent   = $segments[count($segments) - 2] ?? '';
$prefixe_racine   = in_array($dossier_parent, $dossiers_enfants, true) ? '../' : '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . $prefixe_racine . 'login.php');
    exit;
}
