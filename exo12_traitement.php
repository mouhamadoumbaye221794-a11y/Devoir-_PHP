<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 12 : Traitement</title>
</head>
<body>
    <?php
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $adresse = $_POST["adresse"];
    $ville = $_POST["ville"];
    $codePostal = $_POST["codePostal"];
    ?>
    <!--faisons le tableau-->
    <table  class="resultat" border= 1>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>Code Postal</th>
        </tr>
        <tr>
            <td><?= $nom; ?></td> <!--la structure < ? = permet d'afficher une valeur automatiquement sans invoquer la commande echo-->
            <td><?= $prenom; ?></td>
            <td><?= $adresse; ?></td>
            <td><?= $ville; ?></td>
            <td><?= $codePostal; ?></td>
        </tr>   
    </table>
</body>
</html>