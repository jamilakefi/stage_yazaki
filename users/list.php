<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$stmt  = $pdo->query('SELECT id, nom, prenom, email, departement, role FROM users ORDER BY nom ASC, prenom ASC');
$users = $stmt->fetchAll();

$page_title = 'Utilisateurs';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Utilisateurs</h1>

    <?php if (isset($_GET['msg'])): ?>
        <p class="<?php echo ($_GET['type'] ?? '') === 'error' ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </p>
    <?php endif; ?>

    <p><a href="create.php">+ Ajouter un utilisateur</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Département</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) === 0): ?>
                <tr>
                    <td colspan="7">Aucun utilisateur enregistré.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['nom']); ?></td>
                    <td><?php echo htmlspecialchars($user['prenom']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['departement']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo (int) $user['id']; ?>">Modifier</a>

                        <?php if ((int) $user['id'] !== (int) $_SESSION['user_id']): ?>
                            <form method="POST" action="delete.php" class="inline-form"
                                  onsubmit="return confirm('Supprimer l\'utilisateur « <?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom'], ENT_QUOTES); ?> » ?');">
                                <input type="hidden" name="id" value="<?php echo (int) $user['id']; ?>">
                                <button type="submit">Supprimer</button>
                            </form>
                        <?php else: ?>
                            <em>(vous)</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php
require_once __DIR__ . '/../includes/footer.php';
