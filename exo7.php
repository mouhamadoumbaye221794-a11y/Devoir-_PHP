<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 7</title>
</head>
<body>
  <p>
    <b><i>Exercice 7</i></b> <br> Ecrire un programme qui teste si un nombre saisi au clavier est parfait.  
    NB : Un nombre égal à la somme de ses diviseurs propres est parfait.  
  </p> 
  <form action="" method="post">
    <input type="text" name="n" placeholder="Donnez un nombre : ">
    <button type="submit">Tester</button>
  </form>
  <?php 
  if(isset($_POST["n"])){ //PHP est un langage très capricieux qui ne tolére pas une erreur de syntaxe
    $n = $_POST["n"];
    $somme = 0;
    for($i = 1; $i < $n; $i++){ //La somme reçoit la valeur de tous les diviseurs
      if($n % $i == 0){ 
        $somme += $i;
      }
    }
    if ($n == $somme){
      echo "<b>Le nombre $n est parfait.</b>";
    }else{
      echo "<b>Le nombre $n n'est pas parfait.</b>";
    }
  }
  ?>
  <a href="../index.php">Retour à l'accueil</a>
</body>
</html>