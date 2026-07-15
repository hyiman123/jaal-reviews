<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$pdo = getDB();

// --- Filtres ---
$filter_rating    = $_GET['rating'] ?? '';
$filter_sentiment = $_GET['sentiment'] ?? '';
$filter_status    = $_GET['status'] ?? '';
$filter_date      = $_GET['date'] ?? ''; // 'today' | '7days' | '30days'

$where  = [];
$params = [];

if ($filter_rating !== '') {
    $where[] = "rating = ?";
    $params[] = (int) $filter_rating;
}
if ($filter_sentiment !== '') {
    $where[] = "sentiment = ?";
    $params[] = $filter_sentiment;
}
if ($filter_status !== '') {
    $where[] = "status = ?";
    $params[] = $filter_status;
}
if ($filter_date === 'today') {
    $where[] = "DATE(created_at) = CURDATE()";
} elseif ($filter_date === '7days') {
    $where[] = "created_at >= NOW() - INTERVAL 7 DAY";
} elseif ($filter_date === '30days') {
    $where[] = "created_at >= NOW() - INTERVAL 30 DAY";
}

$sql = "SELECT * FROM reviews";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reviews = $stmt->fetchAll();

// --- Statistiques rapides ---
$total       = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$pending     = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status = 'en_attente'")->fetchColumn();
$avg_rating  = $pdo->query("SELECT ROUND(AVG(rating),1) FROM reviews")->fetchColumn();
$negative    = $pdo->query("SELECT COUNT(*) FROM reviews WHERE sentiment = 'negatif'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — Tableau de bord</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">

  <header class="admin-header">
    <div class="logo">
      <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" width="34" height="34">
        <polygon points="30,4 41,15 52,15 45,26 52,37 41,37 30,52 19,37 8,37 15,26 8,15 19,15" fill="none" stroke="#C9A227" stroke-width="1.4"/>
        <circle cx="30" cy="27" r="7" fill="none" stroke="#C9A227" stroke-width="1.4"/>
      </svg>
      <div>
        <div class="logo-text">JAAL <span style="color:#C9A227; font-size:14px;">Admin</span></div>
      </div>
    </div>
    <div class="admin-user">
      <a href="dashboard.php" class="btn-logout" style="border-color:#C9A227; color:#C9A227;">Avis</a>
      <a href="statistics.php" class="btn-logout">Statistiques</a>
      <a href="clients.php" class="btn-logout">Clients</a>
      <span><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
      <a href="logout.php" class="btn-logout">Déconnexion</a>
    </div>
  </header>

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-card"><div class="stat-value"><?= $total ?></div><div class="stat-label">Avis reçus</div></div>
    <div class="stat-card"><div class="stat-value"><?= $pending ?></div><div class="stat-label">En attente de validation</div></div>
    <div class="stat-card"><div class="stat-value"><?= $avg_rating ?: '—' ?></div><div class="stat-label">Note moyenne</div></div>
    <div class="stat-card stat-alert"><div class="stat-value"><?= $negative ?></div><div class="stat-label">Avis négatifs</div></div>
  </div>

  <!-- Filtres -->
  <form method="GET" class="filters-bar">
    <select name="rating">
      <option value="">Toutes les notes</option>
      <?php for ($i = 5; $i >= 1; $i--): ?>
        <option value="<?= $i ?>" <?= $filter_rating == $i ? 'selected' : '' ?>><?= $i ?> étoile<?= $i > 1 ? 's' : '' ?></option>
      <?php endfor; ?>
    </select>

    <select name="sentiment">
      <option value="">Tous les sentiments</option>
      <option value="positif" <?= $filter_sentiment === 'positif' ? 'selected' : '' ?>>Positif</option>
      <option value="neutre" <?= $filter_sentiment === 'neutre' ? 'selected' : '' ?>>Neutre</option>
      <option value="negatif" <?= $filter_sentiment === 'negatif' ? 'selected' : '' ?>>Négatif</option>
    </select>

    <select name="status">
      <option value="">Tous les statuts</option>
      <option value="en_attente" <?= $filter_status === 'en_attente' ? 'selected' : '' ?>>En attente</option>
      <option value="acceptee" <?= $filter_status === 'acceptee' ? 'selected' : '' ?>>Acceptée</option>
      <option value="modifiee" <?= $filter_status === 'modifiee' ? 'selected' : '' ?>>Modifiée</option>
      <option value="rejetee" <?= $filter_status === 'rejetee' ? 'selected' : '' ?>>Rejetée</option>
    </select>

    <select name="date">
      <option value="">Toutes les dates</option>
      <option value="today" <?= $filter_date === 'today' ? 'selected' : '' ?>>Aujourd'hui</option>
      <option value="7days" <?= $filter_date === '7days' ? 'selected' : '' ?>>7 derniers jours</option>
      <option value="30days" <?= $filter_date === '30days' ? 'selected' : '' ?>>30 derniers jours</option>
    </select>

    <button type="submit" class="btn-filter">Filtrer</button>
    <a href="dashboard.php" class="btn-reset">Réinitialiser</a>
  </form>

  <!-- Table des avis -->
  <div class="reviews-table">
    <?php if (empty($reviews)): ?>
      <div class="empty-state">Aucun avis ne correspond à ces filtres.</div>
    <?php endif; ?>

    <?php foreach ($reviews as $r): ?>
      <a href="review.php?id=<?= $r['id'] ?>" class="review-row status-<?= $r['status'] ?>">
        <div class="rr-rating">
          <?php for ($i = 1; $i <= 5; $i++): ?>
            <span class="mini-star <?= $i <= $r['rating'] ? 'filled' : '' ?>">★</span>
          <?php endfor; ?>
        </div>
        <div class="rr-comment"><?= htmlspecialchars(mb_strimwidth($r['comment'], 0, 90, '…')) ?></div>
        <div class="rr-sentiment badge-<?= $r['sentiment'] ?>"><?= sentiment_label($r['sentiment']) ?></div>
        <div class="rr-status badge-status-<?= $r['status'] ?>"><?= status_label($r['status']) ?></div>
        <div class="rr-date"><?= format_date($r['created_at']) ?></div>
      </a>
    <?php endforeach; ?>
  </div>

</div>
</body>
</html>
