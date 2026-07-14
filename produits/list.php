<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$statuts_possibles = ['Disponible', 'Attribué', 'Maintenance', 'Hors service'];

$filtre_categorie = filter_input(INPUT_GET, 'categorie_id', FILTER_VALIDATE_INT);
$filtre_status    = $_GET['status'] ?? '';

if (!in_array($filtre_status, $statuts_possibles, true)) {
    $filtre_status = '';
}

$sql    = 'SELECT p.*, c.nom AS categorie_nom
           FROM produits p
           INNER JOIN categories c ON c.id = p.categorie_id
           WHERE 1 = 1';
$params = [];

if ($filtre_categorie) {
    $sql .= ' AND p.categorie_id = :categorie_id';
    $params['categorie_id'] = $filtre_categorie;
}

if ($filtre_status !== '') {
    $sql .= ' AND p.status = :status';
    $params['status'] = $filtre_status;
}

$sql .= ' ORDER BY p.nom ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();

$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom ASC')->fetchAll();

$page_title = 'Produits';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Produits</h1>

    <?php if (isset($_GET['msg'])): ?>
        <p class="<?php echo ($_GET['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </p>
    <?php endif; ?>

    <p><a href="create.php">+ Ajouter un produit</a></p>

    <form method="GET" action="list.php" class="filtres">
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id">
            <option value="">Toutes</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?php echo (int) $categorie['id']; ?>"
                    <?php echo $filtre_categorie === (int) $categorie['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($categorie['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="status">Statut</label>
        <select id="status" name="status">
            <option value="">Tous</option>
            <?php foreach ($statuts_possibles as $statut): ?>
                <option value="<?php echo htmlspecialchars($statut); ?>"
                    <?php echo $filtre_status === $statut ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($statut); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filtrer</button>
        <a href="list.php">Réinitialiser</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Marque</th>
                <th>Modèle</th>
                <th>Catégorie</th>
                <th>Asset</th>
                <th>SN</th>
                <th>État</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produits) === 0): ?>
                <tr>
                    <td colspan="10">Aucun produit ne correspond à ces critères.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?php echo htmlspecialchars($produit['id']); ?></td>
                    <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                    <td><?php echo htmlspecialchars($produit['marque']); ?></td>
                    <td><?php echo htmlspecialchars($produit['modele']); ?></td>
                    <td><?php echo htmlspecialchars($produit['categorie_nom']); ?></td>
                    <td><?php echo htmlspecialchars($produit['asset'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($produit['sn'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($produit['etat']); ?></td>
                    <td><?php echo htmlspecialchars($produit['status']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo (int) $produit['id']; ?>">Modifier</a>

                        <form method="POST" action="delete.php" class="inline-form"
                              onsubmit="return confirm('Supprimer le produit « <?php echo htmlspecialchars($produit['nom'], ENT_QUOTES); ?> » ?');">
                            <input type="hidden" name="id" value="<?php echo (int) $produit['id']; ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
require_once __DIR__ . '/../includes/footer.php';
