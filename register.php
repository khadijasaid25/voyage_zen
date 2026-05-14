<?php
require_once 'classes/db.php';
require_once 'classes/Auth.php';

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $adresse = $_POST['adresse'] ?? '';

    try {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        // 1. Créer l'utilisateur
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')");
        $stmt->execute([$nom, $prenom, $email, $hashedPassword]);
        $userId = $db->lastInsertId();

        // 2. Créer le client
        $stmtClient = $db->prepare("INSERT INTO clients (utilisateur_id, telephone, adresse) VALUES (?, ?, ?)");
        $stmtClient->execute([$userId, $telephone, $adresse]);

        $db->commit();
        $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();
        $error = "Erreur lors de l'inscription : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageZen - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-nude">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4 text-terracotta">Créer un compte</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom</label>
                                    <input type="text" name="nom" class="form-control rounded-pill" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prénom</label>
                                    <input type="text" name="prenom" class="form-control rounded-pill" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mot de passe</label>
                                <input type="password" name="password" class="form-control rounded-pill" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Téléphone</label>
                                <input type="text" name="telephone" class="form-control rounded-pill">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Adresse</label>
                                <textarea name="adresse" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">S'inscrire</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="small">Déjà un compte ? <a href="login.php" class="text-terracotta fw-bold">Se connecter</a></p>
                            <a href="index.html" class="text-muted text-decoration-none small">← Retour au catalogue</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
