<?php
/**
 * Script d'installation automatique pour Afrik'Action
 * Ce script crée la base de données et les tables nécessaires
 */

// Configuration de la base de données
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'afrik_action';

try {
    // Connexion à MySQL
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Création de la base de données
    $conn->exec("CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Base de données créée avec succès<br>";
    
    // Connexion à la base de données
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Lecture du fichier SQL
    $sqlFile = file_get_contents('database_structure.sql');
    
    // Exécution des requêtes SQL
    $queries = explode(';', $sqlFile);
    
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $conn->exec($query);
        }
    }
    
    echo "✅ Tables créées avec succès<br>";
    echo "✅ Données de test insérées<br>";
    echo "<br><strong>Installation terminée !</strong><br>";
    echo "<a href='pages/index.php'>Accéder au site</a>";
    
} catch(PDOException $e) {
    echo "❌ Erreur d'installation : " . $e->getMessage();
}
?>
