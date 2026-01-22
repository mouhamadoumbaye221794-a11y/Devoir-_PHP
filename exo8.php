<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 8</title>
</head>
<body>
   <p>
    <b><i>Exercice 8 : TABLEAU</i></b> <br>
    Réalisez un script qui prend un tableau d'entiers saisi par l'utilisateur et calcule la  
    moyenne, le maximum et le minimum de ces nombres.
   </p> 
   <p>
    NB : La série de nombre doit être séparée par des espaces.
   </p>
   <form action="" method="post">
    <input type="text" name="valeurs" placeholder="Donnez une suite de valeurs :">
    <button type="submit">Déposer</button>
   </form>
<!-- Le PHP-->
    <?php
    if(isset($_POST["valeurs"])){
        $valeur = explode(" ", $_POST["valeurs"]); //Cette fonction transforme la phrase en tableau, donc valeur est un tableau
        $somme = 0;
    foreach ($valeur as $nombre ){ //Parcours chaque nombre ; le syntaxe c'est foreach(tableau as valeur ou éléments du tableau) //Cela signifie pour chaque valeur du tableau sous le nom de nombre
        $nombre = (float)$nombre; //On traduit le chaîne de caractères en flottant
        $somme += $nombre;   
    }
    $moyenne = $somme / count($valeur); //Cette fonction permet de compter une série de valeurs
    $max = max($valeur);  //On trouve le max du tableau valeur
    $min = min($valeur); //calcule le mini du tableau valeur
    echo "La moyenne est :  $moyenne<br> ";
    echo "Le maximum est :  $max <br> ";
    echo "Le minimum est : $min " ;
    }
   ?>
   <a href="../index.php">Retour à l'accueil</a>
</body>
</html>