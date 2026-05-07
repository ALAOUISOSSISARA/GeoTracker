<?php

require_once __DIR__ . '/../dao/DataRepository.php';
require_once __DIR__ . '/../classe/GeoPoint.php';
require_once __DIR__ . '/../connexion/DatabaseManager.php';

/**
 * Classe GeoPointService
 * Implémente les opérations d'accès aux données pour les positions GPS.
 */
class GeoPointService implements DataRepository {

    // ── Attribut privé ────────────────────────────────────────────
    private $db;

    // ── Constructeur ──────────────────────────────────────────────
    public function __construct() {
        $this->db = new DatabaseManager();
    }

    // ── Implémentation de create() ────────────────────────────────
    public function create($geoPoint) {
        try {
            $sql = "INSERT INTO geo_position 
                        (latitude, longitude, captured_at, device_id, precision_m)
                    VALUES 
                        (:latitude, :longitude, :captured_at, :device_id, :precision_m)";

            $stmt = $this->db->getConnection()->prepare($sql);

            $stmt->execute([
                ':latitude'    => $geoPoint->getLatitude(),
                ':longitude'   => $geoPoint->getLongitude(),
                ':captured_at' => $geoPoint->getCapturedAt(),
                ':device_id'   => $geoPoint->getDeviceId(),
                ':precision_m' => $geoPoint->getPrecisionM()
            ]);

            return true;

        } catch (PDOException $e) {
            error_log('Erreur insertion GeoPoint : ' . $e->getMessage());
            return false;
        }
    }

    // ── Méthodes non utilisées pour l'instant ─────────────────────
    public function update($obj) {
        // À implémenter si besoin
    }

    public function delete($obj) {
        // À implémenter si besoin
    }

    public function getById($id) {
        // À implémenter si besoin
    }

    public function getAll() {
        // À implémenter si besoin
    }
}
?>