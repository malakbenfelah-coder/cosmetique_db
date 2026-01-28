<?php
session_start();
include "connection.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// ===== SUPPRIMER DU PANIER =====
if (isset($_GET['remove'])) {
    $id = intval($_GET['remove']);

    if (isset($_SESSION['panier'][$id])) {
        unset($_SESSION['panier'][$id]);
    }

    header("Location: panier.php");
    exit();
}

$message = "";

$users = $conn->query("SELECT id, nom FROM users ORDER BY nom");
$produits = $conn->query("SELECT id, nom, prix FROM produits ORDER BY nom");

if (isset($_POST['user_id'], $_POST['produit_id'], $_POST['quantite'])) {

    $user_id = intval($_POST['user_id']);
    $produit_id = intval($_POST['produit_id']);
    $quantite = intval($_POST['quantite']);

    if ($quantite <= 0) $quantite = 1;
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }

    if (isset($_SESSION['panier'][$produit_id])) {
        $_SESSION['panier'][$produit_id] += $quantite;
    } else {
        $_SESSION['panier'][$produit_id] = $quantite;
    }

    $res = $conn->query("SELECT prix FROM produits WHERE id = $produit_id");

    if ($res && $res->num_rows > 0) {

        $row = $res->fetch_assoc();
        $prix_produit = $row['prix'];
        $total = $prix_produit * $quantite;

        $points_gagnes = floor($total / 10);

        $stmt = $conn->prepare("INSERT INTO commandes (user_id, total, date) VALUES (?, ?, NOW())");
        $stmt->bind_param("id", $user_id, $total);
        $stmt->execute();
        $stmt->close();

        $conn->query("UPDATE users SET points = points + $points_gagnes WHERE id = $user_id");

        $message = "Commande ajoutée ✔ +$points_gagnes points fidélité";

    } else {
        $message = "Produit introuvable ❌";
    }
}

$resPoints = $conn->query("SELECT points FROM users WHERE id = {$_SESSION['user_id']}");
$userData = $resPoints->fetch_assoc();
$points = $userData['points'];
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une commande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box">
    <h2>Ajouter une commande</h2>

    <p>Points de fidélité actuels : <strong><?php echo $points; ?></strong></p>

    <form method="POST">

        <select name="user_id" required>
            <option value="">-- Choisir utilisateur --</option>
            <?php while($u = $users->fetch_assoc()): ?>
                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['nom']); ?></option>
            <?php endwhile; ?>
        </select>

        <select name="produit_id" required>
            <option value="">-- Choisir produit --</option>
            <?php while($p = $produits->fetch_assoc()): ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo $p['nom']; ?> - <?php echo $p['prix']; ?> DT
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="quantite" min="1" value="1" required>

        <button type="submit">Ajouter commande</button>
    </form>

    <?php if($message != ""): ?>
        <p style="color:#e91e63; text-align:center; margin-top:15px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <div class="link">
        <a href="dashboard.php">Retour au Dashboard</a>
    </div>
</div>
</body>
</html>
