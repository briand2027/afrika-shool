<?php
require_once '../config/config.php';
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Nos Formations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .formation-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            height: 100%;
        }
        .formation-card:hover {
            transform: translateY(-5px);
        }
        .filter-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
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
                    <li class="nav-item"><a class="nav-link active" href="formations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-outline-light ms-2" href="inscription.php">S'inscrire</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-primary text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col text-center">
                    <h1 class="display-4 fw-bold">Nos Formations</h1>
                    <p class="lead">Découvrez toutes nos formations professionnelles</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-5">
        <div class="container">
            <div class="filter-section">
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Niveau</label>
                        <select class="form-select" id="niveauFilter">
                            <option value="">Tous niveaux</option>
                            <option value="debutant">Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="avance">Avancé</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Prix max</label>
                        <input type="range" class="form-range" id="prixRange" min="0" max="500000" value="500000">
                        <span id="prixValue">500 000 FCFA</span>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Durée</label>
                        <select class="form-select" id="dureeFilter">
                            <option value="">Toutes durées</option>
                            <option value="1 mois">1 mois</option>
                            <option value="3 mois">3 mois</option>
                            <option value="6 mois">6 mois</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="filterFormations()">Filtrer</button>
                    </div>
                </div>
            </div>

            <!-- Formations Grid -->
            <div class="row" id="formationsContainer">
                <?php
                // Connexion à la base de données
                $db = new Database();
                $conn = $db->connect();
                
                if ($conn) {
                    $stmt = $conn->prepare("SELECT * FROM formations WHERE active = 1 ORDER BY created_at DESC");
                    $stmt->execute();
                    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($formations as $formation) {
                        echo "
                        <div class='col-md-4 mb-4 formation-item' 
                             data-niveau='{$formation['niveau']}' 
                             data-prix='{$formation['prix']}' 
                             data-duree='{$formation['duree']}'>
                            <div class='card formation-card'>
                                <img src='https://via.placeholder.com/400x250/667eea/ffffff?text=" . urlencode($formation['titre']) . "' class='card-img-top' alt='{$formation['titre']}'>
                                <div class='card-body d-flex flex-column'>
                                    <h5 class='card-title'>{$formation['titre']}</h5>
                                    <p class='card-text flex-grow-1'>" . substr($formation['description'], 0, 150) . "...</p>
                                    <div class='mb-3'>
                                        <span class='badge bg-primary'>{$formation['niveau']}</span>
                                        <span class='badge bg-secondary'>{$formation['duree']}</span>
                                    </div>
                                    <div class='d-flex justify-content-between align-items-center'>
                                        <span class='text-primary fw-bold fs-5'>" . number_format($formation['prix'], 0, ',', ' ') . " FCFA</span>
                                        <div>
                                            <a href='formation-details.php?id={$formation['id']}' class='btn btn-outline-primary btn-sm'>Détails</a>
                                            <a href='inscription.php?formation={$formation['id']}' class='btn btn-primary btn-sm'>S'inscrire</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>";
                    }
                }
                ?>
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
    <script>
        // Gestion du filtre de prix
        document.getElementById('prixRange').addEventListener('input', function() {
            document.getElementById('prixValue').textContent = this.value.replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' FCFA';
        });

        // Fonction de filtrage
        function filterFormations() {
            const niveau = document.getElementById('niveauFilter').value;
            const prixMax = document.getElementById('prixRange').value;
            const duree = document.getElementById('dureeFilter').value;
            
            const formations = document.querySelectorAll('.formation-item');
            
            formations.forEach(formation => {
                const formationNiveau = formation.dataset.niveau;
                const formationPrix = parseInt(formation.dataset.prix);
                const formationDuree = formation.dataset.duree;
                
                let visible = true;
                
                if (niveau && formationNiveau !== niveau) visible = false;
                if (formationPrix > prixMax) visible = false;
                if (duree && !formationDuree.includes(duree)) visible = false;
                
                formation.style.display = visible ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>
