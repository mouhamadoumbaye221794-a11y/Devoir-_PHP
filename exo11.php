<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 11</title>
</head>
<body>
    <p>
        <i><b>Exercice 11 :</b></i>
        Écrire un programme qui prend une date saisie par l'utilisateur et calcule le nombre de jours restants jusqu'à la fin de l'année.
    </p>

    <form action="" method="post">
        <input type="text" name="jour" placeholder="Donnez le jour de 1 à 31">
        <input type="text" name="mois" placeholder="Donnez le mois de 1 à 12">
        <button type="submit">Prendre</button>
    </form>
   <?php
if (isset($_POST["jour"]) && !empty($_POST["mois"])) {
    $jour = intval($_POST["jour"]);
    $mois = intval($_POST["mois"]);
    $passe = 0;
    $reste = 0;
    //on peut également le faire avec la structure if...else mais ça serait bcp trop long
     $jours_passes = [ //Ce sont les jours minimum qui se sont passés à un mois donné
        0, 31, 59, 90, 120, 151, 
        181, 212, 243, 273, 304, 334
    ];
   
    $passe = $jours_passes[$mois - 1]; //les tableaux en php débutent àl'indice0

    $reste = 365 - ($passe + $jour); //365 - les mois passé ajoutés au jours déjà passé

    echo "Il vous reste $reste jours.";
}
?> <br>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>