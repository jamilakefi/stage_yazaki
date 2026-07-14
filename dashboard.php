<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$est_admin = $_SESSION['role'] === 'admin';

$statuts_possibles = ['Disponible', 'Attribué', 'Maintenance', 'Hors service'];

$stmt          = $pdo->query('SELECT status, COUNT(*) AS total FROM produits GROUP BY status');
$comptes_bruts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$produits_par_statut = [];
foreach ($statuts_possibles as $statut) {
    $produits_par_statut[$statut] = $comptes_bruts[$statut] ?? 0;
}

if ($est_admin) {
    $stmt = $pdo->query(
        'SELECT COUNT(*) FROM decharges
         WHERE YEAR(date_creation) = YEAR(CURDATE()) AND MONTH(date_creation) = MONTH(CURDATE())'
    );
    $decharges_ce_mois = (int) $stmt->fetchColumn();
} else {
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM decharges
         WHERE user_id = :user_id
           AND YEAR(date_creation) = YEAR(CURDATE()) AND MONTH(date_creation) = MONTH(CURDATE())'
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $decharges_ce_mois = (int) $stmt->fetchColumn();
}

if ($est_admin) {
    $stmt = $pdo->query(
        'SELECT d.id, d.date_creation, u.nom, u.prenom
         FROM decharges d
         INNER JOIN users u ON u.id = d.user_id
         ORDER BY d.date_creation DESC
         LIMIT 5'
    );
    $dernieres_decharges = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT d.id, d.date_creation
         FROM decharges d
         WHERE d.user_id = :user_id
         ORDER BY d.date_creation DESC
         LIMIT 5'
    );
    $stmt->execute(['user_id' => $_SESSION['user_id']]);
    $dernieres_decharges = $stmt->fetchAll();
}

$page_title = 'Tableau de bord';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

    <h1>Tableau de bord</h1>
    <p>
        Bonjour <?php echo htmlspecialchars($_SESSION['prenom']); ?>,
        vous êtes connecté en tant que
        <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong>.
    </p>

    <h2>Matériel par statut</h2>
    <table class="stats-produits">
        <thead>
            <tr>
                <?php foreach ($statuts_possibles as $statut): ?>
                    <th><?php echo htmlspecialchars($statut); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($statuts_possibles as $statut): ?>
                    <td><?php echo (int) $produits_par_statut[$statut]; ?></td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>

    <h2><?php echo $est_admin ? 'Décharges créées ce mois-ci (tous employés)' : 'Mes décharges créées ce mois-ci'; ?></h2>
    <p class="chiffre-cle"><?php echo $decharges_ce_mois; ?></p>

    <h2><?php echo $est_admin ? 'Dernières décharges' : 'Mes dernières décharges'; ?></h2>

    <?php if (count($dernieres_decharges) === 0): ?>
        <p>Aucune décharge pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <?php if ($est_admin): ?>
                        <th>Employé</th>
                    <?php endif; ?>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dernieres_decharges as $decharge): ?>
                    <tr>
                        <td><?php echo (int) $decharge['id']; ?></td>
                        <?php if ($est_admin): ?>
                            <td><?php echo htmlspecialchars($decharge['prenom'] . ' ' . $decharge['nom']); ?></td>
                        <?php endif; ?>
                        <td><?php echo htmlspecialchars(date('d/m/Y à H:i', strtotime($decharge['date_creation']))); ?></td>
                        <td><a href="decharges/print.php?id=<?php echo (int) $decharge['id']; ?>" target="_blank">Voir / imprimer</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Accès rapide</h2>
    <ul class="liens-rapides">
        <?php if ($est_admin): ?>
            <li><a href="users/list.php">Gérer les utilisateurs</a></li>
            <li><a href="categories/list.php">Gérer les catégories</a></li>
            <li><a href="produits/list.php">Gérer les produits</a></li>
            <li><a href="demandes/list.php">Gérer les demandes</a></li>
            <li><a href="decharges/history.php">Historique des décharges</a></li>
        <?php else: ?>
            <li><a href="demandes/create.php">Faire une demande de matériel</a></li>
            <li><a href="demandes/list.php">Voir mes demandes</a></li>
            <li><a href="decharges/history.php">Voir mes décharges</a></li>
        <?php endif; ?>
    </ul>

<?php
require_once __DIR__ . '/includes/footer.php';
