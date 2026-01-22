<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 5</title>
</head>
<body>
   <b><i>Exercice 5 : Dimension d'un cercle</i></b> <br>
    Ecrire un programme qui calcule le diamètre, le périmètre et la surface d’un 
    cercle dont le rayon est saisi au clavier.  
    <form action="" method="post">
        <input type="text" name="rayon" placeholder="Donnez un rayon : ">
        <button type="submit">Trouver</button>
    </form>
    <b>
    <?php 
    if(isset($_POST["rayon"])){
        $rayon = $_POST["rayon"];
        $diametre = $rayon * 2;
        $PI = 3.14;
        $perimetre = 2 * $PI * $rayon;
        $surface = $PI * $rayon * $rayon;


        echo "Le diamètre de ce cercle est : " . $diametre . "<br>";
        echo "Le périmètre de ce cercle est : " . $perimetre . "<br>";
        echo "La surface de ce cercle est : " . $surface . "<br>";
}
    ?>
    </b>
        <a href="../index.php">Retour à l'accueil</a>
</body>
</html>