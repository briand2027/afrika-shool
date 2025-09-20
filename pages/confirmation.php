<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Récupération du paiement
$paiement_id = isset($_GET['paiement']) ? intval($_GET['paiement']) : 0;

$db = new Database();
$conn = $db->connect();

$paiement = null;
if ($conn && $paiement_id > 0) {
    $stmt = $conn->prepare("SELECT p.*, e.nom, e.prenom, e.email, f.titre, f.prix 
                           FROM paiements p 
                           JOIN inscriptions i ON p.inscription_id = i.id 
                           JOIN etudiants e ON i.etudiant_id = e.id 
                           JOIN formations f ON i.formation_id = f.id 
                           WHERE p.id = ? AND p.statut = 'reussi'");
    $stmt->execute([$paiement_id]);
    $paiement = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$paiement) {
    header("Location: index.php");
    exit();
}

// Génération du numéro de reçu
$receipt_number = 'REC-' . date('Y') . '-' . str_pad($paiement_id, 6, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Confirmation de paiement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .receipt {
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
            background: #f8f9fa;
        }
        .receipt-header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><?php echo SITE_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="formations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Confirmation Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Paiement réussi !</h2>
                        <p class="lead">Votre inscription a été confirmée avec succès</p>
                    </div>
                    
                    <div class="receipt">
                        <div class="receipt-header text-center">
                            <h4><?php echo SITE_NAME; ?></h4>
                            <p>Reçu de paiement</p>
                            <h5 class="text-primary"><?php echo $receipt_number; ?></h5>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Étudiant :</strong> <?php echo htmlspecialchars($paiement['prenom'] . ' ' . $paiement['nom']); ?></p>
                                <p><strong>Email :</strong> <?php echo htmlspecialchars($paiement['email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Date :</strong> <?php echo date('d/m/Y H:i', strtotime($paiement['date_paiement'])); ?></p>
                                <p><strong>Transaction :</strong> <?php echo htmlspecialchars($paiement['transaction_id']); ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-8">
                                <strong>Formation :</strong> <?php echo htmlspecialchars($paiement['titre']); ?>
                            </div>
                            <div class="col-4 text-end">
                                <?php echo number_format($paiement['montant'], 0, ',', ' '); ?> FCFA
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-8">
                                <strong>Total :</strong>
                            </div>
                            <div class="col-4 text-end">
                                <strong><?php echo number_format($paiement['montant'], 0, ',', ' '); ?> FCFA</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <button class="btn btn-primary" onclick="window.print()">
                            <i class="fas fa-print"></i> Imprimer le reçu
                        </button>
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="fas fa-home"></i> Retour à l'accueil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Centre de formation professionnelle dédié à l'excellence et au développement des compétences.</p>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p><i class="fas fa-envelope"></i> contact@afrikaction.com</p>
                    <p><i class="fas fa-phone"></i> +229 01 97 26 66 82</p>
                </div>
                <div class="col-md-4">
                    <h5>Suivez-nous</h5>
                    <div>
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2025 <?php echo SITE_NAME; ?>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
