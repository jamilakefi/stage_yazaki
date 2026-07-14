<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$page_title = 'Catégories';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

$stmt = $pdo->query('SELECT id, nom FROM categories ORDER BY nom ASC');
$categories = $stmt->fetchAll();
?>

    <h1>Catégories de matériel</h1>

    <?php if (isset($_GET['msg'])): ?>
        <p class="<?php echo ($_GET['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </p>
    <?php endif; ?>

    <p><a href="create.php">+ Ajouter une catégorie</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($categories) === 0): ?>
                <tr>
                    <td colspan="3">Aucune catégorie enregistrée.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($categories as $categorie): ?>
                <tr>
                    <td><?php echo htmlspecialchars($categorie['id']); ?></td>
                    <td><?php echo htmlspecialchars($categorie['nom']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo (int) $categorie['id']; ?>">Modifier</a>

                        <form method="POST" action="delete.php" class="inline-form"
                              onsubmit="return confirm('Supprimer la catégorie « <?php echo htmlspecialchars($categorie['nom'], ENT_QUOTES); ?> » ?');">
                            <input type="hidden" name="id" value="<?php echo (int) $categorie['id']; ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
require_once __DIR__ . '/../includes/footer.php';
