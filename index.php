!<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
		<title>BiblioDrive</title>
	</head>
	<body>
		<div class="container-fluid">
			<div class="row">
				<div class="col-sm-9">
					<p>Bienvenue sur BiblioDrive, votre bibliothèque en ligne trop classe !</p>
					<?php include "recherche.php"; ?>
				</div>
				<div class="col-sm-3">
					<img src="book-cover-placeholder.png" alt="Biblio Drive" class="img-fluid" style="max-height: 200px;" />
				</div>
			</div>
			<div class="row">
				<div class="col-sm-9">
					<H1>Les livres les plus populaires</H1>
					<div id="carouselExample" class="carousel slide">
						<div class="carousel-inner">
							<div class="carousel-item active">
								<img src="..." class="d-block w-100" alt="...">
							</div>
							<div class="carousel-item">
								<img src="..." class="d-block w-100" alt="...">
							</div>
							<div class="carousel-item">
								<img src="..." class="d-block w-100" alt="...">
							</div>
						</div>
						<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
							<span class="carousel-control-prev-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Previous</span>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
							<span class="carousel-control-next-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Next</span>
						</button>
					</div>
				</div>
				<div class="col-sm-3">
					formulaire de connexion / profil connecté (include)
				</div>
			</div>
		</div>
	</body>
</html>
