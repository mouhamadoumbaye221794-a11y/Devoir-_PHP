<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 12</title>
</head>
<body>
    <p>
        <p><i><b>Exercice 12</b></i></p>
        Créez un formulaire avec un groupe de champs intitulé "Adresse_client";
        Le groupe doit permettre la saisie du nom, du prénom, de l'adresse, de la ville et du code postal.
        Les données sont ensuite traitées par un autre fichier PHP séparé récupérant les données et les affichant dans un tableau XHTML.
    </p>
    <form action="Destination/exo12_traitement.php" method="post"> <!--Ce formulaire renvoie les données au fichier exo12_traitement.php-->
    <fieldset> <!--fieldset signifie groupe de champs-->
        <legend>Adresse du client</legend> <!--La légende ou le titre du groupe de champs-->

        <label>Nom du client : </label> <br> <!--Un label pour chaque champ-->
        <input type="text" name="nom"> <br> <!--Une case de texte pour chaque champ-->

        <label>Prénom du client : </label> <br>
        <input type="text" name="prenom"> <br>

        <label>Adresse du client : </label> <br>
        <input type="text" name="adresse"> <br>

        <label>Ville du client : </label> <br>
        <input type="text" name="ville"> <br>

        <label>Code postal du client : </label> <br>
        <input type="text" name="codePostal"> <br>

        <input type="submit" value="Envoyer"> <!--Un input de type submit est l'équivalent d'un bouton-->
    </fieldset>
    </form>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>