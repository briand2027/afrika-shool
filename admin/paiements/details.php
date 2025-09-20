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

// Récupération du paiement avec détails
$paiement = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT p.*, e.nom, e.prenom, e.email, f.titre, i.date_inscription
                         FROM paiements p
                         JOIN inscriptions i ON p.inscription_id = i.id
                         JOIN etudiants e ON i.etudiant_id = e.id
                         JOIN formations f ON i.formation_id = f.id
                         WHERE p.id = ?");
    $stmt->execute([$id]);
    $paiement = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$paiement) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du paiement - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Admin - <?php echo SITE_NAME; ?></a>
            <a href="index.php" class="btn btn-outline-light">Retour aux paiements</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>Détails du paiement #<?php echo $paiement['id']; ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Informations de l'étudiant</h5>
                                <p><strong>Nom:</strong> <?php echo htmlspecialchars($paiement['prenom'] . ' ' . $paiement['nom']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($paiement['email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Informations de la formation</h5>
                                <p><strong>Formation:</strong> <?php echo htmlspecialchars($paiement['titre']); ?></p>
                                <p><strong>Date d'inscription:</strong> <?php echo date('d/m/Y', strtotime($paiement['date_inscription'])); ?></p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Détails du paiement</h5>
                                <p><strong>Montant:</strong> <?php echo number_format($paiement['montant'], 0, ',', ' '); ?> FCFA</p>
                                <p><strong>Méthode:</strong> <?php echo htmlspecialchars($paiement['methode_paiement']); ?></p>
                                <p><strong>ID Transaction:</strong> <?php echo htmlspecialchars($paiement['transaction_id']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <h5>Statut et dates</h5>
                                <p>
                                    <strong>Statut:</strong> 
                                    <span class="badge bg-<?php 
                                        echo $paiement['statut'] == 'reussi' ? 'success' : 
                                            ($paiement['statut'] == 'echoue' ? 'danger' : 'warning'); ?>">
                                        <?php echo ucfirst($paiement['statut']); ?>
                                    </span>
                                </p>
                                <p><strong>Date du paiement:</strong> <?php echo date('d/m/Y H:i', strtotime($paiement['date_paiement'])); ?></p>
                            </div>
                        </div>

                        <?php if (!empty($paiement['recu_pdf'])): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-file-pdf"></i> 
                                <strong>Reçu disponible:</strong> 
                                <a href="<?php echo htmlspecialchars($paiement['recu_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Télécharger le reçu
                                </a>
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
