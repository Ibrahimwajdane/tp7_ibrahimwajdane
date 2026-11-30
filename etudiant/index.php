<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Liste des étudiants';

// Jointure : afficher le titre de la formation et non son identifiant
$stmt = $pdo->query("SELECT e.*, f.titre AS formation
                     FROM etudiant e
                     INNER JOIN formation f ON e.id_formation = f.id_formation
                     ORDER BY e.id_etudiant");
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>
<div class="top"><a class="btn" href="create.php">+ Ajouter un étudiant</a></div>
<table>
<tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Naissance</th><th>Formation</th><th>Actions</th></tr>
<?php foreach ($etudiants as $e): ?>
<tr>
    <td><?= $e['id_etudiant'] ?></td>
    <td><?= htmlspecialchars($e['nom']) ?></td>
    <td><?= htmlspecialchars($e['prenom']) ?></td>
    <td><?= htmlspecialchars($e['email']) ?></td>
    <td><?= htmlspecialchars($e['date_naissance'] ?? '') ?></td>
    <td><?= htmlspecialchars($e['formation']) ?></td>
    <td>
        <a class="btn edit" href="edit.php?id=<?= $e['id_etudiant'] ?>">Modifier</a>
        <a class="btn danger" href="delete.php?id=<?= $e['id_etudiant'] ?>" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$etudiants): ?><tr><td colspan="7">Aucun étudiant.</td></tr><?php endif; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
