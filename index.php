<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
<form action="traitement.php" method="post">
    <label for="name">Nom:</label>
    <input type="text" id="name" name="name"><br/>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email"><br/>
    <label for="password">Mot de passe:</label> 
    <input type="password" name="password"><br/>
    <select name = "couleur"><br/>
        <option value="rouge">Rouge</option>
        <option value="vert">Vert</option>
        <option value="bleu">Bleu</option>
    </select>
    <input type="submit" value="Valider">   
</form>
    </body>
</html>