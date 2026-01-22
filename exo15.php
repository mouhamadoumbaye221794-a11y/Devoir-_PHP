<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 15</title>
</head>
<body>
    <p>
        <p><i><b>Exercice 15</b></i></p>
        Dans la perspective de création d'un site d'agence immobilière, créez un formulaire comprenant trois boutons Submit nommés Vendre, Acheter et Louer.
        En fonction du choix effectué par le visiteur, redirigez-le vers une page spécialisée dont le contenu réponde au critère choisi.
    </p>
   <form method="post">
    <button type="submit" name="action" value="Vendre">Vendre</button>
    <button type="submit" name="action" value="Acheter">Acheter</button>
    <button type="submit" name="action" value="Louer">Louer</button>
    </form>
    <?php 
    if (isset($_POST["action"])) {  //On peut utiliser le switch($_POST["variable"]) { case "Valeur" : instruction}
        $action = $_POST["action"]; 
        if ($action == "Vendre") header("Location: Destination/exo15_Vendre.html"); //header est une fonction php qui sert à rediriger
        if ($action == "Acheter") header("Location: Destination/exo15_Acheter.html");
        if ($action == "Louer") header("Location: Destination/exo15_Louer.html");
        exit;
        }
?> <br>
<a href="../index.php">Retour à l'accueil</a>

</body>
</html>