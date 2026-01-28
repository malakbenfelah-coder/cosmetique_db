<?php
include "connection.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


if (isset($_POST['nom'], $_POST['prix'], $_POST['description'])) {

    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $prix = floatval($_POST['prix']);

    // Gestion de l'image
    $image = 'default.png'; // image par défaut si rien n'est uploadé
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $image);
    }

    // Préparation et exécution
    $stmt = $conn->prepare("INSERT INTO produits (nom, prix, description, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $nom, $prix, $description, $image);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <form method="POST" action="add_produit.php" enctype="multipart/form-data">
    <input type="text" name="nom" placeholder="Nom du produit" required>
    <input type="number" name="prix" placeholder="Prix (DT)" required>
    <input type="text" name="description" placeholder="Description" required>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Ajouter</button>
</form>

    </div>
</body>
</html>
