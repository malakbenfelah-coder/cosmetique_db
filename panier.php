<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$panier = $_SESSION['panier'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">🛒 Mon panier</h2>


<?php if (empty($panier)): ?>
    <p style="text-align:center;">Panier vide</p>
<?php else: ?>

<table style="margin:auto; width:60%; border-collapse:collapse;">
    <tr>
        <th>Produit</th>
        <th>Quantité</th>
        <th>Action</th>
    </tr>

<?php
foreach ($panier as $id => $qte):
    $res = mysqli_query($conn, "SELECT nom FROM produits WHERE id = $id");
    $p = mysqli_fetch_assoc($res);
?>
<tr>
    <td><?php echo htmlspecialchars($p['nom']); ?></td>
    <td><?php echo $qte; ?></td>
    <td>
        <a href="add_commande.php?remove=<?php echo $id; ?>" 
           onclick="return confirm('Supprimer ce produit du panier ?');">
           ❌ Supprimer
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php endif; ?>

<div style="text-align:center; margin-top:20px;">
    <a href="dashboard.php">⬅ Retour Dashboard</a>
</div>
<div class="finaliser-container">
    <a href="finaliser.php" class="btn-final">Finaliser commande</a>
</div>
</body>
</html>
