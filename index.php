<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$page_title = 'Votre avis';
require 'includes/client_header.php';
?>

  <section class="hero" style="padding-bottom:0;">
    <div class="eyebrow">Espace avis client</div>
    <h1>Partagez votre <em>experience</em><br>au JAAL</h1>
    <p class="lede">Indiquez vos coordonnees de sejour pour laisser votre avis. Si vous etes deja venu chez nous, nous vous reconnaitrons automatiquement.</p>
  </section>

  <?php if (($_GET['error'] ?? '') === 'domain'): ?>
    <div class="form-alert">L'adresse e-mail doit se terminer par <strong>@gmail.com</strong>.</div>
  <?php elseif (!empty($_GET['error'])): ?>
    <div class="form-alert">Aucun compte trouve avec ces informations, ou informations incorrectes. Vous pouvez creer votre compte ci-dessous.</div>
  <?php endif; ?>

  <form action="client_check.php" method="POST" class="id-form">
    <div class="field-group">
      <label>Nom complet</label>
      <input type="text" name="nom" required placeholder="ex: Yassine El Amrani">
    </div>
    <div class="field-group">
      <label>Adresse e-mail (Gmail uniquement)</label>
      <input type="email" name="email" required placeholder="vous@gmail.com" pattern=".+@gmail\.com" title="L'adresse doit se terminer par @gmail.com">
    </div>
    <div class="field-group">
      <label>Telephone</label>
      <div class="phone-row">
        <select name="country_code" class="country-select">
          <option value="+212" selected>Maroc (+212)</option>
          <option value="+33">France (+33)</option>
          <option value="+34">Espagne (+34)</option>
          <option value="+32">Belgique (+32)</option>
          <option value="+1">Etats-Unis / Canada (+1)</option>
          <option value="+44">Royaume-Uni (+44)</option>
          <option value="+49">Allemagne (+49)</option>
          <option value="+39">Italie (+39)</option>
          <option value="+971">Emirats Arabes Unis (+971)</option>
        </select>
        <input type="tel" name="phone_number" required placeholder="612345678" pattern="[0-9]{6,12}" title="Numero sans le 0 initial ni l'indicatif" class="phone-number">
      </div>
    </div>

    <div class="submit-row">
      <button type="submit" class="btn-submit">Continuer</button>
      <div class="submit-note">Si vous avez deja sejourne au JAAL, vous accederez directement au formulaire d'avis. Sinon, nous vous proposerons de creer votre compte.</div>
    </div>
  </form>

<?php require 'includes/client_footer.php'; ?>
</body>
</html>
