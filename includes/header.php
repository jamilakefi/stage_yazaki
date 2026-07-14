<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Décharges Yazaki<?php echo isset($page_title) ? ' - ' . htmlspecialchars($page_title) : ''; ?></title>
    <link rel="stylesheet" href="<?php echo $prefixe_racine; ?>assets/css/style.css">
</head>
<body>

<header class="topbar">
    <img class="topbar-logo" src="<?php echo $prefixe_racine; ?>assets/images/logo-yazaki.png" alt="Yazaki">
    <div class="topbar-user">
        Connecté : <strong><?php echo htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']); ?></strong>
        (<?php echo htmlspecialchars($_SESSION['role']); ?>)
        &nbsp;|&nbsp;
        <a href="<?php echo $prefixe_racine; ?>logout.php">Déconnexion</a>
    </div>
</header>

<div class="layout">
