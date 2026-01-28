<?php
session_start();
include "connection.php";
if (!isset($_GET['id'])) {
    header("Location: admin_produits.php");
    exit();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM produits WHERE id = $id");
header("Location: admin_dashboard.php");
exit();
