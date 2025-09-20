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

// Gestion de la suppression
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE formations SET active = 0 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?message=formation_supprimee");
    exit();
}

// Gestion des messages
$message = '';
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'formation_supprimee':
            $message = 'Formation supprimée avec succès';
            break;
        case 'formation_modifiee':
            $message = 'Formation modifiée avec succès';
            break;
        case 'formation_ajoutee':
            $message = 'Formation ajoutée avec succès';
            break;
    }
}

// Récupération des formations
$formations = [];
if ($conn) {
    $stmt = $conn->query("SELECT * FROM formations ORDER BY created_at DESC");
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des formations - Admin</title>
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
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Gestion des formations</h4>
                        <a href="ajouter.php" class="btn btn-success">
                            <i class="fas fa-plus"></i> Ajouter une formation
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
                        <?php endif; ?>
                        
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Titre</th>
                                        <th>Prix</th>
                                        <th>Durée</th>
                                        <th>Niveau</th>
                                        <th>Places</th>
                                        <th>Statut</th>
                                        <th>Date création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($formations as $formation): ?>
                                    <tr>
                                        <td><?php echo $formation['id']; ?></td>
                                        <td><?php echo htmlspecialchars($formation['titre']); ?></td>
                                        <td><?php echo number_format($formation['prix'], 0, ',', ' '); ?> FCFA</td>
                                        <td><?php echo htmlspecialchars($formation['duree']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo ucfirst($formation['niveau']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $formation['places_disponibles']; ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $formation['active'] ? 'success' : 'danger'; ?>">
                                                <?php echo $formation['active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($formation['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="modifier.php?id=<?php echo $formation['id']; ?>" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal<?php echo $formation['id']; ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            
                                            <!-- Modal de suppression -->
                                            <div class="modal fade" id="deleteModal<?php echo $formation['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Confirmer la suppression</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Êtes-vous sûr de vouloir supprimer la formation : 
                                                            <strong><?php echo htmlspecialchars($formation['titre']); ?></strong> ?</p>
                                                            <p class="text-danger">Cette action désactivera la formation mais ne la supprimera pas définitivement.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                            <a href="index.php?action=supprimer&id=<?php echo $formation['id']; ?>" 
                                                               class="btn btn-danger">Confirmer</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (empty($formations)): ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle"></i> Aucune formation trouvée.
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
