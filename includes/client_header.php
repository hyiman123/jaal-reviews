<?php
// Attend que config.php, includes/db.php et includes/functions.php soient déjà chargés,
// et que $page_title soit défini par la page appelante.

$unread_count = 0;
if (!empty($_SESSION['client_id'])) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE client_id = ? AND notified = 1 AND vu_client = 0");
    $stmt->execute([$_SESSION['client_id']]);
    $unread_count = (int) $stmt->fetchColumn();
}

$home_link = !empty($_SESSION['client_id']) ? 'review.php' : 'client_login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL — <?= htmlspecialchars($page_title ?? 'Votre avis') ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="topbar">
  <div class="wrap topbar-inner">
    <div class="topbar-contact">
      <span>+212 5 24 00 00 00</span>
      <span>contact@jaal-resort.com</span>
    </div>
    <div class="topbar-social">
      <a href="#" aria-label="Instagram">Instagram</a>
      <a href="#" aria-label="Facebook">Facebook</a>
      <a href="#" aria-label="TripAdvisor">TripAdvisor</a>
    </div>
  </div>
</div>

<div class="wrap">

  <header>
    <a href="<?= $home_link ?>" class="logo" style="text-decoration:none;">
      <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
        <polygon points="30,4 41,15 52,15 45,26 52,37 41,37 30,52 19,37 8,37 15,26 8,15 19,15" fill="none" stroke="#C9A227" stroke-width="1.4"/>
        <circle cx="30" cy="27" r="7" fill="none" stroke="#C9A227" stroke-width="1.4"/>
      </svg>
      <div>
        <div class="logo-text">JAAL</div>
        <div class="logo-sub">Riad&nbsp;Resort · Marrakech</div>
      </div>
    </a>

    <?php if (!empty($_SESSION['client_id'])): ?>
      <nav class="client-nav">
        <a href="profile.php" class="nav-link">
          Mon profil
          <?php if ($unread_count > 0): ?><span class="nav-badge"><?= $unread_count ?></span><?php endif; ?>
        </a>
        <a href="client_logout.php" class="nav-link nav-link-muted">Ce n'est pas moi</a>
      </nav>
    <?php endif; ?>
  </header>
