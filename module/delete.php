<?php
require_once '../database/connexion.php';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("DELETE FROM `module` WHERE id_module = :id");
$stmt->execute([':id' => $id]);
header('Location: index.php');
exit;
