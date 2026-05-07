<?php

// ── En-têtes de réponse ───────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// ── Imports ───────────────────────────────────────────────────────
require_once __DIR__ . '/service/GeoPointService.php';

// ── Vérification de la méthode HTTP ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Méthode non autorisée. Utilisez POST.'
    ]);
    exit;
}

// ── Récupération et validation des données ────────────────────────
$latitude   = isset($_POST['latitude'])   ? trim($_POST['latitude'])   : null;
$longitude  = isset($_POST['longitude'])  ? trim($_POST['longitude'])  : null;
$capturedAt = isset($_POST['captured_at']) ? trim($_POST['captured_at']) : date('Y-m-d H:i:s');
$deviceId   = isset($_POST['device_id'])  ? trim($_POST['device_id'])  : 'unknown';
$precisionM = isset($_POST['precision_m']) ? trim($_POST['precision_m']) : null;

// ── Vérification des champs obligatoires ─────────────────────────
if ($latitude === null || $longitude === null) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Latitude et longitude sont obligatoires.'
    ]);
    exit;
}

// ── Création de l'objet et enregistrement ─────────────────────────
try {
    $geoPoint = new GeoPoint(
        null,
        (float) $latitude,
        (float) $longitude,
        $capturedAt,
        $deviceId,
        $precisionM !== null ? (float) $precisionM : null
    );

    $service = new GeoPointService();
    $success = $service->create($geoPoint);

    if ($success) {
        echo json_encode([
            'status'  => 'success',
            'message' => 'Position enregistrée avec succès.',
            'data'    => [
                'latitude'    => (float) $latitude,
                'longitude'   => (float) $longitude,
                'captured_at' => $capturedAt,
                'device_id'   => $deviceId
            ]
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Échec de l enregistrement en base.'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erreur serveur : ' . $e->getMessage()
    ]);
}
?>