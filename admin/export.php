<?php
require_once '../config/config.php';
require_once '../config/database.php';

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

// Vérification de l'export demandé
$export_type = $_GET['type'] ?? '';

if ($export_type === 'formations') {
    // Exporter les formations
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="formations_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    // Ajouter BOM pour l'UTF-8 dans Excel
    fwrite($output, "\xEF\xBB\xBF");
    
    fputcsv($output, ['ID', 'Titre', 'Description', 'Prix', 'Durée', 'Niveau', 'Places Disponibles', 'Statut', 'Date Création'], ';');

    $stmt = $conn->query("SELECT id, titre, description, prix, duree, niveau, places_disponibles, active, created_at FROM formations");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $csv_row = [
            $row['id'],
            $row['titre'],
            $row['description'],
            $row['prix'],
            $row['duree'],
            $row['niveau'],
            $row['places_disponibles'],
            $row['active'] ? 'Active' : 'Inactive',
            $row['created_at']
        ];
        fputcsv($output, $csv_row, ';');
    }
    fclose($output);
    exit();
} elseif ($export_type === 'etudiants') {
    // Exporter les étudiants
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="etudiants_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    
    fputcsv($output, ['ID', 'Nom', 'Prénom', 'Email', 'Téléphone', 'Adresse', 'Date Naissance', 'Niveau Étude', 'Profession', 'Date Inscription'], ';');

    $stmt = $conn->query("SELECT id, nom, prenom, email, telephone, adresse, date_naissance, niveau_etude, profession, created_at FROM etudiants");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $csv_row = [
            $row['id'],
            $row['nom'],
            $row['prenom'],
            $row['email'],
            $row['telephone'],
            $row['adresse'],
            $row['date_naissance'],
            $row['niveau_etude'],
            $row['profession'],
            $row['created_at']
        ];
        fputcsv($output, $csv_row, ';');
    }
    fclose($output);
    exit();
} elseif ($export_type === 'paiements') {
    // Exporter les paiements
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="paiements_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    
    fputcsv($output, ['ID', 'ID Inscription', 'Montant', 'Méthode Paiement', 'ID Transaction', 'Statut', 'Date Paiement', 'Reçu PDF'], ';');

    $stmt = $conn->query("SELECT id, inscription_id, montant, methode_paiement, transaction_id, statut, date_paiement, recu_pdf FROM paiements");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $csv_row = [
            $row['id'],
            $row['inscription_id'],
            $row['montant'],
            $row['methode_paiement'],
            $row['transaction_id'],
            $row['statut'],
            $row['date_paiement'],
            $row['recu_pdf']
        ];
        fputcsv($output, $csv_row, ';');
    }
    fclose($output);
    exit();
} else {
    // Rediriger si le type d'export n'est pas valide
    header("Location: index.php");
    exit();
}
?>
