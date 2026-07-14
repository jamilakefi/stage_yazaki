<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$error = '';
$nom   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '') {
        $error = 'Le nom de la catégorie est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $error = 'Le nom ne doit pas dépasser 100 caractères.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (nom) VALUES (:nom)');
            $stmt->execute(['nom' => $nom]);

            header('Location: list.php?msg=' . urlencode('Catégorie ajoutée avec succès.') . '&type=success');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Une catégorie avec ce nom existe déjà.';
            } else {
                $error = 'Erreur lors de l\'ajout de la catégorie.';
            }
        }
    }
}

$page_title = 'Ajouter une catégorie';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Ajouter une catégorie</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <label for="nom">Nom de la catégorie</label>
        <input type="text" id="nom" name="nom" maxlength="100" required
               value="<?php echo htmlspecialchars($nom); ?>">

        <button type="submit">Enregistrer</button>
        <a href="list.php">Annuler</a>
    </form>

<?php
require_once __DIR__ . '/../includes/footer.php';
