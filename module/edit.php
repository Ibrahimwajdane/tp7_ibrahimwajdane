<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Modifier un module';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM `module` WHERE id_module = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) { header('Location: index.php'); exit; }
$errors = [];

$formations = $pdo->query("SELECT id_formation, titre FROM formation ORDER BY titre")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['intitule', 'volume_horaire', 'coefficient', 'id_formation'] as $k) { $data[$k] = trim($_POST[$k] ?? ''); }
    if ($data['intitule'] === '') $errors[] = "L'intitulé est obligatoire.";
    if (!ctype_digit((string)$data['volume_horaire']) || (int)$data['volume_horaire'] <= 0) $errors[] = 'Le volume horaire doit être un entier positif.';
    if (!is_numeric($data['coefficient']) || $data['coefficient'] <= 0) $errors[] = 'Le coefficient doit être positif.';
    if ($data['id_formation'] === '') $errors[] = 'Choisissez une formation.';

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE `module` SET intitule = :intitule, volume_horaire = :vh,
                               coefficient = :coef, id_formation = :idf WHERE id_module = :id");
        $stmt->execute([
            ':intitule' => $data['intitule'], ':vh' => (int)$data['volume_horaire'],
            ':coef' => $data['coefficient'], ':idf' => (int)$data['id_formation'], ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}
require_once '../includes/header.php';
?>
<?php foreach ($errors as $e): ?><div class="error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<form method="post">
    <label>Intitulé</label><input type="text" name="intitule" value="<?= htmlspecialchars($data['intitule']) ?>" required>
    <label>Volume horaire</label><input type="number" min="1" name="volume_horaire" value="<?= htmlspecialchars($data['volume_horaire']) ?>" required>
    <label>Coefficient</label><input type="number" step="0.5" min="0.5" name="coefficient" value="<?= htmlspecialchars($data['coefficient']) ?>" required>
    <label>Formation</label>
    <select name="id_formation" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($formations as $f): ?>
        <option value="<?= $f['id_formation'] ?>" <?= $data['id_formation'] == $f['id_formation'] ? 'selected' : '' ?>><?= htmlspecialchars($f['titre']) ?></option>
        <?php endforeach; ?>
    </select>
    <p><button class="btn" type="submit">Mettre à jour</button> <a class="btn gray" href="index.php">Annuler</a></p>
</form>
<?php require_once '../includes/footer.php'; ?>
