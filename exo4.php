<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 4</title>
</head>
<body>
    <p> <b><i>Exercice 4: PPCM</i></b><br> Ecrire un programme qui permet de calculer le PPCM de deux entiers saisis au  clavier.</p>
    <form action="" method="post">
        <input type="text" name="n" placeholder="Donnez un nombre">
        <input type="text" name="m" placeholder="Donnez un nombre">
        <button type="submit">Découvrir</button>
    </form>
    <?php  //Le ppmc est le plus petit commun multiple, en gros c'est le plus petit nombre qui peut être divisé par les deux sans reste
    if (isset($_POST["n"]) && isset($_POST["m"])) {
        $n = intval($_POST["n"]);
        $m = intval($_POST["m"]);
        //On commence à partir du plus grand nombre 
        $ppmc = max($n, $m);
        //Tant que le ppmc n'est pas divisible par les deux nombres, la boucle continue
        //Donc elle s'arrête si un nombre parvient à les diviser tous les deux sans reste et cette valeur sera enregistré dans $ppmc
        while ($ppmc % $n != 0 || $ppmc % $m != 0) {
            $ppmc++;
        }
        echo "Le PPCM de $n et $m est $ppmc."; //le plus petit nombre qui les multiplie tous les deux
        }
    ?>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</body>
</html>