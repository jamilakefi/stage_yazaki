<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Email ou mot de passe incorrect.';
        } else {
            session_regenerate_id(true);

            $_SESSION['user_id']     = $user['id'];
            $_SESSION['nom']         = $user['nom'];
            $_SESSION['prenom']      = $user['prenom'];
            $_SESSION['role']        = $user['role'];
            $_SESSION['departement'] = $user['departement'];

            switch ($user['role']) {
                case 'admin':
                    header('Location: dashboard.php');
                    break;
                case 'utilisateur':
                    header('Location: dashboard.php');
                    break;
                default:
                    header('Location: dashboard.php');
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Décharges Yazaki</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">

    <form class="login-form" method="POST" action="login.php" novalidate>
        <img class="login-logo" src="assets/images/logo-yazaki.png" alt="Yazaki">
        <h1>Décharges Yazaki</h1>
        <h2>Connexion</h2>

        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required
               value="<?php echo htmlspecialchars($email ?? ''); ?>">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>
    </form>

    <script src="assets/js/login.js"></script>
</body>
</html>
