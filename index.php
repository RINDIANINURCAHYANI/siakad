<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header("Location: {$_SESSION['role']}/dashboard.php");
} else {
    header("Location: auth/login.php");
}
exit;