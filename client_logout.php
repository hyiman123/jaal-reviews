<?php
require_once 'config.php';
unset($_SESSION['client_id'], $_SESSION['client_nom'], $_SESSION['pending_registration'], $_SESSION['pending_login_email']);
header('Location: client_login.php');
exit;
