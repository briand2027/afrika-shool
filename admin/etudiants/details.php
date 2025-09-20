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

$id = intval($_GET['id'] ?? 0);
$error = '';

// Récupération de l'étudiant
$etudiant = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
    $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$etudiant) {
    header("Location: index.php");
    exit();
}

// Récupération des inscriptions de l'étudiant
$inscriptions = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT i.*, f.titre 
                             FROM inscriptions i 
                             JOIN formations f ON i.formation_id = f.id 
                             WHERE i.etudiant_id = ?");
    $stmt->execute([$id]);
    $inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'étudiant - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Admin - <?php echo SITE_NAME; ?></a>
            <a href="index.php" class="btn btn-outline-light">Retour aux étudiants</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>Détails de l'étudiant</h4>
                    </div>
                    <div class="card-body">
                        <h5><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></h5>
                        <p>Email: <?php echo htmlspecialchars($etudiant['email']); ?></p>
                        <p>Téléphone: <?php echo htmlspecialchars($etudiant['telephone']); ?></p>
                        <p>Date d'inscription: <?php echo date('d/m/Y', strtotime($etudiant['created_at'])); ?></p>

                        <h5>Inscriptions</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Formation</th>
                                        <th>Date d'inscription</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($inscriptions as $inscription): ?>
                                    <tr>
                                        <td><?php echo $inscription['id']; ?></td>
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

                        <?php if (empty($inscriptions)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle"></i> Aucune inscription trouvée pour cet étudiant.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
