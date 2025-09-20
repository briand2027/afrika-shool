<?php
require_once '../config/config.php';
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exporter des données - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Admin - <?php echo SITE_NAME; ?></a>
            <a href="index.php" class="btn btn-outline-light">Retour au dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>Exporter des données</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                                        <h5>Formations</h5>
                                        <p>Exportez la liste complète des formations</p>
                                        <a href="export.php?type=formations" class="btn btn-primary">
                                            <i class="fas fa-download"></i> Exporter CSV
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                                        <h5>Étudiants</h5>
                                        <p>Exportez la liste des étudiants inscrits</p>
                                        <a href="export.php?type=etudiants" class="btn btn-success">
                                            <i class="fas fa-download"></i> Exporter CSV
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <i class="fas fa-credit-card fa-3x text-info mb-3"></i>
                                        <h5>Paiements</h5>
                                        <p>Exportez l'historique des paiements</p>
                                        <a href="export.php?type=paiements" class="btn btn-info">
                                            <i class="fas fa-download"></i> Exporter CSV
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
