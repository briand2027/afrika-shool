<?php
require_once '../config/config.php';
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
        }
        .formation-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .formation-card:hover {
            transform: translateY(-5px);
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
                    <li class="nav-item"><a class="nav-link btn btn-outline-light ms-2" href="inscription.php">S'inscrire</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Bienvenue à Afrik'Action</h1>
                    <p class="lead mb-4">Centre de formation professionnelle dédié à l'excellence et au développement des compétences en Afrique.</p>
                    <div class="d-flex gap-3">
                        <a href="formations.php" class="btn btn-light btn-lg">Explorer les formations</a>
                        <a href="inscription.php" class="btn btn-outline-light btn-lg">S'inscrire maintenant</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="../images/logo.jpg" alt="Afrik'Action" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold">Pourquoi choisir Afrik'Action ?</h2>
                    <p class="text-muted">Des formations de qualité pour votre avenir professionnel</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-graduation-cap feature-icon mb-3"></i>
                        <h4>Formations Qualifiantes</h4>
                        <p>Des programmes conçus pour répondre aux besoins du marché du travail</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-users feature-icon mb-3"></i>
                        <h4>Experts Formateurs</h4>
                        <p>Des professionnels expérimentés pour vous accompagner</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <i class="fas fa-laptop feature-icon mb-3"></i>
                        <h4>Formation Pratique</h4>
                        <p>Des projets réels et des cas pratiques pour une meilleure expérience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Formations -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col text-center">
                    <h2 class="fw-bold">Nos Formations Vedettes</h2>
                    <p class="text-muted">Découvrez nos formations les plus populaires</p>
                </div>
            </div>
            <div class="row">
                <?php
                // Connexion à la base de données
                $db = new Database();
                $conn = $db->connect();
                
                if ($conn) {
                    $stmt = $conn->prepare("SELECT * FROM formations WHERE active = 1 ORDER BY created_at DESC LIMIT 3");
                    $stmt->execute();
                    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($formations as $formation) {
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div class='card formation-card'>
                                <img src='../images/fs.pn" . urlencode($formation['titre']) . "' class='card-img-top' alt='{$formation['titre']}'>
                                <div class='card-body'>
                                    <h5 class='card-title'>{$formation['titre']}</h5>
                                    <p class='card-text'>" . substr($formation['description'], 0, 100) . "...</p>
                                    <div class='d-flex justify-content-between align-items-center'>
                                        <span class='text-primary fw-bold'>" . number_format($formation['prix'], 0, ',', ' ') . " FCFA</span>
                                        <a href='formation-details.php?id={$formation['id']}' class='btn btn-primary'>En savoir plus</a>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    }
                }
                ?>
            </div>
            <div class="text-center">
                <a href="formations.php" class="btn btn-primary btn-lg">Voir toutes les formations</a>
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
                    <p><i class="fas fa-phone"></i> +229 01 97 26 66 82:</p>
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
