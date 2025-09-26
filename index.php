<?php
session_start();
$pdo = mysqli_connect("localhost", "root", "", "gestion_stock");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $query = "SELECT * FROM utilisateurs WHERE nom = '$nom' AND mot_de_passe = '$mot_de_passe'";
    $result = mysqli_query($pdo, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $nom;
        header("Location: include/dashboard.php");
    } else {
        $error_message = "Identifiants incorrects.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion de Stock</title>
    <link rel="stylesheet" href="include/CSS/ind.css"> <!-- Lien vers le fichier CSS -->
</head>
<body>

    <div class="login-container">
        <img src="include/assets/logo.png" alt="logo">
        <h2>Se Connecter</h2>
        
        <form method="POST">
            <label for="nom">Nom:</label>
            <input type="text" name="nom" required><br>

            <label for="mot_de_passe">Mot de passe:</label>
            <input type="password" name="mot_de_passe" required><br>

            <?php if (isset($error_message)) { echo "<p class='error-message'>$error_message</p>"; } ?>

            <input type="submit" value="Se connecter">
        </form>


    </div>

</body>
</html>
