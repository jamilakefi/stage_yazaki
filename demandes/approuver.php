<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$demande_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$demande_id) {
    header('Location: list.php?msg=' . urlencode('Demande invalide.') . '&type=error');
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('SELECT user_id, statut FROM demandes WHERE id = :id FOR UPDATE');
    $stmt->execute(['id' => $demande_id]);
    $demande = $stmt->fetch();

    if (!$demande) {
        throw new Exception('Demande introuvable.');
    }
    if ($demande['statut'] !== 'En attente') {
        throw new Exception('Cette demande a déjà été traitée.');
    }

    $stmt = $pdo->prepare('SELECT produit_id FROM demande_produits WHERE demande_id = :id');
    $stmt->execute(['id' => $demande_id]);
    $produit_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($produit_ids === []) {
        throw new Exception('Cette demande ne contient aucun produit.');
    }

    $stmt = $pdo->prepare('INSERT INTO decharges (user_id, demande_id) VALUES (:user_id, :demande_id)');
    $stmt->execute(['user_id' => $demande['user_id'], 'demande_id' => $demande_id]);
    $decharge_id = $pdo->lastInsertId();

    foreach ($produit_ids as $produit_id) {
        $stmt = $pdo->prepare(
            "UPDATE produits SET status = 'Attribué' WHERE id = :id AND status = 'Disponible'"
        );
        $stmt->execute(['id' => $produit_id]);

        if ($stmt->rowCount() !== 1) {
            throw new Exception("Un des produits de cette demande n'est plus disponible. Approbation annulée.");
        }

        $stmt = $pdo->prepare(
            'INSERT INTO decharge_produits (decharge_id, produit_id) VALUES (:decharge_id, :produit_id)'
        );
        $stmt->execute(['decharge_id' => $decharge_id, 'produit_id' => $produit_id]);
    }

    $stmt = $pdo->prepare("UPDATE demandes SET statut = 'Approuvée' WHERE id = :id");
    $stmt->execute(['id' => $demande_id]);

    $pdo->commit();

    header('Location: list.php?msg=' . urlencode('Demande approuvée : la décharge a été créée.') . '&type=success');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: list.php?msg=' . urlencode($e->getMessage()) . '&type=error');
    exit;
}
