<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$pdo = mysqli_connect("localhost", "root", "", "gestion_stock");

// Récupération des statistiques
$totalStock = mysqli_fetch_assoc(mysqli_query($pdo, "SELECT SUM(quantite) AS total_stock FROM produits"))['total_stock'];
$totalEntrees = mysqli_fetch_assoc(mysqli_query($pdo, "SELECT SUM(quantite) AS total_entrees FROM mouvements_stock WHERE type = 'entrée'"))['total_entrees'];
$totalSorties = mysqli_fetch_assoc(mysqli_query($pdo, "SELECT SUM(quantite) AS total_sorties FROM mouvements_stock WHERE type = 'sortie'"))['total_sorties'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link rel="stylesheet" href="CSS/dashboard.css"> <!-- Fichier CSS externe -->
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="assets/logo.png" alt="Logo">
        </div>
        <h1>Tableau de Bord - Gestion de Stock</h1>
    </header>

    <section class="dashboard">
        <div class="card gold">
            <h2>Produits en stock</h2>
            <p><?php echo $totalStock; ?></p>
        </div>
        <div class="card red">
            <h2>Produits sortis</h2>
            <p><?php echo $totalSorties; ?></p>
        </div>
        <div class="card gray">
            <h2>Produits entrés</h2>
            <p><?php echo $totalEntrees; ?></p>
        </div>
    </section>

    <div class="button-container">
        <a href="ajouter_mouvement.php" class="btn gold">Ajouter un produit</a>
        <a href="operations.php" class="btn gray">Liste des produits</a>
        <a href="../index.php" class="btn red">Déconnexion</a>
    </div>

</body>
</html>
