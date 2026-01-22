<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 6</title>
</head>
<body>
   <p>
    <b><i>Exercice 6</i></b> <br> Ecrire un programme qui affiche l'ensemble des diviseurs d'un nombre saisi au  
    clavier. 
   </p>  
    <form action="" method="post">
        <input type="text" name="n" placeholder="Donnez un nombre :">
        <button type="submit">Afficher</button>
    </form>
    <?php
    if (isset($_POST["n"])) {
        $n = $_POST["n"];
        for ($i = 1; $i <= $n; $i++) {
            if ($n % $i == 0) {
                echo $i . "<br>"; //On affiche tous les nombres diviseurs de n
            }
        }
    }
    ?>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</body>
</html>