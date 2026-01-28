<?php
session_start();
include "connection.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id'])) {
    echo "Produit introuvable.";
    exit();
}

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM produits WHERE id='$id'");
if(mysqli_num_rows($res) == 0){
    echo "Produit introuvable.";
    exit();
}
$prod = mysqli_fetch_assoc($res);

$message = "";

if(isset($_POST['submit'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $prix = floatval($_POST['prix']);
    $desc = htmlspecialchars($_POST['description']);
    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $imagesDir = __DIR__ . "/images/";
        if(!is_dir($imagesDir)) mkdir($imagesDir, 0755, true);

        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = $imagesDir . $image;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $target)) {

            $sql = "UPDATE produits SET nom='$nom', prix='$prix', description='$desc', image='$image' WHERE id='$id'";
        } else {
            $message = "Erreur lors de l'upload de l'image.";
        }
    } else {
        $sql = "UPDATE produits SET nom='$nom', prix='$prix', description='$desc' WHERE id='$id'";
    }
    if(isset($sql)) {
        if(mysqli_query($conn, $sql)){
            $message = "Produit modifié avec succès !";
            $res = mysqli_query($conn, "SELECT * FROM produits WHERE id='$id'");
            $prod = mysqli_fetch_assoc($res);
        } else {
            $message = "Erreur: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box">
    <h2>Modifier Produit</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($prod['nom']); ?>" placeholder="Nom du produit" required>
        <input type="number" step="0.01" name="prix" value="<?php echo $prod['prix']; ?>" placeholder="Prix" required>
        <textarea name="description" placeholder="Description" required><?php echo htmlspecialchars($prod['description']); ?></textarea>

        <?php if(!empty($prod['image'])): ?>
            <p>Image actuelle:</p>
            <img src="images/<?php echo $prod['image']; ?>" alt="produit" style="width:120px; display:block; margin-bottom:10px;">
        <?php endif; ?>

        <input type="file" name="image" accept="image/*">
        <button type="submit" name="submit">Modifier</button>
    </form>

    <?php if($message != "") echo "<p style='color:#e91e63; text-align:center; margin-top:15px;'>$message</p>"; ?>

    <div class="link">
        <a href="dashboard.php">Retour au Dashboard</a>
    </div>
</div>

</body>
</html>
