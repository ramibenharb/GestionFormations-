<?php
// views/formations.php
// $formations vient de FormationController.php
// $niveau vient de FormationController.php
$pageTitle = 'Nos Formations';
require 'views/partials/header.php';
?>

<section class="formations-section">
    <h1>Liste des Formations</h1>

    <!-- Filtres (votre code 4/) — liens corrigés pour MVC -->
    <div class="filtres">
        <a href="index.php?page=formations">Toutes</a> |
        <a href="index.php?page=formations&niveau=Débutant">Débutant</a> |
        <a href="index.php?page=formations&niveau=Intermédiaire">Intermédiaire</a> |
        <a href="index.php?page=formations&niveau=Avancé">Avancé</a>
    </div>

    <?php if (empty($formations)): ?>
        <p>Aucune formation disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($formations as $f): ?>
            <div class="formation">
                <h2><?= htmlspecialchars($f['titre']) ?></h2>
                <p><?= htmlspecialchars($f['description']) ?></p>
                <p>Durée : <?= htmlspecialchars($f['duree']) ?>
                 | Niveau : <?= htmlspecialchars($f['niveau']) ?></p>
                <p class="prix">
                    <?= number_format($f['prix'], 2, ',', ' ') ?> DT
                </p>
                <!-- Lien corrigé pour MVC (votre code 4/ utilisait inscription.php) -->
                <a href="index.php?page=inscription&formation_id=<?= $f['id'] ?>"
                   class="btn">S'inscrire</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require 'views/partials/footer.php'; ?>