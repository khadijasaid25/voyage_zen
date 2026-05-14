<?php
require_once 'classes/db.php';
require_once 'classes/Auth.php';
Auth::checkAdmin();

$db = Database::getInstance()->getConnection();
$message = "";

// Suppression d'une offre
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM offres WHERE id = ?");
    $stmt->execute([$id]);
    $message = "Offre supprimée avec succès.";
}

// Récupération des offres
$stmt = $db->query("SELECT * FROM offres ORDER BY id DESC");
$offres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageZen Admin - Gestion des Offres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin_dashboard.php">VoyageZen Admin</a>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestion des Offres</h2>
            <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addOffreModal">Ajouter une offre</button>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($offres as $offre): ?>
                        <tr>
                            <td><?= $offre->id ?></td>
                            <td><?= $offre->titre ?></td>
                            <td><span class="badge bg-secondary"><?= $offre->type ?></span></td>
                            <td><?= $offre->prix_unitaire ?>€</td>
                            <td>
                                <a href="?delete=<?= $offre->id ?>" class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Supprimer cette offre ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Ajout Offre (Simplifié pour l'exemple) -->
    <div class="modal fade" id="addOffreModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Offre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="api/add_offre.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" name="titre" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="hotel">Hôtel</option>
                                <option value="vol">Vol</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prix Unitaire</label>
                            <input type="number" name="prix" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
