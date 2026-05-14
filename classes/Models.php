<?php

class Utilisateur {
    protected int $id;
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected string $motDePasse;

    public function __construct(int $id, string $nom, string $prenom, string $email, string $motDePasse) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
    }

    // Getters & Setters
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): void { $this->email = $email; }
}

class Client extends Utilisateur {
    private string $telephone;
    private string $adresse;

    public function __construct(int $id, string $nom, string $prenom, string $email, string $motDePasse, string $telephone, string $adresse) {
        parent::__construct($id, $nom, $prenom, $email, $motDePasse);
        $this->telephone = $telephone;
        $this->adresse = $adresse;
    }

    public function sInscrire(): bool {
        // Logique d'inscription
        return true;
    }

    public function getTelephone(): string { return $this->telephone; }
    public function setTelephone(string $telephone): void { $this->telephone = $telephone; }
    public function getAdresse(): string { return $this->adresse; }
    public function setAdresse(string $adresse): void { $this->adresse = $adresse; }
}

class Administrateur extends Utilisateur {
    private string $poste;

    public function __construct(int $id, string $nom, string $prenom, string $email, string $motDePasse, string $poste) {
        parent::__construct($id, $nom, $prenom, $email, $motDePasse);
        $this->poste = $poste;
    }

    public function validerReservation(Reservation $r): void { $r->setStatut('validee'); }
    public function modererAvis(Avis $a): void { $a->setEstValide(true); }

    public function getPoste(): string { return $this->poste; }
    public function setPoste(string $poste): void { $this->poste = $poste; }
}

class Offre {
    protected string $idOffre;
    protected string $titre;
    protected string $description;
    protected float $prixUnitaire;
    protected string $dateDebut;
    protected string $dateFin;
    protected string $image;

    public function __construct(string $id, string $titre, string $desc, float $prix, string $debut, string $fin, string $img) {
        $this->idOffre = $id;
        $this->titre = $titre;
        $this->description = $desc;
        $this->prixUnitaire = $prix;
        $this->dateDebut = $debut;
        $this->dateFin = $fin;
        $this->image = $img;
    }

    // Getters & Setters
    public function getIdOffre(): string { return $this->idOffre; }
    public function getTitre(): string { return $this->titre; }
    public function getPrixUnitaire(): float { return $this->prixUnitaire; }
}

class Hotel extends Offre {
    private string $nomHotel;
    private int $nbEtoiles;
    private string $typeChambre;

    public function __construct($id, $titre, $desc, $prix, $debut, $fin, $img, $nomH, $etoiles, $typeC) {
        parent::__construct($id, $titre, $desc, $prix, $debut, $fin, $img);
        $this->nomHotel = $nomH;
        $this->nbEtoiles = $etoiles;
        $this->typeChambre = $typeC;
    }
}

class Vol extends Offre {
    private string $compagnie;
    private string $aeroportDepart;
    private string $aeroportArrivee;

    public function __construct($id, $titre, $desc, $prix, $debut, $fin, $img, $comp, $dep, $arr) {
        parent::__construct($id, $titre, $desc, $prix, $debut, $fin, $img);
        $this->compagnie = $comp;
        $this->aeroportDepart = $dep;
        $this->aeroportArrivee = $arr;
    }
}

class Reservation {
    private string $idRes;
    private string $dateRes;
    private string $heureRes;
    private string $statut;
    private float $prixTotal;

    public function __construct(string $id, string $date, string $heure, float $prix, string $statut = 'en_attente') {
        $this->idRes = $id;
        $this->dateRes = $date;
        $this->heureRes = $heure;
        $this->prixTotal = $prix;
        $this->statut = $statut;
    }

    public function setStatut(string $statut): void { $this->statut = $statut; }
    public function getStatut(): string { return $this->statut; }
}

class Paiement {
    private string $idPaiement;
    private string $modePaiement;
    private string $dateTransaction;
    private string $referenceTransaction;

    public function __construct(string $id, string $mode, string $date, string $ref) {
        $this->idPaiement = $id;
        $this->modePaiement = $mode;
        $this->dateTransaction = $date;
        $this->referenceTransaction = $ref;
    }
}

class Avis {
    private int $note;
    private string $commentaire;
    private string $datePubli;
    private bool $estValide;

    public function __construct(int $note, string $comm, string $date, bool $valide = false) {
        $this->note = $note;
        $this->commentaire = $comm;
        $this->datePubli = $date;
        $this->estValide = $valide;
    }

    public function setEstValide(bool $valide): void { $this->estValide = $valide; }
}

class Catalogue {
    private int $idCatalogue;
    private string $nom;
    private int $annee;
    private bool $estActif;

    public function __construct(int $id, string $nom, int $annee, bool $actif = true) {
        $this->idCatalogue = $id;
        $this->nom = $nom;
        $this->annee = $annee;
        $this->estActif = $actif;
    }
}
