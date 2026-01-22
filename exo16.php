<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 16</title>
</head>
<body>
    <p class="titre">
        <p><i><b>Exerice 16</b></i></p>
        Écrivez une fonction dont le paramètres passé par référence est un tableau de chaînes de caractères et qui transforme chacun des éléments du tableau de manière que le premier caractère soit en majuscule et les autres en minuscules, quelle que soit la casse initiale des éléments, même si elle est mixte.
    </p>
    <form action="" method="post">
        <input type="text" name="tab" placeholder="Donnez une chaîne de caractères :">
        <button type="submit">Donner</button>
    </form>
    <?php 
    if (isset($_POST["tab"])){
    $tab = explode(" ", $_POST["tab"]); //très important pour séparer les chaînes de caractères par des espaces

    function transformer_tableau(&$tab){
        for ($i = 0; $i < count($tab); $i++){ //la fonction ucfirst met le premier élements en maj, le fonction strtolower met tous les éléments en miniscule
            $tab[$i] = ucfirst(strtolower($tab[$i])); //les deux combinés donne le code parfait 
        }
    }

    transformer_tableau($tab);
    for($i = 0; $i < count($tab); $i++){
        echo $tab[$i] . "<br>";
    }
    }
    ?><br>
    <a href="../index.php">Retour à l'accueil</a>
    
</body>
</html>