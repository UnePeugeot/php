<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <title>Document</title>
    </head>
<body>
    <table border="1">
    <form action=index.php method=post>
    
    <tr>
    <td>Nom ? : </td>
    <td><input type="text" name="Nom" required></td> <br>
    </tr>
    <tr>
        <td>Prenom ? : </td>
        <td><input type="text" name="Prenom" required></td> <br>
    </tr>
    <tr>
        <td>Adresse ? : </td>
        <td><input type="text" name="Adresse" required></td> <br>
    </tr>
    <tr>
        <td colspan="2"><input type="submit" name=bouton value="Soumettre"></td>
    </tr>
    </form>
    </table>


    <?php
    if(isset($_POST['bouton'])) {
    $nom = $_POST["Nom"] ;
    $prenom = $_POST["Prenom"] ;
    $adresse = $_POST["Adresse"] ;
    

    require_once 'connexion.php';

        $stmt = $connexion->prepare('INSERT INTO user (nom, prenom, adresse) VALUES (:nom, :prenom, :adresse)');
        $stmt->bindParam(':nom', $_POST['Nom']);
        $stmt->bindParam(':prenom', $_POST['Prenom']);
        $stmt->bindParam(':adresse', $_POST['Adresse']);
        $stmt->execute();

        $stmt=$connexion->prepare('SELECT id, nom, prenom, adresse from user;');
        $stmt->setFetchMode(PDO::FETCH_OBJ);
        $stmt->execute();

        echo "<table>";

        while($enreg=$stmt->fetch()) {
    
        echo "<tr>
        <td>".$enreg->id."</td>
        <td>".$enreg->nom."</td>
        <td>".$enreg->prenom."</td>
        <td> ".$enreg->adresse."</td>
        </tr>";
        }
    echo "</table>"; 
      
    ?>
</body>
</html>