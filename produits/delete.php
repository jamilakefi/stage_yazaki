<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: list.php?msg=' . urlencode('Produit invalide.') . '&type=error');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM produits WHERE id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() === 0) {
        header('Location: list.php?msg=' . urlencode('Produit introuvable.') . '&type=error');
        exit;
    }

    header('Location: list.php?msg=' . urlencode('Produit supprimé avec succès.') . '&type=success');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        header('Location: list.php?msg=' . urlencode('Impossible de supprimer : ce produit est lié à une décharge existante.') . '&type=error');
    } else {
        header('Location: list.php?msg=' . urlencode('Erreur lors de la suppression.') . '&type=error');
    }
    exit;
}
