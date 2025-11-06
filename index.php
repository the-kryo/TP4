<?php include('entete.php'); ?>

<main>
<?php
// Récupération de l'identifiant envoyé par le formulaire
$identifiant = $_REQUEST['identifiant'] ?? 'Inconnu';

// Enregistrement dans la session
$_SESSION['login'] = $identifiant;

// Affichage d'un message de bienvenue
echo "<h1>Bienvenue, $identifiant !</h1>";
?>
</main>

<?php include('pieddepage.php'); ?>
