<?php
// views/succes.php
// Utilise $_SESSION mis à jour par PaiementController.php
// afficherSucces() de votre code 1/ adapté ici
$pageTitle = 'Paiement Confirmé';
require 'views/partials/header.php';
?>

<section class="succes-section">
    <h1>🎉 Paiement confirmé !</h1>

    <!-- Inspiré de afficherSucces() de votre code 1/ -->
    <div style='color:green;'>
        Formulaire valide ✔<br>
        Bonjour <strong>
            <?= htmlspecialchars($_SESSION['etudiant_prenom']) ?>
        </strong> !<br>
        Votre inscription à
        <strong>
            <?= htmlspecialchars($_SESSION['formation_titre']) ?>
        </strong>
        est confirmée.
    </div>

    <br>
    <a href="index.php?page=cours" class="btn">
        📖 Accéder aux cours →
    </a>
</section>

<?php require 'views/partials/footer.php'; ?>