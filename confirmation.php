<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$already = isset($_GET['already']);
$page_title = 'Merci';
require 'includes/client_header.php';
?>

  <section class="confirm show">
    <svg class="confirm-mark" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
      <polygon points="30,4 41,15 52,15 45,26 52,37 41,37 30,52 19,37 8,37 15,26 8,15 19,15" fill="none" stroke="#C9A227" stroke-width="1.4"/>
      <circle cx="30" cy="27" r="7" fill="none" stroke="#C9A227" stroke-width="1.4"/>
    </svg>
    <?php if ($already): ?>
      <h2>Avis déjà reçu.</h2>
      <div class="divider"></div>
      <p>Ce lien a déjà été utilisé pour soumettre un avis. Merci encore pour votre retour !</p>
    <?php else: ?>
      <h2>Chokrane.</h2><br>
      <h4>thank you.</h4>
      <div class="divider"></div>
      <p>Votre avis a bien été transmis à l'équipe du JAAL. Il sera lu avec attention, et une réponse personnalisée vous sera adressée sous peu — vous la retrouverez sur votre profil.</p>
      <?php if (!empty($_SESSION['client_id'])): ?>
        <a href="profile.php" class="btn-submit" style="display:inline-block; margin-top:10px; text-decoration:none;">Voir mon profil</a>
      <?php endif; ?>
    <?php endif; ?>
  </section>

<?php require 'includes/client_footer.php'; ?>
</body>
</html>
