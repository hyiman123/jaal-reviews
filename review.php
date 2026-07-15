<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_client();

$page_title = 'Votre avis';
require 'includes/client_header.php';
?>

  <section>
    <div class="hero">
      <div class="eyebrow">Bonjour <?= htmlspecialchars(explode(' ', $_SESSION['client_nom'])[0]) ?></div>
      <h1>Comment s'est passé<br> votre séjour <em>chez nous</em> ?</h1>
      <p class="lede">Deux minutes suffisent. Votre témoignage aide notre équipe à préserver l'esprit du Riad — et à mieux vous accueillir la prochaine fois.</p>
    </div>

    <form action="process_review.php" method="POST">
      <input type="hidden" name="rating" id="ratingInput" value="0">
      <input type="hidden" name="categories" id="categoriesInput" value="">

      <div class="rating-block">
        <div class="rating-label">Votre note</div>
        <div class="stars" id="stars"></div>
        <div class="rating-hint" id="ratingHint">&nbsp;</div>
      </div>

      <div class="categories">
        <div class="rating-label">Précisez, si vous le souhaitez</div>
        <div class="chips" id="chips">
          <button type="button" class="chip" data-chip="Service">Service</button>
          <button type="button" class="chip" data-chip="Propreté">Propreté</button>
          <button type="button" class="chip" data-chip="Personnel">Personnel</button>
          <button type="button" class="chip" data-chip="Cadre & Spa">Cadre &amp; Spa</button>
          <button type="button" class="chip" data-chip="Restauration">Restauration</button>
        </div>
      </div>

      <div class="comment-block">
        <div class="rating-label">Votre avis, en quelques mots</div>
        <textarea name="comment" id="comment" required placeholder="Racontez-nous ce qui vous a marqué durant votre séjour au JAAL…"></textarea>
      </div>

      <div class="submit-row">
        <button type="submit" class="btn-submit" id="submitBtn">Envoyer mon avis</button>
        <div class="submit-note">Votre avis est associé à votre compte client JAAL.</div>
      </div>
    </form>
  </section>

<?php require 'includes/client_footer.php'; ?>

<script src="assets/js/review.js"></script>
</body>
</html>
