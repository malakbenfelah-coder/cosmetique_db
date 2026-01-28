<?php
include "connection.php";

$message = "";

if (isset($_POST['submit'])) {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    if (!empty($nom) && !empty($email) && !empty($password)) {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (nom, email, password, role)
                VALUES ('$nom', '$email', '$passwordHash', 'user')";

        if (mysqli_query($conn, $sql)) {
            $message = "Inscription réussie";
        } else {
            $message = "Erreur lors de l'inscription";
        }

    } else {
        $message = "Tous les champs sont obligatoires";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="box">
    <h2>Inscription</h2>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Mot de passe">
        <button type="submit" name="submit">S'inscrire</button>
    </form>

    <?php if (!empty($message)) { ?>
        <p><?php echo $message; ?></p>
    <?php } ?>

    <div class="link">
        <a href="login.php">Déjà un compte ? Connexion</a>
    </div>
</div>


</body>
</html>
