<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: client_login.php');
    exit;
}

$nom          = sanitize($_POST['nom'] ?? '');
$email        = sanitize($_POST['email'] ?? '');
$country_code = sanitize($_POST['country_code'] ?? '+212');
$phone_number = preg_replace('/\D/', '', $_POST['phone_number'] ?? '');
$telephone    = $country_code . ' ' . $phone_number;

if (empty($nom) || empty($email) || empty($phone_number)) {
    header('Location: client_login.php?error=1');
    exit;
}

// L'adresse doit obligatoirement etre une adresse Gmail
if (!preg_match('/@gmail\.com$/i', $email)) {
    header('Location: client_login.php?error=domain');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$stmt->execute([$email]);
$client = $stmt->fetch();

if (!$client) {
    // Client inconnu : on l'envoie creer son compte, en pre-remplissant ses infos
    $_SESSION['pending_registration'] = [
        'nom' => $nom,
        'email' => $email,
        'country_code' => $country_code,
        'phone_number' => $phone_number,
    ];
    header('Location: client_register.php');
    exit;
}

if (empty($client['password_hash'])) {
    // Client deja sejourne a l'hotel (pre-enregistre), pas encore de mot de passe.
    // On verifie que le nom et le telephone correspondent bien a ce qui est en base.
    $nom_match = (mb_strtolower(trim($nom)) === mb_strtolower(trim($client['nom'])));
    $tel_match = (preg_replace('/\D/', '', $telephone) === preg_replace('/\D/', '', $client['telephone']));

    if ($nom_match && $tel_match) {
        // Identite confirmee : acces direct au formulaire d'avis
        $_SESSION['client_id'] = $client['id'];
        $_SESSION['client_nom'] = $client['nom'];
        header('Location: review.php');
        exit;
    }

    // Nom ou telephone ne correspondent pas a nos dossiers
    header('Location: client_login.php?error=1');
    exit;
}

// Un compte avec mot de passe existe deja pour cet e-mail : on demande le mot de passe
$_SESSION['pending_login_email'] = $email;
header('Location: client_password.php');
exit;
