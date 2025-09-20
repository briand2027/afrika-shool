<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Vérification de l'administrateur
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

// Statistiques du dashboard
$stats = [
    'total_formations' => 0,
    'total_etudiants' => 0,
    'total_inscriptions' => 0,
    'total_paiements' => 0,
    'revenus_total' => 0
];

if ($conn) {
    // Nombre de formations
    $stmt = $conn->query("SELECT COUNT(*) FROM formations WHERE active = 1");
    $stats['total_formations'] = $stmt->fetchColumn();
    
    // Nombre d'étudiants
    $stmt = $conn->query("SELECT COUNT(*) FROM etudiants");
    $stats['total_etudiants'] = $stmt->fetchColumn();
    
    // Nombre d'inscriptions
    $stmt = $conn->query("SELECT COUNT(*) FROM inscriptions");
    $stats['total_inscriptions'] = $stmt->fetchColumn();
    
    // Nombre de paiements réussis
    $stmt = $conn->query("SELECT COUNT(*) FROM paiements WHERE statut = 'reussi'");
    $stats['total_paiements'] = $stmt->fetchColumn();
    
    // Revenus totaux
    $stmt = $conn->query("SELECT SUM(montant) FROM paiements WHERE statut = 'reussi'");
    $stats['revenus_total'] = $stmt->fetchColumn() ?? 0;
    
    // Dernières inscriptions
    $stmt = $conn->query("SELECT i.*, e.nom, e.prenom, f.titre 
                        FROM inscriptions i 
                        JOIN etudiants e ON i.etudiant_id = e.id 
                        JOIN formations f ON i.formation_id = f.id 
                        ORDER BY i.date_inscription DESC LIMIT 5");
    $recent_inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Admin - <?php echo SITE_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="formations/index.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="etudiants/index.php">Étudiants</a></li>
                    <li class="nav-item"><a class="nav-link" href="paiements/index.php">Paiements</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../pages/index.php">Voir le site</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5>Menu</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="index.php" class="list-group-item list-group-item-action active">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="formations/index.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-graduation-cap"></i> Formations
                        </a>
                        <a href="etudiants/index.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-users"></i> Étudiants
                        </a>
                        <a href="paiements/index.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-credit-card"></i> Paiements
                        </a>
                        <a href="export_interface.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-download"></i> Export
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9">
                <h2>Dashboard Administrateur</h2>
                
                <!-- Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $stats['total_formations']; ?></h5>
                                <p class="card-text">Formations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $stats['total_etudiants']; ?></h5>
                                <p class="card-text">Étudiants</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $stats['total_inscriptions']; ?></h5>
                                <p class="card-text">Inscriptions</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $stats['total_paiements']; ?></h5>
                                <p class="card-text">Paiements</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue card -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Revenus totaux</h5>
                            </div>
                            <div class="card-body">
                                <h3 class="text-primary"><?php echo number_format($stats['revenus_total'], 0, ',', ' '); ?> FCFA</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent inscriptions -->
                <div class="card">
                    <div class="card-header">
                        <h5>Dernières inscriptions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Étudiant</th>
                                        <th>Formation</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_inscriptions as $inscription): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom']); ?></td>
                                        <td><?php echo htmlspecialchars($inscription['titre']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($inscription['date_inscription'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $inscription['statut'] == 'confirmee' ? 'success' : 'warning'; ?>">
                                                <?php echo ucfirst($inscription['statut']); ?>
                                            </span>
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
