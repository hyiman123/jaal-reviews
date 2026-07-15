<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$pdo = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    die("Client introuvable. <a href='clients.php'>Retour à la liste des clients</a>");
}

$stmt = $pdo->prepare("SELECT * FROM reviews WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$avg_rating = null;
if ($reviews) {
    $avg_rating = round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — <?= htmlspecialchars($client['nom']) ?></title>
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
      <div class="logo-text">JAAL <span style="color:#C9A227; font-size:14px;">Admin</span></div>
    </div>
    <div class="admin-user">
      <a href="dashboard.php" class="btn-logout">Avis</a>
      <a href="statistics.php" class="btn-logout">Statistiques</a>
      <a href="clients.php" class="btn-logout">← Retour aux clients</a>
    </div>
  </header>

  <!-- Infos client -->
  <div class="detail-card" style="margin-top:28px;">
    <div class="detail-label">Fiche client</div>
    <h2 style="font-family:'Cormorant Garamond', serif; font-weight:500; font-size:28px; margin-top:8px;">
      <?= htmlspecialchars($client['nom']) ?>
    </h2>

    <div class="profile-info-admin">
      <div><span>E-mail</span><?= htmlspecialchars($client['email']) ?></div>
      <div><span>Téléphone</span><?= htmlspecialchars($client['telephone']) ?></div>
      <div><span>Statut</span>
        <span class="<?= $client['pre_enregistre'] ? 'badge-neutre' : 'badge-positif' ?>">
          <?= $client['pre_enregistre'] ? 'Pré-enregistré' : 'Compte créé' ?>
        </span>
      </div>
      <div><span>Client depuis</span><?= format_date($client['created_at']) ?></div>
      <div><span>Nombre d'avis</span><?= count($reviews) ?></div>
      <div><span>Note moyenne</span><?= $avg_rating ?? '—' ?><?= $avg_rating ? ' / 5' : '' ?></div>
    </div>
  </div>

  <!-- Avis du client -->
  <div style="margin-top:36px;">
    <div class="detail-label">Avis laissés par ce client</div>

    <?php if (empty($reviews)): ?>
      <div class="empty-state">Ce client n'a laissé aucun avis pour le moment.</div>
    <?php endif; ?>

    <div class="review-history-admin">
      <?php foreach ($reviews as $r): ?>
        <a href="review.php?id=<?= $r['id'] ?>" class="history-card-admin">
          <div class="history-top">
            <div>
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="mini-star <?= $i <= $r['rating'] ? 'filled' : '' ?>">★</span>
              <?php endfor; ?>
            </div>
            <span class="badge-status-<?= $r['status'] ?>"><?= status_label($r['status']) ?></span>
          </div>
          <p class="history-comment-admin"><?= htmlspecialchars(mb_strimwidth($r['comment'], 0, 160, '…')) ?></p>
          <div class="history-meta-admin">
            <span class="badge-<?= $r['sentiment'] ?>"><?= sentiment_label($r['sentiment']) ?></span>
            <span><?= format_date($r['created_at']) ?></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

</div>
</body>
</html>
