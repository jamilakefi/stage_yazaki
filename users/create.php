<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$roles_possibles        = ['admin', 'utilisateur'];
$departements_possibles = ['Informatique', 'Production', 'Ressources Humaines', 'Qualité'];

$error = '';

$nom         = '';
$prenom      = '';
$email       = '';
$departement = '';
$role        = 'utilisateur';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom         = trim($_POST['nom'] ?? '');
    $prenom      = trim($_POST['prenom'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $password    = $_POST['password'] ?? '';
    $departement = trim($_POST['departement'] ?? '');
    $role        = $_POST['role'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || $departement === '') {
        $error = 'Tous les champs sont obligatoires (sauf indication contraire).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adresse email invalide.';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif (!in_array($departement, $departements_possibles, true)) {
        $error = 'Département invalide.';
    } elseif (!in_array($role, $roles_possibles, true)) {
        $error = 'Rôle invalide.';
    } else {
        $password_hache = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (nom, prenom, email, password, departement, role)
                 VALUES (:nom, :prenom, :email, :password, :departement, :role)'
            );
            $stmt->execute([
                'nom'         => $nom,
                'prenom'      => $prenom,
                'email'       => $email,
                'password'    => $password_hache,
                'departement' => $departement,
                'role'        => $role,
            ]);

            header('Location: list.php?msg=' . urlencode('Utilisateur ajouté avec succès.') . '&type=success');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Cette adresse email est déjà utilisée par un autre compte.';
            } else {
                $error = 'Erreur lors de l\'ajout de l\'utilisateur.';
            }
        }
    }
}

$page_title = 'Ajouter un utilisateur';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Ajouter un utilisateur</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required value="<?php echo htmlspecialchars($nom); ?>">

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required value="<?php echo htmlspecialchars($prenom); ?>">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required minlength="6">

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
