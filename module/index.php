<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Liste des modules';

$stmt = $pdo->query("SELECT m.*, f.titre AS formation
                     FROM `module` m
                     INNER JOIN formation f ON m.id_formation = f.id_formation
                     ORDER BY f.titre, m.id_module");
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>
<div class="top"><a class="btn" href="create.php">+ Ajouter un module</a></div>
<table>
<tr><th>ID</th><th>Intitulé</th><th>Volume (h)</th><th>Coefficient</th><th>Formation</th><th>Actions</th></tr>
<?php foreach ($modules as $m): ?>
<tr>
    <td><?= $m['id_module'] ?></td>
    <td><?= htmlspecialchars($m['intitule']) ?></td>
    <td><?= $m['volume_horaire'] ?></td>
    <td><?= $m['coefficient'] ?></td>
    <td><?= htmlspecialchars($m['formation']) ?></td>
    <td>
        <a class="btn edit" href="edit.php?id=<?= $m['id_module'] ?>">Modifier</a>
        <a class="btn danger" href="delete.php?id=<?= $m['id_module'] ?>" onclick="return confirm('Supprimer ce module ?')">Supprimer</a>
    </td>
</tr>
<?php endforeach; ?>
<?php if (!$modules): ?><tr><td colspan="6">Aucun module.</td></tr><?php endif; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
