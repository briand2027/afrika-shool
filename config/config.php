<?php
/**
 * Configuration générale du site
 */

// Paramètres du site
define('SITE_NAME', 'Afrik\'Action');
define('SITE_URL', 'http://localhost/AFRIC_ACTION');
define('ADMIN_EMAIL', 'admin@afrikaction.com');

// Paramètres de paiement (à configurer avec votre prestataire)
define('PAYMENT_API_KEY', 'votre_cle_api');
define('PAYMENT_SECRET_KEY', 'votre_cle_secrete');
define('PAYMENT_CURRENCY', 'XOF');

// Paramètres de sécurité
define('PASSWORD_MIN_LENGTH', 8);
define('SESSION_LIFETIME', 3600); // 1 heure

// Chemins
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('PDF_PATH', __DIR__ . '/../assets/pdfs/');

// Messages
define('MSG_SUCCESS', 'success');
define('MSG_ERROR', 'error');
define('MSG_WARNING', 'warning');
?>
