<?php
$page_courante = basename($_SERVER['PHP_SELF']);

function lien_actif(string $fichier, string $page_courante): string
{
    return $fichier === $page_courante ? 'active' : '';
}
?>
<nav class="sidebar">
    <ul>
        <li>
            <a class="<?php echo lien_actif('dashboard.php', $page_courante); ?>" href="<?php echo $prefixe_racine; ?>dashboard.php">
                Tableau de bord
            </a>
        </li>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <li>
                <a href="<?php echo $prefixe_racine; ?>users/list.php">
                    Utilisateurs
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>categories/list.php">
                    Catégories
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>produits/list.php">
                    Produits
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>demandes/create.php">
                    Faire une demande
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>demandes/list.php">
                    Gestion des demandes
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>decharges/history.php">
                    Décharges
                </a>
            </li>
        <?php else: ?>
            <li>
                <a href="<?php echo $prefixe_racine; ?>demandes/create.php">
                    Faire une demande
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>demandes/list.php">
                    Mes demandes
                </a>
            </li>
            <li>
                <a href="<?php echo $prefixe_racine; ?>decharges/history.php">
                    Mes décharges
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<main class="content">
