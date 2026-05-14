<?php
require_once 'classes/db.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Nettoyage optionnel (à commenter si on veut garder les données existantes)
    // $db->exec("SET FOREIGN_KEY_CHECKS = 0; TRUNCATE avis; TRUNCATE paiements; TRUNCATE reservations; TRUNCATE hotels; TRUNCATE vols; TRUNCATE offres; SET FOREIGN_KEY_CHECKS = 1;");

    $offres = [
        [
            'titre' => 'Villa Nude à Mykonos',
            'description' => 'Une villa minimaliste aux tons beiges avec piscine à débordement et vue sur la mer Égée.',
            'prix' => 1800.00,
            'debut' => '2026-07-01',
            'fin' => '2026-07-10',
            'img' => 'https://images.unsplash.com/photo-1602343168117-bb8ffe3e2e9f',
            'type' => 'hotel',
            'hotel' => ['nom' => 'Mykonos Nude Villa', 'etoiles' => 5, 'chambre' => 'Villa Privée']
        ],
        [
            'titre' => 'Retraite Yoga à Tulum',
            'description' => 'Éveillez vos sens dans un éco-resort en bord de plage, conçu avec des matériaux naturels.',
            'prix' => 1250.00,
            'debut' => '2026-08-15',
            'fin' => '2026-08-22',
            'img' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4',
            'type' => 'hotel',
            'hotel' => ['nom' => 'Tulum Zen Resort', 'etoiles' => 4, 'chambre' => 'Cabane de luxe']
        ],
        [
            'titre' => 'Vol Paris - Marrakech',
            'description' => 'Envolez-vous vers la ville rouge pour un séjour sensoriel inoubliable.',
            'prix' => 320.00,
            'debut' => '2026-09-10',
            'fin' => '2026-09-10',
            'img' => 'https://images.unsplash.com/photo-1539635278303-d4002c07eae3',
            'type' => 'vol',
            'vol' => ['compagnie' => 'Royal Air Maroc', 'dep' => 'ORY', 'arr' => 'RAK']
        ],
        [
            'titre' => 'Riad de Charme à Fès',
            'description' => 'Un havre de paix aux couleurs terre cuite au cœur de la médina historique.',
            'prix' => 850.00,
            'debut' => '2026-09-11',
            'fin' => '2026-09-18',
            'img' => 'https://images.unsplash.com/photo-1541542684-d2703f0c896a',
            'type' => 'hotel',
            'hotel' => ['nom' => 'Riad Al-Nude', 'etoiles' => 5, 'chambre' => 'Suite Royale']
        ]
    ];

    foreach ($offres as $o) {
        $stmt = $db->prepare("INSERT INTO offres (titre, description, prix_unitaire, date_debut, date_fin, image, type) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$o['titre'], $o['description'], $o['prix'], $o['debut'], $o['fin'], $o['img'], $o['type']]);
        $id = $db->lastInsertId();

        if ($o['type'] === 'hotel') {
            $stmtH = $db->prepare("INSERT INTO hotels (offre_id, nom_hotel, nb_etoiles, type_chambre) VALUES (?, ?, ?, ?)");
            $stmtH->execute([$id, $o['hotel']['nom'], $o['hotel']['etoiles'], $o['hotel']['chambre']]);
        } else {
            $stmtV = $db->prepare("INSERT INTO vols (offre_id, compagnie, aeroport_depart, aeroport_arrivee) VALUES (?, ?, ?, ?)");
            $stmtV->execute([$id, $o['vol']['compagnie'], $o['vol']['dep'], $o['vol']['arr']]);
        }
    }

    echo "Base de données enrichie avec succès !";
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
