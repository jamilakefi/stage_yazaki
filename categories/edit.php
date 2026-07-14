<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: list.php?msg=' . urlencode('Catégorie invalide.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare('SELECT id, nom FROM categories WHERE id = :id');
$stmt->execute(['id' => $id]);
$categorie = $stmt->fetch();

if (!$categorie) {
    header('Location: list.php?msg=' . urlencode('Catégorie introuvable.') . '&type=error');
    exit;
}

$error = '';
$nom   = $categorie['nom'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');

    if ($nom === '') {
        $error = 'Le nom de la catégorie est obligatoire.';
    } elseif (mb_strlen($nom) > 100) {
        $error = 'Le nom ne doit pas dépasser 100 caractères.';
    } else {
        try {
            $stmt = $pdo->prepare('UPDATE categories SET nom = :nom WHERE id = :id');
            $stmt->execute(['nom' => $nom, 'id' => $id]);

            header('Location: list.php?msg=' . urlencode('Catégorie modifiée avec succès.') . '&type=success');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Une catégorie avec ce nom existe déjà.';
            } else {
                $error = 'Erreur lors de la modification de la catégorie.';
            }
        }
    }
}

$page_title = 'Modifier une catégorie';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Modifier la catégorie</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo (int) $id; ?>">
        <label for="nom">Nom de la catégorie</label>
        <input type="text" id="nom" name="nom" maxlength="100" required
               value="<?php echo htmlspecialchars($nom); ?>">

        <button type="submit">Enregistrer</button>
        <a href="list.php">Annuler</a>
    </form>

<?php
require_once __DIR__ . '/../includes/footer.php';
