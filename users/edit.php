<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$roles_possibles        = ['admin', 'utilisateur'];
$departements_possibles = ['Informatique', 'Production', 'Ressources Humaines', 'Qualité'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: list.php?msg=' . urlencode('Utilisateur invalide.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute(['id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: list.php?msg=' . urlencode('Utilisateur introuvable.') . '&type=error');
    exit;
}

$error = '';

$nom         = $user['nom'];
$prenom      = $user['prenom'];
$email       = $user['email'];
$departement = $user['departement'];
$role        = $user['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom         = trim($_POST['nom'] ?? '');
    $prenom      = trim($_POST['prenom'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $departement = trim($_POST['departement'] ?? '');
    $role        = $_POST['role'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || $departement === '') {
        $error = 'Tous les champs sont obligatoires (sauf le mot de passe).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } elseif ($password !== '' && strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif (!in_array($departement, $departements_possibles, true)) {
        $error = 'Département invalide.';
    } elseif (!in_array($role, $roles_possibles, true)) {
        $error = 'Rôle invalide.';
    } elseif ($role !== 'admin' && (int) $id === (int) $_SESSION['user_id']) {
        $error = 'Vous ne pouvez pas retirer votre propre rôle administrateur.';
    } else {
        try {
            if ($password !== '') {
                $password_hache = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    'UPDATE users
                     SET nom = :nom, prenom = :prenom, email = :email, password = :password,
                         departement = :departement, role = :role
                     WHERE id = :id'
                );
                $stmt->execute([
                    'nom'         => $nom,
                    'prenom'      => $prenom,
                    'email'       => $email,
                    'password'    => $password_hache,
                    'departement' => $departement,
                    'role'        => $role,
                    'id'          => $id,
                ]);
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE users
                     SET nom = :nom, prenom = :prenom, email = :email,
                         departement = :departement, role = :role
                     WHERE id = :id'
                );
                $stmt->execute([
                    'nom'         => $nom,
                    'prenom'      => $prenom,
                    'email'       => $email,
                    'departement' => $departement,
                    'role'        => $role,
                    'id'          => $id,
                ]);
            }

            header('Location: list.php?msg=' . urlencode('Utilisateur modifié avec succès.') . '&type=success');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Cette adresse email est déjà utilisée par un autre compte.';
            } else {
                $error = 'Erreur lors de la modification de l\'utilisateur.';
            }
        }
    }
}

$page_title = 'Modifier un utilisateur';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Modifier l'utilisateur</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo (int) $id; ?>">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required value="<?php echo htmlspecialchars($nom); ?>">

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required value="<?php echo htmlspecialchars($prenom); ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">

        <label for="password">Nouveau mot de passe (laisser vide pour ne pas le changer)</label>
        <input type="password" id="password" name="password" minlength="6">

        <label for="departement">Département</label>
        <select id="departement" name="departement" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($departements_possibles as $valeur): ?>
                <option value="<?php echo htmlspecialchars($valeur); ?>" <?php echo $departement === $valeur ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($valeur); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="role">Rôle</label>
        <select id="role" name="role" required>
            <?php foreach ($roles_possibles as $valeur): ?>
                <option value="<?php echo $valeur; ?>" <?php echo $role === $valeur ? 'selected' : ''; ?>>
                    <?php echo $valeur; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer</button>
        <a href="list.php">Annuler</a>
    </form>

<?php
require_once __DIR__ . '/../includes/footer.php';
