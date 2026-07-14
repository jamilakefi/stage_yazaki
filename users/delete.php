<?php
require_once __DIR__ . '/../includes/admin_check.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: list.php?msg=' . urlencode('Utilisateur invalide.') . '&type=error');
    exit;
}

if ((int) $id === (int) $_SESSION['user_id']) {
    header('Location: list.php?msg=' . urlencode('Vous ne pouvez pas supprimer votre propre compte.') . '&type=error');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);

    if ($stmt->rowCount() === 0) {
        header('Location: list.php?msg=' . urlencode('Utilisateur introuvable.') . '&type=error');
        exit;
    }

    header('Location: list.php?msg=' . urlencode('Utilisateur supprimé avec succès.') . '&type=success');
    exit;
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        header('Location: list.php?msg=' . urlencode('Impossible de supprimer : cet utilisateur a des décharges enregistrées.') . '&type=error');
    } else {
        header('Location: list.php?msg=' . urlencode('Erreur lors de la suppression.') . '&type=error');
    }
    exit;
}
