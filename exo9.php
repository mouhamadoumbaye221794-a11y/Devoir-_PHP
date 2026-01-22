<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 9</title>
</head>
<body>
    <p> <b><i>Exercice 9 : Tableau multidimensionnel associatif</i></b> <br>
    Écrivez un tableau multidimensionnel associatif dont les clés sont des noms de  
    personne et les valeurs des tableaux associatifs dont les clés sont le prénom, la ville de 
    résidence  et l’âge de la personne avec une série de valeurs associées.  
    </p>
    <?php 
    //Tableau multidimensionnel associatif
    $personnes = [ 
        "Diallo" => [
        "prenom" => "Amadou",
        "ville" => "Louga",
        "age" => 19
    ],
    "Sarr" => [
        "prenom" => "Nafina",
        "ville" => "Saloum",
        "age" => 22
    ],
    "Ndiaye" => [
        "prenom" => "Ousmane",
        "ville" => "Colobane",
        "age" => 21
    ]
    ];
    ?>
    <table border=1>
        <thead> <!--La tête du tableau-->
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Ville</th>
                <th>Age</th>
            </tr>
        </thead>
        <tbody> <!--Le contenu des lignes-->
            <?php foreach($personnes as $nom => $personne){ ?> <!--Le nom permet d'identifier une personne-->
            <tr>
                <td><?= $nom ?></td>
                <td><?= $personne["prenom"] ?></td>
                <td><?= $personne["ville"] ?></td>
                <td><?= $personne["age"] ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table> <br>
    <a href="../index.php">Retour à l'accueil</a>
   
</body>
</html>