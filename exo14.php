<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 14</title>
</head>
<body>
    <p>
        <p><i><b>Exercice 14</b></i></p>
        Créez un formulaire demandant la saisie d'un prix HT et d'un taux de TVA. 
        Le script affiche le montant de la TVA et le prix TTC dans deux zones de texte créées dynamiquement.
        Le formulaire maintient les données saisies.
    </p>
    <form action="" method="post">
        <input type="text" name="prixHT" placeholder="Donnez le prix HT" 
        value="<?= isset($_POST["prixHT"]) ? $_POST["prixHT"] : ""; ?>"> 
    <!--grossomodo le code dit : la valeur, c'est ce que l'utilisateur a remplit s'il l'a fait, sinon c'est rien-->
        <input type="text" name="TVA" placeholder="Donnez la TVA"
        value="<?= isset($_POST["TVA"]) ? $_POST["TVA"] : ""; ?>"
        >
        <input type="submit" value="Valider"> 
    </form>
    <?php
    if(isset($_POST["prixHT"]) && isset($_POST["TVA"])){
        $prixHT = $_POST["prixHT"]; //Il est toujours nécessaire de déclarer les variables car c'est la seule façon pour php d'obtenir la valeur de cette variable 
        $TVA = $_POST["TVA"];

        $montantTVA = $prixHT * ($TVA / 100);
        $prixTTC = $prixHT + $montantTVA;
    ?>
    <!--Ces deux zones sont créées dynamiquement-->
    <input  class="resultat" type="text" value="<?= $montantTVA  ?>" readonly> <!--à lire seulement-->
    <input class="resultat" type="text" value="<?= $prixTTC  ?>" readonly>
    <br> <?php } ?>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>