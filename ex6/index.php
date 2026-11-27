<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>Document</title>
    </head>
<body>



<?php
require_once 'connexion.php';
$stmt = $connexion->prepare('SELECT numero, libelle From activite');
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();

echo "<form action=index.php method=post>";
echo "<select name=Formation>";
 while($enreg=$stmt->fetch()) {
echo "<option value=".$enreg->numero.">".$enreg->libelle."</option>";
}
echo "</select>";
echo "<input type=submit name=bouton value=Soumettre/>";
echo "</form>";

if(isset($_POST['bouton'])){
    $stmt=$connexion->prepare('SELECT intitule FROM `action`;');
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();
}

echo "<table border=1>";
while($enreg=$stmt->fetch()) {
    echo "<tr><td>".$enreg->intitule."</td></tr>";
}
echo "</table>";
?>

</body>