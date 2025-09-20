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

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $prix = floatval($_POST['prix'] ?? 0);
    $duree = trim($_POST['duree'] ?? '');
    $niveau = $_POST['niveau'] ?? 'debutant';
    $places_disponibles = intval($_POST['places_disponibles'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    
    // Validation
    if (empty($titre) || empty($description) || $prix <= 0 || empty($duree)) {
        $error = "Veuillez remplir tous les champs obligatoires";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO formations 
                                  (titre, description, contenu, prix, duree, niveau, places_disponibles, active) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titre, $description, $contenu, $prix, $duree, $niveau, $places_disponibles, $active]);
            $success = true;
            header("Location: index.php?message=formation_ajoutee");
            exit();
        } catch (PDOException $e) {
            $error = "Erreur lors de l'ajout de la formation: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une formation - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Admin - <?php echo SITE_NAME; ?></a>
            <a href="index.php" class="btn btn-outline-light">Retour aux formations</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4>Ajouter une nouvelle formation</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre *</label>
                                <input type="text" class="form-control" id="titre" name="titre" 
                                       value="<?php echo htmlspecialchars($_POST['titre'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="contenu" class="form-label">Contenu détaillé</label>
                                <textarea class="form-control" id="contenu" name="contenu" rows="5"><?php echo htmlspecialchars($_POST['contenu'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="prix" class="form-label">Prix (FCFA) *</label>
                                        <input type="number" class="form-control" id="prix" name="prix" 
                                               value="<?php echo $_POST['prix'] ?? ''; ?>" min="0" step="1000" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="duree" class="form-label">Durée *</label>
                                        <input type="text" class="form-control" id="duree" name="duree" 
                                               value="<?php echo htmlspecialchars($_POST['duree'] ?? ''); ?>" 
                                               placeholder="Ex: 3 mois, 6 semaines..." required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="niveau" class="form-label">Niveau</label>
                                        <select class="form-select" id="niveau" name="niveau">
                                            <option value="debutant" <?php echo ($_POST['niveau'] ?? 'debutant') == 'debutant' ? 'selected' : ''; ?>>Débutant</option>
                                            <option value="intermediaire" <?php echo ($_POST['niveau'] ?? '') == 'intermediaire' ? 'selected' : ''; ?>>Intermédiaire</option>
                                            <option value="avance" <?php echo ($_POST['niveau'] ?? '') == 'avance' ? 'selected' : ''; ?>>Avancé</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="places_disponibles" class="form-label">Places disponibles</label>
                                        <input type="number" class="form-control" id="places_disponibles" name="places_disponibles" 
                                               value="<?php echo $_POST['places_disponibles'] ?? 0; ?>" min="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="active" name="active" 
                                           <?php echo isset($_POST['active']) ? 'checked' : 'checked'; ?>>
                                    <label class="form-check-label" for="active">Formation active</label>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary me-md-2">Annuler</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Ajouter la formation
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
