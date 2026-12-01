<?php
require_once 'includes/auth.php';

if (estaLogado()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>
