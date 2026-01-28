<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 class="m">Admin Panel :</h1>
<div class="admin-actions">
<a href="add_produit.php">➕ Ajouter produit</a><br></br>
<a href="admin_produits.php">✏️_❌ Gérer les produits</a><br></br>
<a href="add_commande.php">➕ Ajouter commandes</a><br></br>
<a href="delete_commande.php">❌ Supprimer commandes</a><br></br>
<a href="logout.php">🚪 Logout</a>
</div>

</body>
</html>
