<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 2</title>
</head>
<body>
    <p>
    <b><i>Exercice 2 : Multiple de 3 et de 5</i></b> <br> Rédigez une expression conditionnelle pour tester si un nombre est à la fois un  
    multiple de 3 et de 5. 
    </p>
    
    <!--formulaire-->
    <form action="" method="post">
        <input type="text" name="n" placeholder="Donnez un nombre : ">
        <button type="submit">Vérifier</button>
</form>
    <?php
    if (isset($_POST["n"])){
     $n = $_POST["n"];
    if ($n % 3 == 0 && $n % 5 == 0){
        echo "$n est à la fois un multiple de 3 et de 5";
    }else{
        echo "$n n'est pas à la fois un multiple de 3 et de 5";
    }
    }
    ?>
    <p><a href="../index.php">Retour à l'accueil</a></p>
    
</body>
</html>