<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        Hello World!
        <?php
        $nom = "John";
        echo "<h2>Bonjour ".$nom."!</h2>";
        $x = 5;
        $y = 10;
        $z = $x + $y;
        if ($z >10) {
            echo "<p>$z est supérieur à 10</p>";
        } else {
            echo "<p>$z est inférieur ou égal à 10</p>";
        }

        $tableau = array("pomme", "banane", "cerise");
        foreach ($tableau as $fruit) {
            echo "<p>$fruit</p>";
        }


        
        ?>
    </body>
</html>