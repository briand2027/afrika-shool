<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Récupération de l'ID de la formation
$formation_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$db = new Database();
$conn = $db->connect();

$formation = null;
if ($conn && $formation_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM formations WHERE id = ? AND active = 1");
    $stmt->execute([$formation_id]);
    $formation = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$formation) {
    header("Location: formations.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo htmlspecialchars($formation['titre']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                    <li class="nav-item"><a class="nav-link btn btn-outline-light ms-2" href="inscription.php">S'inscrire</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Formation Details -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="formations.php">Formations</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($formation['titre']); ?></li>
                        </ol>
                    </nav>

                    <img src="https://via.placeholder.com/800x400/667eea/ffffff?text=<?php echo urlencode($formation['titre']); ?>" 
                         alt="<?php echo htmlspecialchars($formation['titre']); ?>" 
                         class="img-fluid rounded mb-4">

                    <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($formation['titre']); ?></h1>
                    
                    <div class="d-flex gap-3 mb-4">
                        <span class="badge bg-primary fs-6"><?php echo ucfirst($formation['niveau']); ?></span>
                        <span class="badge bg-secondary fs-6"><?php echo $formation['duree']; ?></span>
                        <span class="badge bg-success fs-6"><?php echo $formation['places_disponibles']; ?> places disponibles</span>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Description</h5>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($formation['description'])); ?></p>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Contenu de la formation</h5>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($formation['contenu'])); ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 20px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Informations</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Prix :</strong>
                                <span class="text-primary fw-bold fs-4"><?php echo number_format($formation['prix'], 0, ',', ' '); ?> FCFA</span>
                            </div>
                            <div class="mb-3">
                                <strong>Durée :</strong> <?php echo $formation['duree']; ?>
                            </div>
                            <div class="mb-3">
                                <strong>Niveau :</strong> <?php echo ucfirst($formation['niveau']); ?>
                            </div>
                            <div class="mb-3">
                                <strong>Places disponibles :</strong> <?php echo $formation['places_disponibles']; ?>
                            </div>
                            <?php if ($formation['date_debut']): ?>
                            <div class="mb-3">
                                <strong>Date de début :</strong> <?php echo date('d/m/Y', strtotime($formation['date_debut'])); ?>
                            </div>
                            <?php endif; ?>
                            
                            <a href="inscription.php?formation=<?php echo $formation['id']; ?>" 
                               class="btn btn-primary w-100 mb-2">S'inscrire maintenant</a>
                            <a href="formations.php" class="btn btn-outline-secondary w-100">Retour aux formations</a>
                        </div>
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
                    <p><i class="fas fa-phone"></i> +225 01 97 26 66 82</p>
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
