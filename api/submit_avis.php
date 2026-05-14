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

if (!isset($data['offre_id'], $data['note'], $data['commentaire'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Données manquantes']);
    exit();
}

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO avis (client_id, offre_id, note, commentaire, date_publi, est_valide) VALUES (?, ?, ?, ?, ?, FALSE)");
    $stmt->execute([
        $_SESSION['user_id'],
        $data['offre_id'],
        $data['note'],
        $data['commentaire'],
        date('Y-m-d')
    ]);

    echo json_encode(['status' => 'success', 'message' => 'Votre avis a été soumis et est en attente de modération.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
