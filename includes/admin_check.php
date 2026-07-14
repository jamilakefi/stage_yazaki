<?php
require_once __DIR__ . '/auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ' . $prefixe_racine . 'dashboard.php');
    exit;
}
