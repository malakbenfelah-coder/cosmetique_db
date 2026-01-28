<?php
session_start();
include "connection.php";
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $produits = mysqli_query(
        $conn,
        "SELECT * FROM produits WHERE nom LIKE '%$search%'"
    );
} else {
    $produits = mysqli_query($conn, "SELECT * FROM produits");
}


// Points fidélité
$resPoints = mysqli_query($conn, "SELECT points FROM users WHERE id = ".$_SESSION['user_id']);
$dataPoints = mysqli_fetch_assoc($resPoints);
$points = $dataPoints['points'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
<div class="welcome">
    <h1>Bienvenue <?php echo htmlspecialchars($_SESSION['user_nom']); ?></h1>
</div>
<div class="top-bar">
    <a href="panier.php" class="panier-btn">🛒 Panier</a>
</div>
<div class="search-container">
    <form method="GET">
        <input 
            type="text" 
            name="search" 
            placeholder="Rechercher un produit..."
            value="<?php echo htmlspecialchars($search); ?>"
        >
        <button type="submit">🔍</button>
    </form>
</div>

<!-- Produits -->
<div class="products-container">
<?php while ($p = mysqli_fetch_assoc($produits)): ?>
    <div class="product-card">
        <?php if(!empty($p['image'])): ?>
            <img src="images/<?php echo $p['image']; ?>" alt="produit">
        <?php else: ?>
            <img src="images/default.png" alt="produit">
        <?php endif; ?>
        
        <h3><?php echo htmlspecialchars($p['nom']); ?></h3>
        <p class="price"><?php echo $p['prix']; ?> DT</p>

        <!-- Formulaire Ajouter au panier -->
        <form method="POST" action="add_commande.php">
            <input type="hidden" name="produit_id" value="<?php echo $p['id']; ?>">
            <input type="number" name="quantite" min="1" value="1">
            <button type="submit" class="btn-panier">Ajouter au panier</button>
        </form>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>
