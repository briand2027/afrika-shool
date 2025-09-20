<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

// Récupération des paiements avec détails
$paiements = [];
if ($conn) {
    $stmt = $conn->query("SELECT p.*, e.nom, e.prenom, e.email, f.titre
                         FROM paiements p
                         JOIN inscriptions i ON p.inscription_id = i.id
                         JOIN etudiants e ON i.etudiant_id = e.id
                         JOIN formations f ON i.formation_id = f.id
                         ORDER BY p.date_paiement DESC");
    $paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des paiements - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Admin - <?php echo SITE_NAME; ?></a>
            <a href="../index.php" class="btn btn-outline-light">Retour au dashboard</a>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Liste des paiements</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Étudiant</th>
                                        <th>Formation</th>
                                        <th>Montant</th>
                                        <th>Méthode</th>
                                        <th>Transaction</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($paiements as $paiement): ?>
                                    <tr>
                                        <td><?php echo $paiement['id']; ?></td>
                                        <td><?php echo htmlspecialchars($paiement['prenom'] . ' ' . $paiement['nom']); ?></td>
                                        <td><?php echo htmlspecialchars($paiement['titre']); ?></td>
                                        <td><?php echo number_format($paiement['montant'], 0, ',', ' '); ?> FCFA</td>
                                        <td><?php echo htmlspecialchars($paiement['methode_paiement']); ?></td>
                                        <td><?php echo htmlspecialchars($paiement['transaction_id']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $paiement['statut'] == 'reussi' ? 'success' : 
                                                    ($paiement['statut'] == 'echoue' ? 'danger' : 'warning'); ?>">
                                                <?php echo ucfirst($paiement['statut']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($paiement['date_paiement'])); ?></td>
                                        <td>
                                            <a href="details.php?id=<?php echo $paiement['id']; ?>" 
                                               class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Détails
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
