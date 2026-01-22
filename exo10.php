<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 10</title>
</head>
<body>
    <p>
        <b><i>Exercice 10</i></b> <br>
        Écrire un programme qui demande à l'utilisateur de saisir une chaîne de  
    caractères, puis compte et affiche le nombre de voyelles et de consonnes présentes dans la  
    chaîne. 
    </p>

    <form action="" method="post">
        <input type="text" name="chaine" placeholder="Donnez une chaîne de caractères">
        <button type="submit">Compter</button>
    </form>
    <?php
if (isset($_POST["chaine"])) {
    $chaine = $_POST["chaine"];
    $voyelles = "aeiouyAEIOUY";
    $compteur_voy = 0;
    $compteur_cons = 0;

    for ($i = 0; $i < strlen($chaine); $i++) { // ici i s'arrête avant la taille, donc à taille -1
        $estVoyelle = false; //On part du postulat que chaque caractère n'est pas une voyelle 
        for ($j = 0; $j < strlen($voyelles); $j++) {
            if ($chaine[$i] == $voyelles[$j]) { //On vérifie si le caractère est une voyelle
                $estVoyelle = true;
                break;
            }
        }
        if ($estVoyelle) {
            $compteur_voy++; //Si le caractère est effectivement une voyelle on le compte
        } else if (
            ($chaine[$i] >= "a" && $chaine[$i] <= "z") || ($chaine[$i] >= "A" && $chaine[$i] <= "Z")) {
            $compteur_cons++; //On vérifie si le caractère est une consone avant de la compter
        }
    } //tout ça dans la même boucle
    echo "La chaîne contient : <br>";
    echo "$compteur_voy voyelles et $compteur_cons consonnes";
}
?> <br>
    <a href="../index.php">Retour à l'accueil</a>
</body>
</html>