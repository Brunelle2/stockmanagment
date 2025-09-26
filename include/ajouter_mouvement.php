<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

$pdo = mysqli_connect("localhost", "root", "", "gestion_stock");

$confirmationMessage = "";  // Initialisation de la variable

// Traitement du formulaire pour l'ajout de produit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nom'], $_POST['quantite'])) {
    $nom = $_POST['nom'];
    $categorie = $_POST['categorie'] ?? '';
    $quantite = $_POST['quantite'];
    $prix = $_POST['prix'] ?? 0.0;

    if (!empty($nom) && !empty($quantite)) {
        $query = "INSERT INTO produits (nom, categorie, quantite, prix) VALUES ('$nom', '$categorie', '$quantite', '$prix')";
        if (mysqli_query($pdo, $query)) {
            $confirmationMessage = "Produit ajouté avec succès!";
        } else {
            $confirmationMessage = "Erreur lors de l'ajout du produit.";
        }
    } else {
        $confirmationMessage = "Nom et quantité sont obligatoires.";
    }
}

// Traitement du formulaire pour l'ajout de mouvement
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['type_mouvement'], $_POST['id_produit'], $_POST['quantite_mouvement'])) {
    $id_produit = $_POST['id_produit'];
    $type = $_POST['type_mouvement'];
    $quantite = $_POST['quantite_mouvement'];

    $query = "INSERT INTO mouvements_stock (id_produit, type, quantite) VALUES ('$id_produit', '$type', '$quantite')";
    if (mysqli_query($pdo, $query)) {
        if ($type == "entrée") {
            mysqli_query($pdo, "UPDATE produits SET quantite = quantite + $quantite WHERE id = $id_produit");
        } else {
            mysqli_query($pdo, "UPDATE produits SET quantite = quantite - $quantite WHERE id = $id_produit");
        }
        $confirmationMessage = "Mouvement de stock enregistré avec succès!";
    } else {
        $confirmationMessage = "Erreur lors de l'enregistrement du mouvement.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Produit</title>
    <style>
        /* Réinitialisation */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        /* Corps */
        body {
            background-color: #f5f5f5;
            color: #333;
            text-align: center;
            font-size: 16px;
        }

        /* En-tête */
        header {
            background: linear-gradient(135deg, #DAA520, #b8860b);
            padding: 30px 0;
            color: white;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        .logo-container img {
            height: 70px;
        }

        /* Navigation */
        .menu {
            margin: 20px 0;
        }

        .menu .btn {
            display: inline-block;
            padding: 14px 22px;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            color: white;
            border-radius: 5px;
            margin: 5px;
            transition: all 0.3s ease-in-out;
            box-shadow: 3px 3px 8px rgba(0, 0, 0, 0.2);
        }

        .gold { background-color: #DAA520; }
        .red { background-color: #FF6347; }
        .gray { background-color: #C0C0C0; }

        .gold:hover { background-color: #b8860b; transform: scale(1.05); }
        .red:hover { background-color: #d43f00; transform: scale(1.05); }
        .gray:hover { background-color: #a9a9a9; transform: scale(1.05); }

        /* Conteneur principal */
        .container {
            max-width: 1000px;
            width: 90%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
            animation: fadeIn 0.5s ease-in-out;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Titres */
        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: 600;
            border-bottom: 2px solid #DAA520;
            display: inline-block;
            padding-bottom: 10px;
        }

        /* Formulaires */
        .form-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 30px;
        }

        .form-container form {
            width: 48%;
            background-color: #fafafa;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease-in-out;
        }

        .form-container form:hover {
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Réduire la taille des formulaires pour les aligner correctement */
        .form-container form label {
            font-size: 14px;
            font-weight: bold;
            color: #666;
            margin-top: 15px;
            text-align: left;
            display: block;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: border 0.3s ease-in-out;
        }

        input:focus, select:focus {
            border-color: #DAA520;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            color: white;
            border-radius: 5px;
            transition: all 0.3s ease-in-out;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }

        input[type="submit"].gold { background-color: #DAA520; }
        input[type="submit"].gold:hover { background-color: #b8860b; transform: scale(1.05); }

        /* Messages de confirmation */
        .message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            margin: 20px 0;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
            opacity: 1;
            transition: opacity 0.5s ease-out;
        }

        /* Pour la gestion de la disposition responsive */
        @media (max-width: 768px) {
            .form-container {
                flex-direction: column; /* Empile les formulaires pour les écrans plus petits */
            }

            .form-container form {
                width: 100%;
            }

            .menu .btn {
                font-size: 14px;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo-container">
        <img src="assets/logo.png" alt="Logo">
    </div>
    <h1>Gestion de Stock</h1>
</header>

<nav class="menu">
    <a href="dashboard.php" class="btn gold">Tableau de Bord</a>
    <a href="operations.php" class="btn gray">Liste des Produits</a>
    <a href="../index.php" class="btn red">Déconnexion</a>
</nav>

<div class="container">
    <h2>Ajouter un Produit</h2>
    <?php if ($confirmationMessage): ?>
        <p class="message" id="confirmationMessage"><?php echo $confirmationMessage; ?></p>
    <?php endif; ?>

    <!-- Conteneur des deux formulaires -->
    <div class="form-container">
        <!-- Formulaire pour ajouter un produit -->
        <form method="POST">
            <label>Nom:</label>
            <input type="text" name="nom" required>

            <label>Catégorie:</label>
            <input type="text" name="categorie">

            <label>Quantité:</label>
            <input type="number" name="quantite" required>

            <label>Prix:</label>
            <input type="text" name="prix">

            <input type="submit" value="Ajouter" class="btn gold">
        </form>

        <!-- Formulaire pour ajouter un mouvement -->
        <form method="POST">
            <label>Produit:</label>
            <select name="id_produit">
                <?php
                $result = mysqli_query($pdo, "SELECT * FROM produits");
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['id'] . "'>" . $row['nom'] . "</option>";
                }
                ?>
            </select>

            <label>Type:</label>
            <select name="type_mouvement">
                <option value="entrée">Entrée</option>
                <option value="sortie">Sortie</option>
            </select>

            <label>Quantité:</label>
            <input type="number" name="quantite_mouvement" required>

            <input type="submit" value="Enregistrer" class="btn gold">
        </form>
    </div>
</div>

<script>
    // Si un message de confirmation est affiché
    const confirmationMessage = document.getElementById('confirmationMessage');
    if (confirmationMessage) {
        setTimeout(() => {
            confirmationMessage.style.opacity = '0'; // Rendre le message invisible
        }, 3000); // Après 3 secondes
    }
</script>

</body>
</html>
