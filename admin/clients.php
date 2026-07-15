<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_admin();

$pdo = getDB();

$clients = $pdo->query("
    SELECT c.*, COUNT(r.id) AS nb_avis
    FROM clients c
    LEFT JOIN reviews r ON r.client_id = c.id
    GROUP BY c.id
    ORDER BY c.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — Clients</title>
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
      <a href="clients.php" class="btn-logout" style="border-color:#C9A227; color:#C9A227;">Clients</a>
      <a href="logout.php" class="btn-logout">Déconnexion</a>
    </div>
  </header>

  <div style="margin-top:28px;">
    <div class="detail-label">Base clients (<?= count($clients) ?>)</div>
    <p style="font-size:13px; color:var(--muted); margin-top:6px; max-width:640px;">
      Ces comptes te permettent de tester le parcours client. Les clients marqués
      <span class="badge-neutre" style="margin:0 2px;">Pré-enregistré</span> n'ont pas encore de mot de passe :
      sur <code>client_login.php</code>, entre exactement leur nom, e-mail et téléphone tels qu'affichés ci-dessous
      pour accéder directement au formulaire d'avis.
    </p>
  </div>

  <div class="reviews-table" style="margin-top:22px;">
    <?php foreach ($clients as $c): ?>
      <a href="client_detail.php?id=<?= $c['id'] ?>" class="review-row" style="grid-template-columns:1fr 1fr 140px 110px 90px 140px;">
        <div class="rr-comment" style="white-space:normal;"><strong><?= htmlspecialchars($c['nom']) ?></strong></div>
        <div class="rr-comment" style="white-space:normal; color:var(--muted);"><?= htmlspecialchars($c['email']) ?></div>
        <div style="font-size:13px; color:var(--muted);"><?= htmlspecialchars($c['telephone']) ?></div>
        <div class="<?= $c['pre_enregistre'] ? 'badge-neutre' : 'badge-positif' ?>">
          <?= $c['pre_enregistre'] ? 'Pré-enregistré' : 'Compte créé' ?>
        </div>
        <div style="font-size:13px; text-align:center;"><?= $c['nb_avis'] ?> avis</div>
        <div class="rr-date"><?= format_date($c['created_at']) ?></div>
      </a>
    <?php endforeach; ?>
  </div>

</div>
</body>
</html>
