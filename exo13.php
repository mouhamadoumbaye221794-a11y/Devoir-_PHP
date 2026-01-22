<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 13</title>
</head>
<body>
    <p>
        <p><i><b>Exercice 13</b></i></p>
        Réalisez un script qui prend un tableau d'entiers saisi par l'utilisateur et calcule la moyenne, le maximum et le minimum de ces nombres.
    </p>
    <form action="" method="post">
        <input type="text" name="taille" placeholder="Entrez la taille du tableau">
        <input type="submit" value="Donner">
    </form>
    <?php //un code php pour créer la taille du tableau
if (isset($_POST["taille"])) {
    $taille = $_POST["taille"];
    ?>
    <form action="" method="post">
        <?php
        for ($i = 0; $i < $taille; $i++) { //cette partie du formulaire est itéré
            echo '<input type="number" name="tab[]" placeholder="Valeur '.($i+1).'"><br>';  // '.php.' permet d'afficher une valeur php
        }
        ?>
        <input type="submit" value="Calculer"> <!--Ce balise est en dehors de la boucle for-->
    </form>
    <?php 
}

    if (isset($_POST["tab"])){ // tab[] sert à ajouter pas à lire
    $tab = $_POST["tab"]; 

    $min = min($tab); //on peut aussi utilise foreach(tableau as valeur)
    $max = max($tab);
    $somme = array_sum($tab);
    $moyenne = $somme / count($tab); //cette fonction permet de compter la taille du tableau
  
    echo "Le minimum est $min <br>";
    echo "Le maximum est $max <br>";
    echo "La moyenne est $moyenne <br>";
    }
    ?>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>