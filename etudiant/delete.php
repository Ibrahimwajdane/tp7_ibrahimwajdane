<?php
require_once '../database/connexion.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("DELETE FROM etudiant WHERE id_etudiant = :id");
$stmt->execute([':id' => $id]);
header('Location: index.php');
exit;
