<?php 
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT l.titre, l.isbn13, l.anneeparution, l.detail, l.dateajout, l.photo FROM livre l INNER JOIN auteur a ON l.noauteur = a.noauteur;")
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$stmt->fetchAll();

?>

<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
		<title>description livre</title>
	</head>
	<body class=bg-dark>
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-9 text-light">
					<p>Voici la description du Livre</p>
					<?php include "recherche.php"; ?>
				</div>
				<div class="col-sm-3">
					<img src="book-cover-placeholder.png" alt="Biblio Drive" class="img-fluid" style="max-height: 200px;" />
				</div>
			</div>
			<div class="row ">
				<div class="col-sm-9 text-light ">  

                
				</div>
				<div class="col-sm-3 bg-dark text-light align-self-start p-3" style="min-height: 450px;">
					<?php include "Formulaire.php"; ?>
				</div>
			</div>
		</div>
	</body>
</html>
