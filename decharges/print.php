<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$decharge = null;

if ($id) {
    $stmt = $pdo->prepare(
        'SELECT d.id, d.date_creation, u.id AS user_id, u.nom, u.prenom, u.departement
         FROM decharges d
         INNER JOIN users u ON u.id = d.user_id
         WHERE d.id = :id'
    );
    $stmt->execute(['id' => $id]);
    $decharge = $stmt->fetch();
}

$autorise = $decharge && ($_SESSION['role'] === 'admin' || (int) $decharge['user_id'] === (int) $_SESSION['user_id']);

if (!$decharge || !$autorise) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Décharge introuvable</title>
    </head>
    <body>
        <p>Cette décharge n'existe pas ou vous n'avez pas le droit de l'afficher.</p>
        <p><a href="../dashboard.php">Retour au tableau de bord</a></p>
    </body>
    </html>
    <?php
    exit;
}

$stmt = $pdo->prepare(
    'SELECT p.nom, p.marque, p.modele, p.asset, p.sn
     FROM decharge_produits dp
     INNER JOIN produits p ON p.id = dp.produit_id
     WHERE dp.decharge_id = :decharge_id
     ORDER BY p.nom ASC'
);
$stmt->execute(['decharge_id' => $decharge['id']]);
$produits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Décharge n°<?php echo (int) $decharge['id']; ?> - Yazaki</title>
    <link rel="stylesheet" href="../assets/css/print.css">
</head>
<body>

    <button type="button" class="no-print bouton-imprimer" onclick="window.print()">Imprimer</button>

    <div class="feuille">

        <div class="entete-document">
            <img class="logo" src="../assets/images/logo-yazaki.png" alt="Yazaki">
        </div>

        <p class="intro">
            Je soussigné Mr
            <span class="nom-employe"><?php echo htmlspecialchars($decharge['prenom'] . ' ' . $decharge['nom']); ?></span>
            certifie avoir reçu de la Société Yazaki Automotive Products Tunisia (YAPT) :
        </p>

        <table class="produits">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Asset / SN</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                        <td><?php echo htmlspecialchars($produit['marque']); ?></td>
                        <td><?php echo htmlspecialchars($produit['modele']); ?></td>
                        <td>
                            <?php if ($produit['asset'] !== null): ?>
                                <div>Asset : <?php echo htmlspecialchars($produit['asset']); ?></div>
                            <?php endif; ?>
                            <?php if ($produit['sn'] !== null): ?>
                                <div>SN : <?php echo htmlspecialchars($produit['sn']); ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="pied-document">
            <p>Date : <?php echo htmlspecialchars(date('d/m/Y', strtotime($decharge['date_creation']))); ?></p>
            <div class="ligne-signature"></div>
            <p>Signature</p>
        </div>

    </div>

</body>
</html>
