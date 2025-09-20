<?php
session_start();

// Détruire toutes les sessions
$_SESSION = [];
session_destroy();

// Rediriger vers la page de connexion
header("Location: login.php");
exit();
?>
