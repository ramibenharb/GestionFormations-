<?php
// views/paiement.php
// $inscription vient de PaiementController.php
// $erreur_paiement vient de PaiementController.php
$pageTitle = 'Paiement';
require 'views/partials/header.php';
?>

<section class="form-section">
    <h1>💳 Paiement</h1>

    <!-- Afficher erreur paiement (votre code 1/ afficherErreur) -->
    <?php if ($erreur_paiement): ?>
        <div style='color:red;'>
            ❌ Paiement refusé. Veuillez réessayer.
        </div>
    <?php endif; ?>

    <div class="recap">
        <p><strong>Formation :</strong>
            <?= htmlspecialchars($inscription['formation_titre']) ?>
        </p>
        <p><strong>Étudiant :</strong>
            <?= htmlspecialchars($inscription['prenom']) ?>
            <?= htmlspecialchars($inscription['nom']) ?>
        </p>
        <p><strong>Email :</strong>
            <?= htmlspecialchars($inscription['email']) ?>
        </p>
        <p><strong>Montant :</strong>
            <?= number_format($inscription['prix'], 2, ',', ' ') ?> DT
        </p>
    </div>

    <form method="POST"
          action="index.php?page=paiement&id=<?= $inscription['id'] ?>">
        <button type="submit" name="mode" value="ok" class="btn btn-success">
            ✅ Paiement réussi (simulation)
        </button>
        <button type="submit" name="mode" value="ko" class="btn btn-danger">
            ❌ Paiement refusé (simulation)
        </button>
    </form>
</section>

<?php require 'views/partials/footer.php'; ?>