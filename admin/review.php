<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/ai.php';
require_admin();

$pdo = getDB();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM reviews WHERE id = ?");
$stmt->execute([$id]);
$review = $stmt->fetch();

if (!$review) {
    die("Avis introuvable. <a href='dashboard.php'>Retour au tableau de bord</a>");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'accept') {
        // ✅ Accepter la réponse IA telle quelle (pas encore envoyée au client)
        $upd = $pdo->prepare("UPDATE reviews SET status='acceptee', published_response = ai_response, notified = 0, vu_client = 0, responded_at = NOW() WHERE id = ?");
        $upd->execute([$id]);
        $message = "Réponse acceptée. Clique sur \"Envoyer au client\" pour la publier.";

    } elseif ($action === 'edit') {
        // ✏️ Enregistrer une réponse modifiée manuellement (pas encore envoyée au client)
        $edited = sanitize($_POST['edited_response'] ?? '');
        $upd = $pdo->prepare("UPDATE reviews SET status='modifiee', published_response = ?, notified = 0, vu_client = 0, responded_at = NOW() WHERE id = ?");
        $upd->execute([$edited, $id]);
        $message = "Réponse modifiée. Clique sur \"Envoyer au client\" pour la publier.";

    } elseif ($action === 'regenerate') {
        // ❌ Rejeter et régénérer avec un nouveau ton
        $new_tone = sanitize($_POST['tone'] ?? 'professionnel');
        $new_response = generate_ai_response($review['comment'], $review['rating'], $review['sentiment'], $new_tone);
        $upd = $pdo->prepare("UPDATE reviews SET ai_response = ?, ai_tone = ?, status = 'en_attente' WHERE id = ?");
        $upd->execute([$new_response, $new_tone, $id]);
        $message = "Nouvelle réponse générée avec le ton \"$new_tone\".";

    } elseif ($action === 'notify') {
        // 📤 Envoie la réponse au client (visible sur son profil + badge de notification)
        $upd = $pdo->prepare("UPDATE reviews SET notified = 1, notified_at = NOW(), vu_client = 0 WHERE id = ?");
        $upd->execute([$id]);
        $message = "Réponse envoyée au client. Elle apparaîtra sur son profil.";
    }

    // Recharge les données à jour
    $stmt->execute([$id]);
    $review = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — Avis #<?= $review['id'] ?></title>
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
      <a href="statistics.php" class="btn-logout">Statistiques</a>
      <a href="clients.php" class="btn-logout">Clients</a>
      <a href="dashboard.php" class="btn-logout">← Retour aux avis</a>
    </div>
  </header>

  <?php if ($message): ?>
    <div class="alert-success"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="detail-grid">

    <!-- Colonne avis client -->
    <div class="detail-card">
      <div class="detail-label">Avis client</div>
      <div class="detail-rating">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <span class="mini-star big <?= $i <= $review['rating'] ? 'filled' : '' ?>">★</span>
        <?php endfor; ?>
        <span class="badge-<?= $review['sentiment'] ?>" style="margin-left:12px;"><?= sentiment_label($review['sentiment']) ?></span>
      </div>
      <p class="detail-comment"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>

      <?php $cats = categories_to_array($review['categories']); ?>
      <?php if ($cats): ?>
        <div class="chips-static">
          <?php foreach ($cats as $c): ?>
            <span class="chip-static"><?= htmlspecialchars($c) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="detail-meta">
        Soumis le <?= format_date($review['created_at']) ?> ·
        Statut actuel : <strong><?= status_label($review['status']) ?></strong>
      </div>
    </div>

    <!-- Colonne réponse IA -->
    <div class="detail-card">
      <div class="detail-label">Réponse générée par l'IA <span class="tone-tag"><?= ucfirst($review['ai_tone']) ?></span></div>
      <div class="ai-response-box"><?= nl2br(htmlspecialchars($review['ai_response'])) ?></div>

      <!-- Actions -->
      <div class="action-group">

        <form method="POST" style="display:inline;">
          <input type="hidden" name="action" value="accept">
          <button type="submit" class="btn-action btn-accept">✅ Accepter</button>
        </form>

        <button type="button" class="btn-action btn-edit" onclick="document.getElementById('editBox').classList.toggle('open')">✏️ Modifier</button>

        <button type="button" class="btn-action btn-reject" onclick="document.getElementById('regenBox').classList.toggle('open')">❌ Rejeter &amp; régénérer</button>
      </div>

      <!-- Bloc édition -->
      <div id="editBox" class="collapsible">
        <form method="POST">
          <input type="hidden" name="action" value="edit">
          <textarea name="edited_response" rows="6"><?= htmlspecialchars($review['published_response'] ?: $review['ai_response']) ?></textarea>
          <button type="submit" class="btn-submit" style="margin-top:12px;">Enregistrer &amp; publier</button>
        </form>
      </div>

      <!-- Bloc régénération -->
      <div id="regenBox" class="collapsible">
        <form method="POST">
          <input type="hidden" name="action" value="regenerate">
          <label class="detail-label" style="margin-top:8px;">Choisir un nouveau ton</label>
          <select name="tone" class="tone-select">
            <option value="professionnel">Professionnel</option>
            <option value="amical">Amical</option>
            <option value="humoristique">Humoristique</option>
          </select>
          <button type="submit" class="btn-submit" style="margin-top:12px;">Régénérer la réponse</button>
        </form>
      </div>

      <?php if ($review['published_response']): ?>
        <div class="published-preview">
          <div class="detail-label">Réponse publiée</div>
          <div class="ai-response-box published"><?= nl2br(htmlspecialchars($review['published_response'])) ?></div>

          <?php if ($review['notified']): ?>
            <div class="notify-status sent">✓ Envoyée au client le <?= format_date($review['notified_at']) ?><?= $review['vu_client'] ? ' — déjà consultée' : ' — pas encore consultée' ?></div>
          <?php else: ?>
            <form method="POST" style="margin-top:14px;">
              <input type="hidden" name="action" value="notify">
              <button type="submit" class="btn-action" style="background:var(--riad-gold); color:#fff;">📤 Envoyer la réponse au client</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>

</div>

<style>.collapsible{display:none; margin-top:18px;} .collapsible.open{display:block;}</style>
</body>
</html>
