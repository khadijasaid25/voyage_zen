<?php
header('Content-Type: application/json');
require_once '../classes/db.php';
require_once '../classes/Auth.php';

if (!Auth::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Veuillez vous connecter']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['offre_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'ID de l\'offre manquant']);
    exit();
}

try {
    $db = Database::getInstance()->getConnection();
    $db->beginTransaction();

    // Récupération du prix de l'offre
    $stmtOffre = $db->prepare("SELECT prix_unitaire FROM offres WHERE id = ?");
    $stmtOffre->execute([$data['offre_id']]);
    $offre = $stmtOffre->fetch();

    if (!$offre) {
        throw new Exception("Offre introuvable");
    }

    // 1. Création de la réservation (selon diagramme : date_res, heure_res, prix_total)
    $dateRes = date('Y-m-d');
    $heureRes = date('H:i:s');
    $prixTotal = $offre->prix_unitaire; // Simplifié pour 1 personne

    $stmt = $db->prepare("INSERT INTO reservations (client_id, offre_id, date_res, heure_res, statut, prix_total) VALUES (?, ?, ?, ?, 'en_attente', ?)");
    $stmt->execute([$_SESSION['user_id'], $data['offre_id'], $dateRes, $heureRes, $prixTotal]);
    $reservationId = $db->lastInsertId();

    // 2. Création du paiement (selon diagramme : mode_paiement, date_transaction, reference_transaction)
    $refTransaction = 'TRX-' . strtoupper(uniqid());
    $stmtPay = $db->prepare("INSERT INTO paiements (reservation_id, mode_paiement, date_transaction, reference_transaction) VALUES (?, 'Carte Bancaire', ?, ?)");
    $stmtPay->execute([$reservationId, $dateRes, $refTransaction]);

    // 3. Mise à jour du statut
    $stmtUpdate = $db->prepare("UPDATE reservations SET statut = 'validee' WHERE id = ?");
    $stmtUpdate->execute([$reservationId]);

    $db->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Réservation validée',
        'transaction' => $refTransaction
    ]);

} catch (Exception $e) {
    if ($db->inTransaction()) $db->rollBack();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
