<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id']) || empty($_SESSION['panier'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

foreach ($_SESSION['panier'] as $prod_id => $qte) {
    $res = mysqli_query($conn, "SELECT prix FROM produits WHERE id=".(int)$prod_id);
    if ($p = mysqli_fetch_assoc($res)) {
        $total += $p['prix'] * $qte;
    }
}

mysqli_query($conn, "INSERT INTO commandes (user_id, total, date) VALUES ($user_id, $total, NOW())");
$commande_id = mysqli_insert_id($conn);

foreach ($_SESSION['panier'] as $prod_id => $qte) {
    $res = mysqli_query($conn, "SELECT prix FROM produits WHERE id=".(int)$prod_id);
    $p = mysqli_fetch_assoc($res);

    mysqli_query(
        $conn,
        "INSERT INTO commande_produits (commande_id, produit_id, quantite, prix)
         VALUES ($commande_id, $prod_id, $qte, {$p['prix']})"
    );
}

$points = floor($total / 10);
mysqli_query($conn, "UPDATE users SET points = points + $points WHERE id = $user_id");

unset($_SESSION['panier']);

header("Location: dashboard.php");
exit();
