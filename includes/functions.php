<?php
// ============================================
// Fonctions utilitaires
// ============================================

/** Nettoie une entrée utilisateur */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/** Détermine le sentiment à partir de la note (1-5) */
function detect_sentiment($rating) {
    if ($rating >= 4) return 'positif';
    if ($rating == 3) return 'neutre';
    return 'negatif';
}

/** Vérifie qu'un admin est connecté, sinon redirige vers login */
function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

/** Vérifie qu'un client est connecté, sinon redirige vers la page de connexion */
function require_client() {
    if (empty($_SESSION['client_id'])) {
        header('Location: client_login.php');
        exit;
    }
}

/** Formate une date en français */
function format_date($datetime) {
    $ts = strtotime($datetime);
    return date('d/m/Y à H:i', $ts);
}

/** Convertit la chaîne de catégories en tableau */
function categories_to_array($categories) {
    if (empty($categories)) return [];
    return array_map('trim', explode(',', $categories));
}

/** Libellé français pour le statut */
function status_label($status) {
    $labels = [
        'en_attente' => 'En attente',
        'acceptee'   => 'Acceptée',
        'modifiee'   => 'Modifiée',
        'rejetee'    => 'Rejetée',
    ];
    return $labels[$status] ?? $status;
}

/** Libellé français pour le sentiment */
function sentiment_label($sentiment) {
    $labels = [
        'positif' => 'Positif',
        'neutre'  => 'Neutre',
        'negatif' => 'Négatif',
    ];
    return $labels[$sentiment] ?? '—';
}
