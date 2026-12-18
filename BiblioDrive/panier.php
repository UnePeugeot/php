<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
		<title>BiblioDrive</title>
	</head>
	<body class=bg-dark>
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-9 text-light">
					<p>Bienvenue dans le panier, alors votre choix est fait ?   </p>
					<?php include "recherche.php"; ?>
				</div>
				<div class="col-sm-3">
                    <a href=index.php>
					<img src="book-cover-placeholder.png" alt="Biblio Drive" class="img-fluid" style="max-height: 200px;" />
                    </a>
				</div>
			</div>
			<div class="row ">
				<div class="col-sm-9 text-light ">

                <!-- Ajouter Livre -->

				</div>
				<div class="col-sm-3 bg-dark text-light align-self-start p-3" style="min-height: 450px;">


            <!-- Ajouter des trucs -->


				</div>
			</div>
		</div>
	</body>
</html>
