<?php
// models/Formation.php
require_once 'models/Database.php';

class Formation {

    // Utilisé dans votre code 4/ — récupérer toutes les formations
    // avec filtre niveau optionnel
    public static function getAll($niveau = ''): array {
        $pdo = Database::connect();

        if (!empty($niveau)) {
            $stmt = $pdo->prepare(
                'SELECT * FROM formations WHERE niveau = ? ORDER BY id ASC'
            );
            $stmt->execute([$niveau]);
        } else {
            $stmt = $pdo->query('SELECT * FROM formations ORDER BY id ASC');
        }

        return $stmt->fetchAll();
    }

    // Récupérer une formation par son ID
    public static function getById($id): array|false {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM formations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>