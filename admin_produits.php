<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$produits = mysqli_query($conn, "SELECT * FROM produits ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des produits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" style="width:90%; max-width:1000px;">
    <h2>Gestion des produits</h2>

    <table width="100%" cellpadding="10">
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>

        <?php while($p = mysqli_fetch_assoc($produits)): ?>
        <tr>
            <td>
                <?php if($p['image']): ?>
                    <img src="images/<?php echo $p['image']; ?>" width="70">
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>

            <td><?php echo htmlspecialchars($p['nom']); ?></td>
            <td><?php echo $p['prix']; ?> DT</td>

            <td>
                <a href="edit_produit.php?id=<?php echo $p['id']; ?>" class="edit-btn">
                    ✏️ Modifier
                </a>

                <a href="delete_produit.php?id=<?php echo $p['id']; ?>"
                   class="delete-btn"
                   onclick="return confirm('Supprimer ce produit ?');">
                   ❌ Supprimer
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="admin_dashboard.php">⬅ Retour admin</a>
</div>

</body>
</html>
