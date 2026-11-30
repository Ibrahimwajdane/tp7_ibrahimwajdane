<?php
$base = '';
$title = 'Gestion du centre de formation';
require_once 'includes/header.php';
?>
<p>Choisissez un espace de gestion :</p>
<div class="cards">
    <div class="card"><h2>🎓 Formations</h2><a class="btn" href="formation/index.php">Gérer les formations</a></div>
    <div class="card"><h2>👤 Étudiants</h2><a class="btn" href="etudiant/index.php">Gérer les étudiants</a></div>
    <div class="card"><h2>📚 Modules</h2><a class="btn" href="module/index.php">Gérer les modules</a></div>
</div>
<?php require_once 'includes/footer.php'; ?>
