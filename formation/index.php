<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Liste des formations';

$stmt = $pdo->query("SELECT f.*,
        (SELECT COUNT(*) FROM etudiant e WHERE e.id_formation = f.id_formation) AS nb_etudiants,
        (SELECT COUNT(*) FROM `module` m WHERE m.id_formation = f.id_formation) AS nb_modules
    FROM formation f ORDER BY f.id_formation");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>
<?php if (!empty($_GET['error'])): ?><div class="error"><?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
<div class="top"><a class="btn" href="create.php">+ Ajouter une formation</a></div>
<table>
<tr><th>ID</th><th>Titre</th><th>Niveau</th><th>Durée (h)</th><th>Étudiants</th><th>Modules</th><th>Actions</th></tr>
<?php foreach ($formations as $f): ?>
<tr>
    <td><?= $f['id_formation'] ?></td>
    <td><?= htmlspecialchars($f['titre']) ?></td>
    <td><?= htmlspecialchars($f['niveau']) ?></td>
    <td><?= $f['duree_heures'] ?></td>
    <td><?= $f['nb_etudiants'] ?></td>
    <td><?= $f['nb_modules'] ?></td>
    <td>
        <a class="btn edit" href="edit.php?id=<?= $f['id_formation'] ?>">Modifier</a>
        <a class="btn danger" href="delete.php?id=<?= $f['id_formation'] ?>" onclick="return confirm('Supprimer cette formation ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$formations): ?><tr><td colspan="7">Aucune formation.</td></tr><?php endif; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
