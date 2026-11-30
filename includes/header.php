<?php /* Variables attendues : $base (chemin vers la racine), $title */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> - Centre de formation</title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<nav>
    <a href="<?= $base ?>index.php">Accueil</a>
    <a href="<?= $base ?>formation/index.php">Formations</a>
    <a href="<?= $base ?>etudiant/index.php">Étudiants</a>
    <a href="<?= $base ?>module/index.php">Modules</a>
</nav>
<main>
<h1><?= htmlspecialchars($title) ?></h1>
