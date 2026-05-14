CREATE DATABASE IF NOT EXISTS voyage_zen;
USE voyage_zen;

-- Table Utilisateur (Parent)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') NOT NULL DEFAULT 'client'
);

-- Table Client (Héritage)
CREATE TABLE IF NOT EXISTS clients (
    utilisateur_id INT PRIMARY KEY,
    telephone VARCHAR(20),
    adresse TEXT,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table Administrateur (Héritage)
CREATE TABLE IF NOT EXISTS administrateurs (
    utilisateur_id INT PRIMARY KEY,
    poste VARCHAR(100),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

-- Table Catalogue
CREATE TABLE IF NOT EXISTS catalogues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    annee INT,
    est_actif BOOLEAN DEFAULT TRUE
);

-- Table Offre
CREATE TABLE IF NOT EXISTS offres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    date_debut DATE,
    date_fin DATE,
    image VARCHAR(255),
    catalogue_id INT,
    type ENUM('hotel', 'vol') NOT NULL,
    FOREIGN KEY (catalogue_id) REFERENCES catalogues(id) ON DELETE SET NULL
);

-- Table Hotel (Spécifique)
CREATE TABLE IF NOT EXISTS hotels (
    offre_id INT PRIMARY KEY,
    nom_hotel VARCHAR(255),
    nb_etoiles INT,
    type_chambre VARCHAR(100),
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE
);

-- Table Vol (Spécifique)
CREATE TABLE IF NOT EXISTS vols (
    offre_id INT PRIMARY KEY,
    compagnie VARCHAR(100),
    aeroport_depart VARCHAR(100),
    aeroport_arrivee VARCHAR(100),
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE
);

-- Table Réservation
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    offre_id INT NOT NULL,
    date_res DATE NOT NULL,
    heure_res TIME NOT NULL,
    statut VARCHAR(50) DEFAULT 'en_attente',
    prix_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (client_id) REFERENCES clients(utilisateur_id),
    FOREIGN KEY (offre_id) REFERENCES offres(id)
);

-- Table Paiement
CREATE TABLE IF NOT EXISTS paiements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    mode_paiement VARCHAR(50),
    date_transaction DATE,
    reference_transaction VARCHAR(100) UNIQUE NOT NULL,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);

-- Table Avis
CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    offre_id INT NOT NULL,
    note INT CHECK (note BETWEEN 1 AND 5),
    commentaire TEXT,
    date_publi DATE,
    est_valide BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (client_id) REFERENCES clients(utilisateur_id),
    FOREIGN KEY (offre_id) REFERENCES offres(id)
);

-- Insertion de données de test
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES 
('Admin', 'Voyage', 'admin@voyagezen.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Doe', 'John', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client'),
('Martin', 'Sophie', 'sophie@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');

INSERT INTO administrateurs (utilisateur_id, poste) VALUES (1, 'Directeur Technique');
INSERT INTO clients (utilisateur_id, telephone, adresse) VALUES 
(2, '0123456789', '123 Rue de Paris'),
(3, '0654321098', '45 Avenue des Champs');

INSERT INTO catalogues (nom, annee, est_actif) VALUES ('Catalogue Été 2026', 2026, TRUE);

INSERT INTO offres (titre, description, prix_unitaire, date_debut, date_fin, image, catalogue_id, type) VALUES 
('Séjour Luxe Maldives', 'Hôtel 5 étoiles sur pilotis avec vue imprenable sur l''océan indien.', 1500.00, '2026-06-01', '2026-06-15', 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8', 1, 'hotel'),
('Vol Paris - Tokyo', 'Vol direct classe affaire avec Air France, service premium inclus.', 1200.00, '2026-07-01', '2026-07-02', 'https://images.unsplash.com/photo-1436491865332-7a61a109c0f2', 1, 'vol'),
('Hôtel Spa à Bali', 'Détente absolue dans un cadre tropical luxuriant au cœur d''Ubud.', 950.00, '2026-08-10', '2026-08-20', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4', 1, 'hotel'),
('Safari au Kenya', 'Expérience inoubliable au plus près de la vie sauvage africaine.', 2200.00, '2026-09-05', '2026-09-15', 'https://images.unsplash.com/photo-1516426122078-c23e76319801', 1, 'hotel'),
('Vol Marseille - New York', 'Traversée de l''Atlantique pour découvrir la ville qui ne dort jamais.', 650.00, '2026-10-12', '2026-10-13', 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9', 1, 'vol'),
('Hôtel Design à Santorin', 'Architecture cycladique et couchers de soleil magiques sur la caldeira.', 1100.00, '2026-05-20', '2026-05-27', 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff', 1, 'hotel');

INSERT INTO hotels (offre_id, nom_hotel, nb_etoiles, type_chambre) VALUES 
(1, 'Maldives Resort', 5, 'Bungalow sur pilotis'),
(3, 'Bali Zen Spa', 4, 'Suite Deluxe'),
(4, 'Mara Safari Lodge', 5, 'Tente de luxe'),
(6, 'Santorini View', 5, 'Chambre avec piscine privée');

INSERT INTO vols (offre_id, compagnie, aeroport_depart, aeroport_arrivee) VALUES 
(2, 'Air France', 'CDG', 'HND'),
(5, 'Delta Airlines', 'MRS', 'JFK');

INSERT INTO avis (client_id, offre_id, note, commentaire, date_publi, est_valide) VALUES 
(2, 1, 5, 'Un voyage incroyable, le service était parfait !', '2026-01-15', TRUE),
(3, 2, 4, 'Très bon vol, confortable et ponctuel.', '2026-02-10', TRUE);
