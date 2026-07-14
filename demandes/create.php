<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$error   = '';
$success = '';

$sql_produits_disponibles =
    "SELECT p.id, p.nom, p.marque, p.modele, p.asset, c.nom AS categorie_nom
     FROM produits p
     INNER JOIN categories c ON c.id = p.categorie_id
     WHERE p.status = 'Disponible'
       AND NOT EXISTS (
           SELECT 1
           FROM demande_produits dp
           INNER JOIN demandes d ON d.id = dp.demande_id
           WHERE dp.produit_id = p.id AND d.statut = 'En attente'
       )
     ORDER BY c.nom ASC, p.nom ASC";

$produits_disponibles = $pdo->query($sql_produits_disponibles)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $produits_selectionnes = $_POST['produits'] ?? [];
    $produits_selectionnes = array_filter($produits_selectionnes, function ($valeur) {
        return filter_var($valeur, FILTER_VALIDATE_INT) !== false;
    });
    $produits_selectionnes = array_unique(array_map('intval', $produits_selectionnes));

    if (count($produits_selectionnes) === 0) {
        $error = 'Veuillez sélectionner au moins un produit.';
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO demandes (user_id) VALUES (:user_id)');
            $stmt->execute(['user_id' => $_SESSION['user_id']]);
            $demande_id = $pdo->lastInsertId();

            $stmt_verifier = $pdo->prepare(
                "SELECT p.id
                 FROM produits p
                 WHERE p.id = :id
                   AND p.status = 'Disponible'
                   AND NOT EXISTS (
                       SELECT 1
                       FROM demande_produits dp
                       INNER JOIN demandes d ON d.id = dp.demande_id
                       WHERE dp.produit_id = p.id AND d.statut = 'En attente'
                   )
                 FOR UPDATE"
            );
            $stmt_lier = $pdo->prepare(
                'INSERT INTO demande_produits (demande_id, produit_id) VALUES (:demande_id, :produit_id)'
            );

            foreach ($produits_selectionnes as $produit_id) {
                $stmt_verifier->execute(['id' => $produit_id]);

                if ($stmt_verifier->fetch() === false) {
                    throw new Exception("Un des produits sélectionnés n'est plus disponible. Veuillez recommencer.");
                }

                $stmt_lier->execute(['demande_id' => $demande_id, 'produit_id' => $produit_id]);
            }

            $pdo->commit();

            header('Location: create.php?msg=' . urlencode('Demande envoyée avec succès. En attente de validation par un administrateur.') . '&type=success');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();

            $produits_disponibles = $pdo->query($sql_produits_disponibles)->fetchAll();
        }
    }
}

$page_title = 'Nouvelle demande';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Nouvelle demande de matériel</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['msg'])): ?>
        <p class="<?php echo ($_GET['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </p>
    <?php endif; ?>

    <p>
        Sélectionnez le matériel souhaité puis envoyez votre demande. Un administrateur
        devra l'approuver avant qu'une décharge ne soit générée.
    </p>

    <form method="POST" action="create.php" class="form-large">

        <?php if (count($produits_disponibles) === 0): ?>
            <p>Aucun produit disponible pour le moment.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Nom</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                        <th>Catégorie</th>
                        <th>Asset</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits_disponibles as $produit): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="produits[]"
                                       id="produit-<?php echo (int) $produit['id']; ?>"
                                       value="<?php echo (int) $produit['id']; ?>">
                            </td>
                            <td>
                                <label for="produit-<?php echo (int) $produit['id']; ?>">
                                    <?php echo htmlspecialchars($produit['nom']); ?>
                                </label>
                            </td>
                            <td><?php echo htmlspecialchars($produit['marque']); ?></td>
                            <td><?php echo htmlspecialchars($produit['modele']); ?></td>
                            <td><?php echo htmlspecialchars($produit['categorie_nom']); ?></td>
                            <td><?php echo htmlspecialchars($produit['asset'] ?? '—'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit">Envoyer la demande</button>
        <?php endif; ?>
    </form>

<?php
require_once __DIR__ . '/../includes/footer.php';
