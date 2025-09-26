<?php 
session_start();

// Vérification de la session
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$pdo = mysqli_connect("localhost", "root", "", "gestion_stock");

// Suppression d'un produit
if (isset($_GET['supprimer_produit'])) {
    $id_produit = $_GET['supprimer_produit'];
    mysqli_query($pdo, "DELETE FROM produits WHERE id = $id_produit");
    header("Location: operations.php");
    exit();
}

// Suppression d'un mouvement de stock
if (isset($_GET['supprimer_mouvement'])) {
    $id_mouvement = $_GET['supprimer_mouvement'];
    mysqli_query($pdo, "DELETE FROM mouvements_stock WHERE id = $id_mouvement");
    header("Location: operations.php");
    exit();
}

// Vider le tableau de bord (supprimer tous les produits et mouvements)
if (isset($_GET['vider_dashboard'])) {
    mysqli_query($pdo, "DELETE FROM produits");
    mysqli_query($pdo, "DELETE FROM mouvements_stock");
    header("Location: operations.php");
    exit();
}

// Récupération des produits
$produits_result = mysqli_query($pdo, "SELECT * FROM produits");

// Récupération des mouvements de stock
$mouvements_result = mysqli_query($pdo, "SELECT * FROM mouvements_stock");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opérations de Gestion de Stock</title>
    <link rel="stylesheet" href="CSS/operations.css"> <!-- Lien vers votre fichier CSS -->
</head>
<body>
<header>
        <div class="logo-container">
            <img src="assets/logo.png" alt="Logo" class="logo">
        </div>
        <div class="navigation">
        <a href="dashboard.php" class="btn"> Dashboard</a>
        <a href="ajouter_mouvement.php" class="btn">Ajouter un Produit</a>
        <a href="../index.php" class="btn">Se Déconnecter</a>
    </div>
        <h1>Opérations de Gestion de Stock</h1>
    </header>
    

    <!-- Navigation -->
    

    <h2>Produits</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>
        <?php while ($produit = mysqli_fetch_assoc($produits_result)): ?>
            <tr>
                <td><?php echo $produit['id']; ?></td>
                <td><?php echo $produit['nom']; ?></td>
                <td><?php echo $produit['categorie']; ?></td>
                <td><?php echo $produit['quantite']; ?></td>
                <td><?php echo $produit['prix']; ?></td>
                <td>
                    <a href="operations.php?supprimer_produit=<?php echo $produit['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')"class="button">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h2>Mouvements de Stock</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Produit</th>
            <th>Type</th>
            <th>Quantité</th>
            <th>Actions</th>
        </tr>
        <?php while ($mouvement = mysqli_fetch_assoc($mouvements_result)): ?>
            <tr>
                <td><?php echo $mouvement['id']; ?></td>
                <td>
                    <?php
                    $produit = mysqli_fetch_assoc(mysqli_query($pdo, "SELECT nom FROM produits WHERE id = " . $mouvement['id_produit']));
                    echo $produit['nom'];
                    ?>
                </td>
                <td><?php echo $mouvement['type']; ?></td>
                <td><?php echo $mouvement['quantite']; ?></td>
                <td>
                    <a href="operations.php?supprimer_mouvement=<?php echo $mouvement['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?')" class="btn">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h3>Vider le Tableau de Bord</h3>
    <a href="operations.php?vider_dashboard=1" onclick="return confirm('Êtes-vous sûr de vouloir tout vider ? Cette action est irréversible.')" class="btn">Vider le Dashboard</a>

</body>
</html>
