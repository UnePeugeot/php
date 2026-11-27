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
        $stmt = $connexion->prepare('INSERT INTO table (nom, prenom, adresse) VALUES (:nom, :prenom, :adresse)');
        $stmt->bindParam(':nom', $_POST['Nom']);
        $stmt->bindParam(':prenom', $_POST['Prenom']);
        $stmt->bindParam(':adresse', $_POST['Adresse']);
        $stmt->execute();




        ?>
    </body>