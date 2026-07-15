<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$pdo = getDB();

$total      = (int) $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$avg_rating = $pdo->query("SELECT ROUND(AVG(rating),2) FROM reviews")->fetchColumn();

// Distribution des notes (1 à 5)
$rating_counts = array_fill(1, 5, 0);
foreach ($pdo->query("SELECT rating, COUNT(*) AS c FROM reviews GROUP BY rating") as $row) {
    $rating_counts[(int)$row['rating']] = (int) $row['c'];
}
$max_rating_count = max(1, max($rating_counts));

// Répartition par sentiment
$sentiment_counts = ['positif' => 0, 'neutre' => 0, 'negatif' => 0];
foreach ($pdo->query("SELECT sentiment, COUNT(*) AS c FROM reviews GROUP BY sentiment") as $row) {
    if (isset($sentiment_counts[$row['sentiment']])) {
        $sentiment_counts[$row['sentiment']] = (int) $row['c'];
    }
}

// Répartition par statut de traitement admin
$status_counts = ['en_attente' => 0, 'acceptee' => 0, 'modifiee' => 0, 'rejetee' => 0];
foreach ($pdo->query("SELECT status, COUNT(*) AS c FROM reviews GROUP BY status") as $row) {
    if (isset($status_counts[$row['status']])) {
        $status_counts[$row['status']] = (int) $row['c'];
    }
}

// Avis reçus sur les 7 derniers jours
$last7 = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i day"));
    $last7[$day] = 0;
}
$stmt = $pdo->query("SELECT DATE(created_at) AS d, COUNT(*) AS c FROM reviews WHERE created_at >= NOW() - INTERVAL 7 DAY GROUP BY DATE(created_at)");
foreach ($stmt as $row) {
    if (isset($last7[$row['d']])) $last7[$row['d']] = (int) $row['c'];
}
$max_day_count = max(1, max($last7));

function pct($value, $max) { return $max > 0 ? round(($value / $max) * 100) : 0; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — Statistiques</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
  .bar-row{display:grid; grid-template-columns:70px 1fr 50px; align-items:center; gap:14px; margin-bottom:12px;}
  .bar-track{background:#F1EEE3; border-radius:4px; height:16px; overflow:hidden;}
  .bar-fill{height:100%; border-radius:4px;}
  .bar-label{font-size:13px; color:var(--charcoal); display:flex; align-items:center; gap:4px;}
  .bar-count{font-size:12px; color:var(--muted); text-align:right;}
  .stats-grid{display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:24px;}
  @media (max-width:900px){ .stats-grid{grid-template-columns:1fr;} }
  .day-chart{display:flex; align-items:flex-end; gap:10px; height:140px; margin-top:20px;}
  .day-col{flex:1; display:flex; flex-direction:column; align-items:center; justify-content:flex-end; height:100%;}
  .day-bar{width:100%; background:var(--riad-gold); border-radius:3px 3px 0 0; transition:height .3s ease;}
  .day-label{font-size:10px; color:var(--muted); margin-top:8px; text-transform:uppercase;}
  .day-count{font-size:11px; color:var(--charcoal); margin-bottom:4px;}
</style>
</head>
<body>
<div class="admin-wrap">

  <header class="admin-header">
    <div class="logo">
      <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" width="34" height="34">
        <polygon points="30,4 41,15 52,15 45,26 52,37 41,37 30,52 19,37 8,37 15,26 8,15 19,15" fill="none" stroke="#C9A227" stroke-width="1.4"/>
        <circle cx="30" cy="27" r="7" fill="none" stroke="#C9A227" stroke-width="1.4"/>
      </svg>
      <div class="logo-text">JAAL <span style="color:#C9A227; font-size:14px;">Admin</span></div>
    </div>
    <div class="admin-user">
      <a href="dashboard.php" class="btn-logout">Avis</a>
      <a href="statistics.php" class="btn-logout" style="border-color:#C9A227; color:#C9A227;">Statistiques</a>
      <a href="clients.php" class="btn-logout">Clients</a>
      <a href="logout.php" class="btn-logout">Déconnexion</a>
    </div>
  </header>

  <!-- Stats globales -->
  <div class="stats-row">
    <div class="stat-card"><div class="stat-value"><?= $total ?></div><div class="stat-label">Avis reçus</div></div>
    <div class="stat-card"><div class="stat-value"><?= $avg_rating ?: '—' ?> / 5</div><div class="stat-label">Note moyenne</div></div>
    <div class="stat-card"><div class="stat-value"><?= $sentiment_counts['positif'] ?></div><div class="stat-label">Avis positifs</div></div>
    <div class="stat-card stat-alert"><div class="stat-value"><?= $sentiment_counts['negatif'] ?></div><div class="stat-label">Avis négatifs</div></div>
  </div>

  <div class="stats-grid">

    <!-- Distribution des notes -->
    <div class="detail-card">
      <div class="detail-label">Répartition des notes</div>
      <div style="margin-top:20px;">
        <?php for ($i = 5; $i >= 1; $i--): ?>
          <div class="bar-row">
            <div class="bar-label"><?= $i ?> ★</div>
            <div class="bar-track"><div class="bar-fill" style="width:<?= pct($rating_counts[$i], $max_rating_count) ?>%; background:var(--riad-gold);"></div></div>
            <div class="bar-count"><?= $rating_counts[$i] ?></div>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <!-- Répartition par sentiment -->
    <div class="detail-card">
      <div class="detail-label">Répartition par sentiment</div>
      <div style="margin-top:20px;">
        <div class="bar-row">
          <div class="bar-label">Positif</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($sentiment_counts['positif'], $total) ?>%; background:#2F7A56;"></div></div>
          <div class="bar-count"><?= $sentiment_counts['positif'] ?></div>
        </div>
        <div class="bar-row">
          <div class="bar-label">Neutre</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($sentiment_counts['neutre'], $total) ?>%; background:#A79E8B;"></div></div>
          <div class="bar-count"><?= $sentiment_counts['neutre'] ?></div>
        </div>
        <div class="bar-row">
          <div class="bar-label">Négatif</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($sentiment_counts['negatif'], $total) ?>%; background:#B4402A;"></div></div>
          <div class="bar-count"><?= $sentiment_counts['negatif'] ?></div>
        </div>
      </div>
    </div>

    <!-- Statut de traitement -->
    <div class="detail-card">
      <div class="detail-label">Statut de traitement admin</div>
      <div style="margin-top:20px;">
        <div class="bar-row">
          <div class="bar-label" style="width:110px;">En attente</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($status_counts['en_attente'], $total) ?>%; background:#C9A227;"></div></div>
          <div class="bar-count"><?= $status_counts['en_attente'] ?></div>
        </div>
        <div class="bar-row">
          <div class="bar-label" style="width:110px;">Acceptées</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($status_counts['acceptee'], $total) ?>%; background:#2F7A56;"></div></div>
          <div class="bar-count"><?= $status_counts['acceptee'] ?></div>
        </div>
        <div class="bar-row">
          <div class="bar-label" style="width:110px;">Modifiées</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($status_counts['modifiee'], $total) ?>%; background:#3E5F8A;"></div></div>
          <div class="bar-count"><?= $status_counts['modifiee'] ?></div>
        </div>
        <div class="bar-row">
          <div class="bar-label" style="width:110px;">Rejetées</div>
          <div class="bar-track"><div class="bar-fill" style="width:<?= pct($status_counts['rejetee'], $total) ?>%; background:#B4402A;"></div></div>
          <div class="bar-count"><?= $status_counts['rejetee'] ?></div>
        </div>
      </div>
    </div>

    <!-- Activité des 7 derniers jours -->
    <div class="detail-card">
      <div class="detail-label">Avis reçus — 7 derniers jours</div>
      <div class="day-chart">
        <?php foreach ($last7 as $day => $count): ?>
          <div class="day-col">
            <div class="day-count"><?= $count ?></div>
            <div class="day-bar" style="height:<?= max(4, pct($count, $max_day_count)) ?>%;"></div>
            <div class="day-label"><?= date('d/m', strtotime($day)) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

</div>
</body>
</html>
