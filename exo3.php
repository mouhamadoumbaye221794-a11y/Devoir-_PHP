<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3</title>
</head>
<body>
    <p>
   <b><i>Exercice 3: Trouver un nombre secret</i></b> <br> Choississez un nombre de trois chiffres. Effectuez ensuite des tirages aléatoires, et  
    comptez le nombre de tirages nécessaire pour obtenir le nombre initial. Arrêtez les tirages, et  
    affichez le nombre de coups réalisés. Réalisez ce script d'abord avec l'instruction while puis  
    avec l'instruction for.   
    </p>
    <b>
    <!-- Avec la boucle while-->
    <?php 
    $secret = 100; //Pour une fonction aléatoire en PHP, on utilise la fontion rand(valeur minimale, valeur maximale)
    $compteur = 0;
    $tentative = 0;
    while ($tentative != $secret){
        $tentative = rand(100,999);
        $compteur++;
    }
    echo "On a trouvé le nombre $secret en $compteur tentatives."; 
    ?>
    </b>
    <br> <hr>
    <b>
    <!-- Avec la boucle for-->
    <?php 
    $secret = 100;
    $compteur = 0;
    for ($i = 0; $i < 1000000 ; $i++){
        $tentative = rand(100,999);
        $compteur++;
        if ($tentative == $secret){
            break;
        }
    }
    echo "On a trouvé $secret en $compteur tentatives.";
    ?>
    </b>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</body>
</html>