<?php
$message = "";
$classe = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["numero"]) && $_POST["numero"] !== ""
        && filter_var($_POST["numero"], FILTER_VALIDATE_INT) !== false) {

        $numero = (int) $_POST["numero"];

        if ($numero >= 1 && $numero <= 12) {
            $mois = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                     "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];

            $message = "Le mois numéro $numero est : <strong>" . $mois[$numero - 1] . "</strong>";
            $classe = "succes";
        } else {
            $message = "Erreur : le nombre doit être compris entre 1 et 12.";
            $classe = "erreur";
        }

    } else {
        $message = "Erreur : veuillez saisir un nombre entier.";
        $classe = "erreur";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 11 - Mois de l'année</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="carte">
        <h1>Trouver le mois</h1>

        <form method="post" action="">
            <label for="numero">Entrez un entier entre 1 et 12</label>
            <input type="number" id="numero" name="numero" min="1" max="12" required>
            <button type="submit">Afficher le mois</button>
        </form>

        <?php if ($message !== ""): ?>
            <p class="message <?= $classe ?>"><?= $message ?></p>
        <?php endif; ?>
    </div>
</body>
</html>