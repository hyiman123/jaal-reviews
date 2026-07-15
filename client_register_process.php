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
$password     = $_POST['password'] ?? '';
$confirm      = $_POST['password_confirm'] ?? '';

if (empty($nom) || empty($email) || empty($phone_number) || strlen($password) < 6 || $password !== $confirm) {
    header('Location: client_register.php?error=1');
    exit;
}

// L'adresse doit obligatoirement etre une adresse Gmail
if (!preg_match('/@gmail\.com$/i', $email)) {
    header('Location: client_register.php?error=domain');
    exit;
}

$pdo = getDB();

// Verifie que l'e-mail n'est pas deja utilise par un compte avec mot de passe
$check = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$check->execute([$email]);
$existing = $check->fetch();

$password_hash = password_hash($password, PASSWORD_DEFAULT);

if ($existing) {
    if (!empty($existing['password_hash'])) {
        // Un compte existe deja et a un mot de passe : refuse la double inscription
        header('Location: client_register.php?error=1');
        exit;
    }
    // Le client etait pre-enregistre (par l'hotel) mais sans mot de passe : on le complete
    $upd = $pdo->prepare("UPDATE clients SET nom = ?, telephone = ?, password_hash = ? WHERE id = ?");
    $upd->execute([$nom, $telephone, $password_hash, $existing['id']]);
    $client_id = $existing['id'];
} else {
    $ins = $pdo->prepare("INSERT INTO clients (nom, email, telephone, password_hash, pre_enregistre, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
    $ins->execute([$nom, $email, $telephone, $password_hash]);
    $client_id = $pdo->lastInsertId();
}

unset($_SESSION['pending_registration']);
$_SESSION['client_id'] = $client_id;
$_SESSION['client_nom'] = $nom;

header('Location: review.php');
exit;
