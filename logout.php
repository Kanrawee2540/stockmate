<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    $_SESSION = [];
    session_destroy();
}

header("Location: login.php");
exit;