<?php
session_start();
include "connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM commandes WHERE id=$delete_id");
    header("Location: dashboard_commandes.php");
    exit();
}

$sql = "SELECT c.id, u.nom AS user_nom, c.total, c.date
        FROM commandes c
        JOIN users u ON c.user_id = u.id
        ORDER BY c.date DESC";
$result = $conn->query($sql);
if(isset($_SESSION['message'])) {
    echo "<p class='success-message'>".$_SESSION['message']."</p>";
    unset($_SESSION['message']);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des commandes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dashboard-container">
    <div class="dashboard-header">
        <h2>Liste des commandes</h2>
    </div>

    <div class="section">
        <table>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Total</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['user_nom']; ?></td>
                <td><?php echo $row['total']; ?> DT</td>
                <td><?php echo $row['date']; ?></td>
                <td>
                    <a href="dashboard_commandes.php?delete_id=<?php echo $row['id']; ?>" style="color:red;" onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?');">Supprimer</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
