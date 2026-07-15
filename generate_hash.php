<?php
// ============================================
// Utilitaire à usage unique : génère un hash de mot de passe
// valide pour un compte admin.
//
// 1. Change $password ci-dessous
// 2. Lance ce script dans le navigateur (php -S localhost:8000 ou via WAMP/XAMPP)
// 3. Copie le hash affiché dans la table `admins` (colonne password_hash)
// 4. Supprime ce fichier une fois utilisé !
// ============================================

$password = 'admin123'; // <-- change ce mot de passe

echo "Mot de passe : " . htmlspecialchars($password) . "<br><br>";
echo "Hash à copier dans la base de données :<br>";
echo "<code>" . password_hash($password, PASSWORD_DEFAULT) . "</code>";
