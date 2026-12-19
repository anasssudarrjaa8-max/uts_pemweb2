<?php
require_once "security.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

validasi_csrf();

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;