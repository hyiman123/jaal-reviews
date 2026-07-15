<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (empty($_SESSION['pending_login_email'])) {
    header('Location: client_login.php');
    exit;
}

$email = $_SESSION['pending_login_email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
    $stmt->execute([$email]);
    $client = $stmt->fetch();

    if ($client && password_verify($password, $client['password_hash'])) {
        $_SESSION['client_id'] = $client['id'];
        $_SESSION['client_nom'] = $client['nom'];
        unset($_SESSION['pending_login_email']);
        header('Location: review.php');
        exit;
    }
    $error = "Mot de passe incorrect.";
}

$page_title = 'Connexion';
require 'includes/client_header.php';
?>

  <section class="hero" style="padding-bottom:0;">
    <div class="eyebrow">Compte existant</div>
    <h1>Bon retour<br><em><?= htmlspecialchars($email) ?></em></h1>
    <p class="lede">Un compte existe déjà avec cette adresse e-mail. Entrez votre mot de passe pour continuer.</p>
  </section>

  <?php if ($error): ?><div class="form-alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" class="id-form">
    <div class="field-group">
      <label>Mot de passe</label>
      <input type="password" name="password" required autofocus>
    </div>
    <div class="submit-row">
      <button type="submit" class="btn-submit">Se connecter</button>
      <div class="submit-note"><a href="client_login.php" style="color:var(--riad-gold-soft);">← Revenir en arrière</a></div>
    </div>
  </form>

<?php require 'includes/client_footer.php'; ?>
</body>
</html>
