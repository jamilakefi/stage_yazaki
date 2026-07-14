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

    $stmt = $pdo->prepare('SELECT statut FROM demandes WHERE id = :id FOR UPDATE');
    $stmt->execute(['id' => $demande_id]);
    $demande = $stmt->fetch();

    if (!$demande) {
        throw new Exception('Demande introuvable.');
    }
    if ($demande['statut'] !== 'En attente') {
        throw new Exception('Cette demande a déjà été traitée.');
    }

    $stmt = $pdo->prepare("UPDATE demandes SET statut = 'Refusée' WHERE id = :id");
    $stmt->execute(['id' => $demande_id]);

    $pdo->commit();

    header('Location: list.php?msg=' . urlencode('Demande refusée.') . '&type=success');
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: list.php?msg=' . urlencode($e->getMessage()) . '&type=error');
    exit;
}
