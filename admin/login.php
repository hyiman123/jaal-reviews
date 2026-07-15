<?php
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>JAAL Admin — Connexion</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">

  <div class="login-card">
    <div class="logo" style="justify-content:center; margin-bottom:8px;">
      <svg viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg" width="36" height="36">
        <polygon points="30,4 41,15 52,15 45,26 52,37 41,37 30,52 19,37 8,37 15,26 8,15 19,15" fill="none" stroke="#C9A227" stroke-width="1.4"/>
        <circle cx="30" cy="27" r="7" fill="none" stroke="#C9A227" stroke-width="1.4"/>
      </svg>
    </div>
    <div class="login-title">Espace Administration</div>
    <div class="login-sub">JAAL Riad Resort</div>

    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Identifiant</label>
      <input type="text" name="username" required autofocus>
      <label>Mot de passe</label>
      <input type="password" name="password" required>
      <button type="submit" class="btn-submit" style="width:100%; margin-top:20px;">Se connecter</button>
    </form>
  </div>

</body>
</html>
