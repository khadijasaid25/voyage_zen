<?php
header('Content-Type: application/json');
require_once '../classes/db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Jointure pour récupérer les détails spécifiques selon le type
    $query = "
        SELECT o.*, h.nom_hotel, h.nb_etoiles, h.type_chambre, v.compagnie, v.aeroport_depart, v.aeroport_arrivee
        FROM offres o
        LEFT JOIN hotels h ON o.id = h.offre_id
        LEFT JOIN vols v ON o.id = v.offre_id
    ";
    
    $stmt = $db->query($query);
    $offres = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'data' => $offres
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
