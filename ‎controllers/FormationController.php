<?php
// controllers/FormationController.php
require_once __DIR__ . '/../models/formation.php';

$niveau = $_GET['niveau'] ?? '';
$formations = Formation::getAll($niveau);

require __DIR__ . '/../views/formations.php';
?>