<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Modifier une formation';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM formation WHERE id_formation = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) { header('Location: index.php?error=' . urlencode('Formation introuvable.')); exit; }
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['titre', 'niveau', 'duree_heures', 'description'] as $k) { $data[$k] = trim($_POST[$k] ?? ''); }
    if ($data['titre'] === '')  $errors[] = 'Le titre est obligatoire.';
    if ($data['niveau'] === '') $errors[] = 'Le niveau est obligatoire.';
    if (!ctype_digit((string)$data['duree_heures']) || (int)$data['duree_heures'] <= 0) $errors[] = 'La durée doit être un entier positif.';

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE formation SET titre = :titre, niveau = :niveau,
                               duree_heures = :duree, description = :description
                               WHERE id_formation = :id");
        $stmt->execute([
            ':titre' => $data['titre'], ':niveau' => $data['niveau'],
            ':duree' => (int)$data['duree_heures'], ':description' => $data['description'], ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
require_once '../includes/header.php';
?>
<?php foreach ($errors as $e): ?><div class="error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<form method="post">
    <label>Titre</label><input type="text" name="titre" value="<?= htmlspecialchars($data['titre']) ?>" required>
    <label>Niveau</label>
    <select name="niveau" required>
        <?php foreach (['Licence', 'Master', 'Certification', 'Formation continue'] as $n): ?>
        <option <?= $data['niveau'] === $n ? 'selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
    </select>
    <label>Durée (heures)</label><input type="number" min="1" name="duree_heures" value="<?= htmlspecialchars($data['duree_heures']) ?>" required>
    <label>Description</label><textarea name="description" rows="4"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
    <p><button class="btn" type="submit">Mettre à jour</button> <a class="btn gray" href="index.php">Annuler</a></p>
</form>
<?php require_once '../includes/footer.php'; ?>
