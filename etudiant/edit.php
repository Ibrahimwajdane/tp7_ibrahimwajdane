<?php
require_once '../database/connexion.php';
$base = '../';
$title = 'Modifier un étudiant';
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id_etudiant = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) { header('Location: index.php'); exit; }
$errors = [];

$formations = $pdo->query("SELECT id_formation, titre FROM formation ORDER BY titre")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nom', 'prenom', 'email', 'date_naissance', 'id_formation'] as $k) { $data[$k] = trim($_POST[$k] ?? ''); }
    if ($data['nom'] === '' || $data['prenom'] === '') $errors[] = 'Nom et prénom obligatoires.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if ($data['id_formation'] === '') $errors[] = 'Choisissez une formation.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare("UPDATE etudiant SET nom = :nom, prenom = :prenom, email = :email,
                                   date_naissance = :dn, id_formation = :idf
                                   WHERE id_etudiant = :id");
            $stmt->execute([
                ':nom' => $data['nom'], ':prenom' => $data['prenom'], ':email' => $data['email'],
                ':dn' => $data['date_naissance'] ?: null, ':idf' => (int)$data['id_formation'], ':id' => $id,
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = ($e->getCode() == 23000) ? 'Cet email existe déjà.' : 'Erreur : ' . $e->getMessage();
        }
    }
}
require_once '../includes/header.php';
?>
<?php foreach ($errors as $e): ?><div class="error"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<form method="post">
    <label>Nom</label><input type="text" name="nom" value="<?= htmlspecialchars($data['nom']) ?>" required>
    <label>Prénom</label><input type="text" name="prenom" value="<?= htmlspecialchars($data['prenom']) ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>
    <label>Date de naissance</label><input type="date" name="date_naissance" value="<?= htmlspecialchars($data['date_naissance'] ?? '') ?>">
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
