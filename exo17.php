<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exerice 17</title>
</head>
<body>
    <p>
        <p><i><b>Exercice 17</b></i></p>
        À partir de la fonction sinus de PHP, écrivez une fonction qui donne le sinus d'un angle donné en radian, en degré ou en grade.
        Les paramètres sont la mesure de l'angle, et l'unité est symbolisée par une lettre.
        Le deuxième paramètre doit avoir une valeur par défaut correspondant aux radians.
    </p>
    <form action="" method="post">
        <input type="text" name="angle" placeholder="Angle">
        <input type="text" name="unite" placeholder="Unité">
        <input type="submit" value="Valider">
    </form>
    <?php 
    if (isset($_POST['angle']) && isset($_POST['unite'])){
        $angle = $_POST['angle'];
        $unite = $_POST['unite'];
        function calculSinus($angle, $unite = 'rad'){ //rad ici est une valeur par défaut, c'est à dire qu'elle est vraie jusqu'a preuve du contraire
            if ($unite == 'deg'){
                $angle = deg2rad($angle); //on convertis l'angle de degrès en radian
            }
            if ($unite == 'grad'){
                $angle = deg2rad($angle * 2); 
            }
            return sin($angle); 
        }
        $sinus = calculSinus($angle, $unite);
        echo "Le sinus de $angle est $sinus<br>";
    }
?>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>