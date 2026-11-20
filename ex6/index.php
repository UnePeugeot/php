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
echo "</form>";
?>

</body>