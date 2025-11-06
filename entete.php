<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP4 - Site</title>
    <link rel="stylesheet" href="css/style.scss">
</head>
<body>
    <header class="header-top">
        <?php
        if (isset($_SESSION['login'])) {
            echo '<form method="post" action="deconnexion.php" class="header-btn-form">
                    <button type="submit" class="btn">Déconnexion</button>
                  </form>';
        } else {
            echo '<a href="formulaire.php" class="btn">Connexion</a>';
        }
        ?>
    </header>
