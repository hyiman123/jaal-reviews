<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_client();

$pdo = getDB();
$client_id = (int) $_SESSION['client_id'];

$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM reviews WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$client_id]);
$reviews = $stmt->fetchAll();

// Marque comme "vues" toutes les réponses envoyées qui viennent d'être affichées
$unseen_ids = array_column(array_filter($reviews, fn($r) => $r['notified'] == 1 && $r['vu_client'] == 0), 'id');
if ($unseen_ids) {
    $placeholders = implode(',', array_fill(0, count($unseen_ids), '?'));
    $mark = $pdo->prepare("UPDATE reviews SET vu_client = 1 WHERE id IN ($placeholders)");
    $mark->execute($unseen_ids);
}

$page_title = 'Mon profil';
require 'includes/client_header.php';
?>

  <section class="hero" style="padding-bottom:0;">
    <div class="eyebrow">Mon compte</div>
    <h1><?= htmlspecialchars($client['nom']) ?></h1>
  </section>

  <div class="profile-info">
    <div class="profile-field"><span>E-mail</span><?= htmlspecialchars($client['email']) ?></div>
    <div class="profile-field"><span>Téléphone</span><?= htmlspecialchars($client['telephone']) ?></div>
    <div class="profile-field"><span>Client depuis</span><?= format_date($client['created_at']) ?></div>
  </div>

  <div style="margin-top:50px;">
    <div class="rating-label">Mes avis &amp; réponses de l'hôtel</div>

    <?php if (empty($reviews)): ?>
      <p style="margin-top:16px; color:rgba(237,227,206,0.55); font-family:'Cormorant Garamond',serif; font-style:italic;">
        Vous n'avez pas encore laissé d'avis. <a href="review.php" style="color:var(--riad-gold-soft);">Partagez votre expérience →</a>
      </p>
    <?php endif; ?>

    <div class="review-history">
      <?php foreach ($reviews as $r): ?>
        <div class="history-card <?= ($r['notified'] && !$r['vu_client']) ? 'is-new' : '' ?>">
          <div class="history-top">
            <div class="stars-static">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="<?= $i <= $r['rating'] ? 'star-filled' : 'star-empty' ?>">★</span>
              <?php endfor; ?>
            </div>
            <span class="history-date"><?= format_date($r['created_at']) ?></span>
          </div>
          <p class="history-comment"><?= nl2br(htmlspecialchars($r['comment'])) ?></p>

          <?php if ($r['notified'] && $r['published_response']): ?>
            <div class="history-response">
              <div class="history-response-label">Réponse de l'équipe JAAL</div>
              <p><?= nl2br(htmlspecialchars($r['published_response'])) ?></p>
            </div>
          <?php else: ?>
            <div class="history-pending">En attente de réponse de l'hôtel.</div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

<?php require 'includes/client_footer.php'; ?>
</body>
</html>
