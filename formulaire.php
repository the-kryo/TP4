<?php include('entete.php'); ?>

<main>
    <h1>Connexion</h1>

    <?php
    $identifiant = $_REQUEST['identifiant'] ?? '';
    $motdepasse = $_REQUEST['motdepasse'] ?? '';

    if (!empty($identifiant)) {
        $_SESSION['login'] = $identifiant;
        echo "<p style='color:green;'>Bonjour " . htmlspecialchars($identifiant) . " !</p>";
    }
    ?>

    <form action="#" method="post">
        <label for="identifiant">Identifiant :</label>
        <input type="text" id="identifiant" name="identifiant" value="<?php echo htmlspecialchars($identifiant); ?>" required>

        <label for="motdepasse">Mot de passe :</label>
        <input type="password" id="motdepasse" name="motdepasse" value="<?php echo htmlspecialchars($motdepasse); ?>" required>

        <button type="submit">Se connecter</button>
    </form>
</main>

<?php include('pieddepage.php'); ?>
