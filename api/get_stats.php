<?php
header('Content-Type: application/json');
require_once '../classes/db.php';
require_once '../classes/Auth.php';

// Sécurisation de l'API (Admin uniquement)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Accès refusé']);
    exit();
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Récupération des paiements pour calcul du CA
    $stmt = $db->query("SELECT montant, date_paiement FROM paiements WHERE statut = 'reussi'");
    $paiements = $stmt->fetchAll();

    // Récupération du nombre de réservations
    $stmtCount = $db->query("SELECT COUNT(*) as total FROM reservations");
    $totalReservations = $stmtCount->fetch()->total;

    echo json_encode([
        'status' => 'success',
        'data' => [
            'paiements' => $paiements,
            'totalReservations' => $totalReservations
        ]
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
