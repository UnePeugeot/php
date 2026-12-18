<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT Titre FROM `livre`");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$titres = $stmt->fetchAll();
?>

<nav class="navbar bg-dark container-fluid" data-bs-theme="dark">
  <div class="container-fluid">
    <form class="d-flex w-100" role="search" action="resultat.php" method="post">
      <input
        class="form-control"
        type="search"
        name="search"
        placeholder="Rechercher un auteur"
        required>
      <a class="btn btn-success ms-3" href="Panier.php">Panier</a>
    </form>
  </div>
</nav>
  