<!DOCTYPE html>
<html>
    <head>
        <title>Titre de la page</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    </head>
<body>
    <?php

    require_once("connexion.php");
    $stmt=$connexion->prepare('SELECT nom, prenom, adresse1 from agent where codePostal like "33000";');
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();

    echo "<table>";

    while($enreg=$stmt->fetch()) {
    
        echo "<tr>
        <td>".$enreg->nom."</td>
        <td>".$enreg->prenom."</td>
        <td> ".$enreg->adresse1."</td>
        </tr>";
}
    echo "</table>";
    
    ?>
</body>