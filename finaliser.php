<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande finalisée</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h2 style="color: green; text-align:center;">
        ✅ Commande finalisée avec succès !
    </h2>

    <div class="link" style="text-align:center; margin-top:20px;">
        <a href="dashboard.php">Retour au dashboard</a>
    </div>
</div>

</body>
</html>
