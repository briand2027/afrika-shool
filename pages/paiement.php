<?php
require_once '../config/config.php';
require_once '../config/database.php';

// Récupération de l'inscription
$inscription_id = isset($_GET['inscription']) ? intval($_GET['inscription']) : 0;

$db = new Database();
$conn = $db->connect();

$inscription = null;
$formation = null;

if ($conn && $inscription_id > 0) {
    $stmt = $conn->prepare("SELECT i.*, e.nom, e.prenom, e.email, f.titre, f.prix 
                           FROM inscriptions i 
                           JOIN etudiants e ON i.etudiant_id = e.id 
                           JOIN formations f ON i.formation_id = f.id 
                           WHERE i.id = ?");
    $stmt->execute([$inscription_id]);
    $inscription = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$inscription) {
    header("Location: formations.php");
    exit();
}

// Traitement du paiement
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simulation de paiement - Dans la vraie vie, intégrer une API de paiement
    $methode_paiement = $_POST['methode_paiement'] ?? '';
    $montant = $inscription['prix'];
    
    if (empty($methode_paiement)) {
        $errors[] = "Veuillez sélectionner une méthode de paiement";
    } else {
        // Simulation d'une transaction réussie
        $transaction_id = 'TXN_' . time() . '_' . rand(1000, 9999);
        
        try {
            $conn->beginTransaction();
            
            // Enregistrer le paiement
            $stmt = $conn->prepare("INSERT INTO paiements (inscription_id, montant, methode_paiement, transaction_id, statut) 
                                   VALUES (?, ?, ?, ?, 'reussi')");
            $stmt->execute([$inscription_id, $montant, $methode_paiement, $transaction_id]);
            $paiement_id = $conn->lastInsertId();
            
            // Mettre à jour le statut de l'inscription
            $stmt = $conn->prepare("UPDATE inscriptions SET statut = 'confirmee' WHERE id = ?");
            $stmt->execute([$inscription_id]);
            
            $conn->commit();
            header("Location: confirmation.php?paiement=$paiement_id");
            exit();
            
        } catch (Exception $e) {
            $conn->rollBack();
            $errors[] = "Erreur lors du paiement : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Paiement</title>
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- Paiement Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0"><i class="fas fa-credit-card"></i> Paiement sécurisé</h4>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        <?php foreach ($errors as $error): ?>
                                            <li><?php echo htmlspecialchars($error); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Récapitulatif</h5>
                                    <table class="table">
                                        <tr>
                                            <td><strong>Formation :</strong></td>
                                            <td><?php echo htmlspecialchars($inscription['titre']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Étudiant :</strong></td>
                                            <td><?php echo htmlspecialchars($inscription['prenom'] . ' ' . $inscription['nom']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email :</strong></td>
                                            <td><?php echo htmlspecialchars($inscription['email']); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Montant :</strong></td>
                                            <td class="text-primary fw-bold"><?php echo number_format($inscription['prix'], 0, ',', ' '); ?> FCFA</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="col-md-6">
                                    <h5>Méthode de paiement</h5>
                                    <form method="POST">
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="methode_paiement" id="orange_money" value="orange_money" required>
                                                <label class="form-check-label" for="orange_money">
                                                    <i class="fas fa-mobile-alt"></i> Orange Money
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="methode_paiement" id="mtn_money" value="mtn_money" required>
                                                <label class="form-check-label" for="mtn_money">
                                                    <i class="fas fa-mobile-alt"></i> MTN Money
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="methode_paiement" id="moov_money" value="moov_money" required>
                                                <label class="form-check-label" for="moov_money">
                                                    <i class="fas fa-mobile-alt"></i> Moov Money
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="methode_paiement" id="carte_bancaire" value="carte_bancaire" required>
                                                <label class="form-check-label" for="carte_bancaire">
                                                    <i class="fas fa-credit-card"></i> Carte bancaire
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100">Procéder au
