<?php
require_once '../database/connexion.php';
$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare("DELETE FROM formation WHERE id_formation = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
} catch (PDOException $e) {
    // Clé étrangère : des étudiants ou modules sont encore rattachés
    header('Location: index.php?error=' . urlencode(
        'Suppression impossible : des étudiants ou des modules sont encore rattachés à cette formation.'));
}
exit;
