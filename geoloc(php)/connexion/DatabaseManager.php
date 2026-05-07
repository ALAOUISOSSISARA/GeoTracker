<?php

/**
 * Classe DatabaseManager
 * Gère la connexion PDO à la base de données geoloc_db.
 */
class DatabaseManager {

    // ── Attribut privé ────────────────────────────────────────────
    private $connection;

    // ── Constructeur ──────────────────────────────────────────────
    public function __construct() {
        $host     = 'localhost';
        $dbname   = 'geoloc_db';
        $username = 'root';
        $password = '';

        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            // Active l'affichage des erreurs SQL sous forme d'exceptions
            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // Retourne les résultats sous forme de tableaux associatifs
            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            // On arrête tout et on affiche l'erreur
            die(json_encode([
                'status'  => 'error',
                'message' => 'Connexion échouée : ' . $e->getMessage()
            ]));
        }
    }

    // ── Getter ────────────────────────────────────────────────────
    public function getConnection() {
        return $this->connection;
    }
}
?>