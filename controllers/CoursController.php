<?php
// controllers/CoursController.php
require_once 'models/Inscription.php';

// Récupérer l'inscription depuis la session
$id = $_SESSION['inscription_id'] ?? 0;
$inscription = Inscription::getById($id);

// Chapitres statiques de la formation
$cours = [
    ['titre' => 'Chapitre 1 : Introduction',    'duree' => '1h30'],
    ['titre' => 'Chapitre 2 : Les bases',        'duree' => '2h00'],
    ['titre' => 'Chapitre 3 : Pratique avancée', 'duree' => '2h30'],
    ['titre' => 'Chapitre 4 : Projet final',     'duree' => '3h00'],
];

require 'views/cours.php';
?>