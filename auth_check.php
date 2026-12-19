<?php
require_once "security.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}