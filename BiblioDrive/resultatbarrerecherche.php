<?php
    $search = ($_POST['search']);

    require_once("connexion.php");
    $stmt=$connexion->prepare("select l.titre from livre l inner join auteur a on a.noauteur = l.noauteur where a.nom = :nom or a.prenom = :prenom;");
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute([
        'nom' => $search,
        'prenom' => $search
    ]);

    while($enreg=$stmt->fetch()) {
        echo "<div width=100% class=mb-4> <a href=desclivre.php> ".$enreg->titre."</a> </div>";
    }
?>