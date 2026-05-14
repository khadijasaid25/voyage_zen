<?php
require_once 'classes/db.php';
require_once 'classes/Auth.php';
Auth::checkAdmin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageZen - Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">VoyageZen Admin</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Bonjour, <?= $_SESSION['user_prenom'] ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body text-center py-4">
                        <div class="display-6 text-primary mb-2"><i class="bi bi-cash-stack"></i></div>
                        <h5 class="text-muted">Revenus Totaux</h5>
                        <h2 id="totalRevenus" class="fw-bold">0.00€</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body text-center py-4">
                        <div class="display-6 text-success mb-2"><i class="bi bi-calendar-check"></i></div>
                        <h5 class="text-muted">Réservations</h5>
                        <h2 id="totalReservations" class="fw-bold">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm bg-white">
                    <div class="card-body text-center py-4">
                        <div class="display-6 text-info mb-2"><i class="bi bi-people"></i></div>
                        <h5 class="text-muted">Moyenne / Panier</h5>
                        <h2 id="panierMoyen" class="fw-bold">0.00€</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Dernières Transactions</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsTable">
                            <!-- Injected by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            fetch('api/get_stats.php')
                .then(res => res.json())
                .then(result => {
                    if (result.status === 'success') {
                        const paiements = result.data.paiements;
                        
                        // Utilisation de .reduce() pour calculer le total des revenus
                        const total = paiements.reduce((acc, p) => acc + parseFloat(p.montant), 0);
                        
                        document.getElementById('totalRevenus').innerText = `${total.toFixed(2)}€`;
                        document.getElementById('totalReservations').innerText = result.data.totalReservations;
                        
                        const moyenne = result.data.totalReservations > 0 ? total / result.data.totalReservations : 0;
                        document.getElementById('panierMoyen').innerText = `${moyenne.toFixed(2)}€`;

                        // Affichage des transactions
                        const tableBody = document.getElementById('transactionsTable');
                        tableBody.innerHTML = paiements.map(p => `
                            <tr>
                                <td>${new Date(p.date_paiement).toLocaleDateString()}</td>
                                <td class="fw-bold">${p.montant}€</td>
                                <td><span class="badge bg-success">Réussi</span></td>
                            </tr>
                        `).join('');
                    }
                })
                .catch(err => console.error("Erreur stats:", err));
        });
    </script>
</body>
</html>
