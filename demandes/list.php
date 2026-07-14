<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$est_admin = $_SESSION['role'] === 'admin';

$sql = "SELECT d.id, d.date_creation, d.statut, u.nom, u.prenom, dc.id AS decharge_id
        FROM demandes d
        INNER JOIN users u ON u.id = d.user_id
        LEFT JOIN decharges dc ON dc.demande_id = d.id
        WHERE 1 = 1";
$params = [];

if (!$est_admin) {
    $sql .= ' AND d.user_id = :user_id';
    $params['user_id'] = $_SESSION['user_id'];
}

$sql .= ' ORDER BY d.date_creation DESC';

$stmt     = $pdo->prepare($sql);
$stmt->execute($params);
$demandes = $stmt->fetchAll();

$stmt_produits = $pdo->prepare(
    'SELECT p.nom, p.marque, p.modele
     FROM demande_produits dp
     INNER JOIN produits p ON p.id = dp.produit_id
     WHERE dp.demande_id = :demande_id
     ORDER BY p.nom ASC'
);

$page_title = $est_admin ? 'Gestion des demandes' : 'Mes demandes';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1><?php echo $est_admin ? 'Gestion des demandes' : 'Mes demandes'; ?></h1>

    <?php if (isset($_GET['msg'])): ?>
        <p class="<?php echo ($_GET['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </p>
    <?php endif; ?>

    <?php if (count($demandes) === 0): ?>
        <p>Aucune demande à afficher.</p>
    <?php endif; ?>

    <?php foreach ($demandes as $demande): ?>
        <?php
        $stmt_produits->execute(['demande_id' => $demande['id']]);
        $produits = $stmt_produits->fetchAll();

        $classe_statut = [
            'En attente' => '',
            'Approuvée'  => 'success',
            'Refusée'    => 'error',
        ][$demande['statut']] ?? '';
        ?>
        <table class="decharge-recap">
            <thead>
                <tr>
                    <th>Demande n°<?php echo (int) $demande['id']; ?></th>
                    <?php if ($est_admin): ?>
                        <th><?php echo htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']); ?></th>
                    <?php endif; ?>
                    <th><?php echo htmlspecialchars(date('d/m/Y à H:i', strtotime($demande['date_creation']))); ?></th>
                    <th>
                        <?php if ($classe_statut !== ''): ?>
                            <span class="<?php echo $classe_statut; ?>"><?php echo htmlspecialchars($demande['statut']); ?></span>
                        <?php else: ?>
                            <?php echo htmlspecialchars($demande['statut']); ?>
                        <?php endif; ?>
                    </th>
                    <th>
                        <?php if ($demande['statut'] === 'Approuvée' && $demande['decharge_id']): ?>
                            <a href="../decharges/print.php?id=<?php echo (int) $demande['decharge_id']; ?>" target="_blank">Imprimer la décharge</a>
                        <?php elseif ($est_admin && $demande['statut'] === 'En attente'): ?>
                            <form method="POST" action="approuver.php" class="inline-form">
                                <input type="hidden" name="id" value="<?php echo (int) $demande['id']; ?>">
                                <button type="submit">Approuver</button>
                            </form>
                            <form method="POST" action="refuser.php" class="inline-form"
                                  onsubmit="return confirm('Refuser cette demande ?');">
                                <input type="hidden" name="id" value="<?php echo (int) $demande['id']; ?>">
                                <button type="submit">Refuser</button>
                            </form>
                        <?php endif; ?>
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
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                            <td><?php echo htmlspecialchars($produit['marque']); ?></td>
                            <td><?php echo htmlspecialchars($produit['modele']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </details>

        <hr>
    <?php endforeach; ?>

<?php
require_once __DIR__ . '/../includes/footer.php';
