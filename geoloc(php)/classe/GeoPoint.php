<?php

/**
 * Classe GeoPoint
 * Représente une position GPS capturée par un appareil mobile.
 */
class GeoPoint {

    // ── Attributs privés ──────────────────────────────────────────
    private $id;
    private $latitude;
    private $longitude;
    private $capturedAt;   // date et heure de la capture
    private $deviceId;     // identifiant unique du téléphone
    private $precisionM;   // précision GPS en mètres

    // ── Constructeur ──────────────────────────────────────────────
    public function __construct($id, $latitude, $longitude, $capturedAt, $deviceId, $precisionM = null) {
        $this->id          = $id;
        $this->latitude    = $latitude;
        $this->longitude   = $longitude;
        $this->capturedAt  = $capturedAt;
        $this->deviceId    = $deviceId;
        $this->precisionM  = $precisionM;
    }

    // ── Getters ───────────────────────────────────────────────────
    public function getId()         { return $this->id; }
    public function getLatitude()   { return $this->latitude; }
    public function getLongitude()  { return $this->longitude; }
    public function getCapturedAt() { return $this->capturedAt; }
    public function getDeviceId()   { return $this->deviceId; }
    public function getPrecisionM() { return $this->precisionM; }

    // ── Setters ───────────────────────────────────────────────────
    public function setId($id)                 { $this->id = $id; }
    public function setLatitude($latitude)     { $this->latitude = $latitude; }
    public function setLongitude($longitude)   { $this->longitude = $longitude; }
    public function setCapturedAt($capturedAt) { $this->capturedAt = $capturedAt; }
    public function setDeviceId($deviceId)     { $this->deviceId = $deviceId; }
    public function setPrecisionM($precisionM) { $this->precisionM = $precisionM; }
}
?>