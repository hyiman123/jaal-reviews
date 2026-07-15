<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/ai.php';
require_client();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: review.php');
    exit;
}

$client_id  = (int) $_SESSION['client_id'];
$rating     = (int) ($_POST['rating'] ?? 0);
$comment    = sanitize($_POST['comment'] ?? '');
$categories = sanitize($_POST['categories'] ?? '');

if ($rating < 1 || $rating > 5 || empty($comment)) {
    die("Formulaire incomplet. <a href='javascript:history.back()'>Retour</a>");
}

$pdo = getDB();

// 1. Détecte le sentiment à partir de la note
$sentiment = detect_sentiment($rating);

// 2. Génère automatiquement une réponse IA (ton par défaut : professionnel)
$ai_response = generate_ai_response($comment, $rating, $sentiment, 'professionnel');

// 3. Enregistre l'avis en base, lié au client connecté
$stmt = $pdo->prepare("
    INSERT INTO reviews (client_id, rating, comment, categories, sentiment, ai_response, ai_tone, status, created_at)
    VALUES (?, ?, ?, ?, ?, ?, 'professionnel', 'en_attente', NOW())
");
$stmt->execute([$client_id, $rating, $comment, $categories, $sentiment, $ai_response]);

// 4. (Optionnel) notifier l'admin par e-mail — à activer en prod
// mail('admin@jaal-resort.com', 'Nouvel avis client', "Un nouvel avis (note: $rating/5) vient d'être soumis.");

header('Location: confirmation.php');
exit;
