<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (empty($_SESSION['pending_registration'])) {
    header('Location: client_login.php');
    exit;
}
$data = $_SESSION['pending_registration'];

$countries = [
    '+212' => 'Maroc (+212)',
    '+33'  => 'France (+33)',
    '+34'  => 'Espagne (+34)',
    '+32'  => 'Belgique (+32)',
    '+1'   => 'Etats-Unis / Canada (+1)',
    '+44'  => 'Royaume-Uni (+44)',
    '+49'  => 'Allemagne (+49)',
    '+39'  => 'Italie (+39)',
    '+971' => 'Emirats Arabes Unis (+971)',
];
$selected_code = $data['country_code'] ?? '+212';

$page_title = 'Creer mon compte';
require 'includes/client_header.php';
?>

  <section class="hero" style="padding-bottom:0;">
    <div class="eyebrow">Nouveau chez JAAL</div>
    <h1>Creons votre <em>compte</em></h1>
    <p class="lede">Nous ne trouvons pas votre sejour dans nos dossiers. Creez votre compte en quelques secondes pour pouvoir laisser votre avis.</p>
  </section>

  <?php if (($_GET['error'] ?? '') === 'domain'): ?>
    <div class="form-alert">L'adresse e-mail doit se terminer par <strong>@gmail.com</strong>.</div>
  <?php elseif (!empty($_GET['error'])): ?>
    <div class="form-alert">Cette adresse e-mail est deja utilisee, ou les mots de passe ne correspondent pas.</div>
  <?php endif; ?>

  <form action="client_register_process.php" method="POST" class="id-form">
    <div class="field-group">
      <label>Nom complet</label>
      <input type="text" name="nom" required value="<?= htmlspecialchars($data['nom']) ?>">
    </div>
    <div class="field-group">
      <label>Adresse e-mail (Gmail uniquement)</label>
      <input type="email" name="email" required value="<?= htmlspecialchars($data['email']) ?>" pattern=".+@gmail\.com" title="L'adresse doit se terminer par @gmail.com">
    </div>
    <div class="field-group">
      <label>Telephone</label>
      <div class="phone-row">
        <select name="country_code" class="country-select">
          <?php foreach ($countries as $code => $label): ?>
            <option value="<?= $code ?>" <?= $code === $selected_code ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
        <input type="tel" name="phone_number" required value="<?= htmlspecialchars($data['phone_number'] ?? '') ?>" pattern="[0-9]{6,12}" title="Numero sans le 0 initial ni l'indicatif" class="phone-number">
      </div>
    </div>
    <div class="field-group">
      <label>Choisir un mot de passe</label>
      <input type="password" name="password" required minlength="6">
    </div>
    <div class="field-group">
      <label>Confirmer le mot de passe</label>
      <input type="password" name="password_confirm" required minlength="6">
    </div>

    <div class="submit-row">
      <button type="submit" class="btn-submit">Creer mon compte</button>
      <div class="submit-note">Vous pourrez ensuite laisser votre avis immediatement.</div>
    </div>
  </form>

<?php require 'includes/client_footer.php'; ?>
</body>
</html>
