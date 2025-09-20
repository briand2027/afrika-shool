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

// Récupération des étudiants avec leurs formations
$etudiants = [];
if ($conn) {
    $stmt = $conn->query("SELECT e.*, GROUP_CONCAT(f.titre SEPARATOR ', ') as formations
                         FROM etudiants e
                         LEFT JOIN inscriptions i ON e.id = i.etudiant_id
                         LEFT JOIN formations f ON i.formation_id = f.id
                         GROUP BY e.id
                         ORDER BY e.created_at DESC");
    $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants - Admin</title>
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
                        <h4>Liste des étudiants</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Formations</th>
                                        <th>Date d'inscription</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($etudiants as $etudiant): ?>
                                    <tr>
                                        <td><?php echo $etudiant['id']; ?></td>
                                        <td><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></td>
                                        <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
                                        <td><?php echo htmlspecialchars($etudiant['telephone']); ?></td>
                                        <td><?php echo htmlspecialchars($etudiant['formations']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($etudiant['created_at'])); ?></td>
                                        <td>
                                            <a href="details.php?id=<?php echo $etudiant['id']; ?>" 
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
