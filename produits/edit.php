<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

$categories_sans_suivi = ['Périphériques'];

$etats_possibles   = ['Neuf', 'Bon', 'Moyen', 'Mauvais'];
$statuts_possibles = ['Disponible', 'Attribué', 'Maintenance', 'Hors service'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: list.php?msg=' . urlencode('Produit invalide.') . '&type=error');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = :id');
$stmt->execute(['id' => $id]);
$produit = $stmt->fetch();

if (!$produit) {
    header('Location: list.php?msg=' . urlencode('Produit introuvable.') . '&type=error');
    exit;
}

$categories = $pdo->query('SELECT id, nom FROM categories ORDER BY nom ASC')->fetchAll();

$error = '';

$categorie_id = $produit['categorie_id'];
$nom          = $produit['nom'];
$marque       = $produit['marque'];
$modele       = $produit['modele'];
$asset        = $produit['asset'] ?? '';
$sn           = $produit['sn'] ?? '';
$etat         = $produit['etat'];
$status       = $produit['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $categorie_id = filter_input(INPUT_POST, 'categorie_id', FILTER_VALIDATE_INT);
    $nom          = trim($_POST['nom'] ?? '');
    $marque       = trim($_POST['marque'] ?? '');
    $modele       = trim($_POST['modele'] ?? '');
    $asset        = trim($_POST['asset'] ?? '');
    $sn           = trim($_POST['sn'] ?? '');
    $etat         = $_POST['etat'] ?? '';
    $status       = $_POST['status'] ?? '';

    $categorie_nom = '';
    foreach ($categories as $categorie) {
        if ((int) $categorie['id'] === $categorie_id) {
            $categorie_nom = $categorie['nom'];
            break;
        }
    }
    $suivi_obligatoire = $categorie_id && !in_array($categorie_nom, $categories_sans_suivi, true);

    if (!$categorie_id || $categorie_nom === '') {
        $error = 'Veuillez choisir une catégorie valide.';
    } elseif ($nom === '' || $marque === '' || $modele === '') {
        $error = 'Le nom, la marque et le modèle sont obligatoires.';
    } elseif (!in_array($etat, $etats_possibles, true)) {
        $error = 'État invalide.';
    } elseif (!in_array($status, $statuts_possibles, true)) {
        $error = 'Statut invalide.';
    } elseif ($suivi_obligatoire && ($asset === '' || $sn === '')) {
        $error = 'L\'asset et le SN sont obligatoires pour cette catégorie.';
    } else {
        $asset_bd = $asset === '' ? null : $asset;
        $sn_bd    = $sn === '' ? null : $sn;

        try {
            $stmt = $pdo->prepare(
                'UPDATE produits
                 SET categorie_id = :categorie_id, nom = :nom, marque = :marque, modele = :modele,
                     asset = :asset, sn = :sn,
                     etat = :etat, status = :status
                 WHERE id = :id'
            );
            $stmt->execute([
                'categorie_id' => $categorie_id,
                'nom'          => $nom,
                'marque'       => $marque,
                'modele'       => $modele,
                'asset'        => $asset_bd,
                'sn'           => $sn_bd,
                'etat'         => $etat,
                'status'       => $status,
                'id'           => $id,
            ]);

            header('Location: list.php?msg=' . urlencode('Produit modifié avec succès.') . '&type=success');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Cet asset ou ce SN est déjà utilisé par un autre produit.';
            } else {
                $error = 'Erreur lors de la modification du produit.';
            }
        }
    }
}

$page_title = 'Modifier un produit';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

    <h1>Modifier le produit</h1>

    <?php if ($error !== ''): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?php echo (int) $id; ?>" id="form-produit">
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?php echo (int) $categorie['id']; ?>"
                    data-suivi="<?php echo in_array($categorie['nom'], $categories_sans_suivi, true) ? '0' : '1'; ?>"
                    <?php echo ((string) $categorie_id === (string) $categorie['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($categorie['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nom">Nom du produit</label>
        <input type="text" id="nom" name="nom" required value="<?php echo htmlspecialchars($nom); ?>">

        <label for="marque">Marque</label>
        <input type="text" id="marque" name="marque" required value="<?php echo htmlspecialchars($marque); ?>">

        <label for="modele">Modèle</label>
        <input type="text" id="modele" name="modele" required value="<?php echo htmlspecialchars($modele); ?>">

        <label for="asset" id="label-asset">Asset</label>
        <input type="text" id="asset" name="asset" value="<?php echo htmlspecialchars($asset); ?>">

        <label for="sn" id="label-sn">SN</label>
        <input type="text" id="sn" name="sn" value="<?php echo htmlspecialchars($sn); ?>">

        <label for="etat">État</label>
        <select id="etat" name="etat" required>
            <?php foreach ($etats_possibles as $valeur): ?>
                <option value="<?php echo $valeur; ?>" <?php echo $etat === $valeur ? 'selected' : ''; ?>>
                    <?php echo $valeur; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="status">Statut</label>
        <select id="status" name="status" required>
            <?php foreach ($statuts_possibles as $valeur): ?>
                <option value="<?php echo $valeur; ?>" <?php echo $status === $valeur ? 'selected' : ''; ?>>
                    <?php echo $valeur; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer</button>
        <a href="list.php">Annuler</a>
    </form>

    <script src="../assets/js/produit_form.js"></script>

<?php
require_once __DIR__ . '/../includes/footer.php';
