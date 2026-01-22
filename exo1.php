<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 1</title>
</head>
<body>
    <p>
     <b><i>Exercice 1 : Palindrome</i></b> <br>
    Créez un programme qui prend un mot saisi par l'utilisateur et vérifie s'il s'agit
    d'un  palindrome.  <br> Affichez le résultat. 
    </p>
    <form action="" method="post">
        <input type="text" placeholder="Donnez un mot : " name="mot">
        <button type="Submit">Vérifier</button>
    </form>
    <?php  
    if(isset($_POST["mot"])){
    $estPalindrome = true;
    $mot = $_POST["mot"]; //Il faut bien faire attention à la casse et à la lexique
    $taille = strlen($mot);
        for($i = 0; $i < $taille / 2; $i++){
            if($mot[$i] != $mot[$taille - 1 -$i]){ //on met le $i pour incrémenter 
                $estPalindrome = false;
                break; // Pas la peine de continuer la boucle
            }
        }
    if ($estPalindrome){
       echo "$mot est un palindrome";
    } else {
        echo "$mot n'est pas un palindrome";
    }
    }//Terminé
    ?>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</body>
</html>