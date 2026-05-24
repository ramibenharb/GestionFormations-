<?php
// views/home.php
$pageTitle = 'Accueil';
require 'views/partials/header.php';
?>

<main>
<div class="container">

  <!-- ── Hero ─────────────────────────────────────────── -->
  <section class="hero">
    <h1>Bienvenue sur GestionFormations</h1>
    <p>Développez vos compétences avec nos formations certifiantes,
       animées par des experts du domaine.</p>
    <a href="index.php?page=formations" class="btn btn-or">
      Découvrir nos formations →
    </a>
  </section>

  <!-- ── Photo principale ──────────────────────────────── -->
  <section class="home-photo-section">
    <div class="home-photo-wrapper">

      <!-- Remplacez src par votre vraie image -->
      <img
        src="assets/images/formation.jpg"
        alt="Étudiants en formation"
        class="home-photo"
        onerror="this.style.display='none';
                 document.getElementById('photo-fallback').style.display='flex';"
      >

      <!-- Fallback si image absente -->
      <div id="photo-fallback" class="photo-fallback">
        <div class="photo-fallback-inner">
          <span class="photo-icon">📸</span>
          <p>Ajoutez votre photo dans</p>
          <code>assets/images/formation-photo.jpg</code>
        </div>
      </div>

    </div>
  </section>

  <!-- ── Statistiques ───────────────────────────────────── -->
  <section class="stats-section">
    <div class="stat-card">
      <span class="stat-num">4+</span>
      <span class="stat-label">Formations disponibles</span>
    </div>
    <div class="stat-card">
      <span class="stat-num">100%</span>
      <span class="stat-label">En ligne</span>
    </div>
    <div class="stat-card">
      <span class="stat-num">3</span>
      <span class="stat-label">Niveaux proposés</span>
    </div>
    <div class="stat-card">
      <span class="stat-num">✓</span>
      <span class="stat-label">Certificat inclus</span>
    </div>
  </section>

  <!-- ── Avantages ──────────────────────────────────────── -->
  <section class="avantages-section">
    <h2>Pourquoi nous choisir ?</h2>
    <div class="avantages-grid">
      <div class="avantage-card">
        <span class="av-icon">🎯</span>
        <h3>Formations ciblées</h3>
        <p>Des programmes conçus pour répondre aux besoins
           du marché du travail actuel.</p>
      </div>
      <div class="avantage-card">
        <span class="av-icon">👨‍🏫</span>
        <h3>Experts certifiés</h3>
        <p>Nos formateurs sont des professionnels
           avec une expérience terrain reconnue.</p>
      </div>
      <div class="avantage-card">
        <span class="av-icon">📜</span>
        <h3>Certificat officiel</h3>
        <p>Obtenez un certificat reconnu à la fin
           de chaque formation complétée.</p>
      </div>
      <div class="avantage-card">
        <span class="av-icon">💳</span>
        <h3>Paiement sécurisé</h3>
        <p>Inscription et paiement en ligne simple,
           rapide et entièrement sécurisé.</p>
      </div>
    </div>
  </section>

  <!-- ── CTA final ──────────────────────────────────────── -->
  <section class="cta-section">
    <h2>Prêt à commencer ?</h2>
    <p>Rejoignez des centaines d'étudiants qui ont déjà
       transformé leur carrière.</p>
    <a href="index.php?page=formations" class="btn btn-or">
      Voir toutes les formations
    </a>
    <a href="index.php?page=inscription" class="btn btn-outline">
      S'inscrire maintenant
    </a>
  </section>

</div>
</main>

<?php require 'views/partials/footer.php'; ?>