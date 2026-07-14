<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$est_admin = $_SESSION['role'] === 'admin';

function est_une_date_valide(string $valeur): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $valeur);
    return $d && $d->format('Y-m-d') === $valeur;
}

$filtre_user_id    = null;
$filtre_date_debut = '';
$filtre_date_fin   = '';
$utilisateurs      = [];

$sql    = 'SELECT d.id, d.date_creation, u.id AS user_id, u.nom, u.prenom
           FROM decharges d
           INNER JOIN users u ON u.id = d.user_id
           WHERE 1 = 1';
$params = [];

if ($est_admin) {
    $utilisateurs = $pdo->query('SELECT id, nom, prenom FROM users ORDER BY nom ASC, prenom ASC')->fetchAll();

    $filtre_user_id    = filter_input(INPUT_GET, 'user_id', FILTER_VALIDATE_INT);
    $filtre_date_debut = $_GET['date_debut'] ?? '';
    $filtre_date_fin   = $_GET['date_fin'] ?? '';

    if (!est_une_date_valide($filtre_date_debut)) {
        $filtre_date_debut = '';
    }
    if (!est_une_date_valide($filtre_date_fin)) {
        $filtre_date_fin = '';
    }

    if ($filtre_user_id) {
        $sql .= ' AND d.user_id = :user_id';
        $params['user_id'] = $filtre_user_id;
    }
    if ($filtre_date_debut !== '') {
        $sql .= ' AND d.date_creation >= :date_debut';
        $params['date_debut'] = $filtre_date_debut . ' 00:00:00';
    }
    if ($filtre_date_fin !== '') {
        $sql .= ' AND d.date_creation <= :date_fin';
        $params['date_fin'] = $filtre_date_fin . ' 23:59:59';
    }
} else {
    $sql .= ' AND d.user_id = :user_id';
    $params['user_id'] = $_SESSION['user_id'];
}

$sql .= ' ORDER BY d.date_creation DESC';

$stmt      = $pdo->prepare($sql);
$stmt->execute($params);
$decharges = $stmt->fetchAll();

$stmt_produits = $pdo->prepare(
    'SELECT p.nom, p.marque, p.modele, p.asset, p.sn
     FROM decharge_produits dp
     INNER JOIN produits p ON p.id = dp.produit_id
     WHERE dp.decharge_id = :decharge_id
     ORDER BY p.nom ASC'
);

$page_title = 'Historique des décharges';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1><?php echo $est_admin ? 'Historique des décharges' : 'Mes décharges'; ?></h1>

    <?php if ($est_admin): ?>
        <form method="GET" action="history.php" class="filtres">
            <label for="user_id">Employé</label>
            <select id="user_id" name="user_id">
                <option value="">Tous</option>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <option value="<?php echo (int) $utilisateur['id']; ?>"
                        <?php echo $filtre_user_id === (int) $utilisateur['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="date_debut">Du</label>
            <input type="date" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($filtre_date_debut); ?>">

            <label for="date_fin">Au</label>
            <input type="date" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($filtre_date_fin); ?>">

            <button type="submit">Filtrer</button>
            <a href="history.php">Réinitialiser</a>
        </form>
    <?php endif; ?>

    <?php if (count($decharges) === 0): ?>
        <p>Aucune décharge à afficher.</p>
    <?php endif; ?>

    <?php foreach ($decharges as $decharge): ?>
        <?php
        $stmt_produits->execute(['decharge_id' => $decharge['id']]);
        $produits = $stmt_produits->fetchAll();
        ?>
        <table class="decharge-recap">
            <thead>
                <tr>
                    <th>Décharge n°<?php echo (int) $decharge['id']; ?></th>
                    <?php if ($est_admin): ?>
                        <th><?php echo htmlspecialchars($decharge['prenom'] . ' ' . $decharge['nom']); ?></th>
                    <?php endif; ?>
                    <th><?php echo htmlspecialchars(date('d/m/Y à H:i', strtotime($decharge['date_creation']))); ?></th>
                    <th>
                        <a href="print.php?id=<?php echo (int) $decharge['id']; ?>" target="_blank">Réimprimer</a>
                    </th>
                </tr>
            </thead>
        </table>

        <details>
            <summary>Voir le détail (<?php echo count($produits); ?> produit<?php echo count($produits) > 1 ? 's' : ''; ?>)</summary>
            <table class="produits">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                        <th>Asset</th>
                        <th>SN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                            <td><?php echo htmlspecialchars($produit['marque']); ?></td>
                            <td><?php echo htmlspecialchars($produit['modele']); ?></td>
                            <td><?php echo $produit['asset'] !== null ? htmlspecialchars($produit['asset']) : ''; ?></td>
                            <td><?php echo $produit['sn'] !== null ? htmlspecialchars($produit['sn']) : ''; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </details>

        <hr>
    <?php endforeach; ?>

<?php
require_once __DIR__ . '/../includes/footer.php';
