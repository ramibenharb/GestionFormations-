<?php
// views/cours.php
// $cours vient de CoursController.php
// $_SESSION vient de PaiementController.php
$pageTitle = 'Mes Cours';
require 'views/partials/header.php';

?>

<section class="cours-section">
    <h1>📖 Vos Cours</h1>
    <p>Formation :
        <strong>
            <?= htmlspecialchars($_SESSION['formation_titre']) ?>
        </strong>
    </p>
    <p>Bonjour
        <strong>
            <?= htmlspecialchars($_SESSION['etudiant_prenom']) ?>
        </strong> !
    </p>

    <div class="chapitres">
        <?php foreach ($cours as $c): ?>
            <div class="chapitre">
                <h3><?= htmlspecialchars($c['titre']) ?></h3>
                <p>⏱ Durée : <?= htmlspecialchars($c['duree']) ?></p>
                <button class="btn">▶ Commencer</button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'views/partials/footer.php'; ?>