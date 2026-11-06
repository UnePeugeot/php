<!DOCTYPE html>
<html lang="fr"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <?php
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $couleur = $_POST['couleur'];

            echo "Nom: " . htmlspecialchars($name) . "<br/>";
            echo "Email: " . htmlspecialchars($email) . "<br/>";
            echo "Mot de passe: " . htmlspecialchars($password) . "<br/>";
            echo "Couleur préférée: " . htmlspecialchars($couleur) . "<br/>";
        ?>
    </body>